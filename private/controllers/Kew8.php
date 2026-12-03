 <?php

/**
 *
 */
class Kew8 extends Controller
{

	public function editFile($id = null)
	{
	    $id = (int)$id;
	    $file = new File();
	    $query = "
	        SELECT
	            files.*,
	            modules.link
	        FROM files
	        LEFT JOIN transactions
	            ON files.transaction_id = transactions.transaction_id
	        LEFT JOIN modules
	            ON transactions.module_id = modules.id
	        WHERE files.id = $id;
	    ";
	    $data = $file->describe($query);
	    $data = $data[0];

	    $link = [];

			if (Auth::is_Admin()) {
			    $link['penyedia'] = ROOT . "/kew8/kemaskini/" . $data->link . "/" . $data->id . "?admin=1";
			    $link['penyemak'] = ROOT . "/kew8/semak/" . $data->link . "/" . $data->id . "?admin=1";
			    $link['pengesah'] = ROOT . "/kew8/sah/" . $data->link . "/" . $data->id . "?admin=1";
					$link['kewangan_1'] = ROOT . "/kew8/terima/" . $data->link . "/" . $data->id . "?admin=1";
			    $link['kewangan_2'] = ROOT . "/kew8/process/" . $data->link . "/" . $data->id . "?admin=1";
			}

	    if (!Auth::sector_w() && strtolower($data->penyedia_id) === strtolower(Auth::getUser_id()) && $data->tarikh_disemak === "0000-00-00") {
	        $link['default'] = ROOT . "/kew8/kemaskini/" . $data->link . "/" . $data->id;
	    } else if (!Auth::sector_w() && strtolower($data->penyemak_id) === strtolower(Auth::getUser_id()) && $data->tarikh_disahkan === "0000-00-00") {
	        $link['default'] = ROOT . "/kew8/semak/" . $data->link . "/" . $data->id;
	    } else if (!Auth::sector_w() && strtolower($data->pengesah_id) === strtolower(Auth::getUser_id()) && $data->tarikh_hantar_dari_s === "0000-00-00") {
	        $link['default'] = ROOT . "/kew8/sah/" . $data->link . "/" . $data->id;
	    } else if (Auth::sector_w() && Auth::penyemak() && $data->kuiri < 1 && $data->batal < 1 && $data->tarikh_selesai_proses == "0000-00-00") {
	        $link['default'] = ROOT . "/kew8/terima/" . $data->link . "/" . $data->id;
	    } else if (Auth::sector_w() && Auth::penyedia() && $data->pic_sektor_w_id == Auth::getUser_id() && ($data->kuiri < 1 || $data->batal < 1)) {
	        $link['default'] = ROOT . "/kew8/process/" . $data->link . "/" . $data->id;
	    } else {
	        $link['default'] = ROOT . "/access_denied";
	    }

	    return $link;
	}

	public function getTransactionData($transaction, $transaction_id_or_id)
	{
        // Build the SQL query
				$column = is_numeric($transaction_id_or_id) ? 'id' : 'transaction_id';

        $query = "
            SELECT
                transactions.*,
                modules.link, modules.name AS module_name,
                personnels.name AS personnel_name
            FROM transactions
            LEFT JOIN personnels
                ON transactions.personnel_id = personnels.personnel_id
            LEFT JOIN modules
                ON transactions.module_id = modules.id
            WHERE transactions.$column in ('$transaction_id_or_id');
        ";

        // Execute the query and return the first result (assuming $transaction->describe() returns an array)
        $data = $transaction->describe($query);

        // Return the first element of the result set, or null if no data is found
        return isset($data[0]) ? $data[0] : null;
  }

	public function getFileData($file, $id)
	{
				// Build the SQL query
				$query = "
						SELECT
								files.*,
								penyedia.name AS penyedia_name,
								penyedia.user_id AS penyedia_id,
								penyemak.name AS penyemak_name,
								penyemak.user_id AS penyemak_id,
								pengesah.name AS pengesah_name,
								pengesah.user_id AS pengesah_id,
								pic_sektor_w.name AS pic_sektor_w_name,
								pic_sektor_w.user_id AS pic_sektor_w_id,
								modules.link,
								transactions.submodule,
								transactions.datetime,
								transactions.tarikh_dokumen_lengkap,
								personnels.name AS personnel_name
						FROM files
						LEFT JOIN transactions
								ON files.transaction_id = transactions.transaction_id
						LEFT JOIN personnels
								ON transactions.personnel_id = personnels.personnel_id
						LEFT JOIN modules
								ON transactions.module_id = modules.id
						LEFT JOIN users AS penyedia
								ON files.penyedia_id = penyedia.user_id
						LEFT JOIN users AS penyemak
								ON files.penyemak_id = penyemak.user_id
						LEFT JOIN users AS pengesah
								ON files.pengesah_id = pengesah.user_id
						LEFT JOIN users AS pic_sektor_w
								ON files.pic_sektor_w_id = pic_sektor_w.user_id
						WHERE files.id = $id
				";

				// Execute the query and return the first result (assuming $transaction->describe() returns an array)
				$data = $file->describe($query);

				// Return the first element of the result set, or null if no data is found
				return isset($data[0]) ? $data[0] : null;
	}

	public function add($link = null, $id = null)
	{
		 if(!Auth::logged_in())
		 {
				 $this->redirect('/login');
		 }

			if(Auth::sector_w() || Auth::pengesah())
			{
					$this->redirect('access_denied');
			}

			$items    = array();

			$transaction = new Transaction();
			$transactionData = $this->getTransactionData($transaction, $id);

			$transaction_id = $transactionData->transaction_id;

			if ($transactionData->tarikh_dokumen_lengkap === "0000-00-00")
			{
					$this->redirect('access_denied/index?message=Dokumen+untuk+transaksi+ini+masih+belum+lengkap');
			}

			$allowedStatuses = ["Belum Sediakan", "Kuiri"];

			if (!in_array($transactionData->status, $allowedStatuses)) {
					$message = urlencode('Kew. 8 telah wujud untuk transaksi ini');
					$this->redirect('access_denied/index?message=' . $message);
			}

			$user     = new User();
			$penyemak = $user->query("select * from users where sector_id not in (0,2) and role_id not in (1)");

			$penyelia = Auth::get_penyelia();

			$file     = new File();
			$prevFileData = $file->query("select * from files where transaction_id = :transaction_id order by tarikh_disediakan asc limit 1",['transaction_id'=>$transaction_id]);
			$prevFileData = isset($prevFileData[0]) ? $prevFileData[0] : [];

			if(count($_POST) > 0)
			{
					$this->addKew8($link, $transactionData, $transaction_id, $id, $prevFileData);
			}

			$data['transaction'] = $transactionData;
			$data['prevFile'] = $prevFileData;

		$this->view('kew8/add', [
			'data'=>$data,
			'penyemak'=>$penyemak,
			'penyelia'=>$penyelia
		]);

	}

	public function addKew8($link, $transactionData, $transaction_id, $id = null, $prevFileData)
	{
		  if(!Auth::logged_in())
		  {
				$this->redirect('/login');
			}

			$_POST['file_id']        = "KEW" . rand();
			$_POST['transaction_id'] = $transaction_id;

			$file = new File();

			if(isset($prevFileData) && $prevFileData)
			{
					$_POST['pic_sektor_w_id']        = $prevFileData->pic_sektor_w_id;
					$_POST['tarikh_terima_kewangan'] = $prevFileData->tarikh_terima_kewangan;
					$_POST['tarikh_agihan_fail']     = $prevFileData->tarikh_agihan_fail;
			}

			$file->insert($_POST);

			$mail  = new Mail();

			$_POST['recipient_id'] = $_POST['penyemak_id'];
			$_POST['post'] = "Kew. 8 telah disediakan";
			$_POST['date'] = $_POST['tarikh_disediakan'];

			$mail->insert($_POST);


			$tarikh_dokumen_lengkap = $transactionData->tarikh_dokumen_lengkap;
			$tarikh_disediakan      = (isset($prevFileData) && $prevFileData) ? $prevFileData->tarikh_disediakan : $_POST['tarikh_disediakan'];

			$start = new DateTime($tarikh_dokumen_lengkap);
			$end = new DateTime($tarikh_disediakan);

			$end->modify('+1 day');

			$interval = $end->diff($start);
			$days     = $interval->days;
			$period   = new DatePeriod($start, new DateInterval('P1D'), $end);
			$holiday  = new Holiday();
			$holidays = $holiday->findAll();

			foreach($holidays as $holiday)
			{
					$dates[] = $holiday->date;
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

			$to_add['kpi_5']  = $days;

			$transaction      = new Transaction();

			$to_add['status'] = 'Belum Semak';
			$transaction->update($id, $to_add);

	}

	public function kemaskini($link = null, $id = null)
	{
	    if (!Auth::logged_in()) {
	        $this->redirect('/login');
	    }

	    $isAdminMode = (isset($_GET['admin']) && $_GET['admin'] == '1' && Auth::is_Admin());

	    $file = new File();
	    $fileData = $this->getFileData($file, $id);
	    $file_id = $fileData->file_id;

	    $transaction_id = $fileData->transaction_id;

	    $transaction = new Transaction();
	    $transactionData = $this->getTransactionData($transaction, $transaction_id);

	    // Semak jika terdapat fail terdahulu (kes kuiri/batal) supaya pengiraan kpi_2 selari dengan addKew8
	    $prevFile = $file->query(
	        "select * from files where transaction_id = :transaction_id and id < :id order by id asc limit 1",
	        ['transaction_id' => $transaction_id, 'id' => $id]
	    );
	    $prevFileData = (isset($prevFile) && $prevFile) ? $prevFile[0] : null;

	    $user = new User();
	    $penyemak = $user->query("select * from users where sector_id not in (0,2) and role_id not in (1)");

	    if (count($_POST) > 0) {
	        $isAdminPost = !empty($_POST['is_admin_mode']);
	        $isAdmin = ($isAdminMode || $isAdminPost);
	        unset($_POST['is_admin_mode']);

	        $file = new File();
	        $file->update($id, $_POST);

	        // Pengiraan kpi_2 (dijalankan untuk kedua-dua pengguna biasa & pentadbir)
	            $tarikh_dokumen_lengkap = $transactionData->tarikh_dokumen_lengkap;
	            $tarikh_disediakan      = (isset($prevFileData) && $prevFileData) ? $prevFileData->tarikh_disediakan : $_POST['tarikh_disediakan'];

	            $start = new DateTime($tarikh_dokumen_lengkap);
	            $end   = new DateTime($tarikh_disediakan);

	            $end->modify('+1 day');

	            $interval = $end->diff($start);
	            $days     = $interval->days;
	            $period   = new DatePeriod($start, new DateInterval('P1D'), $end);
	            $holiday  = new Holiday();
	            $holidays = $holiday->findAll();

	            $dates = [];
	            if ($holidays) {
	                foreach ($holidays as $holiday) {
	                    $dates[] = $holiday->date;
	                }
	            }

	            foreach ($period as $dt) {
	                $curr = $dt->format('D');
	                // tolak jika Sabtu atau Ahad
	                if ($curr == 'Sat' || $curr == 'Sun') {
	                    $days--;
	                } elseif (in_array($dt->format('Y-m-d'), $dates)) {
	                    $days--;
	                }
	            }

	            $to_add['kpi_5'] = $days;

	        $transaction = new Transaction();
	        $transaction->update($transactionData->id, $to_add);

	        // Hanya kemaskini/hantar emel jika BUKAN mod pentadbir
	        if (!$isAdmin) {
	            $mail = new Mail();

	            $query = "update mails set recipient_id = :recipient_id where file_id in ('$file_id') and post in ('Kew. 8 telah disediakan')";
	            $array['recipient_id'] = $_POST['penyemak_id'];

	            $mail->query($query, $array);
	        }

	        // Muat semula data terkini untuk paparan
	        $fileData = $this->getFileData($file, $id);
	        $transactionData = $this->getTransactionData($transaction, $transaction_id);
	    }

	    $data['transaction'] = $transactionData;
	    $data['file'] = $fileData;

	    $this->view('kew8/kemaskini', [
	        'penyemak'    => $penyemak,
	        'data'        => $data,
	        'isAdminMode' => $isAdminMode,
	    ]);
	}

	public function semak($link = null, $id = null)
	{
		if(!Auth::logged_in())
		{
			$this->redirect('/login');
		}

		$file    = new File();
		$fileData = $this->getFileData($file, $id);

		$penyedia_id    = $fileData->penyedia_id;
		$file_id        = $fileData->file_id;
		$transaction_id = $fileData->transaction_id;

		$transaction = new Transaction();
		$transactionData = $this->getTransactionData($transaction, $transaction_id);

		$user     = new User();
		$pengesah = $user->query("select * from users where sector_id not in (0,2) and role_id in (3)");

		$getpenyelia = Auth::get_penyelia();
		$penyelia  = $user->first('user_id', $getpenyelia['id']);

		if(count($_POST) > 0)  {
				$this->semakKew8($transaction_id, $id, $file_id, $penyedia_id);
		}

		$data['transaction'] = $transactionData;
		$data['file'] = $fileData;


		$this->view('kew8/semak', [
			'pengesah'=>$pengesah,
			'data'=>$data,
			'penyelia'=>$penyelia
		]);
	}

	public function semakKew8($transaction_id, $id, $file_id, $penyedia_id)
	{
	    if (!Auth::logged_in()) {
	        $this->redirect('/login');
	    }

	    $isAdminMode = (isset($_GET['admin']) && $_GET['admin'] == '1' && Auth::is_Admin());
	    $isAdminPost = !empty($_POST['is_admin_mode']);
	    unset($_POST['is_admin_mode']);

	    $file = new File();
	    $file->update($id, $_POST);

	    // Hanya hantar emel dan tetapkan semula status jika BUKAN mod pentadbir
	    if (!$isAdminMode && !$isAdminPost) {
	        $mail = new Mail();
	        $mail->query("delete from mails where post in ('Kew. 8 telah disemak') and file_id = :file_id", ['file_id' => $file_id]);
	        $recipients = array($_POST['pengesah_id'], $penyedia_id);

	        foreach ($recipients as $recipient) {
	            $value['transaction_id'] = $transaction_id;
	            $value['file_id']        = $file_id;
	            $value['recipient_id']   = $recipient;
	            $value['post']           = "Kew. 8 telah disemak";

	            $mail = new Mail();
	            $mail->insert($value);
	        }

	        $transaction = new Transaction();
	        $query = "update transactions set status = :status where transaction_id = :transaction_id";
	        $array['status'] = "Belum Hantar";
	        $array['transaction_id'] = $transaction_id;
	        $transaction->query($query, $array);
	    }
	}

	public function sah($link = null, $id = null)
	{
			if (!Auth::logged_in()) {
					$this->redirect('/login');
			}

			$isAdminMode = (isset($_GET['admin']) && $_GET['admin'] == '1' && Auth::is_Admin());

			$file = new File();
			$fileData = $this->getFileData($file, $id);

			$file_id        = $fileData->file_id;
			$transaction_id = $fileData->transaction_id;
			$penyemak_id    = $fileData->penyemak_id;
			$penyedia_id    = $fileData->penyedia_id;

			$transaction = new Transaction();
			$transactionData = $this->getTransactionData($transaction, $transaction_id);

			if (count($_POST) > 0) {
					$this->sahKew8($transactionData, $id, $link, $fileData, $file_id, $penyemak_id, $penyedia_id, $transaction_id);

					// Muat semula data terkini selepas dikemaskini
					$fileData = $this->getFileData($file, $id);
					$transactionData = $this->getTransactionData($transaction, $transaction_id);
			}

			$data['transaction'] = $transactionData;
			$data['file'] = $fileData;

			$this->view('kew8/sah', [
					'data'        => $data,
					'isAdminMode' => $isAdminMode,
			]);
	}

	public function sahKew8($transactionData, $id, $link = null, $fileData, $file_id, $penyemak_id, $penyedia_id, $transaction_id)
	{
	    if (!Auth::logged_in()) {
	        $this->redirect('/login');
	    }

	    $isAdminMode = (isset($_GET['admin']) && $_GET['admin'] == '1' && Auth::is_Admin());
	    $isAdminPost = !empty($_POST['is_admin_mode']);
	    $isAdmin = ($isAdminMode || $isAdminPost);

	    if (isset($_POST['sah'])) {
	        $tarikh_dokumen_lengkap = $transactionData->tarikh_dokumen_lengkap;
	        $tarikh_kelulusan_cuti  = $transactionData->col_2;
	        $tarikh_kelulusan_sara  = $transactionData->col_3; // kelulusan persaraan

	        $tarikh_disediakan = $fileData->tarikh_disediakan;

	        if ($link === "prestasi") {
	            if ($transactionData->submodule === "PGT") {
	                $start = new DateTime($tarikh_disediakan);
	            } else {
	                $start = new DateTime($tarikh_dokumen_lengkap);
	            }
	        } elseif ($link === "elaun_kemudahan_lain" || $link === "cuti") {
	            if ($transactionData->submodule === "Cuti Belajar") {
	                $start = new DateTime($tarikh_dokumen_lengkap);
	            } else {
	                $start = new DateTime($tarikh_kelulusan_cuti);
	            }
	        } elseif ($link === "penamatan_perkhidmatan") {
	            if ($transactionData->submodule === "Persaraan Pilihan" || $transactionData->submodule === "Persaraan ASK") {
	                $start = new DateTime($tarikh_kelulusan_sara);
	            } else {
	                $start = new DateTime($tarikh_dokumen_lengkap);
	            }
	        } else {
	            $start = new DateTime($tarikh_dokumen_lengkap);
	        }

	        $end = new DateTime($_POST['tarikh_disahkan']);
	        $end->modify('+1 day');

	        $interval = $end->diff($start);
	        $days     = $interval->days;
	        $period   = new DatePeriod($start, new DateInterval('P1D'), $end);
	        $holiday  = new Holiday();
	        $holidays = $holiday->findAll();

	        $dates = [];
	        if ($holidays) {
	            foreach ($holidays as $holiday) {
	                $dates[] = $holiday->date;
	            }
	        }

	        foreach ($period as $dt) {
	            $curr = $dt->format('D');
	            // tolak jika Sabtu atau Ahad
	            if ($curr == 'Sat' || $curr == 'Sun') {
	                $days--;
	            } elseif (in_array($dt->format('Y-m-d'), $dates)) {
	                $days--;
	            }
	        }

	        $fileItems['tarikh_disahkan'] = $_POST['tarikh_disahkan'];
	        $fileItems['kpi_3'] = $days;

	        $file = new File();
	        $file->update($id, $fileItems);

	        $transaction = new Transaction();
	        $transaction->update($transactionData->id, $fileItems);

	        // Hanya ubah status transaksi & hantar emel jika BUKAN mod pentadbir
	        if (!$isAdmin) {
	            $kategori = $fileData->kategori;

	            if ($kategori === "Rekod") {
	                $transaction = new Transaction();
	                $query = "update transactions set status = :status where transaction_id = :transaction_id";
	                $array['status'] = "Belum Rekod";
	                $array['transaction_id'] = $transaction_id;
	                $transaction->query($query, $array);
	            }

	            $mail = new Mail();
	            $mail->query("delete from mails where post in ('Kew. 8 telah disahkan') and file_id = :file_id", ['file_id' => $file_id]);

	            $recipients = array($penyemak_id, $penyedia_id);

	            foreach ($recipients as $recipient) {
	                $mail_items['transaction_id'] = $transaction_id;
	                $mail_items['file_id']        = $file_id;
	                $mail_items['recipient_id']   = $recipient;
	                $mail_items['post']           = "Kew. 8 telah disahkan";

	                $mail = new Mail();
	                $mail->insert($mail_items);
	            }
	        }
	    }

	    if (isset($_POST['hantar'])) {
	        $fileItems['tarikh_hantar_dari_s'] = date("Y-m-d");

	        $file = new File();
	        $file->update($id, $fileItems);

	        // Hanya hantar emel & ubah status transaksi jika BUKAN mod pentadbir
	        if (!$isAdmin) {
	            $mail = new Mail();
	            $mail->query("delete from mails where post in ('Kew. 8 telah dihantar') and file_id = :file_id", ['file_id' => $file_id]);

	            $file = new File();
	            $prevFileData = $file->query("select * from files where transaction_id = :transaction_id order by tarikh_disediakan asc limit 1", ['transaction_id' => $transaction_id]);

	            $user = new User();
	            $users = $user->query("select * from users where sector_id in (2) and role_id not in (1)");

	            $sector_w_users = [];
	            if ($users) {
	                foreach ($users as $user) {
	                    $sector_w_users[] = $user->user_id;
	                }
	            }

	            $sector_s_users = array($penyemak_id, $penyedia_id);

	            if (isset($prevFileData) && $prevFileData) {
	                $pic_sektor_w[] = $prevFileData[0]->pic_sektor_w_id;
	                $recipients = array_merge($sector_s_users, $sector_w_users, $pic_sektor_w);
	            } else {
	                $recipients = array_merge($sector_w_users, $sector_s_users);
	            }

	            foreach ($recipients as $recipient) {
	                $mail = new Mail();
	                $mail_items['transaction_id'] = $transaction_id;
	                $mail_items['file_id']        = $file_id;
	                $mail_items['recipient_id']   = $recipient;
	                $mail_items['post']           = "Kew. 8 telah dihantar";

	                $mail->insert($mail_items);
	            }

	            $transaction = new Transaction();
	            $query = "update transactions set status = :status where transaction_id = :transaction_id";

	            if (isset($prevFileData[0]->pic_sektor_w_id) && !empty($prevFileData[0]->pic_sektor_w_id)) {
	                $array['status'] = "Diagihkan";
	            } else {
	                $array['status'] = "Dihantar";
	            }

	            $array['transaction_id'] = $transaction_id;
	            $transaction->query($query, $array);
	        }
	    }
	}

	public function terima($link = null, $id = null)
	{
		if(!Auth::logged_in())
		{
			$this->redirect('/login');
		}

		$file  = new File();
		$fileData = $this->getFileData($file, $id);

		$file_id = $fileData->file_id;
		$transaction_id = $fileData->transaction_id;

		$transaction = new Transaction();
		$transactionData = $this->getTransactionData($transaction, $transaction_id);

		$user      = new User();
		$pic_sektor_w   = $user->query("select * from users where sector_id in (2) and role_id in (1)");

		if(count($_POST) > 0)
		{
			$file   = new File();
			$file->update($id, $_POST);

			$this->agihFail($transaction_id, $file_id);

		 }

		 $data['transaction'] = $transactionData;
		 $data['file'] = $fileData;

		$this->view('kew8/terima', [
			'data'=>$data,
			'pic_sektor_w'=>$pic_sektor_w
		]);
	}

	public function agihFail($transaction_id, $file_id)
	{
	    if (!Auth::logged_in()) {
	        $this->redirect('/login');
	    }

	    $isAdmin = Auth::is_Admin() && ((isset($_GET['admin']) && $_GET['admin'] == '1') || !empty($_POST['is_admin_mode']));

	    // Hanya hantar emel dan kemaskini status transaksi jika BUKAN mod pentadbir
	    if (!$isAdmin) {
	        if ($_POST['tarikh_agihan_fail'] != "0000-00-00" && !empty($_POST['pic_sektor_w_id'])) {
	            $mail = new Mail();
	            $mail->query("delete from mails where post in ('Kew. 8 telah diagihkan') and file_id = :file_id", ['file_id' => $file_id]);

	            $mail = new Mail();

	            $mail_items['transaction_id'] = $transaction_id;
	            $mail_items['file_id']        = $file_id;
	            $mail_items['recipient_id']   = $_POST['pic_sektor_w_id'];
	            $mail_items['post']           = "Kew. 8 telah diagihkan";

	            $mail->insert($mail_items);

	            $transaction = new Transaction();
	            $query = "update transactions set status = :status where transaction_id = :transaction_id";
	            $array['status'] = "Diagihkan";
	            $array['transaction_id'] = $transaction_id;
	            $transaction->query($query, $array);
	        } else {
	            $transaction = new Transaction();
	            $query = "update transactions set status = :status where transaction_id = :transaction_id";
	            $array['status'] = "Diterima";
	            $array['transaction_id'] = $transaction_id;
	            $transaction->query($query, $array);
	        }
	    }
	}

	public function process($link = null, $id = null)
	{
	    if (!Auth::logged_in()) {
	        $this->redirect('/login');
	    }

	    $isAdminMode = (isset($_GET['admin']) && $_GET['admin'] == '1' && Auth::is_Admin());

	    $file = new File();
	    $fileData = $this->getFileData($file, $id);

	    $file_id        = $fileData->file_id;
	    $transaction_id = $fileData->transaction_id;
	    $penyedia_id    = $fileData->penyedia_id;
	    $penyemak_id    = $fileData->penyemak_id;
	    $pengesah_id    = $fileData->pengesah_id;

	    $transaction = new Transaction();
	    $transactionData = $this->getTransactionData($transaction, $transaction_id);

	    if (count($_POST) > 0) {
	        $isAdminPost = !empty($_POST['is_admin_mode']);
	        $isAdmin = ($isAdminMode || $isAdminPost);
	        unset($_POST['is_admin_mode']);

	        if (isset($_POST['save'])) {
	            $file = new File();

	            $row['tarikh_kembali_fail']   = $_POST['tarikh_kembali_fail'];
	            $row['bulan_larian_gaji']     = $_POST['bulan_larian_gaji'];
	            $row['tarikh_selesai_proses'] = $_POST['tarikh_selesai_proses'];

	            $file->update($id, $row);

	            if ($_POST['tarikh_selesai_proses'] != "0000-00-00" && $_POST['tarikh_kembali_fail'] != "0000-00-00" && !empty($_POST['bulan_larian_gaji'])) {
	                $this->sendCompleteKew8($fileData, $file_id, $penyemak_id, $pengesah_id, $penyedia_id, $transaction_id, $isAdmin);
	            }
	        } else if (isset($_POST['kuiri'])) {
	            $this->kuiriKew8($id, $penyemak_id, $penyedia_id, $pengesah_id, $transaction_id, $file_id, $isAdmin);
	        } else if (isset($_POST['batal'])) {
	            $file = new File();

	            $_POST['batal'] = 1;
	            $_POST['status'] = 1;

	            $file->update($id, $_POST);

	            // Hanya hantar emel & ubah status transaksi jika BUKAN mod pentadbir
	            if (!$isAdmin) {
	                $mail = new Mail();

	                $user = new User();
	                $sector_w_user = $user->query("select * from users where sector_id in (2) and role_id not in (1)");

	                $sector_w_users = [];
	                if ($sector_w_user) {
	                    foreach ($sector_w_user as $sector_w) {
	                        $sector_w_users[] = $sector_w->user_id;
	                    }
	                }

	                $sector_s_users = array($penyemak_id, $penyedia_id, $pengesah_id);
	                $recipients = array_merge($sector_w_users, $sector_s_users);

	                foreach ($recipients as $recipient) {
	                    $mail = new Mail();

	                    $_POST['recipient_id']   = $recipient;
	                    $_POST['post']           = "Kew. 8 telah dibatalkan";
	                    $_POST['transaction_id'] = $transaction_id;
	                    $_POST['file_id']        = $file_id;

	                    $mail->insert($_POST);
	                }

	                $transaction = new Transaction();
	                $query = "update transactions set status = :status where transaction_id = :transaction_id";
	                $array['status'] = "Selesai";
	                $array['transaction_id'] = $transaction_id;
	                $transaction->query($query, $array);
	            }
	        }

	        // Muat semula data terkini selepas dikemaskini
	        $fileData = $this->getFileData($file, $id);
	        $transactionData = $this->getTransactionData($transaction, $transaction_id);
	    }

	    $data['transaction'] = $transactionData;
	    $data['file'] = $fileData;

	    $this->view('kew8/process', [
	        'data'        => $data,
	        'isAdminMode' => $isAdminMode,
	    ]);
	}

	public function kuiriKew8($id, $penyemak_id, $penyedia_id, $pengesah_id, $transaction_id, $file_id, $isAdmin = false)
	{
	    if (!Auth::logged_in()) {
	        $this->redirect('/login');
	    }

	    if (isset($_POST['kuiri'])) {
	        $file = new File();

	        $_POST['kuiri'] = 1;
	        $_POST['tarikh_kuiri'] = date('Y-m-d');

	        $file->update($id, $_POST);

	        // Hanya hantar emel & ubah status transaksi jika BUKAN mod pentadbir
	        if (!$isAdmin) {
	            $user = new User();
	            $sector_w_user = $user->query("select * from users where sector_id in (2) and role_id not in (1)");

	            $sector_w_users = [];
	            if ($sector_w_user) {
	                foreach ($sector_w_user as $sector_w) {
	                    $sector_w_users[] = $sector_w->user_id;
	                }
	            }

	            $mail = new Mail();
	            $mail->query("delete from mails where post in ('Kew. 8 telah dikuiri') and file_id = :file_id", ['file_id' => $file_id]);

	            $sector_s_users = array($penyemak_id, $penyedia_id, $pengesah_id);
	            $recipients = array_merge($sector_w_users, $sector_s_users);

	            foreach ($recipients as $recipient) {
	                $mail = new Mail();

	                $_POST['recipient_id']   = $recipient;
	                $_POST['post']           = "Kew. 8 telah dikuiri";
	                $_POST['transaction_id'] = $transaction_id;
	                $_POST['file_id']        = $file_id;

	                $mail->insert($_POST);
	            }

	            $transaction = new Transaction();
	            $query = "update transactions set status = :status where transaction_id = :transaction_id";
	            $array['status'] = "Kuiri";
	            $array['transaction_id'] = $transaction_id;
	            $transaction->query($query, $array);
	        }
	    }
	}

	public function sendCompleteKew8($fileData, $file_id, $penyemak_id, $pengesah_id, $penyedia_id, $transaction_id, $isAdmin = false)
	{
	    if (!Auth::logged_in()) {
	        $this->redirect('/login');
	    }

	    $file = new File();

	    $prevFileData = $file->query("select * from files where transaction_id = :transaction_id and kuiri in ('1')", ['transaction_id' => $transaction_id]);
	    $prevFileData = isset($prevFileData[0]) ? $prevFileData[0] : [];

	    if (isset($prevFileData) && $prevFileData) {
	        $query = "update files set status = :status where transaction_id = :transaction_id";

	        $array['status'] = 1;
	        $array['transaction_id'] = $transaction_id;
	        $file->query($query, $array);
	    }

	    // Hanya hantar emel & ubah status transaksi jika BUKAN mod pentadbir
	    if (!$isAdmin) {
	        $mail = new Mail();
	        $mail->query("delete from mails where post in ('Kew. 8 telah selesai') and file_id = :file_id", ['file_id' => $file_id]);

	        $user = new User();
	        $sector_w_user = $user->query("select * from users where sector_id in (2) and role_id not in (1)");

	        $w_users = [];
	        if ($sector_w_user) {
	            foreach ($sector_w_user as $sector_w) {
	                $w_users[] = $sector_w->user_id;
	            }
	        }

	        $sector_s_users = array($penyemak_id, $pengesah_id, $penyedia_id);
	        $recipients = array_merge($w_users, $sector_s_users);

	        foreach ($recipients as $recipient) {
	            $mail = new Mail();

	            $mail_items['recipient_id']   = $recipient;
	            $mail_items['transaction_id'] = $transaction_id;
	            $mail_items['file_id']        = $file_id;
	            $mail_items['post']           = 'Kew. 8 telah selesai';

	            $mail->insert($mail_items);
	        }

	        $transaction = new Transaction();
	        $query = "update transactions set status = :status where transaction_id = :transaction_id";
	        $array['status'] = "Belum Rekod";
	        $array['transaction_id'] = $transaction_id;
	        $transaction->query($query, $array);
	    }
	}

}
