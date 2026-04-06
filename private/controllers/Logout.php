<?php

/**
 * logout controller // no updates
 */
class Logout extends Controller
{

	function index()
	{
		// code...
		Auth::logout();
 		$this->redirect('login');
	}
}
