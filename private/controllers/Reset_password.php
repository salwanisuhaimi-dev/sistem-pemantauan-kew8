<?php

/**
 * 
 */
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'phpmailer/src/Exception.php';
require 'phpmailer/src/PHPMailer.php';
require 'phpmailer/src/SMTP.php';

class Reset_password extends Controller
{
	public function index($id = null)
	{
		$errors   = array();
		$messages = array();

		if (count($_POST) > 0)
		{
			$user = new User();

			if($row = $user->first('email', $_POST['email']))
			{
			
				$gmail = new PHPMailer(true);
			
				$gmail->isSMTP();
				$gmail->CharSet = "utf-8";
				$gmail->Host = 'smtp.gmail.com';
				$gmail->SMTPAuth = true;
				$gmail->Username = 'salwani.suhaimi99@gmail.com';
				$gmail->Password = 'gwjmwkzljykizlvc';
				$gmail->SMTPSecure = 'tsl';
				$gmail->Port = 587;
				$gmail->SMTPOptions = array(
    				'ssl' => array(
        				'verify_peer' => false,
        				'verify_peer_name' => false,
        				'allow_self_signed' => true
    				)
				);
				$gmail->setFrom('salwani.suhaimi99@gmail.com');
			
				$gmail->addAddress($row->email);
			
				$gmail->isHTML(true);
			
				$gmail->Subject = "KATA LALUAN SEMENTARA - SISTEM PEMANTAUAN PERGERAKAN KEWANGAN. 8";

				$temp_password = random_string(12);

				$gmail->Body = "Kata laluan sementara untuk akaun anda adalah " . $temp_password;
			
				$gmail->send();

				$messages[] = "Sila buka emel untuk mendapatkan kata laluan sementara.";

				$data['password'] = $temp_password;

				$user->update($row->id, $data);	

			}
			else 
			{
				$errors[] = "Tiada emel yang berdaftar dengan sistem.";
			}
		}

		$this->view('reset_password', [
			'errors'=>$errors,
			'messages'=>$messages
		]);
	}

}
