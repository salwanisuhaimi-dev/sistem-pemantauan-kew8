<?php

/**
 *
 */
class Personnelrecords extends Controller
{

	 private function getTransactionData($transaction, $id)
	 {

				$query = "
						SELECT
								transactions.*,
								modules.link, modules.name AS module_name,
								personnels.name AS personnel_name
						FROM transactions
						LEFT JOIN personnelrecords
								ON transactions.p_record_id = personnelrecords.p_record_id
            LEFT JOIN personnels
    						ON personnels.personnel_id = personnelrecords.personnel_id
						LEFT JOIN modules
								ON transactions.module_id = modules.id
						WHERE transactions.id in ('$id');
				";

				// Execute the query and return the first result (assuming $transaction->describe() returns an array)
				$data = $transaction->describe($query);

				// Return the first element of the result set, or null if no data is found
				return isset($data[0]) ? $data[0] : null;
	 }

	 function generate_p_record_id($personnel, $p_id) {
			 // 1. Ambil 6 digit pertama daripada personnel_id (kekal seadanya)
			 $middle_code = substr($p_id, 0, 6);
			 $prefix = "PR-" . $middle_code . "-";

			 // 2. Cari p_record_id terakhir yang bermula dengan prefix ini
			 $query = "SELECT p_record_id FROM personnelrecords
								 WHERE p_record_id LIKE :prefix
								 ORDER BY p_record_id DESC LIMIT 1";

			 $lastRecord = $personnel->describe($query, ['prefix' => $prefix . '%']);

			 if ($lastRecord) {
					 // Ambil 3 angka terakhir, tukar ke integer, dan tambah 1
					 $lastNumber = (int)substr($lastRecord[0]->p_record_id, -3);
					 $newNumber = $lastNumber + 1;
			 } else {
					 // Jika rekod pertama, bermula dengan 0001
					 $newNumber = 1;
			 }

			 // 3. Gabungkan: PR- + 6 aksara asal + 3 angka increment
			 return $prefix . str_pad($newNumber, 3, '0', STR_PAD_LEFT);
	 }

		public function edit($transaction_id = null, $p_record_id = null)
		{
				$department   = new Department();
				$departments  = $department->findAll();

				$grade  = new Grade();
				$grades = $grade->findAll();

				$p_record = new Personnelrecord();
				$personnel = new Personnel();

				$transaction = new Transaction();
				$transactionData = $this->getTransactionData($transaction, $transaction_id);
				$data['transaction'] = $transactionData;

        $query = "
                 SELECT
                    p.id AS p_id,
                    p.name AS personnel_name,
										p.personnel_id AS personnel_id,
										p.user_id AS user_id,
                    pr.file_no AS file_no,
                    p.mykad AS mykad,
                    pr.penempatan,
                    pr.grade_desc AS grade_desc,
                    pr.id AS pr_id,
										pr.grade_id As grade_id,
										pr.department_id AS department_id,
                    g.name AS grade_name,
                    d.name AS department_name
                FROM personnelrecords pr
                LEFT JOIN personnels p ON p.personnel_id = pr.personnel_id
                LEFT JOIN grades g ON g.id = pr.grade_id
                LEFT JOIN departments d ON d.id = pr.department_id
                WHERE pr.id = $p_record_id;
                ";
    		$p_recordData = $p_record->describe($query);

				$data['p_record'] = $p_recordData[0];

				$personnel_id = $data['p_record']->p_id;

        if (count($_POST) > 0)
        {

						$submitted_data = [
																'name'          => $_POST['name'],
																'mykad'         => $_POST['mykad'],
    														'file_no'       => "JPA(T)" . $_POST['file_no'],
    														'grade_id'      => $_POST['grade_id'],
    														'department_id' => $_POST['department_id'],
    														'penempatan'    => $_POST['penempatan'],
    														'grade_desc'    => isset($_POST['grade_desc']) ? implode(',', $_POST['grade_desc']) : ''
															];

						$existing_data = [
																'name'          => $data['p_record']->personnel_name,
																'mykad'         => $data['p_record']->mykad,
																'file_no'       => $data['p_record']->file_no,
    														'grade_id'      => $data['p_record']->grade_id,
    														'department_id' => $data['p_record']->department_id,
    														'penempatan'    => $data['p_record']->penempatan,
    														'grade_desc'    => $data['p_record']->grade_desc,
																'personnel_id'  => $data['p_record']->personnel_id
														 ];

						if ($submitted_data !== $existing_data)
						{
								$p_recordData = [
																	'grade_id'      => $submitted_data['grade_id'],
																	'grade_desc'    => $submitted_data['grade_desc'],
																	'department_id' => $submitted_data['department_id'],
																	'penempatan'    => $submitted_data['penempatan'],
																	'file_no'       => $submitted_data['file_no'],
																	'p_record_id'   => $this->generate_p_record_id($personnel, $existing_data['personnel_id']),
																	'personnel_id'  => $existing_data['personnel_id']
															];


									$p_Data = [
															 'name'  => $submitted_data['name'],
															 'mykad' => $submitted_data['mykad']
														];
									// Generate ID baru (PR-xxxxxx-000x)

									$p_record->insert($p_recordData);

									$personnel->update($personnel_id, $p_Data);
									$transaction->update($transaction_id, ['p_record_id' => $p_recordData['p_record_id']]);

									var_dump("yes uh");


									$data['status'] = 'saved';

						} else {
									$data['status'] = 'no_change';
									var_dump("No uh");
						}
				}

				// Example: pull from DB (might be empty)
				$storedValue = (string)($data['p_record']->grade_desc ?? '');

				// Match including the parentheses
				preg_match_all('/\([^)]+\)/', $storedValue, $matches);

				$selectedOptions = $matches[0] ?? [];


 				$this->view('personnelrecord/edit', [
 					'data'=>$data,
 					'grades'=>$grades,
 					'departments'=>$departments,
					'selectedOptions'=>$selectedOptions
			 ]);
		}
}
