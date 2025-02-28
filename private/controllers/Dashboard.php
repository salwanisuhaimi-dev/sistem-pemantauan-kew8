<?php

/**
 * dashboard controller
 */
class Dashboard extends Controller
{

	public function add()
	{
		$errors = array();
		$link   = "Belum Sediakan";

		$transaction = new Transaction();

		if (Auth::logged_in() && !Auth::sector_w())
		{
			$user = new User();
		    $user = $user->first('user_id', Auth::getUser_id());

		    if (Auth::penyedia())
		    {
		    	$query = "select * from transactions where user_id = :user_id and status in ('Belum Sediakan')";

				$array['user_id'] = Auth::getUser_id();
				$result = $transaction->query($query,$array);

				$user = new User();
				$penyelia = $user->first('user_id', Auth::get_penyelia());
		    }

		    if (Auth::penyemak())
		    {
		    	$std = new User();
				$data = $std->where('penyelia_id', Auth::getUser_id());

				foreach ($data as $value) { 
					$array[] = $value->user_id;
				}

				$string = "";

				foreach ($array as $key) {

					$string .= "'" .$key. "',";
				}

				$string = trim($string,",");

		    	$query = "select * from transactions where (user_id = :user_id or user_id in ($string)) and status in ('Belum Sediakan')";

				$items['user_id'] = Auth::getUser_id();
				$result = $transaction->query($query, $items);

		    }

		    if (Auth::pengesah())
		    {
		    	$this->redirect('/dashboard/display/belum_sediakan');
		    }

		}
		$this->view('dashboard/add', [
			'link'=>$link,
			'user'=>$user,
			'rows'=>$result,
			'errors'=>$errors,
			'penyelia'=>$penyelia

		]);
	}

	public function semak()
	{
		$errors = array();
		$link = "Belum Semak";

		$user = new User();
		$user = $user->first('user_id', Auth::getUser_id());

		if(Auth::logged_in() && Auth::sector_s())
		{
			if(Auth::penyedia())
			{
				$this->redirect('/dashboard/display/belum_semak');
			}

			if(Auth::penyemak())
			{
				$std = new User();
				$data = $std->where('penyelia_id', Auth::getUser_id());
				
				foreach ($data as $value) { 
					$array[] = $value->user_id;
				}

				$string = "";

				foreach ($array as $key) {

					$string .= "'" .$key. "',";
				}

				$string = trim($string,",");

				$query  = "select * from transactions where (user_id = :user_id or user_id in ($string)) and status in ('Belum Semak')";

				$items['user_id'] = Auth::getUser_id();

				$transaction      = new Transaction();
				$result           = $transaction->query($query, $items);
			}
		}

		if(count($_POST) > 0)
		{
			if(isset($_POST['checkbox']))
			{
				foreach($_POST['checkbox'] as $transaction_id)
				{
				        
				       $file = new File();
				       $query = "select * from files where transaction_id = :transaction_id and tarikh_disemak = :tarikh_disemak";

				       $arr['transaction_id'] = $transaction_id;
				       $arr['tarikh_disemak'] = "0000-00-00";

				       $row = $file->query($query,$arr);

				       $file->update($row[0]->id, $_POST);

				       $data = $transaction->first('transaction_id', $transaction_id);

				       $item['status'] = "Belum Hantar";
				       $transaction->update($data->id, $item);

				       $recipients = array($_POST['pengesah_id'], $row[0]->penyedia_id);

				       foreach ($recipients as $recipient)
				       {
				        $mail  = new Mail();

						$_POST['recipient_id']   = $recipient;
						$_POST['post']           = "Kew. 8 telah disemak";
						$_POST['date']           = $_POST['tarikh_disemak'];
						$_POST['transaction_id'] = $transaction_id;
						$_POST['file_id']        = $row[0]->file_id;

						$mail->insert($_POST);
				       }

			   }
			} else
			{
			    $errors['empty'] = "Tiada yang dipilih.";
			}
			
		}

		$this->view('dashboard/semak', [
			'link'=>$link,
			'errors'=>$errors,
			'user'=>$user,
			'rows'=>$result
		]);
	}

	public function display($link = null)
	{
		$str_replace = str_replace("_", " ", $link);
		$str = ucwords($str_replace);

		if(Auth::pengesah())
		{
			$user  = new User();
		    $data  = $user->query("select * from users where penyelia_id = :user_id or penyelia_id2 = :user_id", ['user_id'=>Auth::getUser_id()]);

		    foreach ($data as $value) {

				$array[] = $value->user_id;
					
			}

			$string = "";

			foreach ($array as $key) {

				$string .= "'" .$key. "',";
				
			}

			$string = trim($string,",");

			$query = "select * from transactions where user_id in ($string) and status in ('$str')";

			$transaction = new Transaction();
			$result = $transaction->query($query);
		}

		if(Auth::penyedia())
		{
			$personnel = new Personnel();
			$query     = "select * from personnels where user_id = :user_id or user_id = :penyelia_id";
			
			$arr['user_id'] = Auth::getUser_id();
			$arr['penyelia_id'] = Auth::getPenyelia_id();

			$data = $personnel->query($query, $arr);

			 foreach ($data as $value) {

				$array[] = $value->personnel_id;
					
			}

			$string = "";

			foreach ($array as $key) {

				$string .= "'" .$key. "',";
				
			}

			$string = trim($string,",");

			$query = "select * from transactions where personnel_id in ($string) and status in ('$str')";

			$transaction = new Transaction();

			$result = $transaction->query($query);

		}

		$this->view('dashboard/display', [
		    'link'=>$str,
		    'rows'=>$result
		]);
	}


}