 <?php

/**
 *
 */
class Transactions extends Controller
{
  private function getUsersIDs($user)
  {
    if (Auth::penyedia())
    {
      return "'" . Auth::getUser_id() . "'";
    }
    else if (Auth::penyemak())
    {
      $query = "SELECT user_id FROM users WHERE sector_id = :sector_id AND unit_id not in (:unit_id)";
      $data  = $user->describe($query,[
                  'sector_id'=>Auth::getSector_id(),
                  'unit_id'=>Auth::getNot_unit_id()
              ]);
      $userID = array_map(function($value) {
                          return $value->user_id;
                        }, $data);

          return "'" . implode("','", $userID) . "'";
    }
    else
    {
      $query = "SELECT user_id FROM users";
      $data  = $user->describe($query);
      $userID = array_map(function($value) {
                          return $value->user_id;
                        }, $data);

          return "'" . implode("','", $userID) . "'";

    }
  }

  private function getTransactionsID($userIDs, $id, $transaction)
  {
    $query   = "
               SELECT
                  transaction_id
               FROM transactions
               WHERE user_id in ($userIDs)
               AND module_id in ($id)
              ";
    $data  = $transaction->describe($query);

    $transactionIDs = array_map(function($value) {
                        return $value->transaction_id;
                      }, $data);

    return "'" . implode("', '", $transactionIDs) . "'";

  }

  function getTransactionCounts($transactionIDs, $kpi, $kpi_value)
  {
    $queryA = "select count(*) as count from transactions where transaction_id in ($transactionIDs) and $kpi <= $kpi_value and $kpi > 0";
    $queryB = "select count(*) as count from transactions where transaction_id in ($transactionIDs) and $kpi not in ('0')";

    $resultA = $transaction->describe($queryA);
    $resultB = $transaction->describe($queryB);

    return [$resultA, $resultB];
  }

  function generate_p_record_id($personnel, $p_id)
  {
      // 6 digit pertama daripada personnel_id
      $middle_code = substr($p_id, 0, 6);
      $prefix = "PR-" . $middle_code . "-";

      // Cari p_record_id terakhir
      $query = "SELECT p_record_id FROM personnelrecords
                WHERE p_record_id LIKE :prefix
                ORDER BY p_record_id DESC LIMIT 1";

      $lastRecord = $personnel->query($query, ['prefix' => $prefix . '%']);

      if ($lastRecord) {
          // Ambil 3 nombor terakhir, tukar ke integer, dan tambah 1
          $lastNumber = (int)substr($lastRecord[0]->p_record_id, -3);
          $newNumber = $lastNumber + 1;
      } else {
          // Jika rekod pertama, bermula dengan 001
          $newNumber = 1;
      }

      //PR- + 6 p_id + 3 nombor increment
      return $prefix . str_pad($newNumber, 3, '0', STR_PAD_LEFT);
  }

  public function to_record($id, $tarikh_kembali_fail, $tarikh_bpk, $tarikh_hrmis, $hrmis)
  {
      // Validate minimum date against $tarikh_kembali_fail
      if ($tarikh_kembali_fail && $tarikh_kembali_fail !== "0000-00-00") {
          $minTime = strtotime($tarikh_kembali_fail);

          if ($tarikh_bpk !== "0000-00-00" && strtotime($tarikh_bpk) < $minTime) {
              return ['status' => false, 'message' => 'Tarikh BPK tidak boleh kurang daripada ' . date('d/m/Y', $minTime) . '.'];
          }

          if ($hrmis != 1 && $tarikh_hrmis !== "0000-00-00" && strtotime($tarikh_hrmis) < $minTime) {
              return ['status' => false, 'message' => 'Tarikh HRMIS tidak boleh kurang daripada ' . date('d/m/Y', $minTime) . '.'];
          }
      }

      $transaction = new Transaction();
      $days = null;
      $status = "Belum Rekod";
      $endDate = null;

      if ($hrmis == 1) {
          // Hanya perlu isi BPK
          if ($tarikh_bpk !== "0000-00-00") {
              $endDate = $tarikh_bpk;
          }
      } else {
          // Isi BPK dan Tarikh HRMIS
          if ($tarikh_bpk !== "0000-00-00" && $tarikh_hrmis !== "0000-00-00") {
              $endDate = (strtotime($tarikh_bpk) < strtotime($tarikh_hrmis)) ? $tarikh_bpk : $tarikh_hrmis;
          }
      }

      if ($endDate && $tarikh_kembali_fail && $tarikh_kembali_fail !== "0000-00-00") {
          $start = new DateTime($tarikh_kembali_fail);
          $end   = new DateTime($endDate);

          $end->modify('+1 day');

          $period = new DatePeriod($start, new DateInterval('P1D'), $end);

          $holidayDates = [];
          $holidays = (new Holiday())->findAll();
          if ($holidays) {
              foreach ($holidays as $h) { $holidayDates[] = $h->date; }
          }

          $workingDays = 0;
          foreach ($period as $dt) {
              $curr = $dt->format('D');
              if ($curr != 'Sat' && $curr != 'Sun' && !in_array($dt->format('Y-m-d'), $holidayDates)) {
                  $workingDays++;
              }
          }

          $days = $workingDays;
          $status = "Selesai";
      }

      $updateData = [
          'tarikh_bpk'   => $tarikh_bpk,
          'tarikh_hrmis' => $tarikh_hrmis,
          'hrmis'        => $hrmis,
          'kpi_4'        => $days,
          'status'       => $status
      ];

      $transaction->update($id, $updateData);

      return ['status' => true, 'message' => 'Rekod berjaya disimpan.'];
  }

  function index($link = null)
	{
    if(!Auth::logged_in())
    {
      $this->redirect('/login');
    }

		$transaction = new Transaction();
    $limit       = 10;
	  $pager       = new Pager($limit);
	  $offset      = $pager->offset;

    $module = new Module();
		$module = $module->first('link', $link);

		$array['module_id']  = $module->id;

    $submodule = new Submodule();
    $sql = "select * from submodules where module_id = :module_id and is_show > 0";
    $submodules = $submodule->describe($sql, $array);

		if(Auth::sector_w())
		{
      $year = date("Y");

      $user    = new User();
      $userIDs = $this->getUsersIDs($user);

      $isset = "
                AND YEAR(datetime) = $year
               ";

      if (Auth::penyedia())
      {
           $condition = "
                        AND pic_sektor_w_id IN ($userIDs)
                        ";
      } else {
           $condition = "";
      }

			if(isset($_POST['find']))
	    {
	    		$find  = '%' . $_POST['find'] . '%';
	    		$isset =  "
                      AND p.mykad LIKE :find
                      GROUP BY f.transaction_id
                      ORDER BY f.id
                      DESC LIMIT $limit offset $offset
                   ";

	    		$array['find'] = $find;
	     }

       if(isset($_GET['date_start']) && isset($_GET['date_end']))
       {
           $isset = "
                    AND datetime BETWEEN :date_start AND DATE_ADD(:date_end, INTERVAL 1 DAY)
                    ORDER BY t.id
                    DESC LIMIT $limit OFFSET $offset
                    ";
            $array['date_start'] = $_GET['date_start'];
            $array['date_end']   = $_GET['date_end'];
       }

       $query = "
                 SELECT
                    t.id, t.datetime, t.submodule, t.status, t.user_id,
                    pr.file_no as file_no, p.name as name, p.mykad as mykad,
                    m.link,
                    u.name as pic_sektor_w_name
                 FROM transactions t
                 LEFT JOIN personnels p
                 ON p.personnel_id = t.personnel_id
                 LEFT JOIN personnelrecords pr
                 ON t.p_record_id = pr.p_record_id
                 LEFT JOIN modules m
                 ON t.module_id = m.id
                 LEFT JOIN files f
                 ON f.transaction_id = t.transaction_id
                 LEFT JOIN users u
                 ON u.user_id = f.pic_sektor_w_id
                 WHERE f.kategori in ('Tindakan Sektor W')
                 AND f.tarikh_hantar_dari_s NOT IN ('0000-00-00')
                 AND t.module_id = :module_id
                 $isset
                 $condition
                 GROUP BY f.transaction_id
                 ORDER BY f.id
                 DESC LIMIT $limit offset $offset
                 ";


		}

    if(!Auth::sector_w())
    {
        $user    = new User();
        $userIDs = $this->getUsersIDs($user);
        $year = date("Y");

        $condition = "";

		    if(isset($_POST['find']))
	      {
	    			 $find   = '%' . $_POST['find'] . '%';
             $condition  = "
                              AND p.mykad like :find
                            ";

	    			 $array['find'] = $find;
	      }

	      if(isset($_GET['date_start']) && isset($_GET['date_end']))
	      {

              $condition = "
                              AND datetime BETWEEN :date_start AND DATE_ADD(:date_end, INTERVAL 1 DAY)
                           ";
	    			  $array['date_start'] = $_GET['date_start'];
	    			  $array['date_end']   = $_GET['date_end'];
	      }

        $query   = "
                     SELECT
                        t.id, t.datetime, t.submodule, t.status, t.user_id,
                        pr.file_no as file_no, p.name as name, p.mykad as mykad,
                        m.link
                     FROM transactions t
                     LEFT JOIN personnels p
                     ON t.personnel_id = p.personnel_id
                     LEFT JOIN personnelrecords pr
                     ON t.p_record_id = pr.p_record_id
                     LEFT JOIN modules m
                     ON t.module_id = m.id
                     WHERE t.module_id = :module_id
                     AND t.user_id IN ($userIDs)
                     $condition
                     ORDER BY t.id
                     DESC LIMIT $limit OFFSET $offset
                     ";

		  }

    $count_query = preg_replace('/SELECT\s+(.*?)\s+FROM/si', 'SELECT COUNT(*) as total FROM', $query);
    $count_query = preg_replace('/GROUP BY.+?(ORDER BY|LIMIT|$)/si', '$1', $count_query); // remove GROUP BY if exists
    $count_query = preg_replace('/ORDER BY.+?(LIMIT|$)/si', '$1', $count_query); // remove ORDER BY
    $count_query = preg_replace('/LIMIT\s+\d+(\s+OFFSET\s+\d+)?/i', '', $count_query); // remove LIMIT and OFFSET

    $count_result = $transaction->describe($count_query, $array);
    $pager->total_rows = $count_result[0]->total ?? 0;

		$data = $transaction->describe($query,$array);


		$this->view('transaction/index', [
			'rows'=>$data,
			'module'=>$module,
			'pager'=>$pager,
      'submodules'=>$submodules
		]);

	}

	public function laporan($id = null, $penempatan = null)
	{
      if (!Auth::logged_in() || Auth::sector_w())
      {
          $this->redirect('/login');
      }

      $currentURL = $_SERVER['REQUEST_URI'];

      if (strpos($currentURL, '/hakiki') !== false) {
            $dropdownLabel = 'Hakiki';
      } elseif (strpos($currentURL, '/kumpulan') !== false) {
            $dropdownLabel = 'Kumpulan';
      } else {
            $dropdownLabel = 'Semua';
      }

      $user    = new User();
      $userIDs = $this->getUsersIDs($user);

      $module = new Module();
      $module = $module->first('id', $id);

      $transaction = new Transaction();
      $limit   = 10;
      $pager   = new Pager($limit);
      $offset  = $pager->offset;

      $transactionIDs = $this->getTransactionsID($userIDs, $id, $transaction);

      if ($penempatan === null || $penempatan === "")
      {
          $penempatanFilter = "";
          $pQuery = "";
          $pCountFilter = "";
      } else {
          $penempatanFilter = "AND p.penempatan = '$penempatan'";
          $pCountFilter     = "AND personnels.penempatan = '$penempatan'";
          $pQuery           = "LEFT JOIN personnels ON transactions.personnel_id = personnels.personnel_id";

      }

      if (isset($_GET['export']))
      {
          $pageFilter = "DESC";
      }
      else {
          $pageFilter = "DESC LIMIT $limit OFFSET $offset";
      }

      if(isset($_GET['date_start']) && isset($_GET['date_end']))
      {
          $time        = "00:00:00";
          $date_start  = $_GET['date_start'];
          $date_end    = $_GET['date_end'];
          $dateFilter  = "
                         AND datetime >= '$date_start'
                         AND datetime <= '$date_end'
                         ";
      }
      else
      {
          $year = date("Y");
          $dateFilter = "
                         AND YEAR(datetime) = $year
                         ";
      }

      if (Auth::pengesah())
      {

      }

      $query   = "
                 SELECT
                    t.datetime, pr.file_no, p.name as p_name, t.submodule, t.kpi_1, t.kpi_2, t.kpi_3, t.kpi_4, t.kpi_5, t.transaction_id,
                    t.id as t_id,
                    m.link, m.name as m_name, m.id as m_id
                 FROM transactions t
                 LEFT JOIN personnels p
                 ON t.personnel_id = p.personnel_id
                 LEFT JOIN personnelrecords pr
                 ON t.p_record_id = pr.p_record_id
                 LEFT JOIN modules m
                 ON t.module_id = m.id
                 WHERE t.user_id in ($userIDs)
                 AND t.module_id in ($id)
                 $dateFilter
                 $penempatanFilter
                 ORDER BY t.datetime
                 $pageFilter
                 ";

      $count_query = preg_replace('/SELECT\s+(.*?)\s+FROM/si', 'SELECT COUNT(*) as total FROM', $query);
      $count_query = preg_replace('/GROUP BY.+?(ORDER BY|LIMIT|$)/si', '$1', $count_query); // remove GROUP BY if exists
      $count_query = preg_replace('/ORDER BY.+?(LIMIT|$)/si', '$1', $count_query); // remove ORDER BY
      $count_query = preg_replace('/LIMIT\s+\d+(\s+OFFSET\s+\d+)?/i', '', $count_query); // remove LIMIT and OFFSET

      $count_result = $transaction->describe($count_query);
      $pager->total_rows = $count_result[0]->total ?? 0;

      $data  = $transaction->describe($query);

      function getKpiResult($transaction, $pQuery, $transactionIDs, $dateFilter, $pCountFilter, $kpiField, $limit, $isNegative = false)
      {
           $condition = $isNegative
                 ? "$kpiField <= $limit AND $kpiField != 0"
                 : "$kpiField <= $limit AND $kpiField > 0";

           $queryA = "
                SELECT COUNT(*) AS count
                FROM transactions $pQuery
                WHERE transaction_id IN ($transactionIDs)
                AND $condition
                $dateFilter $pCountFilter";

           $queryB = "
                SELECT COUNT(*) AS count
                FROM transactions $pQuery
                WHERE transaction_id IN ($transactionIDs)
                $dateFilter $pCountFilter";

            return [
              'a' => $transaction->describe($queryA),
              'b' => $transaction->describe($queryB)
            ];
      }


      $kpi_1_count = 14;
      $kpi_1 = "Tarikh Dokumen Lengkap ke Tarikh Kelulusan (14 Hari)";
      $kpi_2 = "";
      $result2a = $result2b = [];

      switch ($id) {

          case "1":
          $result5 = getKpiResult($transaction, $pQuery, $transactionIDs, $dateFilter, $pCountFilter, "kpi_5", 5);
          $result5a = $result5['a'];
          $result5b = $result5['b'];
          $kpi_3 = "Tarikh Dokumen Lengkap ke Tarikh Sah Kew.8 (7 Hari)";
          $result3 = getKpiResult($transaction, $pQuery, $transactionIDs, $dateFilter, $pCountFilter, "kpi_3", 7);
          $result3a = $result3['a'];
          $result3b = $result3['b'];
          $kpi_5 = "Tarikh Dokumen Lengkap ke Tarikh Sedia Kew.8 (14 Hari)";
          $result5 = getKpiResult($transaction, $pQuery, $transactionIDs, $dateFilter, $pCountFilter, "kpi_5", 5);

          break;

          case "3":
          $kpi_3 = "Tarikh Kelulusan ke Tarikh Sah Kew.8 (7 Hari)";
          $kpi_5 = "Tarikh Dokumen Lengkap ke Tarikh Sedia Kew.8 (10 Hari)";
          $result5 = getKpiResult($transaction, $pQuery, $transactionIDs, $dateFilter, $pCountFilter, "kpi_5", 10);

          break;

          case "4":   // CUTI
          $result2 = getKpiResult($transaction, $pQuery, $transactionIDs, $dateFilter, $pCountFilter, "kpi_2", 14);
          $result2a = $result2['a'];
          $result2b = $result2['b'];
          $kpi_2 = "Tarikh Terima Dokumen ke Tarikh Kemuka SPECK (14 Hari)";
          $kpi_3 = "Tarikh Kelulusan ke Tarikh Sah Kew.8 (7 Hari)";
          $kpi_5 = "Tarikh Dokumen Diterima ke Tarikh Sedia Kew.8 (14 Hari)";
          $result5 = getKpiResult($transaction, $pQuery, $transactionIDs, $dateFilter, $pCountFilter, "kpi_5", 14);

          break;

          case "6":   // PENAMATAN PERKHIDMATAN
          $kpi_1_count = 30;
          $kpi_1 = "Tarikh Dokumen Diterima ke KWAP (30 Hari)";
          $kpi_2 = "Tarikh Surat ke KWAP ke Tarikh Persaraan";
          $result2 = getKpiResult($transaction, $pQuery, $transactionIDs, $dateFilter, $pCountFilter, "kpi_2", -90, true); // KIV
          $result2a = $result2['a'];
          $result2b = $result2['b'];

          $kpi_3 = "Tarikh Kelulusan Persaraan / Tarikh KWAP ke Tarikh Sah Kew.8 (7 Hari)";
          $kpi_5 = "Tarikh Dokumen Diterima ke Tarikh Sedia Kew.8 (14 Hari)";
          $result5 = getKpiResult($transaction, $pQuery, $transactionIDs, $dateFilter, $pCountFilter, "kpi_5", 14);


          break;

          case "8":
          $kpi_3 = "Tarikh Dokumen Lengkap ke Tarikh Sah Kew.8 (7 Hari)";
          $kpi_5 = "Tarikh Dokumen Lengkap ke Tarikh Sedia Kew.8 (14 Hari)";

          break;

          default:
          $kpi_3 = "Tarikh Dokumen Lengkap ke Tarikh Sah Kew.8 (7 Hari)";
          $kpi_5 = "Tarikh Dokumen Lengkap ke Tarikh Sedia Kew.8 (14 Hari)";

          $result5 = getKpiResult($transaction, $pQuery, $transactionIDs, $dateFilter, $pCountFilter, "kpi_5", 14);

          break;
      }

    // KPI 1 query
    $result1 = getKpiResult($transaction, $pQuery, $transactionIDs, $dateFilter, $pCountFilter, "kpi_1", $kpi_1_count);
    $result1a = $result1['a'];
    $result1b = $result1['b'];

    // KPI 3 query (always executed)
    $result3 = getKpiResult($transaction, $pQuery, $transactionIDs, $dateFilter, $pCountFilter, "kpi_3", 7);
    $result3a = $result3['a'];
    $result3b = $result3['b'];

    // KPI 4 HRMIS
    $result4 = getKpiResult($transaction, $pQuery, $transactionIDs, $dateFilter, $pCountFilter, "kpi_4", 14);
    $result4a = $result4['a'];
    $result4b = $result4['b'];

    $result5a = $result5['a'];
    $result5b = $result5['b'];

    $count = [
        'result1a' => $result1a,
        'result1b' => $result1b,
        'result2a' => $result2a,
        'result2b' => $result2b,
        'result3a' => $result3a,
        'result3b' => $result3b,
        'result4a' => $result4a,
        'result4b' => $result4b,
        'result5a' => $result5a,
        'result5b' => $result5b
    ];

    $item = [
        'kpi_1' => $kpi_1,
        'kpi_1_count' => $kpi_1_count,
        'kpi_2' => $kpi_2,
        'kpi_3' => $kpi_3,
        'kpi_5' => $kpi_5,

    ];

         if (isset($_GET['export']))
         {

              $header = [
                          'Tarikh',
                          'No Fail',
                          'Nama Pegawai',
                          'Modul',
                          'KPI1',
                          'KPI2',
                          'KPI3',
                          'HRMIS/BPK (14 Hari)'
                        ];

              $excludeColumns = ['t_id', 'transaction_id', 'm_id', 'm_name', 'link'];

              if ($id === 1) {
                    $excludeColumns[] = 'kpi_1';

                    $header = array_values(array_filter($header, function($h) {
                    return $h !== 'KPI1';
                    }));
              }



              $link = '';

              if (!empty($data) && isset($data[0]->link)) {
                  $link = preg_replace('/[^A-Za-z0-9_\-]/', '_', $data[0]->link); // bersihkan nama fail
              }

              $filename = 'LAPORAN_KPI_' . ($link ? strtoupper($link) : '') . '.csv';

              header('Content-Type: text/csv; charset=utf-8');
              header('Content-Disposition: attachment; filename="' . $filename . '"');

              echo "\xEF\xBB\xBF";

              $output = fopen('php://output', 'w');

              fputcsv($output, ['Laporan KPI']);
              fputcsv($output, []);

              fputcsv($output, $header);

              if ($data && is_array($data)) {

                    foreach ($data as $row)
                    {
                        $row->datetime = date('d/m/Y', strtotime($row->datetime));

                        $row->p_name = strtoupper($row->p_name);

                        foreach ($excludeColumns as $column) {
                            unset($row->$column); // Remove the unwanted column from the row
                        }

                        fputcsv($output, (array)$row);
                    }
              } else {
                    fputcsv($output, ['No data available.']);
              }

              fclose($output);
              exit;
         }


	  $this->view('transaction/laporan', [
			'rows'=>$data,
			'count'=>$count,
      'item'=>$item,
      'pager'=>$pager,
      'module'=>$module,
      'currentURL'=>$currentURL,
      'dropdownLabel'=>$dropdownLabel

		]);
	}

	public function display($id = null, $link = null)
	{

    if(!Auth::logged_in())
    {
      $this->redirect('/login');
    }

    if (!empty($_SERVER['HTTP_REFERER'])) {
        $referer = $_SERVER['HTTP_REFERER'];
        $currentPage = ROOT . "/transactions/display/{$id}";

        // Only update the back URL if they came from a DIFFERENT page (not refreshing or submitting a form on B)
        if (strpos($referer, $currentPage) === false) {
            $_SESSION['back_url'] = $referer;
        }
    }

    $data['back_url'] = $_SESSION['back_url'] ?? (ROOT . "/transactions/{$link}");

		$module   = new Module();
		$module   = $module->first('link', $link);

		$transaction  = new Transaction();

    $query = "
             SELECT
                t.*,
                p.id AS p_id,
                p.name AS personnel_name,
                pr.file_no AS file_no,
                p.mykad AS mykad,
                pr.penempatan,
                pr.grade_desc AS grade_desc,
                pr.id AS pr_id,
                g.name AS grade_name,
                d.name AS department_name
            FROM transactions t
            LEFT JOIN personnelrecords pr ON pr.p_record_id = t.p_record_id
            LEFT JOIN personnels p ON p.personnel_id = t.personnel_id
            LEFT JOIN grades g ON g.id = pr.grade_id
            LEFT JOIN departments d ON d.id = pr.department_id
            WHERE t.id = $id;
            ";
		$result = $transaction->describe($query);

		$file = new File();

		if(!Auth::sector_w())
		{
		    $query = "
                  SELECT
                    files.*,
                    penyedia.name AS penyedia_name,
                    penyemak.name AS penyemak_name,
                    pengesah.name AS pengesah_name,
                    pic_sektor_w.name AS pic_sektor_w_name
                  FROM files
                  LEFT JOIN users AS penyedia
                      ON files.penyedia_id = penyedia.user_id
                  LEFT JOIN users AS penyemak
                      ON files.penyemak_id = penyemak.user_id
                  LEFT JOIN users AS pengesah
                      ON files.pengesah_id = pengesah.user_id
                  LEFT JOIN users AS pic_sektor_w
                      ON files.pic_sektor_w_id = pic_sektor_w.user_id
                  where transaction_id = :transaction_id
                  order by tarikh_disediakan
                  desc
                  ";
		} else {

			$query = "
                SELECT
                    files.*,
                    penyedia.name AS penyedia_name,
                    penyemak.name AS penyemak_name,
                    pengesah.name AS pengesah_name,
                    pic_sektor_w.name AS pic_sektor_w_name
                FROM files
                LEFT JOIN users AS penyedia
                    ON files.penyedia_id = penyedia.user_id
                LEFT JOIN users AS penyemak
                    ON files.penyemak_id = penyemak.user_id
                LEFT JOIN users AS pengesah
                    ON files.pengesah_id = pengesah.user_id
                LEFT JOIN users AS pic_sektor_w
                    ON files.pic_sektor_w_id = pic_sektor_w.user_id
                WHERE transaction_id = :transaction_id
                AND kategori in ('Tindakan Sektor W') and
                tarikh_hantar_dari_s NOT IN ('0000-00-00')
                ORDER BY tarikh_disediakan
                DESC
                ";
		}

		$array['transaction_id'] = $result[0]->transaction_id;

		$files = $file->describe($query,$array);

		$data['module']  = $module;
		$data['row']     = $result[0];
		$data['files']   = $files;
		$data['id']      = $id;

		$this->view('transaction/display', [
			'data'=>$data,
		]);
	}

	public function personnel($link = null)
	{
    if(!Auth::logged_in())
    {
      $this->redirect('/login');
    }

		if(Auth::sector_w())
		{
			$this->redirect('login');
		}

		if(Auth::pengesah())
		{
			$this->redirect('access_denied');
		}

		$errors  = array();
		$data  = array();

		$module  = new Module();
		$module  = $module->first('link', $link);

 		$department   = new Department();
    $sql = "
            SELECT *
            FROM departments
            ORDER BY (id = 0), name ASC;
           ";

    $departments  = $department->query($sql);

    $grade  = new Grade();
    $query = "
                SELECT *
                  FROM grades
                ORDER BY
                REGEXP_SUBSTR(name, '^[a-zA-Z]+') ASC,    -- prefix
                CAST(REGEXP_SUBSTR(name, '[0-9]+$') AS UNSIGNED) ASC;  -- number
            ";
    $grades = $grade->query($query);

    $personnel = new Personnel();

    $findRow = null;

    if(isset($_GET['find'])) {

			$find  = '%' . $_GET['find'] . '%';

      $query = "SELECT p.*, pr.* FROM personnels p
              INNER JOIN personnelrecords pr ON p.personnel_id = pr.personnel_id
              WHERE p.mykad LIKE :find
              AND pr.p_record_id = (
                  SELECT MAX(p_record_id)
                  FROM personnelrecords
                  WHERE personnel_id = p.personnel_id
              )";
			$arr['find'] = $find;

			$data = $personnel->query($query,$arr);

      if($data) {
        $findRow = $data[0];
      }

		}

		if(isset($_POST['save'])) {

			if ($row = $personnel->first('mykad',$_POST['mykad']))
			{
				  $errors['duplicate'] = "Kad Pengenalan sudah wujud dalam rekod.";
			}
			else
			{
				    $array = array($_POST['name'], $_POST['mykad'], $_POST['grade_id'], $_POST['department_id'], $_POST['penempatan']);

				    if (in_array("", $array)) {
				 		       $errors['empty'] = "Sila isi semua maklumat.";
			  	  } else {

                  $personnelData['name'] = $_POST['name'];
                  $personnelData['mykad'] = $_POST['mykad'];
                  $personnelData['personnel_id'] = hash('sha256', $_POST['mykad']);


                  $p_recordData['personnel_id'] = $personnelData['personnel_id'];

                  $short_hash = substr($personnelData['personnel_id'], 0, 6);
                  $p_record_id = "PR-" . $short_hash . "-001";

                  $p_recordData['file_no'] = "JPA(T)" . $_POST['file_no'];

                  if (!empty($_POST['grade_desc'])) {
                      // Combine values with space between
                      $desc = implode(' ', $_POST['grade_desc']);
                  } else {
                      $desc = ''; // Or set default if nothing is checked
                  }

                  $p_recordData['p_record_id']   = $p_record_id;
                  $p_recordData['grade_desc']    = $desc;
                  $p_recordData['department_id'] = $_POST['department_id'];
                  $p_recordData['penempatan']    = $_POST['penempatan'];
                  $p_recordData['grade_id']      = $_POST['grade_id'];

					        $personnel->insert($personnelData);

                  $p_record = new Personnelrecord();

                  $p_record->insert($p_recordData);

					        $p_row = $personnel->first('mykad', $_POST['mykad']);
                  $pr_row = $p_record->first('personnel_id', $p_row->personnel_id);

					        $transaction            = new Transaction();
					        $data['personnel_id']   = $p_row->personnel_id;
                  $data['p_record_id']    = $pr_row->p_record_id;
					        $data['module_id']      = $module->id;
					        $data['transaction_id'] = "TR" . rand();
					        $data['status']         = 'Belum Sediakan';

					        $transaction->insert($data);

					        $transaction  = $transaction->first('transaction_id', $data['transaction_id']);

					        $id = $transaction->id;

					        $this->redirect('transactions/edit/' . $link . '/' . $id);
			  	 }

			}

		}

    if(isset($_POST['next'])) {

            $active_p_record_id = $findRow->p_record_id;

            $transaction = new Transaction();
            $t_data['personnel_id']   = $_POST['personnel_id'];
            $t_data['p_record_id']    = $active_p_record_id; // Guna ID baru atau ID asal
            $t_data['module_id']      = $module->id;
            $t_data['transaction_id'] = "TR" . rand();
            $t_data['status']         = 'Belum Sediakan';

            $transaction->insert($t_data);

            // Ambil ID auto-increment untuk redirect
            $transaction = $transaction->first('transaction_id', $t_data['transaction_id']);

            $this->redirect('transactions/edit/' . $link . '/' . $transaction->id);
        }

 		$this->view('transaction/personnel', [
 			'module'=>$module,
 			'findRow'=>$findRow,
 			'errors'=>$errors,
 			'grades'=>$grades,
 			'departments'=>$departments,

		]);
 	}

	public function edit($link = null, $id = null, $submodule = null)
	{
    if(!Auth::logged_in())
    {
      $this->redirect('/login');
    }

    $isAdminMode = (isset($_GET['admin']) && $_GET['admin'] == '1' && Auth::is_Admin());

		$module   = new Module();
		$module   = $module->first('link', $link);

    $submodule  = new Submodule();
    $sql = "select * from submodules where module_id = :module_id and is_select > 0";
    $modules['module_id'] = $module->id;
    $submodules = $submodule->describe($sql, $modules);

		$errors  = array();

    $transaction = new Transaction();
    $query = "
              SELECT t.*,
              pr.penempatan, p.name AS personnel_name
              FROM transactions t
              LEFT JOIN personnels p
              ON t.personnel_id = p.personnel_id
              LEFT JOIN personnelrecords pr
              ON t.p_record_id = pr.p_record_id
              WHERE t.id = $id
              ";
    $data = $transaction->query($query);

    $penempatan = $data[0]->penempatan;

    if ($link == "pertukaran") {
            if (count($_POST) > 0) {
                if (empty($_POST['submodule'])) {
                    $errors[] = "Pilih Pertukaran";
                }

                if ($_POST['submodule'] == "Pertukaran Masuk") {
                    $transaction = new Transaction();

                    $input['submodule'] = $_POST['submodule'];
                    $input['col_1']     = $_POST['tarikh_sandangan_selesai'];
                    $input['col_2']     = $_POST['tarikh_surat_sap'];
                    $input['col_3']     = $_POST['tarikh_terima_sap'];
                    $input['col_4']     = $_POST['tarikh_kuatkuasa_sap'];
                    $input['col_5']     = $_POST['tarikh_terima_lpc'];
                    $input['col_6']     = $_POST['tarikh_memo'];
                    $input['col_7']     = $_POST['tarikh_terima_memo'];
                    $input['tarikh_terima_fail']     = $_POST['tarikh_terima_fail'];

                    if ($penempatan == "Hakiki") {
                        $array = array($input['col_1'], $input['col_3'], $input['col_5'], $input['col_7'], $input['tarikh_terima_fail']);
                    } else {
                        $array = array($input['col_1'], $input['col_3'], $input['col_5'], $input['tarikh_terima_fail']);
                    }

                    if (in_array("", $array) || in_array("0000-00-00", $array)) {
                        $input['tarikh_dokumen_lengkap'] = "0000-00-00";
                    } else {
                        $input['tarikh_dokumen_lengkap'] = max($array);
                    }

                    $transaction->update($id, $input);
                }

                if ($_POST['submodule'] == "Pertukaran Keluar") {
                    $transaction = new Transaction();

                    $input['submodule'] = $_POST['submodule'];
                    $input['col_2']     = $_POST['tarikh_surat_sap'];
                    $input['col_3']     = $_POST['tarikh_terima_sap'];
                    $input['col_4']     = $_POST['tarikh_kuatkuasa_sap'];
                    $input['col_5']     = $_POST['tarikh_surat_kelulusan_penangguhan'];
                    $input['col_6']     = $_POST['tarikh_terima_surat_kelulusan_penangguhan'];
                    $input['tarikh_terima_fail'] = $_POST['tarikh_terima_fail'];
                    $input['col_9']     = $_POST['option'];

                    $array = array($input['col_3'], $input['col_6'], $input['tarikh_terima_fail']);

                    if (in_array("0000-00-00", $array)) {
                        $input['tarikh_dokumen_lengkap'] = "0000-00-00";
                    } else {
                        $input['tarikh_dokumen_lengkap'] = max($array);
                    }

                    $transaction->update($id, $input);
                }

                if ($_POST['submodule'] == "Pertukaran Dalaman") {
                    $transaction = new Transaction();

                    $input['submodule'] = $_POST['submodule'];
                    $input['col_2']     = $_POST['tarikh_surat_sap'];
                    $input['col_3']     = $_POST['tarikh_terima_sap'];
                    $input['col_4']     = $_POST['tarikh_kuatkuasa_sap'];
                    $input['tarikh_terima_fail'] = $_POST['tarikh_terima_fail'];

                    $array = array($input['col_3'], $input['tarikh_terima_fail']);

                    if (in_array("", $array) || in_array("0000-00-00", $array)) {
                        $input['tarikh_dokumen_lengkap'] = "0000-00-00";
                    } else {
                        $input['tarikh_dokumen_lengkap'] = max($array);
                    }

                    $transaction->update($id, $input);
                }

                // Semak jika wujud rekod KEW. 8 dan kemaskini kpi_2 & kpi_3 dalam jadual transactions
                $transaction_id = $data[0]->transaction_id;

                $file = new File();
                $prevFileData = $file->query(
                    "select * from files where transaction_id = :transaction_id order by tarikh_disediakan asc limit 1",
                    ['transaction_id' => $transaction_id]
                );
                $prevFileData = isset($prevFileData[0]) ? $prevFileData[0] : [];

                if (isset($prevFileData) && $prevFileData && isset($input['tarikh_dokumen_lengkap']) && $input['tarikh_dokumen_lengkap'] != "0000-00-00") {
                    $tarikh_dokumen_lengkap = $input['tarikh_dokumen_lengkap'];
                    $tarikh_disediakan      = $prevFileData->tarikh_disediakan;

                    $holiday  = new Holiday();
                    $holidays = $holiday->findAll();

                    $dates = [];
                    if ($holidays) {
                        foreach ($holidays as $holiday) {
                            $dates[] = $holiday->date;
                        }
                    }

                    // 1. Kira KPI 2 (tarikh_dokumen_lengkap -> tarikh_disediakan)
                    $start = new DateTime($tarikh_dokumen_lengkap);
                    $end   = new DateTime($tarikh_disediakan);
                    $end->modify('+1 day');

                    $interval = $end->diff($start);
                    $days     = $interval->days;
                    $period   = new DatePeriod($start, new DateInterval('P1D'), $end);

                    foreach ($period as $dt) {
                        $curr = $dt->format('D');
                        if ($curr == 'Sat' || $curr == 'Sun') {
                            $days--;
                        } elseif (in_array($dt->format('Y-m-d'), $dates)) {
                            $days--;
                        }
                    }

                    $to_add['kpi_2'] = $days;

                    // 2. Kira KPI 3 jika tarikh_disahkan sudah wujud (tarikh_dokumen_lengkap -> tarikh_disahkan)
                    if (!empty($prevFileData->tarikh_disahkan) && $prevFileData->tarikh_disahkan != "0000-00-00") {
                        $start3 = new DateTime($tarikh_dokumen_lengkap);
                        $end3   = new DateTime($prevFileData->tarikh_disahkan);
                        $end3->modify('+1 day');

                        $interval3 = $end3->diff($start3);
                        $days3     = $interval3->days;
                        $period3   = new DatePeriod($start3, new DateInterval('P1D'), $end3);

                        foreach ($period3 as $dt) {
                            $curr = $dt->format('D');
                            if ($curr == 'Sat' || $curr == 'Sun') {
                                $days3--;
                            } elseif (in_array($dt->format('Y-m-d'), $dates)) {
                                $days3--;
                            }
                        }

                        $to_add['kpi_3'] = $days3;
                    }

                    $transaction->update($id, $to_add);
                }

                // Muat semula data terkini untuk paparan
                $data = $transaction->query($query);
            }
    }

    if ($link == "prestasi") {
            if (count($_POST) > 0) {
                $transaction = new Transaction();

                // 1. Dapatkan tarikh asas mengikut submodule
                if ($_POST['submodule'] == "Pemangkuan") {
                    $tarikh_asas = $_POST['col_5'] ?? '';
                } else {
                    $tarikh_terima_surat = $_POST['col_2'] ?? '';
                    $tarikh_asas = $tarikh_terima_surat;
                }

                $tarikh_terima_fail = $_POST['tarikh_terima_fail'] ?? '';

                // 2. Pastikan kedua-dua tarikh wujud DAN bukan tarikh sifar (0000-00-00)
                $is_asas_valid = !empty($tarikh_asas) && $tarikh_asas !== '0000-00-00' && $tarikh_asas !== '00/00/0000';
                $is_fail_valid = !empty($tarikh_terima_fail) && $tarikh_terima_fail !== '0000-00-00' && $tarikh_terima_fail !== '00/00/0000';

                if ($is_asas_valid && $is_fail_valid) {
                    $ts_asas = strtotime(str_replace('/', '-', $tarikh_asas));
                    $ts_fail = strtotime(str_replace('/', '-', $tarikh_terima_fail));

                    $_POST['tarikh_dokumen_lengkap'] = ($ts_fail > $ts_asas) ? $tarikh_terima_fail : $tarikh_asas;
                } else {
                    // Jika salah satu kosong atau 0000-00-00, set kepada 0000-00-00
                    $_POST['tarikh_dokumen_lengkap'] = '0000-00-00';
                }

                // Semak jika wujud rekod KEW. 8 yang telah disahkan dan kira semula kpi_3 (kecuali PGT yang bergantung pada tarikh_disediakan)
                if ($isAdminMode && $_POST['submodule'] != "PGT" && !empty($_POST['tarikh_dokumen_lengkap']) && $_POST['tarikh_dokumen_lengkap'] != "0000-00-00") {
                    $transaction_id = $data[0]->transaction_id;

                    $file = new File();
                    $prevFileData = $file->query(
                        "select * from files where transaction_id = :transaction_id order by tarikh_disediakan asc limit 1",
                        ['transaction_id' => $transaction_id]
                    );
                    $prevFileData = isset($prevFileData[0]) ? $prevFileData[0] : [];

                    if (!empty($prevFileData) && !empty($prevFileData->tarikh_disahkan) && $prevFileData->tarikh_disahkan != "0000-00-00") {
                        $start = new DateTime($_POST['tarikh_dokumen_lengkap']);
                        $end   = new DateTime($prevFileData->tarikh_disahkan);
                        $end->modify('+1 day');

                        $interval = $end->diff($start);
                        $days     = $interval->days;
                        $period   = new DatePeriod($start, new DateInterval('P1D'), $end);
                        $holiday  = new Holiday();
                        $holidays = $holiday->findAll();

                        $dates = [];
                        if ($holidays) {
                            foreach ($holidays as $h) {
                                $dates[] = $h->date;
                            }
                        }

                        foreach ($period as $dt) {
                            $curr = $dt->format('D');
                            if ($curr == 'Sat' || $curr == 'Sun') {
                                $days--;
                            } elseif (in_array($dt->format('Y-m-d'), $dates)) {
                                $days--;
                            }
                        }

                        $_POST['kpi_3'] = $days;
                    }
                }

                $transaction->update($id, $_POST);

                // Muat semula data terkini untuk paparan
                $data = $transaction->query($query);
            }
    }

    if($link == "cuti")
		{
			if(count($_POST) > 0)
 			{
 				$transaction = new Transaction();

				if ($_POST['submodule'] == "others")
				{
			  		$submodule = $_POST['others'];

			  		$_POST['submodule'] = $submodule;
				} else
				{
						$_POST['submodule'] = $_POST['submodule'];
				}


        $tarikh_kelulusan_dokumen   = $_POST['col_2'];
        $tarikh_SPECK               = $_POST['col_3'];

        $tarikh_terima_dokumen      = $_POST['col_1'] ?? '';
        $tarikh_terima_fail         = $_POST['tarikh_terima_fail'] ?? '';

        $is_dokumen_valid = !empty($tarikh_terima_dokumen) && $tarikh_terima_dokumen !== '0000-00-00' && $tarikh_terima_dokumen !== '00/00/0000';
        $is_fail_valid    = !empty($tarikh_terima_fail) && $tarikh_terima_fail !== '0000-00-00' && $tarikh_terima_fail !== '00/00/0000';

        if ($is_dokumen_valid && $is_fail_valid) {
            $ts_dokumen = strtotime(str_replace('/', '-', $tarikh_terima_dokumen));
            $ts_fail    = strtotime(str_replace('/', '-', $tarikh_terima_fail));

            $_POST['tarikh_dokumen_lengkap'] = ($ts_fail > $ts_dokumen) ? $tarikh_terima_fail : $tarikh_terima_dokumen;
        } else {
            $_POST['tarikh_dokumen_lengkap'] = '0000-00-00';
        }

        if(!empty($_POST['col_1']) && !empty($_POST['col_3']))
 				{
 					$start = new DateTime($_POST['col_1']);
 					$end   = new DateTime($_POST['col_3']);
 					$end->modify('+1 day');

		   		$interval = $end->diff($start);
      		$days     = $interval->days;
      		$period   = new DatePeriod($start, new DateInterval('P1D'), $end);
      		$holiday  = new Holiday();
      		$holidays     = $holiday->findAll();

      				foreach($holidays as $value)
      				{
      					$dates[] = $value->date;
      				}

      				foreach($period as $dt)
      				{
            			$curr = $dt->format('D');

            			// substract if Saturday or Sunday
            			if ($curr == 'Sat' || $curr == 'Sun') {
               				$days--;
            			}

            			// (optional) for the updated holiday
            			elseif (in_array($dt->format('Y-m-d'), $dates)) {
               				$days--;
            			}
         			}

         			$_POST['kpi_2'] = $days;

 				}

        if (
            !empty($_POST['col_1']) && $_POST['col_1'] !== '0000-00-00' &&
            !empty($_POST['col_2']) && $_POST['col_2'] !== '0000-00-00'
        ) {
            $start = new DateTime($_POST['col_1']);
            $end   = new DateTime($_POST['col_2']);

            // Jika tarikh last (col_2) backdated (lebih awal daripada col_1), tukar kedudukan supaya DatePeriod boleh mengira hari bekerja
            if ($start > $end) {
                $temp  = $start;
                $start = $end;
                $end   = $temp;
            }

            $end->modify('+1 day');

            $interval = $end->diff($start);
            $days     = $interval->days;
            $period   = new DatePeriod($start, new DateInterval('P1D'), $end);
            $holiday  = new Holiday();
            $holidays = $holiday->findAll();

            $dates = [];
            if (!empty($holidays)) {
                foreach ($holidays as $value) {
                    $dates[] = $value->date;
                }
            }

            foreach ($period as $dt) {
                $curr = $dt->format('D');

                // Tolak Sabtu dan Ahad
                if ($curr == 'Sat' || $curr == 'Sun') {
                    $days--;
                }
                // Tolak cuti umum
                elseif (in_array($dt->format('Y-m-d'), $dates)) {
                    $days--;
                }
            }

            $_POST['kpi_1'] = $days;
        }

 				$transaction->update($id, $_POST);
 			}

		}

    if ($link == "elaun_kemudahan_lain") {
            if (count($_POST) > 0) {
                $transaction = new Transaction();

                $tarikh_terima_surat = $_POST['col_1'] ?? '';
                $tarikh_terima_fail  = $_POST['tarikh_terima_fail'] ?? '';

                $is_surat_valid = !empty($tarikh_terima_surat) && $tarikh_terima_surat !== '0000-00-00' && $tarikh_terima_surat !== '00/00/0000';
                $is_fail_valid  = !empty($tarikh_terima_fail) && $tarikh_terima_fail !== '0000-00-00' && $tarikh_terima_fail !== '00/00/0000';

                if ($is_surat_valid && $is_fail_valid) {
                    $ts_surat = strtotime(str_replace('/', '-', $tarikh_terima_surat));
                    $ts_fail  = strtotime(str_replace('/', '-', $tarikh_terima_fail));

                    $_POST['tarikh_dokumen_lengkap'] = ($ts_fail > $ts_surat) ? $tarikh_terima_fail : $tarikh_terima_surat;
                } else {
                    $_POST['tarikh_dokumen_lengkap'] = '0000-00-00';
                }

                $holiday  = new Holiday();
                $holidays = $holiday->findAll();

                $dates = [];
                if ($holidays) {
                    foreach ($holidays as $value) {
                        $dates[] = $value->date;
                    }
                }

                // 1. Kira semula KPI 1 (col_1 -> col_2)
                if (!empty($_POST['col_2']) && !empty($_POST['col_1'])) {
                    $start = new DateTime($_POST['col_1']);
                    $end   = new DateTime($_POST['col_2']);
                    $end->modify('+1 day');

                    $interval = $end->diff($start);
                    $days     = $interval->days;
                    $period   = new DatePeriod($start, new DateInterval('P1D'), $end);

                    foreach ($period as $dt) {
                        $curr = $dt->format('D');
                        if ($curr == 'Sat' || $curr == 'Sun') {
                            $days--;
                        } elseif (in_array($dt->format('Y-m-d'), $dates)) {
                            $days--;
                        }
                    }

                    $_POST['kpi_1'] = $days;
                }

                // 2. Semak jika wujud rekod KEW. 8 dan kemaskini KPI 2 & KPI 3
                $transaction_id = $data[0]->transaction_id;

                $file = new File();
                $prevFileData = $file->query(
                    "select * from files where transaction_id = :transaction_id order by tarikh_disediakan asc limit 1",
                    ['transaction_id' => $transaction_id]
                );
                $prevFileData = isset($prevFileData[0]) ? $prevFileData[0] : [];

                if (isset($prevFileData) && $prevFileData) {
                    $tarikh_dokumen_lengkap = $_POST['tarikh_dokumen_lengkap'];
                    $tarikh_disediakan      = $prevFileData->tarikh_disediakan;

                    // Kira semula KPI 2 (tarikh_dokumen_lengkap -> tarikh_disediakan)
                    if (!empty($tarikh_dokumen_lengkap) && $tarikh_dokumen_lengkap != "0000-00-00" && !empty($tarikh_disediakan) && $tarikh_disediakan != "0000-00-00") {
                        $start2 = new DateTime($tarikh_dokumen_lengkap);
                        $end2   = new DateTime($tarikh_disediakan);
                        $end2->modify('+1 day');

                        $interval2 = $end2->diff($start2);
                        $days2     = $interval2->days;
                        $period2   = new DatePeriod($start2, new DateInterval('P1D'), $end2);

                        foreach ($period2 as $dt) {
                            $curr = $dt->format('D');
                            if ($curr == 'Sat' || $curr == 'Sun') {
                                $days2--;
                            } elseif (in_array($dt->format('Y-m-d'), $dates)) {
                                $days2--;
                            }
                        }

                        $_POST['kpi_2'] = $days2;
                    }

                    // Kira semula KPI 3 jika tarikh_disahkan sudah wujud
                    if (!empty($prevFileData->tarikh_disahkan) && $prevFileData->tarikh_disahkan != "0000-00-00") {
                        $tarikh_kelulusan_cuti = $_POST['col_2'];
                        $currentSubmodule      = isset($_POST['submodule']) ? $_POST['submodule'] : $data[0]->submodule;

                        if ($currentSubmodule === "Cuti Belajar") {
                            $startDate3 = $tarikh_dokumen_lengkap;
                        } else {
                            $startDate3 = $tarikh_kelulusan_cuti;
                        }

                        if (!empty($startDate3) && $startDate3 != "0000-00-00") {
                            $start3 = new DateTime($startDate3);
                            $end3   = new DateTime($prevFileData->tarikh_disahkan);
                            $end3->modify('+1 day');

                            $interval3 = $end3->diff($start3);
                            $days3     = $interval3->days;
                            $period3   = new DatePeriod($start3, new DateInterval('P1D'), $end3);

                            foreach ($period3 as $dt) {
                                $curr = $dt->format('D');
                                if ($curr == 'Sat' || $curr == 'Sun') {
                                    $days3--;
                                } elseif (in_array($dt->format('Y-m-d'), $dates)) {
                                    $days3--;
                                }
                            }

                            $_POST['kpi_3'] = $days3;
                        }
                    }
                }

                $transaction->update($id, $_POST);

                // Muat semula data terkini untuk paparan
                $data = $transaction->query($query);
            }
    }

		if($link == "tatatertib")
		{
			if(count($_POST) > 0)
 			{
 			  $input['submodule'] = $_POST['submodule'];
 			  $input['col_1'] = $_POST['col_1'];
 			  $input['col_3'] = $_POST['col_3'];

        $input['col_2']              = $_POST['col_2'] ?? '';
        $input['tarikh_terima_fail'] = $_POST['tarikh_terima_fail'] ?? '';

        $is_col2_valid = !empty($input['col_2']) && $input['col_2'] !== '0000-00-00' && $input['col_2'] !== '00/00/0000';
        $is_fail_valid = !empty($input['tarikh_terima_fail']) && $input['tarikh_terima_fail'] !== '0000-00-00' && $input['tarikh_terima_fail'] !== '00/00/0000';

        if ($is_col2_valid && $is_fail_valid) {
            $ts_col2 = strtotime(str_replace('/', '-', $input['col_2']));
            $ts_fail = strtotime(str_replace('/', '-', $input['tarikh_terima_fail']));

            $input['tarikh_dokumen_lengkap'] = ($ts_fail > $ts_col2) ? $input['tarikh_terima_fail'] : $input['col_2'];
        } else {
            $input['tarikh_dokumen_lengkap'] = '0000-00-00';
        }

 			  $transaction->update($id, $input);

 			}
		}

		if($link == "penamatan_perkhidmatan")
		{
      if(count($_POST) > 0)
      {
          $input['submodule']              = $_POST['submodule'] ?? '';
          $input['col_1']                  = $_POST['col_1'] ?? '';
          $input['col_3']                  = $_POST['col_3'] ?? '';
          $input['tarikh_terima_fail']     = $_POST['tarikh_terima_fail'] ?? '';
          $input['tarikh_dokumen_lengkap'] = $_POST['tarikh_dokumen_lengkap'] ?? ''; //tarikh dokumen diterima

          // Only include col_2 if the field was enabled and submitted
          if(isset($_POST['col_2']))
          {
              $input['col_2'] = $_POST['col_2'];
          }

          if(!empty($input['tarikh_dokumen_lengkap']) && !empty($input['col_2']))
          {
              $start = new DateTime($input['tarikh_dokumen_lengkap']);
              $end   = new DateTime($input['col_2']); //KWAP
              $end->modify('+1 day');

              $interval = $end->diff($start);
              $days     = $interval->days;
              $period   = new DatePeriod($start, new DateInterval('P1D'), $end);
              $holiday  = new Holiday();
              $holidays = $holiday->findAll();
              $dates    = [];

              foreach($holidays as $value)
              {
                  $dates[] = $value->date;
              }

              foreach($period as $dt)
              {
                  $curr = $dt->format('D');

                  // substract if Saturday or Sunday
                  if ($curr == 'Sat' || $curr == 'Sun') {
                      $days--;
                  }
                  // (optional) for the updated holiday
                  elseif (in_array($dt->format('Y-m-d'), $dates)) {
                      $days--;
                  }
              }

              $input['kpi_1'] = $days;
          }

          // Calculate kpi_2: col_2 (tarikh surat ke kwap) to col_1 (tarikh persaraan)
          if(!empty($input['col_2']) && !empty($input['col_1']))
          {
              $start_kpi2 = new DateTime($input['col_2']); // tarikh surat ke kwap
              $end_kpi2   = new DateTime($input['col_1']); // tarikh persaraan

              $interval_kpi2 = $start_kpi2->diff($end_kpi2);
              $input['kpi_2'] = (int) $interval_kpi2->format('%r%a');
          }

          $transaction->update($id, $input);
      }

		}

    if($link == "pelantikan")
    {
        if(count($_POST) > 0)
        {
            if($_POST['submodule'] == "Pelantikan")
            {
                $tarikh_sandangan_selesai      = $_POST['col_7'];
                $tarikh_terima_memo            = $_POST['col_5'];
                $tarikh_terima_surat_kelulusan = $_POST['col_2'];
                $tarikh_terima_fail            = $_POST['tarikh_terima_fail'];

                $array = array($tarikh_sandangan_selesai, $tarikh_terima_memo, $tarikh_terima_surat_kelulusan, $tarikh_terima_fail);

                if (in_array("", $array)) {
                    $_POST['tarikh_dokumen_lengkap'] = "0000-00-00";
                } else {
                    $_POST['tarikh_dokumen_lengkap'] = max($array);
                }

            } else {

                $array = array($_POST['col_2'], $_POST['tarikh_terima_fail']);

                if (in_array("", $array)) {
                    $_POST['tarikh_dokumen_lengkap'] = "0000-00-00";
                } else {
                    $_POST['tarikh_dokumen_lengkap'] = max($array);
                }
            }

            $transaction->update($id, $_POST);
        }
    }

		if($link == "urusan_urusan_lain")
		{
			if(count($_POST) > 0)
 			{
 		   		$_POST['tarikh_dokumen_lengkap'] = $_POST['col_2'];
 		    	$transaction->update($id, $_POST);

          if(!empty($_POST['col_2']) && !empty($_POST['col_4']))
          {
             //condition set as jika tiada kew8 if 1, ada if 2, tiada

              $start = new DateTime($_POST['col_2']);
              $end   = new DateTime($_POST['col_4']);
              $end->modify('+1 day');

              $interval = $end->diff($start);
              $days     = $interval->days;
              $period   = new DatePeriod($start, new DateInterval('P1D'), $end);
              $holiday  = new Holiday();
              $holidays     = $holiday->findAll();

                foreach($holidays as $value)
                {
                  $dates[] = $value->date;
                }

                foreach($period as $dt)
                {
                    $curr = $dt->format('D');

                    // substract if Saturday or Sunday
                    if ($curr == 'Sat' || $curr == 'Sun') {
                          $days--;
                    }

                    // (optional) for the updated holiday
                    elseif (in_array($dt->format('Y-m-d'), $dates)) {
                          $days--;
                    }
                  }

                  $_POST['kpi_1'] = $days;

             }

             if($_POST['col_9'] > 1)
             {
               $_POST['status'] = "Selesai";
             }
             $transaction->update($id, $_POST);
 			     }
		    }

		$this->view('transaction/'. $link .'/edit', [
			'row'=>$data[0],
			'module'=>$module,
			'submodules'=>$submodules,
			'errors'=>$errors
		]);
	}

  public function delete($id = null, $link = null)
  {
    if(!Auth::logged_in())
    {
      $this->redirect('/login');
    }

    $transaction = new Transaction();
    $row = $transaction->first('id', $id);

    $transaction_id = $row->transaction_id;

		if(count($_POST) > 0)
 		{
 			 $transaction->delete($id);

       $file = new File();
       $file = $file->query("delete from files where transaction_id = :transaction_id",['transaction_id' =>$transaction_id]);

       $mail  = new Mail();
       $mail = $mail->query("delete from mails where transaction_id = :transaction_id",['transaction_id' =>$transaction_id]);

       $this->redirect('transactions/' . $link);

 		}

		$this->view('transaction/delete', [
			'row'=>$row,
			'link'=>$link
		]);
  }

  public function record($id = null)
  {
      $transaction = new Transaction();
      $query = "SELECT t.*, m.link AS link FROM transactions t
                LEFT JOIN modules m ON t.module_id = m.id
                WHERE t.id = :id";
      $result = $transaction->query($query, ['id' => $id]);

      if (!$result) return;

      $row = $result[0];
      $link = $row->link;

      // Fetch related file data for KPI calculation
      $file = new File();
      $currFileData = $file->query("SELECT * FROM files WHERE transaction_id = :t_id ORDER BY tarikh_disediakan DESC LIMIT 1",
                                  ['t_id' => $row->transaction_id]);
      $currFileData = isset($currFileData[0]) ? $currFileData[0] : null;

      $tarikh_kembali_fail = null;
      if ($currFileData) {
          if ($currFileData->kategori === "Tindakan Sektor W") {
              $tarikh_kembali_fail = ($currFileData->tarikh_kembali_fail !== "0000-00-00") ? $currFileData->tarikh_kembali_fail : null;
          } else {
              $tarikh_kembali_fail = $currFileData->tarikh_disahkan;
          }
      }

      if ($_SERVER['REQUEST_METHOD'] === 'POST') {
          // Capture new values from form
          $t_bpk   = !empty($_POST['tarikh_bpk']) ? $_POST['tarikh_bpk'] : "0000-00-00";
          $t_hrmis = !empty($_POST['tarikh_hrmis']) ? $_POST['tarikh_hrmis'] : "0000-00-00";
          $h_baru  = isset($_POST['hrmis']) ? 1 : 0;

          // Force HRMIS date to empty if "Tidak Berkaitan" is ticked
          if ($h_baru == 1) {
              $t_hrmis = "0000-00-00";
          }

          $res = $this->to_record($id, $tarikh_kembali_fail, $t_bpk, $t_hrmis, $h_baru);

          if (!$res['status']) {
              $_SESSION['error_msg'] = $res['message'];
          } else {
              $_SESSION['success_msg'] = $res['message'];
          }

          header("Location:" . ROOT . "/transactions/display/{$id}/{$link}");
          exit;
      }
    }
}
