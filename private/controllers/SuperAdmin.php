<?php

/**
 *
 */

class SuperAdmin extends Controller
{

	public function delete_col($link = null, $field = null)
	{
		if (!Auth::logged_in())
		{
				$this->redirect('/login');
		}

		$model    = ucfirst($link);
		$describe = $link . "s";
		$std      = new $model();
		$query    = "describe $describe";

		$std->drop_column($field);

		$this->redirect('superadmin/' . $link . '/index');
	}

	public function edit_col($link = null, $field = null, $datatype = null)
	{
		if (!Auth::logged_in())
		{
				$this->redirect('/login');
		}

		$model    = ucfirst($link);
		$describe = $link . "s";
		$std      = new $model();
		$query    = "describe $describe";

		$row['field'] = $field;
        $row['datatype'] = $datatype;

        if(count($_POST) > 0)
 		{
 			$name = $_POST['name'];
 			$datatype = $_POST['datatype'];

 			$std->modify_column($field, $name, $datatype);
 			$this->redirect('superadmin/' . $link . '/index');

 		}

		$this->view('superadmin/edit_col', [
			'row'=>$row,
			'link'=>$link
		]);
	}


}
