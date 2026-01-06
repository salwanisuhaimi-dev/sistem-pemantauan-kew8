<?php

/**
 *
 */

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'phpmailer/src/Exception.php';
require 'phpmailer/src/PHPMailer.php';
require 'phpmailer/src/SMTP.php';

class Admin extends Controller
{
	private function getSectorIDs($user, $sector_id)
	{
				$query = "SELECT user_id FROM users WHERE sector_id = '$sector_id'";
				$userRecords = $user->describe($query);
				if ($userRecords)
				{
							// Map user IDs to add double quotes, then join them with commas
							$userIDs = array_map(fn($record) => "\"{$record->user_id}\"", $userRecords);
							return implode(',', $userIDs);  // Join with commas to get the desired format
				}
				return "''";  // Return empty string if no user
	}

	function home()
	{
		$year = date("Y");

		if (!Auth::logged_in())
		{
				$this->redirect('/login');
		}


		if(Auth::logged_in())
		{
			if (!Auth::is_superadmin() && !Auth::is_admin())
			{
				$this->redirect('/login');
			}

		}

		$user                  = new User();
		$total_users_to_verify = $user->count_where('is_verified', '0');
		$total_users           = $user->countAll();

		$hakikiSectorIDs   = $this->getSectorIDs($user, '1');
		$kumpulanSectorIDs = $this->getSectorIDs($user, '3');

		$personnel             = new Personnel();
		$total_personnels      = $personnel->countAll();

		$transaction           = new Transaction();
		$total_transactions    = $transaction->countAll();

		$mail           	     = new Mail();
		$total_mails    	     = $mail->countAll();

		$sector  			         = new Sector();
		$sectors 			         = $sector->findAll();

		$module  			         = new Module();
		$total_modules 		     = $module->countAll();

		$file  			           = new File();
		$total_files 		       = $file->countAll();

		foreach ($sectors as $value1) {

			$result1[] = $user->count_where('sector_id', $value1->id);

			$result1[$value1->id]->name = $value1->name;

		}

		$dept  = new Department();
		$depts = $dept->findAll();

		foreach ($depts as $value2) {

			$result2[]  = $personnel->count_where('department_id', $value2->id);

			if (!isset($result2[$value2->id]))
			{
    				$result2[$value2->id] = new stdClass();
			}

			$result2[$value2->id]->short = $value2->short;

		}

		$data['total_users_to_verify'] = $total_users_to_verify;
		$data['total_users']           = $total_users;
		$data['total_personnels']      = $total_personnels;
		$data['total_transactions']    = $total_transactions;
		$data['total_mails']		       = $total_mails;
		$data['total_modules']		     = $total_modules;
		$data['total_files']		       = $total_files;
		$data['result1']               = $result1;
		$data['result2']               = $result2;

		//full statistics

		$queryStats = "
										SELECT
												COUNT(*) AS Semua,
												SUM(CASE
																WHEN status not in ('Selesai') THEN 1 ELSE 0 END) AS Belum_Selesai,
											  SUM(CASE
																WHEN status in ('Selesai') THEN 1 ELSE 0 END) AS Selesai
							 			FROM transactions;
							 		";

		$valueStats = $transaction->describe($queryStats);

		$queryStatus = "
											SELECT status, COUNT(*) AS total
											FROM transactions
											GROUP BY status
										";

		$valueStatus = $transaction->describe($queryStatus);

		$queryModule = "
							SELECT COUNT(*) AS count, m.name AS module_name, m.link as module_link
							FROM transactions t
							JOIN modules m ON t.module_id = m.id
							WHERE YEAR(t.datetime) = $year
							GROUP BY t.module_id;
							";

		$valueModule = $transaction->describe($queryModule);
		// Define moduleQueries
		$moduleQueries = [
										"select count(*) as count, submodule from transactions where user_id in ($hakikiSectorIDs) and YEAR(datetime) = $year group by submodule",
										"select count(*) as count, submodule from transactions where user_id in ($kumpulanSectorIDs) and YEAR(datetime) = $year group by submodule",
										"select count(*) as count, submodule from transactions where user_id in ($hakikiSectorIDs) and status not in ('Selesai') and YEAR(datetime) = $year group by submodule",
										"select count(*) as count, submodule from transactions where user_id in ($kumpulanSectorIDs) and status not in ('Selesai') and YEAR(datetime) = $year group by submodule",
										"select count(*) as count, submodule from transactions where user_id in ($hakikiSectorIDs) and status in ('Selesai') and YEAR(datetime) = $year group by submodule",
										"select count(*) as count, submodule from transactions where user_id in ($kumpulanSectorIDs) and status in ('Selesai') and YEAR(datetime) = $year group by submodule"
							 ];

		// Run moduleQueries and store results
		$moduleData = [];
		foreach ($moduleQueries as $moduleQuery) {
				$moduleResult = $transaction->describe($moduleQuery);

				if (empty($moduleResult)) {
					$moduleResult = [(object) ['submodule' => '', 'count' => '']];
				}

				$moduleData[] = $moduleResult;
		}

		// Assign result sets to variables for easier reference (optional)
		$dbData1 = $moduleData[0];
		$dbData2 = $moduleData[1];
		$dbData3 = $moduleData[2];
		$dbData4 = $moduleData[3];
		$dbData5 = $moduleData[4];
		$dbData6 = $moduleData[5];


		$this->view('admin/home', [
			'data'=>$data,
			'valueStatus'=>$valueStatus,
			'valueStats'=>$valueStats,
			'valueModule'=>$valueModule,
			'dbData1'=>$dbData1,
			'dbData2'=>$dbData2,
			'dbData3'=>$dbData3,
			'dbData4'=>$dbData4,
			'dbData5'=>$dbData5,
			'dbData6'=>$dbData6,
		]);

	}

	function index($link = null)
	{
		if (!Auth::logged_in())
		{
				$this->redirect('/login');
		}

		if(Auth::logged_in())
		{
			if (!Auth::is_superadmin() && !Auth::is_admin())
			{
				$this->redirect('/login');
			}

		}

		$model    = ucfirst($link);
		$describe = $link . "s";
		$std      = new $model();
		$query    = "describe $describe";

		if(count($_POST) > 0)
		{
			  $column   = $_POST['column'];
		    $datatype = $_POST['datatype'];

		    if(isset($_POST['null']))
		    {
		    	$null = "NULL";
		    } else
		    {
		    	$null = "NOT NULL";
		    }

		    $sql = $std->add_column($column, $datatype, $null);

		    $this->redirect('admin/' . $link);
		}

		$data  = $std->describe($query);

		$this->view("admin/index", [
			'rows'=>$data,
			'link'=>$link,
		]);
	}

	function data($link = null)
	{
		if (!Auth::logged_in())
		{
				$this->redirect('/login');
		}

			if(Auth::logged_in())
			{
					if (!Auth::is_superadmin() && !Auth::is_admin())
					{
							$this->redirect('/login');
					}

		  }

			$model    = ucfirst($link);
			$describe = $link . "s";
			$std      = new $model();
			$query    = "describe $describe";

      $limit       = 20;
	    $pager       = new Pager($limit);
	    $offset      = $pager->offset;

			$data    = $std->describe($query);

			if($link === "personnel")
			{
					$allowed_fields = ['name', 'mykad'];

			}

			else if ($link === "file")
			{
					$allowed_fields = ['transaction_id'];
			}
			else {
				  $allowed_fields = [];
			}

			$sql = "
								SELECT * FROM
								$describe
								ORDER BY ID
								DESC
								LIMIT $limit OFFSET $offset
					  ";

			$search_array = [];

			if(isset($_POST['find']))
			{
					$specialLinks = ['transaction', 'user', 'personnel', 'file', 'mail'];

					$column = in_array($link, $specialLinks) ? $link . '_id' : 'id';

					if (isset($_POST['option']) && $_POST['option'] !== '') {
        			// Sanitize or validate $_POST['option'] here if possible
        			$column = $_POST['option'];
    			}

					$find = '%' . $_POST['find'] . '%';

					$sql  = "
										SELECT * FROM
										$describe
										WHERE $column LIKE :find
									";

					$search_array['find'] = $find;
			}

			$count_query = preg_replace('/SELECT\s+(.*?)\s+FROM/si', 'SELECT COUNT(*) as total FROM', $sql);
			$count_query = preg_replace('/GROUP BY.+?(ORDER BY|LIMIT|$)/si', '$1', $count_query); // remove GROUP BY if exists
			$count_query = preg_replace('/ORDER BY.+?(LIMIT|$)/si', '$1', $count_query); // remove ORDER BY
			$count_query = preg_replace('/LIMIT\s+\d+(\s+OFFSET\s+\d+)?/i', '', $count_query); // remove LIMIT and OFFSET

			$count_result = $std->describe($count_query, $search_array);
			$pager->total_rows = $count_result[0]->total ?? 0;


			$results = $std->describe($sql, $search_array);

			$this->view("admin/data", [
					'rows'=>$results,
					'pager'=>$pager,
					'link'=>$link,
					'fields'=>$data,
					'allowed_fields'=>$allowed_fields
			]);
	}

	public function edit($link = null, $id = null)
	{
		if (!Auth::logged_in())
		{
				$this->redirect('/login');
		}

		if(Auth::logged_in())
		{
			if (!Auth::is_superadmin() && !Auth::is_admin())
			{
				$this->redirect('/login');
			}

		}

		$errors = array();

		$model    = ucfirst($link);
		$describe = $link . "s";
		$std      = new $model();
		$query    = "describe $describe";

		if(count($_POST) > 0)
 		{
 			$std->update($id, $_POST);
 			$this->redirect('admin/data/' . $link);
 		}

		$results = $std->first('id', $id);
		$data    = $std->describe($query);

		$this->view('admin/edit', [
			'fields'=>$data,
			'row'=>$results,
			'errors'=>$errors,
			'link'=>$link,
		]);
	}

	public function add($link = null)
	{
		if (!Auth::logged_in())
		{
				$this->redirect('/login');
		}

		if(Auth::logged_in())
		{
			if (!Auth::is_superadmin() && !Auth::is_admin())
			{
				$this->redirect('/login');
			}

		}

		$errors = array();

		$model    = ucfirst($link);
		$describe = $link . "s";
		$std      = new $model();
		$query    = "describe $describe";

		if(count($_POST) > 0)
 		{
 			$std->insert($_POST);
            $this->redirect('admin/data/' . $link);

 		}

 		$data  = $std->describe($query);

		$this->view('admin/add', [
			'fields'=>$data,
			'errors'=>$errors,
			'link'=>$link
		]);
	}

	public function delete($link = null, $id = null)
	{
		if (!Auth::logged_in())
		{
				$this->redirect('/login');
		}

		if(Auth::logged_in())
		{
			if (!Auth::is_superadmin() && !Auth::is_admin())
			{
				$this->redirect('/login');
			}

		}

		$model    = ucfirst($link);
		$describe = $link . "s";
		$std      = new $model();
		$query    = "describe $describe";

		$row = $std->first('id',$id);

		if(count($_POST) > 0)
 		{

 			$std->delete($id);
 			$this->redirect('admin/' . $link . '/data');

 		}

		$this->view('admin/delete', [
			'row'=>$row,
			'link'=>$link
		]);
	}

	public function delete_col($link = null, $field = null)
	{
		if (!Auth::logged_in())
		{
				$this->redirect('/login');
		}

		if(Auth::logged_in())
		{
			if (!Auth::is_superadmin() && !Auth::is_admin())
			{
				$this->redirect('/login');
			}

		}

		$model    = ucfirst($link);
		$describe = $link . "s";
		$std      = new $model();
		$query    = "describe $describe";

		$std->drop_column($field);

		$this->redirect('admin/' . $link . '/index');
	}

	public function edit_col($link = null, $field = null, $datatype = null)
	{
		if (!Auth::logged_in())
		{
				$this->redirect('/login');
		}

		if(Auth::logged_in())
		{
			if (!Auth::is_superadmin() && !Auth::is_admin())
			{
				$this->redirect('/login');
			}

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
 			$this->redirect('admin/' . $link . '/index');

 		}

		$this->view('admin/edit_col', [
			'row'=>$row,
			'link'=>$link
		]);
	}

	public function verify($link = null)
	{
		if (!Auth::logged_in())
		{
				$this->redirect('/login');
		}

		if(Auth::logged_in())
		{
			if (!Auth::is_superadmin() && !Auth::is_admin())
			{
				$this->redirect('/login');
			}

		}

		$user = new User();
		$data = $user->where('is_verified', '0');

		$total_users_to_verify = $user->count_where('is_verified', '0');

		if (count($_POST) > 0)
		{
		    // Initialize a flag to track the success of all email sends
		    $allEmailsSent = true;

		    foreach ($_POST['checkbox'] as $id) {
		        $user = new User();
		        $data = $user->first('id', $id);

		        $address = $data->email;
		        $name = ucwords($data->name);

		        $gmail = new PHPMailer(true);

		        try {
		            // SMTP configuration
		            $gmail->isSMTP();
		            $gmail->CharSet = "utf-8";
		            $gmail->Host = 'smtp.gmail.com';
		            $gmail->SMTPAuth = true;
		            $gmail->Username = 'salwani.suhaimi99@gmail.com';
		            $gmail->Password = 'gwjmwkzljykizlvc';
		            $gmail->SMTPSecure = 'tls';
		            $gmail->Port = 587;
		            $gmail->SMTPOptions = array(
		                'ssl' => array(
		                    'verify_peer' => false,
		                    'verify_peer_name' => false,
		                    'allow_self_signed' => true
		                )
		            );
		            $gmail->setFrom('salwani.suhaimi99@gmail.com');
		            $gmail->addAddress($address);

		            // Email content
		            $gmail->isHTML(true);
		            $gmail->Subject = "SISTEM PEMANTAUAN PERGERAKAN KEWANGAN. 8: PENGESAHAN AKAUN";
		            $gmail->Body = "<h2>Hi $name,</h2><br>
		                            <p>Akaun anda untuk <strong>SISTEM PEMANTAUAN PERGERAKAN KEWANGAN.8</strong> telah disahkan.</p><br>
		                            <p>Kata laluan sementara adalah <strong>welcome2024</strong></p><br>
		                            <p>Sila log masuk dengan kad pengenalan anda dan ubah kata laluan anda secepat mungkin untuk keselamatan akaun anda.</p><br>
		                            <strong>Sekian, Terima Kasih.</strong><br>
		                            <strong>PASUKAN PEMBANGUNAN SISTEM PEMANTAUAN PERGERAKAN KEWANGAN. 8</strong>";

		            // Send the email
		            if ($gmail->send()) {
		                // Email sent successfully, update user
		                $row['is_verified'] = '1';
		                $user->update($id, $row);
		            } else {
		                // If email fails to send, flag as false
		                $allEmailsSent = false;
		            }
		        } catch (Exception $e) {
		            // In case of error
		            $allEmailsSent = false;
		            // Optionally, log the error for debugging
		            echo "Error sending email: " . $gmail->ErrorInfo;
		        }
		    }

		    // Check if all emails were sent successfully
		    if ($allEmailsSent) {
					echo "Emel telah dihantar dan pengguna telah disahkan";
		    } else {
					echo "Ralat.";
		    }

				//$this->redirect('admin/verify/user');

		}

		$this->view('admin/verify', [
			'rows'=>$data,
			'total_users_to_verify'=>$total_users_to_verify,
			'link'=>$link,
		]);
	}
}
