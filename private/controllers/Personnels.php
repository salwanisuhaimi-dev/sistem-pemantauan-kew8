<?php

/**
 *
 */
class Personnels extends Controller
{

		public function edit($transaction_id = null, $id = null)
		{

				$personnel = new Personnel();
				$data = $personnel->first('id', $id);

				if ($data->user_id != Auth::getUser_id())
				{
						$this->redirect('access_denied');
				}

				$transaction = new Transaction();
				$result = $transaction->first('id', $transaction_id);

				$department   = new Department();
        $departments  = $department->findAll();

        $grade  = new Grade();
        $grades = $grade->findAll();

        if (count($_POST) > 0)
        {
        		$rows['name']       = $_POST['name'];
        		$rows['file_no']    = "JPA(T)P." . $_POST['file_no'];
        		$rows['grade']      = $_POST['grade'];
        		$rows['department'] = $_POST['department'];
        		$rows['penempatan'] = $_POST['penempatan'];
        		$rows['mykad']      = $_POST['mykad'];

 						$personnel->update($id, $rows);
        }

 				$this->view('personnel/edit', [
 					'result'=>$result,
 					'row'=>$data,
 					'grades'=>$grades,
 					'departments'=>$departments,
 					'result'=>$result
			 ]);
		}
}
