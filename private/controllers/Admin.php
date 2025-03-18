<?php

/**
 *
 */

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'phpmailer/src/Exception.php';
require 'phpmailer/src/PHPMailer.php';
require 'phpmailer/src/SMTP.php';

class Admin extends Controller
{

	function home()
	{

		if(Auth::logged_in())
		{
			if (!Auth::is_superadmin() && !Auth::is_admin())
			{
				$this->redirect('/login');
			}

		}

		$user                  = new User();
		$total_users_to_verify = $user->count_where('is_verified', '0');
		$total_users           = $user->countAll();

		$personnel             = new Personnel();
		$total_personnels      = $personnel->countAll();

		$transaction           = new Transaction();
		$total_transactions    = $transaction->countAll();

		$mail           	     = new Mail();
		$total_mails    	     = $mail->countAll();

		$sector  			         = new Sector();
		$sectors 			         = $sector->findAll();

		$module  			         = new Module();
		$total_modules 		     = $module->countAll();

		$file  			           = new File();
		$total_files 		       = $file->countAll();

		foreach ($sectors as $value1) {

			$result1[] = $user->count_where('sector_id', $value1->id);

			$result1[$value1->id]->name = $value1->name;

		}

		$dept  = new Department();
		$depts = $dept->findAll();

		foreach ($depts as $value2) {

			$result2[]  = $personnel->count_where('department_id', $value2->id);

			if (!isset($result2[$value2->id]))
			{
    				$result2[$value2->id] = new stdClass();
			}

			$result2[$value2->id]->short = $value2->short;

		}

		$data['total_users_to_verify'] = $total_users_to_verify;
		$data['total_users']           = $total_users;
		$data['total_personnels']      = $total_personnels;
		$data['total_transactions']    = $total_transactions;
		$data['total_mails']		       = $total_mails;
		$data['total_modules']		     = $total_modules;
		$data['total_files']		       = $total_files;
		$data['result1']               = $result1;
		$data['result2']               = $result2;

		$this->view('admin/home', [
			'data'=>$data
		]);

	}

	function index($link = null)
	{
		$model    = ucfirst($link);
		$describe = $link . "s";
		$std      = new $model();
		$query    = "describe $describe";

		if(count($_POST) > 0)
		{
			$column   = $_POST['column'];
		    $datatype = $_POST['datatype'];

		    if(isset($_POST['null']))
		    {
		    	$null = "NULL";
		    } else
		    {
		    	$null = "NOT NULL";
		    }

		    $sql = $std->add_column($column, $datatype, $null);

		    $this->redirect('admin/' . $link);
		}

		$data  = $std->describe($query);

		$this->view("admin/index", [
			'rows'=>$data,
			'link'=>$link,
		]);
	}

	function data($link = null)
	{
		$model    = ucfirst($link);
		$describe = $link . "s";
		$std      = new $model();
		$query    = "describe $describe";

      $limit       = 20;
	    $pager       = new Pager($limit);
	    $offset      = $pager->offset;

		$data    = $std->describe($query);
		$results = $std->paginate($limit, $offset);

		$this->view("admin/data", [
			'rows'=>$results,
			'pager'=>$pager,
			'link'=>$link,
			'fields'=>$data
		]);
	}

	public function edit($link = null, $id = null)
	{
		$errors = array();

		$model    = ucfirst($link);
		$describe = $link . "s";
		$std      = new $model();
		$query    = "describe $describe";

		if(count($_POST) > 0)
 		{
 			$std->update($id, $_POST);
 			$this->redirect('admin/data/' . $link);
 		}

		$results = $std->first('id', $id);
		$data    = $std->describe($query);

		$this->view('admin/edit', [
			'fields'=>$data,
			'row'=>$results,
			'errors'=>$errors,
			'link'=>$link,
		]);
	}

	public function add($link = null)
	{
		$errors = array();

		$model    = ucfirst($link);
		$describe = $link . "s";
		$std      = new $model();
		$query    = "describe $describe";

		if(count($_POST) > 0)
 		{
 			$std->insert($_POST);
            $this->redirect('admin/data/' . $link);

 		}

 		$data  = $std->describe($query);

		$this->view('admin/add', [
			'fields'=>$data,
			'errors'=>$errors,
			'link'=>$link
		]);
	}

	public function delete($link = null, $id = null)
	{

		$model    = ucfirst($link);
		$describe = $link . "s";
		$std      = new $model();
		$query    = "describe $describe";

		$row = $std->first('id',$id);

		if(count($_POST) > 0)
 		{

 			$std->delete($id);
 			$this->redirect('admin/' . $link . '/data');

 		}

		$this->view('admin/delete', [
			'row'=>$row,
			'link'=>$link
		]);
	}

	public function delete_col($link = null, $field = null)
	{
		$model    = ucfirst($link);
		$describe = $link . "s";
		$std      = new $model();
		$query    = "describe $describe";

		$std->drop_column($field);

		$this->redirect('admin/' . $link . '/index');
	}

	public function edit_col($link = null, $field = null, $datatype = null)
	{
		$model    = ucfirst($link);
		$describe = $link . "s";
		$std      = new $model();
		$query    = "describe $describe";

		$row['field'] = $field;
        $row['datatype'] = $datatype;

        if(count($_POST) > 0)
 		{
 			$name = $_POST['name'];
 			$datatype = $_POST['datatype'];

 			$std->modify_column($field, $name, $datatype);
 			$this->redirect('admin/' . $link . '/index');

 		}

		$this->view('admin/edit_col', [
			'row'=>$row,
			'link'=>$link
		]);
	}

	public function verify($link = null)
	{
		$user = new User();
		$data = $user->where('is_verified', '0');

		$total_users_to_verify = $user->count_where('is_verified', '0');

		if (count($_POST) > 0)
		{
		    // Initialize a flag to track the success of all email sends
		    $allEmailsSent = true;

		    foreach ($_POST['checkbox'] as $id) {
		        $user = new User();
		        $data = $user->first('id', $id);

		        $address = $data->email;
		        $name = ucwords($data->name);

		        $gmail = new PHPMailer(true);

		        try {
		            // SMTP configuration
		            $gmail->isSMTP();
		            $gmail->CharSet = "utf-8";
		            $gmail->Host = 'smtp.gmail.com';
		            $gmail->SMTPAuth = true;
		            $gmail->Username = 'salwani.suhaimi99@gmail.com';
		            $gmail->Password = 'gwjmwkzljykizlvc';
		            $gmail->SMTPSecure = 'tls';
		            $gmail->Port = 587;
		            $gmail->SMTPOptions = array(
		                'ssl' => array(
		                    'verify_peer' => false,
		                    'verify_peer_name' => false,
		                    'allow_self_signed' => true
		                )
		            );
		            $gmail->setFrom('salwani.suhaimi99@gmail.com');
		            $gmail->addAddress($address);

		            // Email content
		            $gmail->isHTML(true);
		            $gmail->Subject = "SISTEM PEMANTAUAN PERGERAKAN KEWANGAN. 8: PENGESAHAN AKAUN";
		            $gmail->Body = "<h2>Hi $name,</h2><br>
		                            <p>Akaun anda untuk <strong>SISTEM PEMANTAUAN PERGERAKAN KEWANGAN.8</strong> telah disahkan.</p><br>
		                            <p>Kata laluan sementara adalah <strong>welcome2024</strong></p><br>
		                            <p>Sila log masuk dengan kad pengenalan anda dan ubah kata laluan anda secepat mungkin untuk keselamatan akaun anda.</p><br>
		                            <strong>Sekian, Terima Kasih.</strong><br>
		                            <strong>PASUKAN PEMBANGUNAN SISTEM PEMANTAUAN PERGERAKAN KEWANGAN. 8</strong>";

		            // Send the email
		            if ($gmail->send()) {
		                // Email sent successfully, update user
		                $row['is_verified'] = '1';
		                $user->update($id, $row);
		            } else {
		                // If email fails to send, flag as false
		                $allEmailsSent = false;
		            }
		        } catch (Exception $e) {
		            // In case of error
		            $allEmailsSent = false;
		            // Optionally, log the error for debugging
		            echo "Error sending email: " . $gmail->ErrorInfo;
		        }
		    }

		    // Check if all emails were sent successfully
		    if ($allEmailsSent) {
					echo "Emel telah dihantar dan pengguna telah disahkan";
		    } else {
					echo "Ralat.";
		    }

				$this->redirect('admin/verify');

		}

		$this->view('admin/verify', [
			'rows'=>$data,
			'total_users_to_verify'=>$total_users_to_verify,
			'link'=>$link,
		]);
	}
}
