<?php

/**
 * register controller
 */
class Register extends Controller
{
	
	function index()
	{
		$sector  = new Sector();
		$sectors = $sector->findAll();

		$position  = new Position();
		$positions = $position->findAll();

		$unit  = new Unit();
		$units = $unit->findAll();

		$errors = array();
		$messages = array();

		if(count($_POST) > 0)
 		{

 			$user = new User();
 			if($row = $user->where('mykad',$_POST['mykad']))
 			{
 				$errors['mykad'] = "Kad Pengenalan sudah berdaftar."; 						
 			}
  			
			else
			{
				
				$std     = new Position();
				$role_id = $std->first('id', $_POST['position_id']);
				$_POST['role_id']  = $role_id->role_id;
				$_POST['password'] = "welcome2024";

				$user->insert($_POST);
				$messages['mykad'] = "Akaun berjaya didaftar. Pengesahan akaun akan dihantar ke emel yang berdaftar.";


			}			

 		}

		$this->view('register', [
			'sectors'=>$sectors,
			'positions'=>$positions,
			'units'=>$units,
			'errors'=>$errors,
			'messages'=>$messages
		]);
	}
}