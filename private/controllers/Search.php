<?php

/**
 *
 */
class Search extends Controller
{
	public function index()
	{
			if(!Auth::logged_in())
			{
					$this->redirect('/login');
			}

			if ($_SERVER['REQUEST_METHOD'] === 'POST') {
					$find = trim(htmlspecialchars($_POST['find'] ?? ''));
					$_SESSION['last_search'] = $find;
			} else {
					$find = $_SESSION['last_search'] ?? '';
			}

			if (!$find)
			{
        	$this->view('search', ['error' => 'Sila masukkan nombor MyKad atau nama untuk carian.']);
					return;
			}

			$personnel = new Personnel();

			if (preg_match('/^\d{12}$/', $find)) {
        	// Search by MyKad (exact match)
        	$personnelData = $personnel->first('mykad', $find);
        	if (!$personnelData) {
            	$this->view('search', ['error' => 'Kad Pengenalan tidak wujud.']);
            	return;
        	}
    	} else {
        	// Search by name (partial match)
					$personnelData = $personnel->like('name', $find);

        	if (!$personnelData) {
            	$this->view('search', ['error' => 'Tiada pegawai dengan nama tersebut.']);
            	return;
        	}
     	}

			$personnel_id = $personnelData->personnel_id;

			$transaction = new Transaction();
			$limit  = 10;
			$pager  = new Pager($limit);
			$offset = $pager->offset;

			$query = "
						 		SELECT
						 				t.id AS id,
						 				t.submodule,
						 				t.datetime,
						 				t.status,
						 				m.name AS module_name,
						 				m.link AS link,
						 				u.name AS user_name
						 	  FROM transactions t
						 		LEFT JOIN users u
						 			ON t.user_id = u.user_id
						 		LEFT JOIN modules m
						 			ON t.module_id = m.id
						 		WHERE personnel_id in ('$personnel_id')
						 		ORDER BY t.id DESC
						 		LIMIT $limit OFFSET $offset
						 		";

			$transactionData = $transaction->describe($query);

			$data['personnel'] = $personnelData;
			$data['transaction'] = $transactionData;

			$this->view('search', [
					'data'=>$data,
					'pager'=>$pager
			]);

	 }
}
