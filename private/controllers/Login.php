<?php

/**
 * login controller
 */
class Login extends Controller
{
		function index()
		{
				// code...
				$errors = array();
				$currentYear = date("Y");

				if(count($_POST) > 0)
 				{

 						$user = new User();

 						if($row = $user->where('mykad',$_POST['mykad']))
 						{
 								$row = $row[0];

 								if($row->is_verified > 0)
 								{
 										if(password_verify($_POST['password'], $row->password))
 										{
 													Auth::authenticate($row);
													if($row->password_expired == 1)
                    			{
                        				$this->redirect('/reset_password');
                        				exit;
                    			}
	 												$this->redirect('/home?year=' . $currentYear);
 										} else
 										{
 													$errors['mykad'] = "Kad Pengenalan atau Kata Laluan salah";
 										}
 			  				} else {
 			    								$errors['verified'] = "Akaun ini masih belum disahkan. Sila hubungi pentadbir.";
 			  				}

 							} else
 							{
 										$errors['unknown'] = "Akaun belum wujud. Sila daftar akaun";
 							}

 				}

				$this->view('login',[
						'errors'=>$errors,
				]);
		}
}
