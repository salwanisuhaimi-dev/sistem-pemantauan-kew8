<?php

/**
 * 
 */
class Auth
{	
	public static function __callStatic($method,$params)
	{
		$prop = strtolower(str_replace("get","",$method));

		if(isset($_SESSION['USER']->$prop))
		{
			return $_SESSION['USER']->$prop;
		}

		return 'Unknown';
	}
	
	public static function logged_in()
	{

		if(isset($_SESSION['USER']))
		{
			return true;
		}

		return false;
	}

	public static function logout()
	{

		if(isset($_SESSION['USER']))
		{
			unset($_SESSION['USER']);
		}
	}

	public static function authenticate($row)
	{
		// code...
		$_SESSION['USER'] = $row;
	}

	public static function verifyUser($user_id)
	{
		// code...
		if (isset($_SESSION['USER']) && $_SESSION['USER']->user_id == $user_id)
		{
			return true;
		}
	}

	public static function is_admin()
	{

		if(isset($_SESSION['USER']) && $_SESSION['USER']->is_admin > 0)
		{
			return true;
		}

		return false;
	}

	public static function is_superadmin()
	{

		if(isset($_SESSION['USER']) && $_SESSION['USER']->is_superadmin > 0)
		{
			return true;
		}

		return false;
	}

	public static function sector_s()
	{

		if(isset($_SESSION['USER']) && $_SESSION['USER']->sector_id == 1)
		{
			return true;
		}

		return false;
	}

	public static function sector_w()
	{

		if(isset($_SESSION['USER']) && $_SESSION['USER']->sector_id == 2)
		{
			return true;
		}

		return false;
	}

	public static function sector_x()
	{

		if(isset($_SESSION['USER']) && $_SESSION['USER']->sector_id == 3)
		{
			return true;
		}

		return false;
	}

	public static function user()
	{
		if(isset($_SESSION['USER']))
		{
			return $_SESSION['USER']->name;
		}

		return false;
	}

	public static function penyedia()
	{

		if(isset($_SESSION['USER']) && $_SESSION['USER']->role_id == 1)
		{
			return true;
		}

		return false;
	}
	public static function penyemak()
	{

		if(isset($_SESSION['USER']) && $_SESSION['USER']->role_id == 2)
		{
			return true;
		}

		return false;
	}

	public static function pengesah()
	{

		if(isset($_SESSION['USER']) && $_SESSION['USER']->role_id == 3)
		{
			return true;
		}

		return false;
	}


	public static function unread_mail()
	{
		if(isset($_SESSION['USER']))			
		{
			$mail = new Mail();

			$user_id = $_SESSION['USER']->user_id;
			$query = "select count(*) AS mail_count from mails where is_read < 1 and recipient_id = :user_id";

			$array['user_id'] = $user_id;

			$data = $mail->describe($query, $array);

			$mail_count = $data[0]->mail_count;

			return $mail_count;
		}
		
	}

	public static function get_penyelia()
	{
		if(isset($_SESSION['USER']))
		{
			if(isset($_SESSION['USER']) && $_SESSION['USER']->role_id == 1)
			{
				$unit     = new Unit();
				$result   = $unit->first('id', $_SESSION['USER']->unit_id);

				$penyelia = $result->penyelia_id;
			}
			
			if(isset($_SESSION['USER']) && $_SESSION['USER']->role_id == 2)
			{
				$unit     = new Unit();
				$result   = $unit->first('id', $_SESSION['USER']->unit_id);

				$penyelia = $result->penyelia2_id;
			}
			

			return $penyelia;


		}
	}
}