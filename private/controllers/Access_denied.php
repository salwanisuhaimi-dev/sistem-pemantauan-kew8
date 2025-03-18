<?php

/**
 * access-denied controller
 */
 class Access_denied extends Controller
 {
     public function index()
     {
			 // Check if the 'message' is passed in the query string, otherwise default to 'Access denied!'
			 $message = isset($_GET['message']) ? $_GET['message'] : 'Access denied!';

			 // Optional: Log the message for debugging (to check if it's passed correctly)
			 error_log("Access_denied Message (GET): " . $message);
				 $this->view('access_denied', ['message' => $message]);
     }
 }
