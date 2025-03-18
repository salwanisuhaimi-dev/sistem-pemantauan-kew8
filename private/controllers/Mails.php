<?php

class Mails extends Controller
{
		private $mail;

		function __construct()
		{
				$this->mail = new Mail();
		}

		private function formatDate($datetime)
		{
				// Convert the datetime to a timestamp
				$timestamp = strtotime($datetime);

				// Get the current timestamp
				$currentTimestamp = time();

				// Calculate the difference between the current time and the mail timestamp
				$diff = $currentTimestamp - $timestamp;

				// Check if the difference is within the same day (less than 24 hours)
				if ($diff < 86400) { // Less than 24 hours
						return date('H:i', $timestamp); // Display only the time (e.g., 12:34 PM)
				}

				// Check if the difference is within the same yesterday (less than 48 hours)
				if ($diff < 172800) { // Less than 48 hours
						return '1d'; // Display '1d' for yesterday
				}

				// Otherwise, display the full date (e.g., March 14, 2025)
				return date('j M', $timestamp); // Display the full date
		}


		public function index()
		{
				// code...
				if(!Auth::logged_in())
				{
						$this->redirect('login');
				}

				$year = date("Y");

				$limit = 10;
				$pager = new Pager($limit);
				$offset = $pager->offset;
				$query = "
				SELECT
				    users.name AS user_name,
						mails.id AS mail_id,
						mails.post,
						mails.datetime,
						mails.is_read,
						modules.name as module_name,
						personnels.file_no as file_no,
						personnels.name as personnel_name
				FROM mails
				LEFT JOIN users
						ON mails.user_id=users.user_id
				LEFT JOIN transactions
						ON transactions.transaction_id=mails.transaction_id
				LEFT JOIN modules
						ON modules.id=transactions.module_id
				LEFT JOIN personnels
						ON personnels.personnel_id=transactions.personnel_id
				WHERE mails.recipient_id = :user_id
				AND YEAR(mails.datetime) = $year
				ORDER BY mails.id DESC
				LIMIT $limit OFFSET $offset
				";
				$array = ['user_id' => Auth::getUser_id()];
				$data = $this->mail->query($query, $array);

				$processedMails = [];

				foreach ($data as $row) {
    					// Extract values directly from SQL result
							$formattedDatetime = $this->formatDate($row->datetime);

    					$processedMails[] = [
        					'id'             => $row->mail_id,
									'is_read'        => $row->is_read,
        					'module_name'    => $row->module_name ?? 'Unknown Module',
        					'file_no'        => $row->file_no ?? 'N/A',
        					'personnel_name' => !empty($row->personnel_name) ? ucwords($row->personnel_name) : 'Unknown',
									'datetime'       => $formattedDatetime,
        					'post'           => $row->post ?? 'No Post',
        					'user_name'      => (strlen($row->user_name) > 21)
                            					? ucwords(substr($row->user_name, 0, 21)) . "."
                            					: ucwords($row->user_name)
    					];
				}

				if (isset($_POST['delete']) && isset($_POST['checkbox']) && !empty($_POST['checkbox']))
				{
        		// Get the IDs of the selected mails to delete
        		$selectedMails = $_POST['checkbox'];

        		// Create a comma-separated list of IDs
        		$idList = implode(',', array_map('intval', $selectedMails));

        		// Perform the delete query (ensure this query is safe)
        		$deleteQuery = "
            							DELETE FROM mails
            							WHERE id IN ($idList) AND recipient_id = :user_id
        		";

        		$array = ['user_id' => Auth::getUser_id()];

        		// Execute the deletion query
        		$this->mail->query($deleteQuery, $array);

        		// Optionally, redirect or show a success message
        		$this->redirect('mails');
    }


				$this->view('mails/index', [
						'mails' => $processedMails,
						'pager' => $pager,
				]);
		}

	public function content($id = null)
	{
		if(!Auth::logged_in())
		{
			$this->redirect('login');
		}

		$mail = new Mail();

		$query = "
		SELECT
		    sender.name AS sender_name,
				sender.email AS sender_email,
				recipient.name AS recipient_name,
				personnels.file_no AS file_no,
				personnels.name AS personnel_name,
				mails.id AS mail_id,
				mails.post,
				mails.datetime,
				modules.name as module_name,
				modules.link AS module_link,
				personnels.file_no as file_no,
				personnels.name as personnel_name,
				transactions.submodule AS submodule,
				transactions.id AS transaction_id
		FROM mails
		LEFT JOIN users AS sender
				ON mails.user_id=sender.user_id
		LEFT JOIN users AS recipient
				ON mails.recipient_id=recipient.user_id
		LEFT JOIN transactions
				ON transactions.transaction_id=mails.transaction_id
		LEFT JOIN modules
				ON modules.id=transactions.module_id
		LEFT JOIN personnels
				ON personnels.personnel_id=transactions.personnel_id
		WHERE mails.id = $id
		";
		$data = $this->mail->describe($query);
		$data = $data[0];

		$mail = new Mail();
		$mail->query("update mails set is_read = 1 where id = :id", ['id'=>$id]);

		$this->view('mails/content', ['row'=>$data]);
	}

	public function delete($id = null)
	{
		$mail = new Mail();

		$row = $mail->first('id', $id);

		if (count($_POST) > 0)
		{
			$mail->delete($id);
			$this->redirect('mails/index');
		}

		$this->view('mails/delete', [
			'row'=>$row,
		]);
	}


}
