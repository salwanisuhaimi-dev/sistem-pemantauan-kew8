<?php

/**
 *
 */
class Kew8 extends Controller
{

	public function add($link = null, $id = null)
	{

			if(Auth::sector_w())
			{
					$this->redirect('access_denied');
			}

			if(Auth::pengesah())
			{
					$this->redirect('access_denied');
			}

			$items    = array();

			$module   = new Module();
			$module   = $module->first('link', $link);

			$transaction    = new Transaction();
			$data           = $transaction->first('id',$id);
			$transaction_id = $data->transaction_id;

			if ($data->tarikh_dokumen_lengkap == "0000-00-00")
			{
			  	$this->redirect('access_denied');
			}

			if ($data->user_id == !Auth::getUser_id())
			{
			  	$this->redirect('access_denied');
			}

			$user           = new User();
			$penyemak       = $user->query("select * from users where sector_id = :sector_id and role_id not in (1)", ['sector_id'=>Auth::getSector_id()]);

			$penyelia       = $user->first('user_id', Auth::get_penyelia());

			$file           = new File();
			$items          = $file->query("select * from files where transaction_id = :transaction_id order by tarikh_disediakan asc limit 1",['transaction_id'=>$transaction_id]);

			if(count($_POST) > 0)
 			{
 					foreach($_POST['checkbox'] as $id)
					{
 							$_POST['file_id']        = "KEW" . rand();
 							$_POST['transaction_id'] = $transaction_id;
 							$file                    = new File();

 							if(isset($items) && $items)
 							{
 									$_POST['pic_sektor_w_id']        = $items[0]->pic_sektor_w_id;
 									$_POST['tarikh_terima_kewangan'] = $items[0]->tarikh_terima_kewangan;
 									$_POST['tarikh_agihan_fail']     = $items[0]->tarikh_agihan_fail;
 							}

 							$file->insert($_POST);

 							$mail  = new Mail();

							$_POST['recipient_id'] = $_POST['penyemak_id'];
							$_POST['post'] = "Kew. 8 telah disediakan";
							$_POST['date'] = $_POST['tarikh_disediakan'];

							$mail->insert($_POST);

							$transaction      = new Transaction();
 							$to_add['status'] = 'Belum Semak';
							$transaction->update($id, $to_add);

 				  }
      }

		$this->view('kew8/add', [
			'row'=>$data,
			'penyemak'=>$penyemak,
			'items'=>$items,
			'module'=>$module,
			'penyelia'=>$penyelia
		]);

	}

	public function kemaskini($link = null, $id = null)
	{
			$module  = new Module();
			$module  = $module->first('link', $link);

			$file    = new File();
			$files   = $file->where('id',$id);

			$file_id = $files[0]->file_id;
			$transaction_id = $files[0]->transaction_id;

			$transaction = new Transaction();
			$data = $transaction->first('transaction_id', $transaction_id);

			$user        = new User();
			$penyemak    = $user->query("select * from users where sector_id = :sector_id and role_id not in (1)", ['sector_id'=>Auth::getSector_id()]);

			$file  = new File();
			$items = $file->query("select * from files where transaction_id = :transaction_id order by tarikh_disediakan desc limit 1",['transaction_id'=>$transaction_id]);

			if(count($_POST) > 0)
 			{
 					$file   = new File();
 					$file->update($id, $_POST);

 					$mail    = new Mail();

					$query = "update mails set recipient_id = :recipient_id where file_id in ('$file_id') and post in ('Kew. 8 telah disediakan')";

					$array['recipient_id'] = $_POST['penyemak_id'];

		   		$mail->query($query,$array);
		  }

			$this->view('kew8/kemaskini', [
					'module'=>$module,
					'penyemak'=>$penyemak,
					'files'=>$files,
					'row'=>$data,
					'items'=>$items
			]);
	}

	public function semak($link = null, $id = null)
	{
		$module = new Module();
		$module = $module->first('link', $link);

		$file  = new File();
		$files = $file->where('id',$id);

		$penyedia_id    = $files[0]->penyedia_id;
		$file_id        = $files[0]->file_id;
		$transaction_id = $files[0]->transaction_id;

		$transaction = new Transaction();
		$result = $transaction->first('transaction_id', $transaction_id);

		$user      = new User();
		$pengesah  = $user->query("select * from users where sector_id = :sector_id and role_id in (3)", ['sector_id'=>Auth::getSector_id()]);

		$penyelia  = $user->first('user_id', Auth::get_penyelia());

		if(count($_POST) > 0) {
			$file   = new File();
 			$file->update($id, $_POST);

 			$mail  = new Mail();
 			$mail = $mail->query("delete from mails where post in ('Kew. 8 telah disemak') and file_id = :file_id",['file_id' =>$file_id]);
 			$recipients = array($_POST['pengesah_id'], $penyedia_id);

 			foreach ($recipients as $recipient) {

 				 $data['transaction_id'] = $transaction_id;
 				 $data['file_id']        = $file_id;
	 			 $data['recipient_id']   = $recipient;
			    $data['post']           = "Kew. 8 telah disemak";

			    $mail  = new Mail();
			    $mail->insert($data);
 			}

 				$transaction     = new Transaction();
 				$query           = "update transactions set status = :status where transaction_id = :transaction_id";
 				$array['status'] = "Belum Hantar";
 				$array['transaction_id'] = $transaction_id;
				$transaction->query($query, $array);

      }

		$this->view('kew8/semak', [
			'files'=>$files,
			'pengesah'=>$pengesah,
			'module'=>$module,
			'row'=>$result,
			'penyelia'=>$penyelia
		]);
	}

  public function sah($link = null, $id = null)
	{
		$module = new Module();
		$module = $module->first('link', $link);

		$file = new File();
		$data = $file->first('id',$id);

		$file_id        = $data->file_id;
		$transaction_id = $data->transaction_id;
	  $penyemak_id    = $data->penyemak_id;
		$penyedia_id    = $data->penyedia_id;


		if(isset($_POST['sah']))
		{
		   $tarikh_dokumen_lengkap = $data->transaction->tarikh_dokumen_lengkap;
		   $tarikh_kelulusan_cuti  = $data->transaction->col_2;
			 $tarikh_kelulusan_sara  = $data->transaction->col_3; //kelulusan persaraan

		   if ($link == "elaun_kemudahan_lain" || $link == "cuti")
		   {
		   		if ($data->transaction->submodule == "Cuti Belajar")
		   		{
		   			$start = new DateTime($tarikh_dokumen_lengkap);
		   		}
		   		else
		   		{
		   			$start = new DateTime($tarikh_kelulusan_cuti);
		   		}

		   }
			 elseif ($link == "penamatan_perkhidmatan") {

				 	if ($data->transaction->submodule == "Persaraan Pilihan" || $data->transaction->submodule == "Persaraan ASK")
				 	{
					 	$start = new DateTime($tarikh_kelulusan_sara);
				 	}
				 	else
				 	{
					 	$start = new DateTime($tarikh_dokumen_lengkap);
				 	}
			 }
		   else
		   {
		   		$start = new DateTime($tarikh_dokumen_lengkap);
		   }

		   $end = new DateTime($_POST['tarikh_disahkan']);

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

         $items['tarikh_disahkan']     = $_POST['tarikh_disahkan'];
         $items['kpi_3'] = $days;

         $file   = new File();
 				$file->update($id, $items);

 			$transaction   = new Transaction();
 			$transaction->update($data->transaction->id, $items);

 			$kategori = $data->kategori;

 			if ($kategori == "Rekod")
 			{
 				$transaction     = new Transaction();
 				$query           = "update transactions set status = :status where transaction_id = :transaction_id";
 				$array['status'] = "Selesai";
 				$array['transaction_id'] = $transaction_id;
 				$transaction->query($query, $array);
 			}

 			$mail  = new Mail();
 			$mail = $mail->query("delete from mails where post in ('Kew. 8 telah disahkan') and file_id = :file_id",['file_id' =>$file_id]);

 			$recipients = array($penyemak_id, $penyedia_id);

 			foreach ($recipients as $recipient) {

 				$mail_items['transaction_id'] = $transaction_id;
 				$mail_items['file_id']        = $file_id;
 				$mail_items['recipient_id']   = $recipient;
			   $mail_items['post']           = "Kew. 8 telah disahkan";

			   $mail  = new Mail();
			   $mail->insert($mail_items);
 			}

	   }

	   if (isset($_POST['hantar']))
	   {

 			$items['tarikh_hantar_dari_s'] = date("Y-m-d");

 			$file = new File();
		   $file->update($id, $items);

		   $mail  = new Mail();
 			$mail = $mail->query("delete from mails where post in ('Kew. 8 telah dihantar') and file_id = :file_id",['file_id' =>$file_id]);

 			$file  = new File();
		   $items = $file->query("select * from files where transaction_id = :transaction_id order by tarikh_disediakan asc limit 1",['transaction_id'=>$transaction_id]);

		   $user  = new User();
 			$users = $user->query("select * from users where sector_id in (2) and role_id not in (1)");

 			foreach($users as $value)
 			{
 					$sector_w_users[] = $value->user_id;
 			}

 		   $sector_s_users = array($penyemak_id, $penyedia_id);


		   if(isset($items) && $items)
		   {
		   	$pic_sektor_w[] = $items[0]->pic_sektor_w_id;
		   	$recipients = array_merge($sector_s_users, $sector_w_users, $pic_sektor_w);

		   } else {

 			    $recipients = array_merge($sector_w_users, $sector_s_users);

		   }


		   foreach ($recipients as $recipient) {

 				$mail  = new Mail();

 				$mail_items['transaction_id'] = $transaction_id;
 				$mail_items['file_id']        = $file_id;
 				$mail_items['recipient_id']   = $recipient;
			   $mail_items['post']           = "Kew. 8 telah dihantar";

			   $mail->insert($mail_items);
	   	}

	   		$transaction     = new Transaction();
 				$query           = "update transactions set status = :status where transaction_id = :transaction_id";
 				$array['status'] = "Dihantar";
 				$array['transaction_id'] = $transaction_id;
				$transaction->query($query, $array);

	   }

       $this->view('kew8/sah', [
	   	'row'=>$data,
	   	'module'=>$module,

	   ]);
	}


	public function terima($link = null, $id = null)
	{
		$module = new Module();
		$module = $module->first('link', $link);

		$file    = new File();
		$results = $file->where('id',$id);

		$file_id = $results[0]->file_id;
		$transaction_id = $results[0]->transaction_id;

		$user      = new User();
		$pic_sektor_w   = $user->query("select * from users where sector_id in (2) and role_id in (1)");

		if(count($_POST) > 0)
		{
			$file   = new File();
 			$file->update($id, $_POST);

 			if($_POST['tarikh_agihan_fail'] != "0000-00-00" && !empty($_POST['pic_sektor_w_id']))
 			{
 				$mail  = new Mail();
 			   $mail = $mail->query("delete from mails where post in ('Kew. 8 telah diagihkan') and file_id = :file_id",['file_id' =>$file_id]);

 			   $mail  = new Mail();

 				$mail_items['transaction_id'] = $transaction_id;
 				$mail_items['file_id']        = $file_id;
 				$mail_items['recipient_id']   = $_POST['pic_sektor_w_id'];
			   $mail_items['post']           = "Kew. 8 telah diagihkan";

			   $mail->insert($mail_items);

			   $transaction     = new Transaction();
 				$query           = "update transactions set status = :status where transaction_id = :transaction_id";
 				$array['status'] = "Diagihkan";
 				$array['transaction_id'] = $transaction_id;
				$transaction->query($query, $array);

 			} else
 			{
 				 $transaction     = new Transaction();
 				 $query           = "update transactions set status = :status where transaction_id = :transaction_id";
 				 $array['status'] = "Diterima";
 				 $array['transaction_id'] = $transaction_id;
				 $transaction->query($query, $array);
 			}
	   }

		$this->view('kew8/terima', [
			'rows'=>$results,
			'pic_sektor_w'=>$pic_sektor_w,
			'module'=>$module
		]);
	}

	public function process($link = null, $id = null)
	{
		$module = new Module();
		$module = $module->first('link', $link);

		$file    = new File();
		$results = $file->where('id',$id);

		$file_id = $results[0]->file_id;
		$transaction_id = $results[0]->transaction_id;
		$penyedia_id = $results[0]->penyedia_id;
		$penyemak_id = $results[0]->penyemak_id;
		$pengesah_id = $results[0]->pengesah_id;

		if(isset($_POST['kuiri']))
		{
			$file   = new File();

			$_POST['kuiri'] = 1;
			$_POST['tarikh_kuiri']  = date('Y-m-d');


 			$file->update($id, $_POST);

 			$user  = new User();
 			$data = $user->query("select * from users where sector_id in (2) and role_id not in (1)");

 			foreach($data as $value)
 			{
 				$sector_w_users[] = $value->user_id;
 			}

 			$mail  = new Mail();
 			$mail = $mail->query("delete from mails where post in ('Kew. 8 telah dikuiri') and file_id = :file_id",['file_id' =>$file_id]);

 			$sector_s_users = array($penyemak_id, $penyedia_id, $pengesah_id);

 			$recipients = array_merge($sector_w_users, $sector_s_users);

		    foreach ($recipients as $recipient) {

 				$mail  = new Mail();

 				$_POST['recipient_id'] = $recipient;
			   $_POST['post']         = "Kew. 8 telah dikuiri";
			   $_POST['transaction_id'] = $transaction_id;
 				$_POST['file_id']        = $file_id;

			   $mail->insert($_POST);
 			}


 				$transaction     = new Transaction();
 				$query           = "update transactions set status = :status where transaction_id = :transaction_id";
 				$array['status'] = "Kuiri";
 				$array['transaction_id'] = $transaction_id;
 				$transaction->query($query, $array);

		}

		if(isset($_POST['save']))
		{
			$file = new File();

			$data['tarikh_kembali_fail'] = $_POST['tarikh_kembali_fail'];
			$data['bulan_larian_gaji'] = $_POST['bulan_larian_gaji'];
			$data['tarikh_selesai_proses'] = $_POST['tarikh_selesai_proses'];

			$file->update($id, $data);

			if ($_POST['tarikh_selesai_proses'] != "0000-00-00")
			{
				$mail  = new Mail();
 			   $mail = $mail->query("delete from mails where post in ('Kew. 8 telah selesai') and file_id = :file_id",['file_id' =>$file_id]);

				$user  = new User();
 				$items = $user->query("select * from users where sector_id in (2) and role_id not in (1)");

 			    foreach($items as $value)
 		       {
 			       $sector_w[] = $value->user_id;
 		       }

 		       $pic_sektor_w[] = $results[0]->pic_sektor_w_id;

 		       $sector_w_users = array_merge($sector_w, $pic_sektor_w);

 			    $sector_s_users = array($penyemak_id, $pengesah_id, $penyedia_id);

 			    $recipients = array_merge($sector_w_users, $sector_s_users);

 			    foreach ($recipients as $recipient) {

 				     $mail  = new Mail();

 				     $data['recipient_id']   = $recipient;
                 $data['transaction_id'] = $transaction_id;
			        $data['file_id']        = $file_id;
			        $data['post']           = 'Kew. 8 telah selesai';

			        $mail->insert($data);
 			    }

 				$transaction     = new Transaction();
 				$query           = "update transactions set status = :status where transaction_id = :transaction_id";
 				$array['status'] = "Selesai";
 				$array['transaction_id'] = $transaction_id;
 				$transaction->query($query, $array);

			}

		}

		$this->view('kew8/process', [
			'rows'=>$results,
			'module'=>$module
		]);

	}

}
