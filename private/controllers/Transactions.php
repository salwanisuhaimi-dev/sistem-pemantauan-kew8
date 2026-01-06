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

  public function to_record($id, $tarikh_selesai_proses, $tarikh_bpk, $tarikh_hrmis, $hrmis)
  {
     echo $id;
     echo $tarikh_selesai_proses;
     echo $tarikh_bpk;
     echo $tarikh_hrmis;
     echo $hrmis;

      $transaction = new Transaction();

      $start = new DateTime($tarikh_selesai_proses);

      if($hrmis > 0)
      {
         $end = new DateTime($tarikh_bpk);
         $end->modify('+1 day');

         $interval = $end->diff($start);
         $days     = $interval->days;
         $period   = new DatePeriod($start, new DateInterval('P1D'), $end);
         $holiday  = new Holiday();
         $holidays = $holiday->findAll();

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

         $_POST['tarikh_bpk'] = $tarikh_bpk;
         $_POST['hrmis']      = $hrmis;
         $_POST['kpi_4']      = $days;
         $_POST['status']     = "Selesai";
      }

      else
      {
         if($tarikh_bpk !== "0000-00-00" && $tarikh_hrmis !== "0000-00-00")
         {
            $array = array($tarikh_bpk, $tarikh_hrmis);
            $date  = max($array);
            $end   = new DateTime($date);

            $end->modify('+1 day');

            $interval = $end->diff($start);
            $days     = $interval->days;
            $period   = new DatePeriod($start, new DateInterval('P1D'), $end);
            $holiday  = new Holiday();
            $holidays = $holiday->findAll();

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

            $_POST['kpi_4'] = $days;
            $_POST['status'] = "Selesai";
         }
      }

      $transaction->update($id, $_POST);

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
                    p.file_no as file_no, p.name as name, p.mykad as mykad,
                    m.link,
                    u.name as pic_sektor_w_name
                 FROM transactions t
                 LEFT JOIN personnels p
                 ON p.personnel_id = t.personnel_id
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

        $condition = "
                      AND YEAR(datetime) = $year
                     ";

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
                        p.file_no as file_no, p.name as name, p.mykad as mykad,
                        m.link
                     FROM transactions t
                     LEFT JOIN personnels p
                     ON t.personnel_id = p.personnel_id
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

      if(!Auth::logged_in())
      {
          $this->redirect('/login');
      }

		  if(Auth::sector_w())
		  {
			     $this->redirect('login');
		  }

      if(!Auth::logged_in())
		  {
			    $this->redirect('login');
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
          // No penempatan provided in URL
          $penempatanFilter = "";
          $pQuery = "";
          $pCountFilter = "";
      } else {
          // Penempatan provided, so filter by it
          $penempatanFilter = "
                                AND p.penempatan = '$penempatan'";

          $pCountFilter     = "
                                AND personnels.penempatan = '$penempatan'";

          $pQuery           = "
                                LEFT JOIN personnels ON transactions.personnel_id = personnels.personnel_id";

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

      $query   = "
                 SELECT
                    t.datetime, p.file_no, p.name as p_name, t.submodule, t.kpi_1, t.kpi_2, t.kpi_3, t.kpi_4, t.transaction_id,
                    t.id as t_id,
                    m.link, m.name as m_name, m.id as m_id
                 FROM transactions t
                 LEFT JOIN personnels p
                 ON t.personnel_id = p.personnel_id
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

      function getKpiResult($transaction, $pQuery, $transactionIDs, $dateFilter, $pCountFilter, $kpiField, $limit)
      {
          $queryA = "
                      SELECT COUNT(*) AS count
                      FROM transactions $pQuery
                      WHERE transaction_id IN ($transactionIDs)
                      AND $kpiField <= $limit AND $kpiField > 0
                      $dateFilter $pCountFilter";

          $queryB = "
                      SELECT COUNT(*) AS count
                      FROM transactions $pQuery
                      WHERE transaction_id IN ($transactionIDs)
                      AND $kpiField NOT IN ('0')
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

          case "3":
          $kpi_3 = "Tarikh Kelulusan ke Tarikh Sah Kew.8 (7 Hari)";
          break;

          case "4":   // CUTI
          $result2 = getKpiResult($transaction, $pQuery, $transactionIDs, $dateFilter, $pCountFilter, "kpi_2", 14);
          $result2a = $result2['a'];
          $result2b = $result2['b'];
          $kpi_2 = "Tarikh Terima Dokumen ke Tarikh Kemuka SPECK (14 Hari)";
          $kpi_3 = "Tarikh Kelulusan ke Tarikh Sah Kew.8 (7 Hari)";
          break;

          case "6":   // PENAMATAN PERKHIDMATAN
          $kpi_1_count = 30;
          $kpi_1 = "Tarikh Dokumen Lengkap ke KWAP (30 Hari)";
          $kpi_2 = "";
          $result2a = $result2b = [];
          $kpi_3 = "Tarikh Kelulusan Persaraan / Tarikh KWAP ke Tarikh Sah Kew.8 (7 Hari)";
          break;

          case "8":
          $kpi_3 = "Tarikh Dokumen Lengkap ke Tarikh Sah Kew.8 (7 Hari)";
          break;

          default:
          $kpi_3 = "Tarikh Dokumen Lengkap ke Tarikh Sah Kew.8 (7 Hari)";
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

    $count = [
        'result1a' => $result1a,
        'result1b' => $result1b,
        'result2a' => $result2a,
        'result2b' => $result2b,
        'result3a' => $result3a,
        'result3b' => $result3b,
        'result4a' => $result4a,
        'result4b' => $result4b
    ];

    $item = [
        'kpi_1' => $kpi_1,
        'kpi_1_count' => $kpi_1_count,
        'kpi_2' => $kpi_2,
        'kpi_3' => $kpi_3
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

		$module   = new Module();
		$module   = $module->first('link', $link);

		$transaction  = new Transaction();

    $query = "
             SELECT
                t.*,
                p.id AS p_id,
                p.name AS personnel_name,
                p.file_no AS file_no,
                p.mykad AS mykad,
                p.penempatan,
                p.grade_desc AS grade_desc,
                g.name AS grade_name,
                d.name AS department_name
            FROM transactions t
            LEFT JOIN personnels p ON p.personnel_id = t.personnel_id
            LEFT JOIN grades g ON g.id = p.grade_id
            LEFT JOIN departments d ON d.id = p.department_id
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

    if(isset($_GET['find'])) {

			$find  = '%' . $_GET['find'] . '%';
			$query = "select * from personnels where mykad like :find";
			$arr['find'] = $find;

			$data = $personnel->query($query,$arr);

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
				 	        $_POST['file_no'] = "JPA(T)" . $_POST['file_no'];

                  if (!empty($_POST['grade_desc'])) {
                      // Combine values with space between
                      $desc = implode(' ', $_POST['grade_desc']);
                  } else {
                      $desc = ''; // Or set default if nothing is checked
                  }

                  $_POST['grade_desc'] = $desc;

					        $personnel->insert($_POST);

					        $row = $personnel->first('mykad', $_POST['mykad']);

					        $transaction            = new Transaction();
					        $data['personnel_id']   = $row->personnel_id;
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

			$transaction            = new Transaction();
			$data['personnel_id']   = $_POST['personnel_id'];
			$data['module_id']      = $module->id;
			$data['transaction_id'] = "TR" . rand();
			$data['status']         = 'Belum Sediakan';

			$transaction->insert($data);

			$transaction  = $transaction->first('transaction_id', $data['transaction_id']);

			$id = $transaction->id;

			$this->redirect('transactions/edit/' . $link . '/' . $id);
		}


 		$this->view('transaction/personnel', [
 			'module'=>$module,
 			'rows'=>$data,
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
              p.penempatan, p.name AS personnel_name
              FROM transactions t
              LEFT JOIN personnels p
              ON t.personnel_id = p.personnel_id
              WHERE t.id = $id
              ";
    $data = $transaction->query($query);

    $penempatan = $data[0]->penempatan;

		if($link == "pertukaran")
		{

			if(count($_POST) > 0)
 			{
 				if(empty($_POST['submodule']))
 				{
 					$errors[] = "Pilih Pertukaran";
 				}

 				if($_POST['submodule'] == "Pertukaran Masuk")
				{
 			  		$transaction = new Transaction();

			  		$input['submodule'] = $_POST['submodule'];
			  		$input['col_1'] 	= $_POST['tarikh_sandangan_selesai'];
			  		$input['col_2'] 	= $_POST['tarikh_surat_sap'];
			  		$input['col_3'] 	= $_POST['tarikh_terima_sap'];
			  		$input['col_4'] 	= $_POST['tarikh_kuatkuasa_sap'];
			  		$input['col_5'] 	= $_POST['tarikh_terima_lpc'];
			  		$input['col_6'] 	= $_POST['tarikh_memo'];
			  		$input['col_7'] 	= $_POST['tarikh_terima_memo'];
			  		$input['col_8'] 	= $_POST['tarikh_terima_fail'];

			  		if($penempatan == "Hakiki")
			  		{
			  			$array = array($input['col_1'], $input['col_3'], $input['col_5'], $input['col_7'], $input['col_8']);
			  		}
			  		else
			  		{
			  			$array = array($input['col_1'], $input['col_3'], $input['col_5'], $input['col_8']);
			  		}


			  		if (in_array("", $array)) {
				 		$input['tarikh_dokumen_lengkap'] = "0000-00-00";
			  		} else {
				 		$input['tarikh_dokumen_lengkap'] = max($array);
			  		}

 			  		$transaction->update($id, $input);

 				}

 				if($_POST['submodule'] == "Pertukaran Keluar")
				{
 			  		$transaction = new Transaction();

			  		$input['submodule'] = $_POST['submodule'];
			  		$input['col_2'] 	  = $_POST['tarikh_surat_sap'];
			  		$input['col_3'] 	  = $_POST['tarikh_terima_sap'];
			  		$input['col_4'] 	  = $_POST['tarikh_kuatkuasa_sap'];
			  		$input['col_5'] 	  = $_POST['tarikh_surat_kelulusan_penangguhan'];
			  		$input['col_6'] 	  = $_POST['tarikh_terima_surat_kelulusan_penangguhan'];
			  		$input['col_9']     = $_POST['option'];


			  		$array = array($input['col_3'], $input['col_6']);

			  		if (in_array("0000-00-00", $array)) {
				 		$input['tarikh_dokumen_lengkap'] = "0000-00-00";
			  		} else {
				 		$input['tarikh_dokumen_lengkap'] = max($array);
			  		}

 			  		$transaction->update($id, $input);

 				}

 				if($_POST['submodule'] == "Pertukaran Dalaman")
				{
 			  		$transaction = new Transaction();

			  		$input['submodule'] = $_POST['submodule'];
			  		$input['col_2'] 	   = $_POST['tarikh_surat_sap'];
			  		$input['col_3'] 	   = $_POST['tarikh_terima_sap'];
			  		$input['col_4'] 	   = $_POST['tarikh_kuatkuasa_sap'];

				 	$input['tarikh_dokumen_lengkap'] = $_POST['tarikh_terima_sap'];

 			  		$transaction->update($id, $input);

 				}
			}
		}

		if($link == "prestasi")
		{
			if(count($_POST) > 0)
 			{
 			    $transaction = new Transaction();

 			     if($_POST['submodule'] == "Pemangkuan")
 			     {
 			  	     $_POST['tarikh_dokumen_lengkap'] = $_POST['col_5'];
 			     } else {
 			  	     $tarikh_terima_surat = $_POST['col_2'];
 			  	     $_POST['tarikh_dokumen_lengkap'] = $tarikh_terima_surat;
 			     }

 			     $transaction->update($id, $_POST);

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


 				$tarikh_terima_dokumen           = $_POST['col_1'];
        $tarikh_kelulusan_dokumen        = $_POST['col_2'];
        $tarikh_SPECK                    = $_POST['col_3'];
 				$_POST['tarikh_dokumen_lengkap'] = $tarikh_terima_dokumen;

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

 				if(!empty($_POST['col_1']) && !empty($_POST['col_2']))
 				{
 					$start = new DateTime($_POST['col_1']);
 					$end   = new DateTime($_POST['col_2']);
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

 				$transaction->update($id, $_POST);
 			}

		}

    if($link == "elaun_kemudahan_lain")
		{
			if(count($_POST) > 0)
 			{
 				$transaction = new Transaction();

 				$tarikh_terima_surat             = $_POST['col_1'];
 				$_POST['tarikh_dokumen_lengkap'] = $tarikh_terima_surat;

 				if(!empty($_POST['col_2']) && !empty($_POST['col_1']))
 				{
 					$start = new DateTime($_POST['col_1']);
 					$end   = new DateTime($_POST['col_2']);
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

 				$transaction->update($id, $_POST);
 			}

		}

		if($link == "tatatertib")
		{
			if(count($_POST) > 0)
 			{
 			  $input['submodule'] = $_POST['submodule'];
 			  $input['col_1'] = $_POST['col_1'];
 			  $input['col_2'] = $_POST['col_2'];
 			  $input['col_3'] = $_POST['col_3'];
 			  $input['tarikh_dokumen_lengkap'] = $_POST['col_2'];

 			  $transaction->update($id, $input);

 			}
		}

		if($link == "penamatan_perkhidmatan")
		{
			if(count($_POST) > 0)
 			{

 			  	$input['submodule'] = $_POST['submodule'];
 			  	$input['col_1']     = $_POST['col_1'];
 			  	$input['col_2']     = $_POST['col_2'];
 			  	$input['col_3']     = $_POST['col_3'];
          $input['tarikh_dokumen_lengkap'] = $_POST['tarikh_dokumen_lengkap'];

          if(!empty($_POST['tarikh_dokumen_lengkap']) && !empty($_POST['col_2']))
          {
              $start = new DateTime($_POST['tarikh_dokumen_lengkap']);
              $end   = new DateTime($_POST['col_2']); //KWAP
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

                 $input['kpi_1'] = $days;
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
 					$tarikh_sandangan_selesai = $_POST['col_7'];
 					$tarikh_terima_memo = $_POST['col_5'];
 					$tarikh_terima_surat_kelulusan = $_POST['col_2'];

 					$array = array($tarikh_sandangan_selesai, $tarikh_terima_memo, $tarikh_terima_surat_kelulusan);

			  		if (in_array("", $array)) {
				 		$_POST['tarikh_dokumen_lengkap'] = "0000-00-00";
			  		} else {
				 		$_POST['tarikh_dokumen_lengkap'] = max($array);
			 		}

 				} else {

 					$_POST['tarikh_dokumen_lengkap'] = $_POST['col_2'];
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
	{   //HRMIS || BPK
		  $transaction = new Transaction();
      $query       = "
                     SELECT
                        t.*,
                        m.link AS link
                    FROM transactions t
                    LEFT JOIN modules m
                    ON t.module_id = m.id
                    WHERE t.id = $id;
                    ";
      $result = $transaction->describe($query);

      $user_id        = $result[0]->user_id;
      $transaction_id = $result[0]->transaction_id;
      $hrmis          = $result[0]->hrmis;
      $tarikh_hrmis   = $result[0]->tarikh_hrmis;
      $tarikh_bpk     = $result[0]->tarikh_bpk;
      $link           = $result[0]->link;

      $file     = new File();
      $currFileData = $file->query("select * from files where transaction_id = :transaction_id order by tarikh_disediakan desc limit 1",['transaction_id'=>$transaction_id]);
      $currFileData = isset($currFileData[0]) ? $currFileData[0] : [];

      $kategori = $currFileData->kategori;

      if($kategori === "Tindakan Sektor W")
      {
          if (isset($currFileData->tarikh_selesai_proses) && $currFileData->tarikh_selesai_proses !== "0000-00-00")
          {
              $tarikh_selesai_proses = $currFileData->tarikh_selesai_proses;
          }
      }
      else {
         $tarikh_selesai_proses = $currFileData->tarikh_disahkan;
      }


      if($_SERVER['REQUEST_METHOD'] === 'POST')
 		  {
          $this->to_record($id, $tarikh_selesai_proses, $tarikh_bpk, $tarikh_hrmis, $hrmis);

          header("Location:" . ROOT . "/transactions/display/{$id}/{$link}");
          exit;
 		  }

	}

}
