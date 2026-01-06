<?php

function get_var($key,$default = "")
{

	if(isset($_POST[$key]))
	{
		return $_POST[$key];
	}

	return $default;
}

function get_select($key,$value)
{

	if(isset($_POST[$key]))
	{
		if($_POST[$key] == $value)
		{
			return "selected";
		}
	}

	return "";
}

function random_string($length)
{
    $array = array(0,1,2,3,4,5,6,7,8,9,'a','b','c','d','e','f','g','h','i','j','k','l','m','n','o','p','q','r','s','t','u','v','w','x','y','z','A','B','C','D','E','F','G','H','I','J','K','L','M','N','O','P','Q','R','S','T','U','V','W','X','Y','Z');
    $text = "";

    for($x = 0; $x < $length; $x++)
    {

        $random = rand(0,61);
        $text .= $array[$random];
    }

    return $text;
}

function get_date($date)
{
		if ($date == "0000-00-00" || empty($date))
		{
				return "";
	  }

		return date("d/m/Y", strtotime($date));
}

function get_month($month)
{

	  if (empty($month) || $month == "0000-00" || $month == "0000-00-00") {
	        return "";
	  }

	  setlocale(LC_TIME, 'ms_MY.UTF-8', 'ms_MY', 'malay');
	  return strftime("%B", strtotime($month . "-01"));


}

function show($data)
{
	echo "<pre>";
	print_r($data);
	echo "</pre>";
}

function views_path($view)
{
	if(file_exists("../private/views/" . $view . ".inc.php"))
	{
		return ("../private/views/" . $view . ".inc.php");
	}else{
		return ("../private/views/404.view.php");
	}
}
