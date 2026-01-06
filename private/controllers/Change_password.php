<?php

/**
 *
 */

class Change_password extends Controller
{
		public function index($id = null)
		{
				// Redirect if no ID is provided or user is not logged in
				if (!Auth::logged_in() || $id != $_SESSION['USER']->id) {
						header("Location: " . ROOT . "/login");
						die();
				}

				$errors   = array();
				$messages = array();

				if ($_SERVER['REQUEST_METHOD'] == "POST")
				{

						$password = $_POST['password'];
						$retype   = $_POST['retype_password'];

						// 1. Check if passwords match
						if ($password !== $retype) {
								$errors[] = "Kata laluan yang dimasukkan tidak padan.";
						}

						// 2. Server-side Strength Validation (Safety net for the frontend)
						if (strlen($password) < 8) {
								$errors[] = "Kata laluan mestilah sekurang-kurangnya 8 aksara.";
						}

						if (!preg_match("#[0-9]+#", $password)) {
								$errors[] = "Kata laluan mesti mengandungi sekurang-kurangnya satu nombor.";
						}

						if (!preg_match("#[A-Z]+#", $password)) {
								$errors[] = "Kata laluan mesti mengandungi sekurang-kurangnya satu huruf besar.";
						}

						// 3. If no errors, update the database
						if (empty($errors))
						{
								$user = new User();

								// SECURE: Hash the password before saving!
								$data['password'] = password_hash($password, PASSWORD_DEFAULT);

								$update = $user->update($id,$data);

								if ($update !== false || empty($user->errors)) {
        								$messages[] = "Kata laluan berjaya dikemaskini.";
    						} else {
        								$errors[] = "Gagal kemaskini kata laluan. Sila cuba lagi.";
    						}
					  }
				}

		$this->view('change_password', [
			'errors'=>$errors,
			'messages'=>$messages
		]);
	}

}
