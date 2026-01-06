<?php

/**
 *
 */
class Personnels extends Controller
{

	 private function getTransactionData($transaction, $id)
	 {

				$query = "
						SELECT
								transactions.*,
								modules.link, modules.name AS module_name,
								personnels.name AS personnel_name
						FROM transactions
						LEFT JOIN personnels
								ON transactions.personnel_id = personnels.personnel_id
						LEFT JOIN modules
								ON transactions.module_id = modules.id
						WHERE transactions.id in ('$id');
				";

				// Execute the query and return the first result (assuming $transaction->describe() returns an array)
				$data = $transaction->describe($query);

				// Return the first element of the result set, or null if no data is found
				return isset($data[0]) ? $data[0] : null;
	 }


		public function edit($transaction_id = null, $personnel_id = null)
		{
			  $transaction = new Transaction();
			  $transactionData = $this->getTransactionData($transaction, $transaction_id);

				$personnel = new Personnel();
				$personnelData = $personnel->first('id', $personnel_id);

				if ($personnelData->user_id != Auth::getUser_id())
				{
						$this->redirect('access_denied');
				}

				$department   = new Department();
        $departments  = $department->findAll();

        $grade  = new Grade();
        $grades = $grade->findAll();

        if (count($_POST) > 0)
        {
        		$row['name']       = $_POST['name'];
        		$row['file_no']    = "JPA(T)" . $_POST['file_no'];
        		$row['grade_id']   = $_POST['grade_id'];

						if (!empty($_POST['grade_desc'])) {
								// Combine values with space between
								$desc = implode(' ', $_POST['grade_desc']);
						} else {
								$desc = ''; // Or set default if nothing is checked
						}

						$row['grade_desc'] = $desc;
        		$row['penempatan'] = $_POST['penempatan'];
        		$row['mykad']      = $_POST['mykad'];
						$row['department_id'] = $_POST['department_id'];

 						$personnel->update($personnel_id, $row);
        }

				$data['transaction'] = $transactionData;
				$data['personnel'] = $personnelData;

				// Example: pull from DB (might be empty)
				$storedValue = (string)($data['personnel']->grade_desc ?? '');

				// Match including the parentheses
				preg_match_all('/\([^)]+\)/', $storedValue, $matches);

				$selectedOptions = $matches[0] ?? [];


 				$this->view('personnel/edit', [
 					'data'=>$data,
 					'grades'=>$grades,
 					'departments'=>$departments,
					'selectedOptions'=>$selectedOptions
			 ]);
		}
}
