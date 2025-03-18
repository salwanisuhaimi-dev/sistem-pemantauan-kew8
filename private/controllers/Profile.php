<?php

/**
 *
 */
class Profile extends Controller
{

    public function index($id = null)
    {
        $messages = array();
        $user = new User();
        $data = $user->first('id', $id);

        if (count($_POST) > 0)
        {
            $user = new User();
 						$user->update($id, $_POST);

            $messages[] = "Berjaya ditukar. Sila log masuk semula.";

        }

 				$this->view('profile', [
          'data'=>$data,
          'messages'=>$messages
        ]);
		}
}
