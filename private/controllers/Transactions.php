 <?php

/**
 *
 */
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;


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

  public function to_record($id, $tarikh_selesai_proses, $tarikh_bpk, $tarikh_hrmis)
  {
    $transaction = new Transaction();

    if(isset($_POST['save']))
    {
       $transaction->update($id, $_POST);
    }
    else
    {
      $start = new DateTime($tarikh_selesai_proses);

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

      $transaction->update($id, $_POST);

    }
  }

  function index($link = null)
	{
		$transaction = new Transaction();
    $limit       = 10;
	  $pager       = new Pager($limit);
	  $offset      = $pager->offset;

		if(Auth::sector_w())
		{
      $year = date("Y");

			$query = "
               SELECT
                  t.id, t.datetime, t.submodule,
                  p.file_no as file_no, p.name as name, p.mykad as mykad,
                  m.link
               FROM transactions t
               LEFT JOIN personnels p
               ON p.personnel_id = t.personnel_id
               LEFT JOIN modules m
               ON t.module_id = m.id
               LEFT JOIN files f
               ON f.transaction_id = t.transaction_id
               WHERE f.kategori in ('Tindakan Sektor W')
               AND f.tarikh_hantar_dari_s NOT IN ('0000-00-00')
               AND t.module_id = :module_id
               AND YEAR(datetime) = $year
               GROUP BY f.transaction_id
               ORDER BY f.id
               DESC LIMIT $limit offset $offset
               ";

			if(isset($_POST['find']))
	    {
	    		$find  = '%' . $_POST['find'] . '%';
	    		$query = "
                SELECT
                    t.id, t.datetime, t.submodule,
                    p.file_no as file_no, p.name as name, p.mykad as mykad,
                    m.link
                FROM transactions t
                LEFT JOIN personnels p
                ON p.personnel_id = t.personnel_id
                LEFT JOIN modules m
                ON t.module_id = m.id
                LEFT JOIN files f
                ON f.transaction_id = t.transaction_id
                WHERE f.kategori in ('Tindakan Sektor W')
                AND f.tarikh_hantar_dari_s NOT IN ('0000-00-00')
                AND t.module_id = :module_id
                AND p.mykad LIKE :find
                GROUP BY f.transaction_id
                ORDER BY f.id
                DESC LIMIT $limit offset $offset
                ";

	    		$array['find'] = $find;
	     }

       if(isset($_GET['date_start']) && isset($_GET['date_end']))
       {
           $query = "
                    SELECT
                      t.id, t.datetime, t.submodule,
                      p.file_no as file_no, p.name as name, p.mykad as mykad,
                      m.link
                    FROM transactions t
                    LEFT JOIN personnels p
                    ON p.personnel_id = t.personnel_id
                    LEFT JOIN modules m
                    ON t.module_id = m.id
                    LEFT JOIN files f
                    ON f.transaction_id = t.transaction_id
                    WHERE f.kategori in ('Tindakan Sektor W')
                    AND f.tarikh_hantar_dari_s NOT IN ('0000-00-00')
                    AND t.module_id = :module_id
                    AND datetime BETWEEN :date_start AND :date_end
                    ORDER BY t.id
                    DESC LIMIT $limit OFFSET $offset
                    ";
            $array['date_start'] = $_GET['date_start'];
            $array['date_end']   = $_GET['date_end'];
       }

		}

    if(!Auth::sector_w())
    {
        $user    = new User();
        $userIDs = $this->getUsersIDs($user);
        $year = date("Y");

        $query   = "
                   SELECT
                      t.id, t.datetime, t.submodule,
                      p.file_no as file_no, p.name as name, p.mykad as mykad,
                      m.link
                   FROM transactions t
                   LEFT JOIN personnels p
                   ON t.personnel_id = p.personnel_id
                   LEFT JOIN modules m
                   ON t.module_id = m.id
                   WHERE t.module_id = :module_id
                   AND t.user_id IN ($userIDs)
                   AND YEAR(datetime) = $year
                   ORDER BY t.id
                   DESC LIMIT $limit OFFSET $offset
                   ";

		     if(isset($_POST['find']))
	       {
	    			 $find   = '%' . $_POST['find'] . '%';
	    			 $query  = "
                       SELECT
                          t.id, t.datetime, t.submodule,
                          p.file_no as file_no, p.name as name, p.mykad as mykad,
                          m.link
                       FROM transactions t
                       LEFT JOIN personnels p
                       ON t.personnel_id = p.personnel_id
                       LEFT JOIN modules m
                       ON t.module_id = m.id
                       WHERE t.module_id = :module_id
                       AND p.mykad like :find
                       AND t.user_id IN ($userIDs)
                       ORDER BY t.id
                       DESC LIMIT $limit OFFSET $offset
                       ";
	    			  $array['find'] = $find;
	        }

	        if(isset($_GET['date_start']) && isset($_GET['date_end']))
	        {
	    			  $query = "
                       SELECT
                          t.id, t.datetime, t.submodule,
                          p.file_no as file_no, p.name as name, p.mykad as mykad,
                          m.link
                        FROM transactions t
                        LEFT JOIN personnels p
                        ON t.personnel_id = p.personnel_id
                        LEFT JOIN modules m
                        ON t.module_id = m.id
                        WHERE t.module_id = :module_id
                        AND t.user_id IN ($userIDs)
                        AND datetime BETWEEN :date_start AND :date_end
                        ORDER BY t.id
                        DESC LIMIT $limit OFFSET $offset
                        ";
	    			   $array['date_start'] = $_GET['date_start'];
	    			   $array['date_end']   = $_GET['date_end'];
	        }

		}

		$module = new Module();
		$module = $module->first('link', $link);

		$array['module_id']  = $module->id;

		$data = $transaction->describe($query,$array);

		$this->view('transaction/index', [
			'rows'=>$data,
			'module'=>$module,
			'pager'=>$pager,
		]);

	}

	public function laporan($id = null)
	{
		  if(Auth::sector_w())
		  {
			     $this->redirect('login');
		  }

      if(!Auth::logged_in())
		  {
			    $this->redirect('login');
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
                    t.id as t_id, t.datetime, t.submodule, t.kpi_1, t.kpi_2, t.kpi_3, t.kpi_4, t.transaction_id,
                    p.file_no, p.name as p_name,
                    m.link, m.name as m_name, m.id as m_id
                 FROM transactions t
                 LEFT JOIN personnels p
                 ON t.personnel_id = p.personnel_id
                 LEFT JOIN modules m
                 ON t.module_id = m.id
                 WHERE t.user_id in ($userIDs)
                 AND t.module_id in ($id)
                 $dateFilter
                 ORDER BY t.id
                 DESC LIMIT $limit OFFSET $offset
                 ";
      $data  = $transaction->describe($query);

      //elaun_kemudahan_lain
      if ($id == "3")
      {
         $query1a  = "select count(*) as count from transactions where transaction_id in ($transactionIDs) and kpi_1 <= 14 and kpi_1 > 0 $dateFilter";
         $result1a = $transaction->describe($query1a);
         $query1b  = "select count(*) as count from transactions where transaction_id in ($transactionIDs) and kpi_1 not in (0) $dateFilter";
         $result1b = $transaction->describe($query1b);
         $kpi_1    = "Tarikh Dokumen Lengkap ke Tarikh Kelulusan (14 Hari)";
         $kpi_1_count = 14;

         $kpi_2    = "";
         $result2a = $result2b = array();

         $kpi_3    = "Tarikh Kelulusan ke Tarikh Sah Kew.8 (7 Hari)";
      }

      //cuti
      else if ($id == "4")
      {

          $query1a  = "select count(*) as count from transactions where transaction_id in ($transactionIDs) and kpi_1 <= 14 and kpi_1 > 0 $dateFilter";
          $result1a = $transaction->describe($query1a);
          $query1b  = "select count(*) as count from transactions where transaction_id in ($transactionIDs) and kpi_1 not in ('0') $dateFilter";
          $result1b = $transaction->describe($query1b);
          $kpi_1    = "Tarikh Dokumen Lengkap ke Tarikh Kelulusan (14 Hari)";
          $kpi_1_count = 14;

          $query2a  = "select count(*) as count from transactions where transaction_id in ($transactionIDs) and kpi_2 <= 14 and kpi_2 > 0 $dateFilter";
          $result2a = $transaction->describe($query2a);
          $query2b  = "select count(*) as count from transactions where transaction_id in ($transactionIDs) and kpi_2 not in ('0') $dateFilter";
          $result2b = $transaction->query($query2b);
          $kpi_2    = "Tarikh Terima Dokumen ke Tarikh Kemuka SPECK (14 Hari)";
          $kpi_3    = "Tarikh Kelulusan ke Tarikh Sah Kew.8 (7 Hari)";

      }

      //penamatan_perkhidmatan
      else if ($id == "6")
      {
          //tarikh dokumen lengkap ke Tarikh Kemuka KWAP
          $query1a  = "select count(*) as count from transactions where transaction_id in ($transactionIDs) and kpi_1 <= 30 and kpi_1 > 0 $dateFilter";
          $result1a = $transaction->describe($query1a);
          $query1b  = "select count(*) as count from transactions where transaction_id in ($transactionIDs) and kpi_1 not in ('0') $dateFilter";
          $result1b = $transaction->describe($query1b);
          $kpi_1    = "Tarikh Dokumen Lengkap ke KWAP (30 Hari)";
          $kpi_1_count = 30;
          $result2a = $result2b = array();
          $kpi_2    = "";
          $kpi_3    = "Tarikh Kelulusan Persaraan / Tarikh KWAP ke Tarikh Sah Kew.8 (7 Hari)";

      }

      else if ($id == "8")
      {
            //tarikh dokumen lengkap ke Tarikh Kemuka KWAP
            $query1a  = "select count(*) as count from transactions where transaction_id in ($transactionIDs) and kpi_1 <= 14 and kpi_1 > 0 $dateFilter";
            $result1a = $transaction->describe($query1a);
            $query1b  = "select count(*) as count from transactions where transaction_id in ($transactionIDs) and kpi_1 not in ('0') $dateFilter";
            $result1b = $transaction->describe($query1b);
            $kpi_1    = "Tarikh Dokumen Lengkap ke Tarikh Kelulusan (14 Hari)";
            $kpi_1_count = 14;
            $result2a = $result2b = array();
            $kpi_2    = "";
            $kpi_3    = "Tarikh Dokumen Lengkap ke Tarikh Sah Kew.8 (7 Hari)";

      }

      else
      {
            $query1a  = "select count(*) as count from transactions where transaction_id in ($transactionIDs) and kpi_1 <= 14 and kpi_1 > 0 $dateFilter";
            $result1a = $transaction->describe($query1a);
            $query1b  = "select count(*) as count from transactions where transaction_id in ($transactionIDs) and kpi_1 not in ('0') $dateFilter";
            $result1b = $transaction->describe($query1b);
            $kpi_1    = "Tarikh Dokumen Lengkap ke Tarikh Kelulusan (14 Hari)";
            $kpi_1_count = 14;
            $result2a = $result2b = array();
            $kpi_2    = "";
            $kpi_3    = "Tarikh Dokumen Lengkap ke Tarikh Sah Kew.8 (7 Hari)";
      }

        //Tarikh Kelulusan || Tarikh Kemuka ke KWAP (untuk persaraan) ke Tarikh Sah Kew.8
        $query3a  = "select count(*) as count from transactions where transaction_id in ($transactionIDs) and kpi_3 <= 7 and kpi_3 > 0 $dateFilter";
        $result3a = $transaction->describe($query3a);
        $query3b  = "select count(*) as count from transactions where transaction_id in ($transactionIDs) and kpi_3 not in ('0') $dateFilter";
        $result3b = $transaction->describe($query3b);


        //HRMIS
        $query4a  = "select count(*) as count from transactions where transaction_id in ($transactionIDs) and kpi_4 <= 14 and kpi_4 > 0 $dateFilter";
        $result4a = $transaction->describe($query4a);
        $query4b  = "select count(*) as count from transactions where transaction_id in ($transactionIDs) and kpi_4 not in ('0') $dateFilter";
        $result4b = $transaction->describe($query4b);

	       $count['result1a']   = $result1a;
         $count['result1b']   = $result1b;
         $item['kpi_1']       = $kpi_1;
         $item['kpi_1_count'] = $kpi_1_count;

         $count['result2a'] = $result2a;
         $count['result2b'] = $result2b;
         $item['kpi_2']     = $kpi_2;

         $count['result3a'] = $result3a;
         $count['result3b'] = $result3b;
         $item['kpi_3']     = $kpi_3;

         $count['result4a'] = $result4a;
         $count['result4b'] = $result4b;

	  $this->view('transaction/laporan', [
			'rows'=>$data,
			'count'=>$count,
      'item'=>$item,
      'pager'=>$pager,
      'module'=>$module

		]);
	}

	public function display($id = null, $link = null)
	{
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
                p.mykad,
                p.file_no,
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
    $departments  = $department->findAll();

    $grade  = new Grade();
    $query = "select * from grades order by name asc";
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
				 	$_POST['file_no'] = "JPA(T)P." . $_POST['file_no'];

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
		$module   = new Module();
		$module   = $module->first('link', $link);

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
			  		$input['col_9'] 	= $_POST['jilid_fail'];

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
			  		$input['col_2'] 	   = $_POST['tarikh_surat_sap'];
			  		$input['col_3'] 	   = $_POST['tarikh_terima_sap'];
			  		$input['col_4'] 	   = $_POST['tarikh_kuatkuasa_sap'];
			  		$input['col_5'] 	   = $_POST['tarikh_surat_kelulusan_penangguhan'];
			  		$input['col_6'] 	   = $_POST['tarikh_terima_surat_kelulusan_penangguhan'];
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

		$submodule  = new Submodule();
 		$submodules = $submodule->where('module_id', $module->id);

		$this->view('transaction/'. $link .'/edit', [
			'row'=>$data[0],
			'module'=>$module,
			'submodules'=>$submodules,
			'errors'=>$errors
		]);
	}
  //HRMIS || BPK
	public function record($link = null, $id = null)
	{
      $module = new Module();
      $module = $module->first('link', $link);

		  $transaction = new Transaction();
      $query       = "
                     SELECT
                        t.*,
                        p.id AS p_id,
                        p.name AS personnel_name,
                        p.file_no AS file_no,
                        p.mykad AS mykad,
                        p.penempatan,
                        p.mykad,
                        p.file_no,
                        g.name AS grade_name,
                        d.name AS department_name
                    FROM transactions t
                    LEFT JOIN personnels p ON p.personnel_id = t.personnel_id
                    LEFT JOIN grades g ON g.id = p.grade_id
                    LEFT JOIN departments d ON d.id = p.department_id
                    WHERE t.id = $id;
                    ";
      $result = $transaction->describe($query);

      $status         = $result[0]->status;
      $user_id        = $result[0]->user_id;
      $transaction_id = $result[0]->transaction_id;
      $tarikh_hrmis   = $result[0]->tarikh_hrmis;
      $tarikh_bpk     = $result[0]->tarikh_bpk;

      $file     = new File();
      $prevFileData = $file->query("select * from files where transaction_id = :transaction_id order by tarikh_disediakan desc limit 1",['transaction_id'=>$transaction_id]);
      $prevFileData = isset($prevFileData[0]) ? $prevFileData[0] : [];

      $tarikh_selesai_proses = "0000-00-00"; // Default value in case it's not set or is null

      if (isset($prevFileData->tarikh_selesai_proses) && $prevFileData->tarikh_selesai_proses !== "0000-00-00") {

            $tarikh_selesai_proses = $prevFileData->tarikh_selesai_proses;

      }

      if ($status !== "Belum Rekod") {
          // Redirect and pass a custom message
          $this->redirect('access_denied', ['message' => 'Transaksi belum selesai.']);
      }

      if(count($_POST) > 0)
 		  {
          $this->to_record($id, $tarikh_selesai_proses, $tarikh_bpk, $tarikh_hrmis);
 		  }

      $data['row']    = $result[0];
      $data['module'] = $module;

		  $this->view('transaction/record', [
			     'data'=>$data,
		  ]);
	 }

  public function downloadExcel($id)
  {
      $user    = new User();
      $userIDs = $this->getUsersIDs($user);

      $transaction = new Transaction();

      // Date filtering (same as before)
       if (isset($_GET['date_start']) && isset($_GET['date_end'])) {
           $date_start = $_GET['date_start'];
           $date_end = $_GET['date_end'];
           $dateFilter = "
                         AND datetime >= '$date_start' AND datetime <= '$date_end'
                         ";
       } else {
           $year = date("Y");
           $dateFilter = "
                         AND YEAR(datetime) = $year
                         ";
       }

       // SQL query to fetch transaction data
       $query = "
                SELECT
                   t.id as t_id, t.datetime, t.submodule, t.kpi_1, t.kpi_2, t.kpi_3, t.kpi_4, t.transaction_id,
                   p.file_no, p.name as p_name,
                   m.link, m.name as m_name, m.id as m_id
                FROM transactions t
                LEFT JOIN personnels p ON t.personnel_id = p.personnel_id
                LEFT JOIN modules m ON t.module_id = m.id
                WHERE t.user_id in ($userIDs)
                AND t.module_id in ($id)
                $dateFilter
                ORDER BY t.id DESC
                ";

       $data = $transaction->describe($query);

       // Create a new Spreadsheet
       $spreadsheet = new Spreadsheet();
       $sheet = $spreadsheet->getActiveSheet();

       // Set the column headers for the Excel file
       $sheet->setCellValue('A1', 'Transaction ID')
           ->setCellValue('B1', 'Datetime')
           ->setCellValue('C1', 'Submodule')
           ->setCellValue('D1', 'KPI 1')
           ->setCellValue('E1', 'KPI 2')
           ->setCellValue('F1', 'KPI 3')
           ->setCellValue('G1', 'KPI 4')
           ->setCellValue('H1', 'Transaction ID')
           ->setCellValue('I1', 'File No')
           ->setCellValue('J1', 'Personnel Name')
           ->setCellValue('K1', 'Module Link')
           ->setCellValue('L1', 'Module Name');

       // Fill the data into the Excel file
       $row = 2; // Start from row 2 (after the headers)
       foreach ($data as $transaction) {
           $sheet->setCellValue('A' . $row, $transaction['t_id'])
               ->setCellValue('B' . $row, $transaction['datetime'])
               ->setCellValue('C' . $row, $transaction['submodule'])
               ->setCellValue('D' . $row, $transaction['kpi_1'])
               ->setCellValue('E' . $row, $transaction['kpi_2'])
               ->setCellValue('F' . $row, $transaction['kpi_3'])
               ->setCellValue('G' . $row, $transaction['kpi_4'])
               ->setCellValue('H' . $row, $transaction['transaction_id'])
               ->setCellValue('I' . $row, $transaction['file_no'])
               ->setCellValue('J' . $row, $transaction['p_name'])
               ->setCellValue('K' . $row, $transaction['link'])
               ->setCellValue('L' . $row, $transaction['m_name']);
           $row++;
       }

       // Set header for the response to tell the browser it's an Excel file
       header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
       header('Content-Disposition: attachment;filename="transactions_report.xlsx"');
       header('Cache-Control: max-age=0');

       // Write the Excel file to the output
       $writer = new Xlsx($spreadsheet);
       $writer->save('php://output');

       // Exit to prevent any further output
       exit();

  }
}
