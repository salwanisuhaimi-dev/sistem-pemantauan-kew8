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

	public static function get_penyelia($user_id = null)
	{
	    // If no user_id is passed, use the session value
	    if ($user_id === null) {
	        if (isset($_SESSION['USER'])) {
	            $user_id = $_SESSION['USER']->user_id;
	            $role_id = $_SESSION['USER']->role_id;
	            $unit_id = $_SESSION['USER']->unit_id;
	        } else {
	            return [
	                'id'   => 'Unknown',
	                'name' => 'Unknown'
	            ];
	        }
	    } else {
	        // If user_id is passed, you can also optionally get role_id and unit_id if needed
	        $role_id = $_SESSION['USER']->role_id ?? null;  // Default to null if not available
	        $unit_id = $_SESSION['USER']->unit_id ?? null;  // Default to null if not available
	    }

	    // Create an instance of the Unit model
	    $unit = new Unit();

	    // Depending on the role, get the correct penyelia ID
	    if ($role_id == 1) {
	        $result = $unit->first('id', $unit_id);
	        $penyelia_id = isset($result->penyelia_id) ? $result->penyelia_id : null;
	    } elseif ($role_id == 2) {
	        $result = $unit->first('id', $unit_id);
	        $penyelia_id = isset($result->penyelia2_id) ? $result->penyelia2_id : null;
	    } else {
	        $result = $unit->first('id', $unit_id);
	        $penyelia_id = isset($result->penyelia3_id) ? $result->penyelia3_id : null;
	    }

	    // If a valid penyelia_id is found, get the penyelia details
	    if ($penyelia_id) {
	        $user = new User();
	        $penyelia = $user->first('user_id', $penyelia_id);

	        if ($penyelia) {
	            // Return the penyelia id and name
	            return [
	                'id'   => $penyelia->user_id,
	                'name' => $penyelia->name
	            ];
	        }
	    }

	    // If no penyelia or session data is found, return unknown
	    return [
	        'id'   => 'Unknown',
	        'name' => 'Unknown'
	    ];
	}
}
