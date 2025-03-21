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
  		else{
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

    private function getTransactionData($transaction, $userIDs, $limit, $offset, $status)
    {
        $query = "
                  SELECT
                      t.id AS id, t.submodule AS submodule, t.datetime AS datetime, t.user_id AS user_id,
                      t.transaction_id AS transaction_id, t.tarikh_dokumen_lengkap AS tarikh_dokumen_lengkap,
                      t.tarikh_hrmis AS tarikh_hrmis, t.tarikh_bpk AS tarikh_bpk,
                      p.name AS name, p.mykad AS mykad, p.file_no AS file_no,
                      m.link
                  FROM transactions t
                  LEFT JOIN personnels p ON t.personnel_id = p.personnel_id
                  LEFT JOIN modules m ON t.module_id = m.id
                  WHERE t.user_id IN ($userIDs)
                  AND t.status IN ('$status')
                  ORDER BY t.id DESC
                  LIMIT $limit OFFSET $offset
        ";

        $data  = $transaction->describe($query);

        return $data;

    }

    private function getTransactionandFileData($transaction, $userIDs, $limit, $offset, $status, $tarikh)
    {
       $query = "
                SELECT
                   t.id AS t_id,
                   t.submodule AS submodule,
                   t.datetime AS datetime,
                   t.user_id AS user_id,
                   t.transaction_id AS transaction_id,
                   t.tarikh_dokumen_lengkap AS tarikh_dokumen_lengkap,
                   p.name AS name,
                   p.mykad AS mykad,
                   p.file_no AS file_no,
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
                    modules m ON t.module_id = m.id
                LEFT JOIN
                    files f ON t.transaction_id = f.transaction_id AND f.$tarikh = '0000-00-00'
                WHERE
                    t.user_id IN ($userIDs)
                    AND t.status IN ('$status')
                    AND f.$tarikh = '0000-00-00'
                ORDER BY
                    t.id DESC
                LIMIT $limit OFFSET $offset
               ";

          $data  = $transaction->describe($query);

          return $data;

    }

    public function belum_sediakan()
    {
        // Step 1: If the form has been submitted (POST request)
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['checkbox']) && !empty($_POST['checkbox'])) {
            // Process the form data

            $user    = new User();
            $userIDs = $this->getUsersIDs($user);

            $transaction = new Transaction();
            $limit       = 10;
            $pager       = new Pager($limit);
            $offset      = $pager->offset;

            $status = "Belum Sediakan";
            $data  = $this->getTransactionData($transaction, $userIDs, $limit, $offset, $status);

            $user     = new User();
            $penyemak = $user->query("select * from users where sector_id = :sector_id and role_id not in (1) and user_id != :current_uID", [
                'sector_id'=>Auth::getSector_id(),
                'current_uID'=>Auth::getUser_id(),
            ]);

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

        // Step 3: Show the updated page after the redirection (GET request)
        $user    = new User();
        $userIDs = $this->getUsersIDs($user);

        $transaction = new Transaction();
        $limit       = 10;
        $pager       = new Pager($limit);
        $offset      = $pager->offset;

        $status = "Belum Sediakan";
        $data  = $this->getTransactionData($transaction, $userIDs, $limit, $offset, $status);

        $penyemak = $user->query("select * from users where sector_id = :sector_id and role_id not in (1) and user_id != :current_uID", [
            'sector_id'=>Auth::getSector_id(),
            'current_uID'=>Auth::getUser_id(),
        ]);

        $this->view('status/belum_sediakan', [
            'rows'=>$data,
            'pager'=>$pager,
            'penyemak'=>$penyemak
        ]);
    }

    public function belum_semak()
    {
        // Step 1: If the form has been submitted (POST request)
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['checkbox']) && !empty($_POST['checkbox'])) {
            // Process the form data

            // Process the selected checkboxes (i.e., the transactions to be marked as "semak")
            $ids = $_POST['checkbox'];

            foreach ($ids as $id) {
                // Fetch the file data based on the checkbox selection
                $file = new File();
                $fileData = $file->first('id', $id);

                $transaction_id = $fileData->transaction_id;
                $penyedia_id    = $fileData->penyedia_id;
                $file_id        = $fileData->file_id;

                // Call the method to handle the "semak" action for the file
                $kew8 = new Kew8();
                $kew8->semakKew8($transaction_id, $id, $file_id, $penyedia_id);
            }

            // Step 2: After processing the form, redirect to prevent re-submission on page refresh
            // Redirect to the same page (GET request)
            header("Location: " . $_SERVER['REQUEST_URI']);
            exit(); // Prevent further code execution after redirect
        }

        // Step 3: Show the updated page after the redirection (GET request)
        $user    = new User();
        $userIDs = $this->getUsersIDs($user);

        $transaction = new Transaction();
        $limit       = 10;
        $pager       = new Pager($limit);
        $offset      = $pager->offset;

        $status = "Belum Semak";
        $tarikh = "tarikh_disemak";
        $data  = $this->getTransactionandFileData($transaction, $userIDs, $limit, $offset, $status, $tarikh);

        $user     = new User();
        $pengesah = $user->query("select * from users where sector_id = :sector_id and role_id in (3) and user_id != :current_uID", [
            'sector_id'=>Auth::getSector_id(),
            'current_uID'=>Auth::getUser_id(),
        ]);

        // Step 4: Display the updated data (after redirection)
        $this->view('status/belum_semak', [
            'rows'=>$data,
            'pager'=>$pager,
            'pengesah'=>$pengesah
        ]);
    }

    public function belum_hantar()
    {
        // Step 1: If the form has been submitted (POST request)
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['checkbox']) && !empty($_POST['checkbox'])) {
            // Process the selected checkboxes
            $ids = $_POST['checkbox'];

            foreach ($ids as $id) {
                // Fetch the file data based on the selected checkbox ID
                $file = new File();
                $fileData = $file->first('id', $id);

                $transaction_id = $fileData->transaction_id;
                $penyedia_id    = $fileData->penyedia_id;
                $penyemak_id    = $fileData->penyemak_id;
                $file_id        = $fileData->file_id;

                // Fetch transaction data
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

                // Call the 'sahKew8' method to handle the "sah" process
                $link = $transactionData->link;
                $kew8 = new Kew8();
                $kew8->sahKew8($transactionData, $id, $link, $fileData, $file_id, $penyemak_id, $penyedia_id, $transaction_id);
            }

            // Step 2: After processing the form, redirect to prevent re-submission on page refresh
            header("Location: " . $_SERVER['REQUEST_URI']);
            exit(); // Prevent further code execution after redirect
        }

        // Step 3: Fetch transaction and file data (after redirection, GET request)
        $user    = new User();
        $userIDs = $this->getUsersIDs($user);

        $transaction = new Transaction();
        $limit       = 10;
        $pager       = new Pager($limit);
        $offset      = $pager->offset;

        $status = "Belum Hantar";
        $tarikh = "tarikh_disahkan";
        $data  = $this->getTransactionandFileData($transaction, $userIDs, $limit, $offset, $status, $tarikh);

        // Step 4: Render the updated data after the GET request (page refresh)
        $this->view('status/belum_hantar', [
            'rows'=>$data,
            'pager'=>$pager,
        ]);
    }

    public function disahkan()
    {
        // Step 1: If the form has been submitted (POST request)
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['checkbox']) && !empty($_POST['checkbox'])) {
            // Process the selected checkboxes
            $ids = $_POST['checkbox'];

            foreach ($ids as $id) {
                // Fetch the file data based on the selected checkbox ID
                $file = new File();
                $fileData = $file->first('id', $id);

                $transaction_id = $fileData->transaction_id;
                $penyedia_id    = $fileData->penyedia_id;
                $penyemak_id    = $fileData->penyemak_id;
                $file_id        = $fileData->file_id;

                // Fetch transaction data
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

                // Call the 'sahKew8' method to handle the "sah" process
                $link = $transactionData->link;
                $kew8 = new Kew8();
                $kew8->sahKew8($transactionData, $id, $link, $fileData, $file_id, $penyemak_id, $penyedia_id, $transaction_id);
            }

            // Step 2: After processing the form, redirect to prevent re-submission on page refresh
            header("Location: " . $_SERVER['REQUEST_URI']);
            exit(); // Prevent further code execution after redirect
        }

        // Step 3: Fetch transaction and file data (after redirection, GET request)
        $user    = new User();
        $userIDs = $this->getUsersIDs($user);

        $transaction = new Transaction();
        $limit       = 10;
        $pager       = new Pager($limit);
        $offset      = $pager->offset;

        $status = "Belum Hantar";
        $tarikh = "tarikh_hantar_dari_s";
        $data  = $this->getTransactionandFileData($transaction, $userIDs, $limit, $offset, $status, $tarikh);

        // Step 4: Render the updated data after the GET request (page refresh)
        $this->view('status/disahkan', [
            'rows'=>$data,
            'pager'=>$pager,
        ]);
    }

    public function dalam_tindakan()
    {
        $user    = new User();
        $userIDs = $this->getUsersIDs($user);

        $transaction = new Transaction();
        $limit       = 10;
        $pager       = new Pager($limit);
        $offset      = $pager->offset;

        $array['status'] = "'Dihantar', 'Diterima', 'Diagihkan'";

        $query = "
          SELECT
            t.id AS id, t.submodule AS submodule, t.datetime AS datetime, t.user_id AS user_id,
            t.transaction_id AS transaction_id, t.tarikh_dokumen_lengkap AS tarikh_dokumen_lengkap,
            p.name AS name, p.mykad AS mykad, p.file_no AS file_no,
            m.link
          FROM transactions t
          LEFT JOIN personnels p ON t.personnel_id = p.personnel_id
          LEFT JOIN modules m ON t.module_id = m.id
          WHERE t.user_id IN ($userIDs)
          AND t.status IN ({$array['status']})
          ORDER BY t.id DESC
          LIMIT $limit OFFSET $offset
          ";

        $data  = $transaction->describe($query);

        // Step 4: Render the updated data after the GET request (page refresh)
        $this->view('status/dalam_tindakan', [
           'rows'=>$data,
           'pager'=>$pager,
       ]);

    }

    public function dihantar()
    {
        // Step 1: If the form has been submitted (POST request)
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['checkbox']) && !empty($_POST['checkbox']))
        {
             // Process the selected checkboxes
             $ids = $_POST['checkbox'];

             foreach ($ids as $id) {
                  $file = new File();
                  $file->update($id, $_POST);

                  $transaction = new Transaction();

                  $id = $_POST['t_id'];
                  $array['status'] = "Diterima";
                  $transaction->update($id, $array);
             }

             // Step 2: After processing the form, redirect to prevent re-submission on page refresh
             header("Location: " . $_SERVER['REQUEST_URI']);
             exit(); // Prevent further code execution after redirect
        }

        $transaction = new Transaction();
        $limit       = 10;
        $pager       = new Pager($limit);
        $offset      = $pager->offset;

        $query = "
                 SELECT
                    t.id AS t_id, t.submodule AS submodule, t.datetime AS datetime, t.user_id AS user_id,
                    t.transaction_id AS transaction_id, t.tarikh_dokumen_lengkap AS tarikh_dokumen_lengkap,
                    p.name AS name, p.mykad AS mykad, p.file_no AS file_no,
                    m.link,
                    f.tarikh_hantar_dari_s AS tarikh_hantar_dari_s,
                    f.id AS id
                 FROM transactions t
                 LEFT JOIN personnels p ON t.personnel_id = p.personnel_id
                 LEFT JOIN modules m ON t.module_id = m.id
                 LEFT JOIN files f ON t.transaction_id = f.transaction_id
                 WHERE t.status IN ('Dihantar')
                 AND f.kategori IN ('Tindakan Sektor W')
                 AND f.kuiri < 1
                 ORDER BY t.id DESC
                 LIMIT $limit OFFSET $offset
                 ";

        $data  = $transaction->describe($query);

        // Step 4: Render the updated data after the GET request (page refresh)
        $this->view('status/dihantar', [
           'rows'=>$data,
           'pager'=>$pager,
       ]);

    }

    public function diterima()
    {
        // Step 1: If the form has been submitted (POST request)
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['checkbox']) && !empty($_POST['checkbox']))
        {
             // Process the selected checkboxes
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

             // Step 2: After processing the form, redirect to prevent re-submission on page refresh
             header("Location: " . $_SERVER['REQUEST_URI']);
             exit(); // Prevent further code execution after redirect
        }

        $transaction = new Transaction();
        $limit       = 10;
        $pager       = new Pager($limit);
        $offset      = $pager->offset;

        $query = "
                 SELECT
                    t.id AS t_id, t.submodule AS submodule, t.datetime AS datetime, t.user_id AS user_id,
                    t.transaction_id AS transaction_id, t.tarikh_dokumen_lengkap AS tarikh_dokumen_lengkap,
                    p.name AS name, p.mykad AS mykad, p.file_no AS file_no,
                    m.link,
                    f.tarikh_hantar_dari_s AS tarikh_hantar_dari_s, f.tarikh_terima_kewangan AS tarikh_terima_kewangan,
                    f.id AS id
                 FROM transactions t
                 LEFT JOIN personnels p ON t.personnel_id = p.personnel_id
                 LEFT JOIN modules m ON t.module_id = m.id
                 LEFT JOIN files f ON t.transaction_id = f.transaction_id
                 WHERE t.status IN ('Diterima')
                 AND f.kategori IN ('Tindakan Sektor W')
                 AND f.kuiri < 1
                 ORDER BY t.id DESC
                 LIMIT $limit OFFSET $offset
                 ";

        $data  = $transaction->describe($query);

        $user     = new User();
        $pic_sektor_w = $user->query("select * from users where sector_id = :sector_id and role_id in (1)", [
            'sector_id'=>Auth::getSector_id(),
        ]);


        // Step 4: Render the updated data after the GET request (page refresh)
        $this->view('status/diterima', [
           'rows'=>$data,
           'pager'=>$pager,
           'pic_sektor_w'=>$pic_sektor_w
       ]);

    }

    public function diagihkan()
    {
        // Step 1: If the form has been submitted (POST request)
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

        $query = "
               SELECT
                  t.id AS t_id, t.submodule AS submodule, t.datetime AS datetime, t.user_id AS user_id,
                  t.transaction_id AS transaction_id, t.tarikh_dokumen_lengkap AS tarikh_dokumen_lengkap,
                  p.name AS name, p.mykad AS mykad, p.file_no AS file_no,
                  m.link,
                  f.tarikh_hantar_dari_s AS tarikh_hantar_dari_s,
                  f.tarikh_terima_kewangan AS tarikh_terima_kewangan,
                  f.tarikh_agihan_fail AS tarikh_agihan_fail,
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
               AND f.tarikh_selesai_proses IN ('0000-00-00')
               AND f.kuiri < 1
               ORDER BY t.id DESC
               LIMIT $limit OFFSET $offset
               ";

        $data  = $transaction->describe($query);

        // Step 4: Render the updated data after the GET request (page refresh)
        $this->view('status/diagihkan', [
           'rows'=>$data,
           'pager'=>$pager,
         ]);

    }

    public function kembali_fail()
    {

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
             AND f.tarikh_selesai_proses NOT IN ('0000-00-00')
             AND f.tarikh_kembali_fail IN ('0000-00-00')
             AND f.kuiri < 1
             ORDER BY t.id DESC
             LIMIT $limit OFFSET $offset
             ";

             $data  = $transaction->describe($query);

        // Step 4: Render the updated data after the GET request (page refresh)
        $this->view('status/kembali_fail', [
            'rows'=>$data,
            'pager'=>$pager,
        ]);

    }

    public function kuiri()
    {
      if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['checkbox']) && !empty($_POST['checkbox']))
      {
          // Process the selected checkboxes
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
         header("Location: " . $_SERVER['REQUEST_URI']);
         exit(); // Prevent further code execution after redirect
      }

        $transaction = new Transaction();
        $limit       = 10;
        $pager       = new Pager($limit);
        $offset      = $pager->offset;

        $query = "
               SELECT
                  t.id AS t_id, t.submodule AS submodule, t.datetime AS datetime, t.user_id AS user_id,
                  t.transaction_id AS transaction_id, t.tarikh_dokumen_lengkap AS tarikh_dokumen_lengkap,
                  p.name AS name, p.mykad AS mykad, p.file_no AS file_no,
                  m.link,
                  f.tarikh_hantar_dari_s AS tarikh_hantar_dari_s,
                  f.id AS id,
                  f.tarikh_kuiri AS tarikh_kuiri
               FROM transactions t
               LEFT JOIN personnels p ON t.personnel_id = p.personnel_id
               LEFT JOIN modules m ON t.module_id = m.id
               LEFT JOIN files f ON t.transaction_id = f.transaction_id
               WHERE t.status IN ('Kuiri')
               AND f.kategori IN ('Tindakan Sektor W')
               ORDER BY t.id DESC
               LIMIT $limit OFFSET $offset
               ";

        $data  = $transaction->describe($query);

        $user = new User();
        $penyemak = $user->query("select * from users where sector_id = :sector_id and role_id not in (1) and user_id != :current_uID", [
                   'sector_id'=>Auth::getSector_id(),
                   'current_uID'=>Auth::getUser_id(),
        ]);

               // Step 4: Render the updated data after the GET request (page refresh)
          $this->view('status/kuiri', [
            'rows'=>$data,
            'pager'=>$pager,
            'penyemak'=>$penyemak
          ]);

    }

    public function belum_rekod($type)
    {
      // Step 1: If the form has been submitted (POST request)
      if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['checkbox']) && !empty($_POST['checkbox'])) {
          // Process the selected checkboxes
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
                     $tarikh_selesai_proses = "0000-00-00"; // Default value in case it's not set or is null

              }

              $transactions = new Transactions();
              $transactions->to_record($id, $tarikh_selesai_proses, $tarikh_bpk, $tarikh_hrmis);

          }

          // Step 2: After processing the form, redirect to prevent re-submission on page refresh
          header("Location: " . $_SERVER['REQUEST_URI']);
          exit(); // Prevent further code execution after redirect
      }

      // Step 3: Fetch transaction and file data (after redirection, GET request)
      $user    = new User();
      $userIDs = $this->getUsersIDs($user);

      $transaction = new Transaction();
      $limit       = 10;
      $pager       = new Pager($limit);
      $offset      = $pager->offset;

      $status = "Belum Rekod";
      $data  = $this->getTransactionData($transaction, $userIDs, $limit, $offset, $status);

      // Step 4: Render the updated data after the GET request (page refresh)
      $this->view('status/belum_rekod', [
          'rows'=>$data,
          'pager'=>$pager,
          'type'=>$type
      ]);

    }

    public function selesai()
    {
      $transaction = new Transaction();
      $limit       = 10;
      $pager       = new Pager($limit);
      $offset      = $pager->offset;

      $query = "
           SELECT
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
           WHERE t.status IN ('Selesai', 'Belum Rekod')
           AND f.kategori IN ('Tindakan Sektor W')
           GROUP BY f.transaction_id
           ORDER BY t.id DESC
           LIMIT $limit OFFSET $offset
           ";

           $data  = $transaction->describe($query);

      // Step 4: Render the updated data after the GET request (page refresh)
      $this->view('status/selesai', [
          'rows'=>$data,
          'pager'=>$pager,
      ]);

    }
}
