<?php

/**
 * 
 */

class Change_password extends Controller
{
	public function index($id = null)
	{
		$errors   = array();
		$messages = array();

		if (count($_POST) > 0)
		{
			
			if($_POST['password1'] == $_POST['password2'])
			{
			
				$user = new User();
				
				$row['password'] = $_POST['password1'];

				$user->update($id, $row);

				$messages[] = "Kata laluan berjaya ditukar";

			}
			else 
			{
				$errors[] = "Kata laluan yang dimasukkan tidak padan.";
			}
		}

		$this->view('change_password', [
			'errors'=>$errors,
			'messages'=>$messages
		]);
	}

}
