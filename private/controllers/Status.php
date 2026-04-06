<?php

/**
 *
 */
class Status extends Controller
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
  		else {
  			$query = "SELECT user_id FROM users WHERE sector_id = :sector_id ";
  			$data  = $user->describe($query,[
  									'sector_id'=>Auth::getSector_id(),
  							]);
  			$userID = array_map(function($value) {
  													return $value->user_id;
  												}, $data);

  					return "'" . implode("','", $userID) . "'";

  		}
    }

    private function getTransactionData($transaction, $userIDs, $limit, $offset, $status, $year)
    {
        $query = "
                  SELECT
                      t.id AS t_id, t.submodule AS submodule, t.datetime AS datetime, t.user_id AS user_id, t.status AS status,
                      t.transaction_id AS transaction_id, t.tarikh_dokumen_lengkap AS tarikh_dokumen_lengkap,
                      t.tarikh_hrmis AS tarikh_hrmis, t.tarikh_bpk AS tarikh_bpk,
                      f.tarikh_kuiri AS tarikh_kuiri,
                      p.name AS name, p.mykad AS mykad,
                      pr.file_no AS file_no,
                      m.link
                  FROM transactions t
                  LEFT JOIN personnels p ON t.personnel_id = p.personnel_id
                  LEFT JOIN personnelrecords pr ON t.p_record_id = pr.p_record_id
                  LEFT JOIN modules m ON t.module_id = m.id
                  LEFT JOIN files f on t.transaction_id = f.transaction_id
                  WHERE t.user_id IN ($userIDs)
                  AND t.status IN ('$status')
                  AND YEAR(datetime) = $year
                  ORDER BY t.id DESC
                  LIMIT $limit OFFSET $offset
        ";

        $count_query = preg_replace('/SELECT\s+(.*?)\s+FROM/si', 'SELECT COUNT(*) as total FROM', $query);
        $count_query = preg_replace('/GROUP BY.+?(ORDER BY|LIMIT|$)/si', '$1', $count_query); // remove GROUP BY if exists
        $count_query = preg_replace('/ORDER BY.+?(LIMIT|$)/si', '$1', $count_query); // remove ORDER BY
        $count_query = preg_replace('/LIMIT\s+\d+(\s+OFFSET\s+\d+)?/i', '', $count_query); // remove LIMIT and OFFSET

        $count_result = $transaction->describe($count_query);
        $total = $count_result[0]->total ?? 0;

        $data  = $transaction->describe($query);
        return [
               'data' => $data,
               'total' => $total
           ];
    }

    private function getTransactionandFileData($transaction, $userIDs, $limit, $offset, $status, $tarikh, $year)
    {
       $query = "
                SELECT
                   t.id AS t_id,
                   t.submodule AS submodule,
                   t.datetime AS datetime,
                   t.user_id AS user_id,
                   t.transaction_id AS transaction_id,
                   t.tarikh_dokumen_lengkap AS tarikh_dokumen_lengkap,
                   t.status AS status,
                   p.name AS name,
                   p.mykad AS mykad,
                   pr.file_no AS file_no,
                   m.link,
                   f.penyemak_id AS penyemak_id, f.tarikh_disemak AS tarikh_disemak,
                   f.tarikh_disediakan AS tarikh_disediakan,
                   f.tarikh_disemak AS tarikh_disemak,
                   f.tarikh_disahkan AS tarikh_disahkan,
                   f.tarikh_hantar_dari_s AS tarikh_hantar_dari_s,
                   f.pengesah_id AS pengesah_id,
                   f.id AS id
                FROM
                    transactions t
                LEFT JOIN
                    personnels p ON t.personnel_id = p.personnel_id
                LEFT JOIN
                    personnelrecords pr ON t.p_record_id = pr.p_record_id
                LEFT JOIN
                    modules m ON t.module_id = m.id
                LEFT JOIN
                    files f ON t.transaction_id = f.transaction_id AND f.$tarikh = '0000-00-00'
                WHERE
                    t.user_id IN ($userIDs)
                    AND t.status IN ('$status')
                    AND f.$tarikh = '0000-00-00'
                    AND YEAR(datetime) = $year
                ORDER BY
                    t.id DESC
                LIMIT $limit OFFSET $offset
               ";

               $count_query = preg_replace('/SELECT\s+(.*?)\s+FROM/si', 'SELECT COUNT(*) as total FROM', $query);
               $count_query = preg_replace('/GROUP BY.+?(ORDER BY|LIMIT|$)/si', '$1', $count_query); // remove GROUP BY if exists
               $count_query = preg_replace('/ORDER BY.+?(LIMIT|$)/si', '$1', $count_query); // remove ORDER BY
               $count_query = preg_replace('/LIMIT\s+\d+(\s+OFFSET\s+\d+)?/i', '', $count_query); // remove LIMIT and OFFSET

               $count_result = $transaction->describe($count_query);
               $total = $count_result[0]->total ?? 0;

               $data  = $transaction->describe($query);
               return [
                      'data' => $data,
                      'total' => $total
                  ];

    }

    private function getFileData($transaction, $limit, $offset, $user, $curr_status, $condition1, $condition2, $condition3, $year)
    {
        $query = "
                  SELECT
                        t.id AS t_id, t.submodule AS submodule, t.datetime AS datetime, t.user_id AS user_id,
                        t.transaction_id AS transaction_id, t.tarikh_dokumen_lengkap AS tarikh_dokumen_lengkap,
                        p.name AS personnel_name, p.mykad AS mykad,
                        pr.file_no AS file_no,
                        m.link,
                        f.tarikh_hantar_dari_s AS tarikh_hantar_dari_s, f.tarikh_terima_kewangan AS tarikh_terima_kewangan,
                        f.tarikh_agihan_fail AS tarikh_agihan_fail,
                        f.tarikh_kuiri AS tarikh_kuiri,
                        f.pic_sektor_w_id AS pic_sektor_w_id,
                        f.id AS id,
                        u.name AS penyedia_name
                  FROM transactions t
                  LEFT JOIN
                      personnels p ON t.personnel_id = p.personnel_id
                  LEFT JOIN
                      modules m ON t.module_id = m.id
                  LEFT JOIN
                      files f ON t.transaction_id = f.transaction_id
                  LEFT JOIN
                      personnelrecords pr ON t.p_record_id = pr.p_record_id
                  $user
                  $curr_status
                  $condition1
                  $condition2
                  $condition3
                  AND f.kategori IN ('Tindakan Sektor W')
                  AND YEAR(datetime) = $year
                  ORDER BY t.id DESC
                  LIMIT $limit OFFSET $offset
                  ";

          $count_query = preg_replace('/SELECT\s+(.*?)\s+FROM/si', 'SELECT COUNT(*) as total FROM', $query);
          $count_query = preg_replace('/GROUP BY.+?(ORDER BY|LIMIT|$)/si', '$1', $count_query); // remove GROUP BY if exists
          $count_query = preg_replace('/ORDER BY.+?(LIMIT|$)/si', '$1', $count_query); // remove ORDER BY
          $count_query = preg_replace('/LIMIT\s+\d+(\s+OFFSET\s+\d+)?/i', '', $count_query); // remove LIMIT and OFFSET

          $count_result = $transaction->describe($count_query);
          $total = $count_result[0]->total ?? 0;

          $data  = $transaction->describe($query);

          return [
              'data' => $data,
              'total' => $total
          ];
    }

    public function stats_trans($id = null)
    {
        if (!Auth::logged_in())
        {
            $this->redirect('/login');
        }

        $year = isset($_GET['year']) ? $_GET['year'] : date("Y");


        $user    = new User();
        $userData = $user->first('id', $id);

        $userID = $userData->user_id;


        $transaction = new Transaction();
        $limit       = 10;
        $pager       = new Pager($limit);
        $offset      = $pager->offset;

        $query = "
                  SELECT
                      t.id AS t_id, t.status, t.submodule AS submodule, t.datetime AS datetime, t.user_id AS user_id,
                      t.transaction_id AS transaction_id, t.tarikh_dokumen_lengkap AS tarikh_dokumen_lengkap,
                      p.name AS name, p.mykad AS mykad, p.file_no AS file_no,
                      m.link
                  FROM transactions t
                  LEFT JOIN personnels p ON t.personnel_id = p.personnel_id
                  LEFT JOIN modules m ON t.module_id = m.id
                  LEFT JOIN files f on t.transaction_id = f.transaction_id
                  WHERE t.user_id = '$userID'
                  AND t.status NOT IN ('Selesai')
                  AND YEAR(t.datetime) = {$year}
                  ORDER BY t.id DESC
                  LIMIT $limit OFFSET $offset
        ";


        $data  = $transaction->describe($query);

        $rows = $data;

        $count_query = preg_replace('/SELECT\s+(.*?)\s+FROM/si', 'SELECT COUNT(*) as total FROM', $query);
        $count_query = preg_replace('/GROUP BY.+?(ORDER BY|LIMIT|$)/si', '$1', $count_query); // remove GROUP BY if exists
        $count_query = preg_replace('/ORDER BY.+?(LIMIT|$)/si', '$1', $count_query); // remove ORDER BY
        $count_query = preg_replace('/LIMIT\s+\d+(\s+OFFSET\s+\d+)?/i', '', $count_query); // remove LIMIT and OFFSET

        $count_result = $transaction->describe($count_query);
        $total = $count_result[0]->total ?? 0;

        $pager->total_rows = $total;

        $this->view('status/stats_trans', [
            'rows'=>$rows,
            'userData'=>$userData,
            'pager'=>$pager
        ]);


    }

    public function display($status)
    {
        if (!Auth::logged_in())
        {
            $this->redirect('/login');
        }

        $year = isset($_GET['year']) ? $_GET['year'] : date("Y");

        $user    = new User();
        $userIDs = $this->getUsersIDs($user);

        $file    = new File();
        $limit   = 10;
        $pager   = new Pager($limit);
        $offset  = $pager->offset;

        if ($status === "selesai")
        {
          $fstatus = "NOT IN ('1')";
          $status = "Selesai";
        }

        if ($status === "selesai_dengan_pindaan")
        {
          $fstatus = "IN ('1')";
          $status = "Selesai Dengan Pindaan";
        }

        $query = "
                  SELECT
                    t.id AS t_id, t.submodule AS submodule, t.status AS t_status, t.datetime AS t_datetime,
                    p.name AS p_name, p.mykad AS p_mykad,
                    pr.file_no AS pr_file_no,
                    m.link, m.name AS m_name
                  FROM files f
                  LEFT JOIN transactions t ON f.transaction_id = t.transaction_id
                  LEFT JOIN personnels p ON t.personnel_id = p.personnel_id
                  LEFT JOIN personnelrecords pr ON t.p_record_id = pr.p_record_id
                  LEFT JOIN modules m ON t.module_id = m.id
                  WHERE t.user_id IN ($userIDs)
                  AND t.status IN ('Selesai')
                  AND f.status $fstatus
                  AND YEAR(datetime) = $year
                  ORDER BY f.id DESC
                  LIMIT $limit OFFSET $offset
                ";

        $count_query = preg_replace('/SELECT\s+(.*?)\s+FROM/si', 'SELECT COUNT(*) as total FROM', $query);
        $count_query = preg_replace('/GROUP BY.+?(ORDER BY|LIMIT|$)/si', '$1', $count_query); // remove GROUP BY if exists
        $count_query = preg_replace('/ORDER BY.+?(LIMIT|$)/si', '$1', $count_query); // remove ORDER BY
        $count_query = preg_replace('/LIMIT\s+\d+(\s+OFFSET\s+\d+)?/i', '', $count_query); // remove LIMIT and OFFSET

        $count_result = $file->describe($count_query);
        $pager->total_rows = $count_result[0]->total ?? 0;

        $data  = $file->describe($query);

        $this->view('status/stats_selesai', [
              'rows'=>$data,
              'status'=>$status,
              'pager'=>$pager,
              'year'=>$year,
        ]);

    }

    public function belum_sediakan()
    {
        if (!Auth::logged_in())
			  {
				  	$this->redirect('/login');
			  }

        $year = isset($_GET['year']) ? $_GET['year'] : date("Y");

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['checkbox']) && !empty($_POST['checkbox'])) {

            // Process selected transactions
            $transaction_ids = $_POST['checkbox'];

            foreach ($transaction_ids as $transaction_id) {
                $file     = new File();
                $prevFileData = $file->query("select * from files where transaction_id = :transaction_id order by tarikh_disediakan asc limit 1",['transaction_id'=>$transaction_id]);
                $prevFileData = isset($prevFileData[0]) ? $prevFileData[0] : [];

                $transaction = new Transaction();
                $transactionData = $transaction->first('transaction_id', $transaction_id);

                $id = $transactionData->id;

                $kew8 = new Kew8();
                $kew8->addKew8($transaction_id, $id, $prevFileData);
            }

            // Step 2: After processing the form, redirect to prevent re-submission on page refresh
            // Redirect to the same page (GET request)
            header("Location: " . $_SERVER['REQUEST_URI']);
            exit(); // Prevent further code execution after redirect
        }

        $user    = new User();
        $userIDs = $this->getUsersIDs($user);

        $transaction = new Transaction();
        $limit       = 10;
        $pager       = new Pager($limit);
        $offset      = $pager->offset;

        $status = "Belum Sediakan";
        $result  = $this->getTransactionData($transaction, $userIDs, $limit, $offset, $status, $year);

        $rows = $result['data'];
        $pager->total_rows = $result['total'];

        $penyemak = $user->query("select * from users where sector_id = :sector_id and role_id not in (1) and user_id != :current_uID", [
            'sector_id'=>Auth::getSector_id(),
            'current_uID'=>Auth::getUser_id(),
        ]);

        $this->view('status/belum_sediakan', [
            'rows'=>$rows,
            'pager'=>$pager,
            'penyemak'=>$penyemak,
            'year'=>$year,
            'status'=>$status
        ]);
    }

    public function belum_semak()
    {
        if (!Auth::logged_in())
        {
            $this->redirect('/login');
        }

        $year = isset($_GET['year']) ? $_GET['year'] : date("Y");

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['checkbox']) && !empty($_POST['checkbox'])) {

            $ids = $_POST['checkbox'];

            foreach ($ids as $id) {
                $file = new File();
                $fileData = $file->first('id', $id);

                $transaction_id = $fileData->transaction_id;
                $penyedia_id    = $fileData->penyedia_id;
                $file_id        = $fileData->file_id;

                $kew8 = new Kew8();
                $kew8->semakKew8($transaction_id, $id, $file_id, $penyedia_id);
            }

            header("Location: " . $_SERVER['REQUEST_URI']);
            exit();
        }

        $user    = new User();
        $userIDs = $this->getUsersIDs($user);

        $transaction = new Transaction();
        $limit       = 10;
        $pager       = new Pager($limit);
        $offset      = $pager->offset;

        $status = "Belum Semak";
        $tarikh = "tarikh_disemak";
        $result  = $this->getTransactionandFileData($transaction, $userIDs, $limit, $offset, $status, $tarikh, $year);

        $rows = $result['data'];
        $pager->total_rows = $result['total'];

        $user     = new User();
        $pengesah = $user->query("select * from users where sector_id = :sector_id and role_id in (3) and user_id != :current_uID", [
            'sector_id'=>Auth::getSector_id(),
            'current_uID'=>Auth::getUser_id(),
        ]);

        $this->view('status/belum_semak', [
            'rows'=>$rows,
            'pager'=>$pager,
            'pengesah'=>$pengesah,
            'status'=>$status,
            'year'=>$year
        ]);
    }

    public function belum_hantar()
    {
        if (!Auth::logged_in())
        {
            $this->redirect('/login');
        }

        $year = isset($_GET['year']) ? $_GET['year'] : date("Y");

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['checkbox']) && !empty($_POST['checkbox'])) {
            $ids = $_POST['checkbox'];

            foreach ($ids as $id) {
                $file = new File();
                $fileData = $file->first('id', $id);

                $transaction_id = $fileData->transaction_id;
                $penyedia_id    = $fileData->penyedia_id;
                $penyemak_id    = $fileData->penyemak_id;
                $file_id        = $fileData->file_id;

                $transaction = new Transaction();
                $query = "
                    SELECT
                    t.*, m.link as link
                    FROM transactions t
                    LEFT JOIN modules m
                    ON m.id = t.module_id
                    WHERE transaction_id = :transaction_id
                ";

                $array['transaction_id'] = $transaction_id;
                $transactionData = $transaction->describe($query, $array);
                $transactionData = isset($transactionData[0]) ? $transactionData[0] : null;

                $link = $transactionData->link;
                $kew8 = new Kew8();
                $kew8->sahKew8($transactionData, $id, $link, $fileData, $file_id, $penyemak_id, $penyedia_id, $transaction_id);
            }

            header("Location: " . $_SERVER['REQUEST_URI']);
            exit();
        }

        $user    = new User();
        $userIDs = $this->getUsersIDs($user);

        $transaction = new Transaction();
        $limit       = 10;
        $pager       = new Pager($limit);
        $offset      = $pager->offset;

        $status = "Belum Hantar";
        $tarikh = "tarikh_hantar_dari_s";
        $result = $this->getTransactionandFileData($transaction, $userIDs, $limit, $offset, $status, $tarikh, $year);

        $rows = $result['data'];
        $pager->total_rows = $result['total'];

        $this->view('status/belum_hantar', [
            'rows'=>$rows,
            'pager'=>$pager,
            'status'=>$status,
            'year'=>$year
        ]);
    }

    public function dalam_tindakan()
    {
        if (!Auth::logged_in())
        {
            $this->redirect('/login');
        }

        $year = isset($_GET['year']) ? $_GET['year'] : date("Y");

        $user    = new User();
        $userIDs = $this->getUsersIDs($user);

        $transaction = new Transaction();
        $limit       = 10;
        $pager       = new Pager($limit);
        $offset      = $pager->offset;

        if (isset($_GET['date_start']) && isset($_GET['date_end']))
        {
            $date_start = $_GET['date_start'];
            $date_end   = $_GET['date_end'];
            $dateFilter = "
                          AND DATE(datetime) BETWEEN '$date_start' AND '$date_end'
                          ";
        } else {
            $dateFilter = "
                          AND YEAR(datetime) = $year
                          ";
        }

        if (isset($_GET['export']))
        {
            $pageFilter = "";
        }
        else {
            $pageFilter = "DESC LIMIT $limit OFFSET $offset";
        }

        if (isset($_GET['export']) && isset($_GET['date_start']) && isset($_GET['date_end']))
        {
            $date_start = $_GET['date_start'];
            $date_end   = $_GET['date_end'];
            $dateFilter = "
                        AND DATE(datetime) BETWEEN '$date_start' AND '$date_end'
                        ";
            $pageFilter = "";

        }

        $array['status'] = "'Dihantar', 'Diterima', 'Diagihkan'";

        $query = "
                  SELECT
                        t.id AS id, t.submodule AS submodule, t.datetime AS datetime, t.user_id AS user_id, t.status AS status,
                        t.transaction_id AS transaction_id, t.tarikh_dokumen_lengkap AS tarikh_dokumen_lengkap,
                        p.name AS name, p.mykad AS mykad, pr.file_no AS file_no,
                        m.link
                  FROM transactions t
                  LEFT JOIN personnels p ON t.personnel_id = p.personnel_id
                  LEFT JOIN personnelrecords pr ON t.p_record_id = pr.p_record_id
                  LEFT JOIN modules m ON t.module_id = m.id
                  WHERE t.user_id IN ($userIDs)
                  AND t.status IN ({$array['status']})
                  $dateFilter
                  ORDER BY t.id
                  $pageFilter
                  ";

        $count_query = preg_replace('/SELECT\s+(.*?)\s+FROM/si', 'SELECT COUNT(*) as total FROM', $query);
        $count_query = preg_replace('/GROUP BY.+?(ORDER BY|LIMIT|$)/si', '$1', $count_query); // remove GROUP BY if exists
        $count_query = preg_replace('/ORDER BY.+?(LIMIT|$)/si', '$1', $count_query); // remove ORDER BY
        $count_query = preg_replace('/LIMIT\s+\d+(\s+OFFSET\s+\d+)?/i', '', $count_query); // remove LIMIT and OFFSET

        $count_result = $transaction->describe($count_query);
        $pager->total_rows = $count_result[0]->total ?? 0;

        $data  = $transaction->describe($query);

        if (isset($_GET['export']))
        {

            $header = [
                        'No',
                        'Transaksi',
                        'Nama',
                        'Kad Pengenalan',
                        'No Fail'
                      ];

            $excludeColumns = ['datetime', 'user_id', 'transaction_id', 'tarikh_dokumen_lengkap', 'link'];

            header('Content-Type: text/csv; charset=utf-8');
            header('Content-Disposition: attachment; filename="pergerakan_fail_kewangan.csv"');
            echo "\xEF\xBB\xBF";


            $output = fopen('php://output', 'w');

            fputcsv($output, ['Pergerakan Fail Ke Kewangan']);
            // Add current date
            fputcsv($output, ['Tarikh: ' . date('d/m/Y')]); // Format: DD/MM/YYYY

            // Add empty line (optional for spacing)
            fputcsv($output, []);

            fputcsv($output, $header);

            if ($data && is_array($data)) {

                $counter = 1; // Start at 1

                foreach ($data as $row)
                {
                   $row->datetime = date('m-d-Y', strtotime($row->datetime));

                   foreach ($excludeColumns as $column) {
                       unset($row->$column); // Remove the unwanted column from the row
                   }

                   if (isset($row->mykad)) {
                      $row->mykad = "\t" . $row->mykad;
                   }

                  $csvRow = [
                          $counter++,                  // ID (running number)
                          $row->submodule ?? '',
                          $row->name ?? '',
                          $row->mykad ?? '',
                          $row->file_no ?? '',
                      ];
                   fputcsv($output, $csvRow);
               }
            } else {
               fputcsv($output, ['No data available.']);
            }

            fclose($output);
            exit;
        }

        $status = "Dalam Tindakan";

        $this->view('status/dalam_tindakan', [
           'rows'=>$data,
           'pager'=>$pager,
           'status'=>$status,
           'year'=>$year
       ]);

    }

    public function dihantar()
    {
        if (!Auth::logged_in())
        {
            $this->redirect('/login');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['checkbox']) && !empty($_POST['checkbox']))
        {
             $file_ids = $_POST['checkbox'];

             foreach ($file_ids as $file_id) {
                  $file = new File();
                  $file->update($file_id, $_POST);

                  $transaction = new Transaction();

                  $id = $_POST['t_id'];
                  $array['status'] = "Diterima";
                  $transaction->update($id, $array);
             }

             header("Location: " . $_SERVER['REQUEST_URI']);
             exit();
        }

        $status = "Dihantar";
        $year   = isset($_GET['year']) ? $_GET['year'] : date("Y");
        $tarikh = "Tarikh Hantar";
        $link_tarikh = "tarikh_hantar_dari_s";

        $transaction = new Transaction();
        $limit       = 10;
        $pager       = new Pager($limit);
        $offset      = $pager->offset;

        if (Auth::penyedia())
        {
             $condition1 = "
                          AND pic_sektor_w_id IN ($userIDs)
                          ";
        } else {
             $condition1 = "";
        }

        $user   = "LEFT JOIN users u ON f.penyedia_id = u.user_id";
        $curr_status = "WHERE t.status IN ('Dihantar')";
        $condition2 = "
                        AND f.kuiri < 1
                      ";
        $condition3 = "";

        $result = $this->getFileData($transaction, $limit, $offset, $user, $curr_status, $condition1, $condition2, $condition3, $year);

        $rows = $result['data'];
        $pager->total_rows = $result['total'];

        $this->view('status/dihantar', [
           'rows'=>$rows,
           'pager'=>$pager,
           'status'=>$status,
           'year'=>$year,
           'tarikh'=>$tarikh,
           'link_tarikh'=>$link_tarikh
       ]);

    }

    public function diterima()
    {
        if (!Auth::logged_in())
        {
            $this->redirect('/login');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['checkbox']) && !empty($_POST['checkbox']))
        {
             $ids = $_POST['checkbox'];

             foreach ($ids as $id) {

                  $file = new File();

                  $fileData = $file->first('id', $id);

                  $file->update($id, $_POST);

                  $transaction_id = $fileData->transaction_id;
                  $file_id = $fileData->file_id;

                  $kew8 = new Kew8();
                  $kew8->agihFail($transaction_id, $file_id);

            }

             header("Location: " . $_SERVER['REQUEST_URI']);
             exit();
        }

        $transaction = new Transaction();
        $limit       = 10;
        $pager       = new Pager($limit);
        $offset      = $pager->offset;

        $user    = new User();
        $userIDs = $this->getUsersIDs($user);

        if (Auth::penyedia())
        {
             $condition1 = "
                          AND pic_sektor_w_id IN ($userIDs)
                          ";
        } else {
             $condition1 = "";
        }

        $year   = isset($_GET['year']) ? $_GET['year'] : date("Y");
        $status = "Diterima";
        $tarikh = "Tarikh Terima Kewangan";
        $link_tarikh = "tarikh_terima_kewangan";

        $user = "LEFT JOIN users u ON f.penyedia_id = u.user_id";
        $curr_status = "WHERE t.status IN ('Diterima')";
        $condition2 = "
                        AND f.kuiri < 1
                      ";
        $condition3 = "";

        $result = $this->getFileData($transaction, $limit, $offset, $user, $curr_status, $condition1, $condition2, $condition3, $year);

        $rows = $result['data'];
        $pager->total_rows = $result['total'];

        $user     = new User();
        $pic_sektor_w = $user->query("select * from users where sector_id = :sector_id and role_id in (1)", [
            'sector_id'=>Auth::getSector_id(),
        ]);


        $this->view('status/diterima', [
           'rows'=>$rows,
           'pager'=>$pager,
           'pic_sektor_w'=>$pic_sektor_w,
           'status'=>$status,
           'year'=>$year,
           'tarikh'=>$tarikh,
           'link_tarikh'=>$link_tarikh,
       ]);

    }

    public function diagihkan()
    {
        if (!Auth::logged_in())
        {
            $this->redirect('/login');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['checkbox']) && !empty($_POST['checkbox']))
        {
            // Process the selected checkboxes
            $ids = $_POST['checkbox'];

            foreach ($ids as $id)
            {
                $file = new File();

                $fileData = $file->first('id', $id);

                $file->update($id, $_POST);

                $transaction_id = $fileData->transaction_id;
                $file_id = $fileData->file_id;
                $penyedia_id = $fileData->penyedia_id;
                $penyemak_id = $fileData->penyemak_id;
                $pengesah_id = $fileData->pengesah_id;

                if(count($_POST) > 0)
                {
                   if(isset($_POST['save']))
                   {
                      $file = new File();

                      $row['bulan_larian_gaji']     = $_POST['bulan_larian_gaji'];
                      $row['tarikh_selesai_proses'] = $_POST['tarikh_selesai_proses'];

                      $file->update($id, $row);

                   } else
                   {
                     $this->kuiriKew8($id, $penyemak_id, $penyedia_id, $pengesah_id, $transaction_id, $file_id);
                   }

                }
            }

           // Step 2: After processing the form, redirect to prevent re-submission on page refresh
           header("Location: " . $_SERVER['REQUEST_URI']);
           exit(); // Prevent further code execution after redirect
        }

        $transaction = new Transaction();
        $limit       = 10;
        $pager       = new Pager($limit);
        $offset      = $pager->offset;

        $user    = new User();
        $userIDs = $this->getUsersIDs($user);

        $user = "LEFT JOIN users u ON f.pic_sektor_w_id = u.user_id";
        $curr_status = "WHERE t.status IN ('Diagihkan')";

        if (Auth::penyedia())
        {
             $condition1 = "
                          AND pic_sektor_w_id IN ($userIDs)
                          ";
        } else {
             $condition1 = "";
        }

        $condition2 = "
                        AND f.tarikh_selesai_proses IN ('0000-00-00')
                      ";

        $condition3 = "";

        $year   = isset($_GET['year']) ? $_GET['year'] : date("Y");

        $status = "Diagihkan";

        $tarikh = "Tarikh Agihan";
        $link_tarikh = "tarikh_agihan_fail";

        $result = $this->getFileData($transaction, $limit, $offset, $user, $curr_status, $condition1, $condition2, $condition3, $year);

        $rows = $result['data'];
        $pager->total_rows = $result['total'];


        $this->view('status/diagihkan', [
           'rows'=>$rows,
           'pager'=>$pager,
           'status'=>$status,
           'year'=>$year,
           'tarikh'=>$tarikh,
           'link_tarikh'=>$link_tarikh,
         ]);

    }

    public function kembali_fail()
    {
        if (!Auth::logged_in())
        {
            $this->redirect('/login');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['checkbox']) && !empty($_POST['checkbox']))
        {
            // Process the selected checkboxes
            $ids = $_POST['checkbox'];

            foreach ($ids as $id)
            {
                $file = new File();

                $fileData = $file->first('id', $id);

                $file->update($id, $_POST);

                $transaction_id = $fileData->transaction_id;
                $file_id = $fileData->file_id;
                $penyedia_id = $fileData->penyedia_id;
                $penyemak_id = $fileData->penyemak_id;
                $pengesah_id = $fileData->pengesah_id;

                if(count($_POST) > 0)
                {
                    $kew8 = new Kew8();
                    $kew8->sendCompleteKew8($fileData, $file_id, $penyemak_id, $pengesah_id, $penyedia_id, $transaction_id);

                }
             }

             // Step 2: After processing the form, redirect to prevent re-submission on page refresh
             header("Location: " . $_SERVER['REQUEST_URI']);
             exit(); // Prevent further code execution after redirect
          }

        $transaction = new Transaction();
        $limit       = 10;
        $pager       = new Pager($limit);
        $offset      = $pager->offset;

        $user    = new User();
        $userIDs = $this->getUsersIDs($user);

        if (Auth::penyedia())
        {
             $condition = "
                          AND pic_sektor_w_id IN ($userIDs)
                          ";
        } else {
             $condition = "";
        }


        $query = "
             SELECT
                t.id AS t_id, t.submodule AS submodule, t.datetime AS datetime, t.user_id AS user_id,
                t.transaction_id AS transaction_id, t.tarikh_dokumen_lengkap AS tarikh_dokumen_lengkap,
                p.name AS name, p.mykad AS mykad, p.file_no AS file_no,
                m.link,
                f.tarikh_hantar_dari_s AS tarikh_hantar_dari_s,
                f.tarikh_terima_kewangan AS tarikh_terima_kewangan,
                f.tarikh_agihan_fail AS tarikh_agihan_fail,
                f.tarikh_selesai_proses AS tarikh_selesai_proses,
                f.pic_sektor_w_id AS pic_sektor_w_id,
                f.id AS id,
                u.name AS u_name
             FROM transactions t
             LEFT JOIN personnels p ON t.personnel_id = p.personnel_id
             LEFT JOIN modules m ON t.module_id = m.id
             LEFT JOIN files f ON t.transaction_id = f.transaction_id
             LEFT JOIN users u ON f.pic_sektor_w_id = u.user_id
             WHERE t.status IN ('Diagihkan')
             AND f.kategori IN ('Tindakan Sektor W')
             $condition
             AND f.tarikh_selesai_proses NOT IN ('0000-00-00')
             AND f.tarikh_kembali_fail IN ('0000-00-00')
             AND f.kuiri < 1
             ORDER BY t.id DESC
             LIMIT $limit OFFSET $offset
             ";

        $count_query = preg_replace('/SELECT\s+(.*?)\s+FROM/si', 'SELECT COUNT(*) as total FROM', $query);
        $count_query = preg_replace('/GROUP BY.+?(ORDER BY|LIMIT|$)/si', '$1', $count_query); // remove GROUP BY if exists
        $count_query = preg_replace('/ORDER BY.+?(LIMIT|$)/si', '$1', $count_query); // remove ORDER BY
        $count_query = preg_replace('/LIMIT\s+\d+(\s+OFFSET\s+\d+)?/i', '', $count_query); // remove LIMIT and OFFSET

        $count_result = $transaction->describe($count_query);
        $pager->total_rows = $count_result[0]->total ?? 0;

        $data  = $transaction->describe($query);

        // Step 4: Render the updated data after the GET request (page refresh)
        $this->view('status/kembali_fail', [
            'rows'=>$data,
            'pager'=>$pager,
        ]);

    }

    public function kuiri()
    {
        if (!Auth::logged_in())
        {
            $this->redirect('/login');
        }

        $year = isset($_GET['year']) ? $_GET['year'] : date("Y");

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['checkbox']) && !empty($_POST['checkbox']))
        {
              $transaction_ids = $_POST['checkbox'];

              foreach ($transaction_ids as $transaction_id) {
                  $file     = new File();
                  $prevFileData = $file->query("select * from files where transaction_id = :transaction_id order by tarikh_disediakan asc limit 1",['transaction_id'=>$transaction_id]);
                  $prevFileData = isset($prevFileData[0]) ? $prevFileData[0] : [];

                  $transaction = new Transaction();
                  $transactionData = $transaction->first('transaction_id', $transaction_id);

                  $id = $transactionData->id;

                  $kew8 = new Kew8();
                  $kew8->addKew8($transaction_id, $id, $prevFileData);
              }

              header("Location: " . $_SERVER['REQUEST_URI']);
              exit(); // Prevent further code execution after redirect
        }

        $transaction = new Transaction();
        $limit       = 10;
        $pager       = new Pager($limit);
        $offset      = $pager->offset;

        $user    = new User();
        $userIDs = $this->getUsersIDs($user);

        if (Auth::sector_w())
        {
            if (Auth::penyedia())
            {
                  $condition1 = "
                                  AND pic_sektor_w_id IN ($userIDs)
                               ";
            } else
            {
                  $condition1 = "";
            }

            $user = "LEFT JOIN users u ON f.pic_sektor_w_id = u.user_id";
            $curr_status = "WHERE t.status IN ('Kuiri')";
            $condition2 = "";
            $condition3 = "";
            $status = "Kuiri";

            $result = $this->getFileData($transaction, $limit, $offset, $user, $curr_status, $condition1, $condition2, $condition3, $year);

            $rows = $result['data'];
            $pager->total_rows = $result['total'];

            $tarikh = "Tarikh Kuiri";
            $link_tarikh = "tarikh_kuiri";

        }
        else {

              $status = "Kuiri";
              $result  = $this->getTransactionData($transaction, $userIDs, $limit, $offset, $status, $year);

              $rows = $result['data'];
              $pager->total_rows = $result['total'];

              $tarikh = "Tarikh Kuiri";
              $link_tarikh = "tarikh_kuiri";

        }

        $user = new User();
        $penyemak = $user->query("select * from users where sector_id = :sector_id and role_id not in (1) and user_id != :current_uID", [
                   'sector_id'=>Auth::getSector_id(),
                   'current_uID'=>Auth::getUser_id(),
        ]);

          $this->view('status/kuiri', [
            'rows'=>$rows,
            'pager'=>$pager,
            'penyemak'=>$penyemak,
            'year'=>$year,
            'status'=>$status,
            'tarikh'=>$tarikh,
            'link_tarikh'=>$link_tarikh,

          ]);

    }

    public function belum_rekod($type)
    {
      if (!Auth::logged_in())
      {
          $this->redirect('/login');
      }

      $year = isset($_GET['year']) ? $_GET['year'] : date("Y");

      if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['checkbox']) && !empty($_POST['checkbox'])) {
          $ids = $_POST['checkbox'];

          foreach ($ids as $id)
          {
              $transaction = new Transaction();
              $transactionData = $transaction->first('id', $id);

              $tarikh_hrmis = $transactionData->tarikh_hrmis;
              $tarikh_bpk = $transactionData->tarikh_bpk;
              $transaction_id = $transactionData->transaction_id;

              $file     = new File();
              $prevFileData = $file->query("select * from files where transaction_id = :transaction_id order by tarikh_disediakan desc limit 1",['transaction_id'=>$transaction_id]);
              $prevFileData = isset($prevFileData[0]) ? $prevFileData[0] : [];

              if (isset($prevFileData->tarikh_selesai_proses) && $prevFileData->tarikh_selesai_proses !== "0000-00-00") {

                    $tarikh_selesai_proses = $prevFileData->tarikh_selesai_proses;

              } else {
                     $tarikh_selesai_proses = "0000-00-00";

              }

              $transactions = new Transactions();
              $transactions->to_record($id, $tarikh_selesai_proses, $tarikh_bpk, $tarikh_hrmis);

          }

          header("Location: " . $_SERVER['REQUEST_URI']);
      }

      // Step 3: Fetch transaction and file data (after redirection, GET request)
      $user    = new User();
      $userIDs = $this->getUsersIDs($user);

      $transaction = new Transaction();
      $limit       = 10;
      $pager       = new Pager($limit);
      $offset      = $pager->offset;

      $status = "Belum Rekod";
      $result  = $this->getTransactionData($transaction, $userIDs, $limit, $offset, $status, $year);

      $rows = $result['data'];
      $pager->total_rows = $result['total'];

      // Step 4: Render the updated data after the GET request (page refresh)
      $this->view('status/belum_rekod', [
          'rows'=>$rows,
          'pager'=>$pager,
          'type'=>$type,
          'status'=>$status,
          'year'=>$year
      ]);

    }

    public function selesai()
    {
      if (!Auth::logged_in())
      {
          $this->redirect('/login');
      }

      $transaction = new Transaction();
      $limit       = 10;
      $pager       = new Pager($limit);
      $offset      = $pager->offset;

      $user    = new User();
      $userIDs = $this->getUsersIDs($user);

      if (Auth::penyedia())
      {
           $condition = "
                        AND pic_sektor_w_id IN ($userIDs)
                        ";
      } else {
           $condition = "";
      }


      $query = "
           SELECT
              DISTINCT f.transaction_id,
              t.id AS id, t.submodule AS submodule, t.datetime AS datetime, t.user_id AS user_id,
              t.transaction_id AS transaction_id, t.tarikh_dokumen_lengkap AS tarikh_dokumen_lengkap,
              p.name AS name, p.mykad AS mykad, p.file_no AS file_no,
              m.link,
              f.tarikh_hantar_dari_s AS tarikh_hantar_dari_s,
              f.tarikh_terima_kewangan AS tarikh_terima_kewangan,
              f.tarikh_agihan_fail AS tarikh_agihan_fail,
              f.tarikh_selesai_proses AS tarikh_selesai_proses,
              f.pic_sektor_w_id AS pic_sektor_w_id,
              u.name AS u_name
           FROM transactions t
           LEFT JOIN personnels p ON t.personnel_id = p.personnel_id
           LEFT JOIN modules m ON t.module_id = m.id
           LEFT JOIN files f ON t.transaction_id = f.transaction_id
           LEFT JOIN users u ON f.pic_sektor_w_id = u.user_id
           WHERE t.status IN ('Belum Rekod','Selesai')
           AND f.kategori IN ('Tindakan Sektor W')
           $condition
           ORDER BY t.id DESC
           LIMIT $limit OFFSET $offset
           ";

      $count_query = preg_replace('/SELECT\s+(.*?)\s+FROM/si', 'SELECT COUNT(DISTINCT t.transaction_id) as total FROM', $query);
      $count_query = preg_replace('/GROUP BY.+?(ORDER BY|LIMIT|$)/si', '$1', $count_query); // remove GROUP BY if exists
      $count_query = preg_replace('/ORDER BY.+?(LIMIT|$)/si', '$1', $count_query); // remove ORDER BY
      $count_query = preg_replace('/LIMIT\s+\d+(\s+OFFSET\s+\d+)?/i', '', $count_query); // remove LIMIT and OFFSET

      $count_result = $transaction->describe($count_query);
      $pager->total_rows = $count_result[0]->total ?? 0;

      $data  = $transaction->describe($query);

      // Step 4: Render the updated data after the GET request (page refresh)
      $this->view('status/selesai', [
          'rows'=>$data,
          'pager'=>$pager,
      ]);

    }
}
