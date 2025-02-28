<?php

class Mails extends Controller
{
		private $mail;

		function __construct()
		{
				$this->mail = new Mail();
		}

		function index()
		{
				// code...
				if(!Auth::logged_in())
				{
						$this->redirect('login');
				}

				$limit = 10;
				$pager = new Pager($limit);
				$offset = $pager->offset;
				$query = "
				SELECT users.name AS user_name,
				mails.id,
				mails.post,
				mails.datetime,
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
				ORDER BY mails.id DESC
				LIMIT $limit OFFSET $offset
				";
				$array = ['user_id' => Auth::getUser_id()];
				$data = $this->mail->query($query, $array);

				$processedMails = [];

				foreach ($data as $row) {
    					// Extract values directly from SQL result 
    					$processedMails[] = [
        					'id'             => $row->id,
        					'module_name'    => $row->module_name ?? 'Unknown Module',
        					'file_no'        => $row->file_no ?? 'N/A',
        					'personnel_name' => !empty($row->personnel_name) ? ucwords($row->personnel_name) : 'Unknown',
									'datetime'       => $row->datetime,
        					'post'           => $row->post ?? 'No Post',
        					'user_name'      => (strlen($row->user_name) > 21)
                            					? ucwords(substr($row->user_name, 0, 21)) . "."
                            					: ucwords($row->user_name)
    					];
				}

				$this->view('mails/index', [
						'mails' => $processedMails,
						'pager' => $pager,
				]);
		}

	function content($id = null)
	{
		if(!Auth::logged_in())
		{
			$this->redirect('login');
		}

		$mail = new Mail();
		$row = $mail->first('id', $id);

		$mail = new Mail();
		$mail->query("update mails set is_read = 1 where id = :id", ['id'=>$id]);

		$this->view('mails/content', ['row'=>$row]);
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
