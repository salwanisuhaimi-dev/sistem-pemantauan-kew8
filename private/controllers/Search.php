<?php

/**
 *
 */
class Search extends Controller
{
	public function index()
	{
		$mykad = filter_input(INPUT_POST, 'mykad', FILTER_SANITIZE_STRING);

		// Validate that the mykad is numeric and has exactly 12 digits
    if (!$mykad || !preg_match('/^\d{12}$/', $mykad)) {
        // If invalid, show an error message
        $this->view('search', ['error' => 'Kad Pengenalan tidak sah. Kad Pengenalan mestilah daripada nombor sahaja.']);
        return;
    }

		$personnel = new Personnel();

		$personnelData = $personnel->first('mykad', $mykad);

		if (!$personnelData) {
            // If no personnel data is found, show an error message and do not proceed to fetch transactions
            $this->view('search', ['error' => 'Pegawai tidak wujud.']);
            return;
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
						 from transactions t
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
