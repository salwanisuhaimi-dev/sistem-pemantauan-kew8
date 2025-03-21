<?php

/**
 * home controller
 */
class Home extends Controller
{
	private function getUsersIDs($user)
	{
		if (Auth::penyedia())
		{
			return "'" . Auth::getUser_id() . "'";
		}
		else if (Auth::penyemak())
		{
			$query = "SELECT user_id FROM users WHERE sector_id = :sector_id AND unit_id not in (:unit_id)";
			$data  = $user->describe($query,[
						 			'sector_id'=>Auth::getSector_id(),
						 			'unit_id'=>Auth::getNot_unit_id()
						 	]);
			$userID = array_map(function($value) {
				                	return $value->user_id;
				            		}, $data);

      		return "'" . implode("','", $userID) . "'";
		}
		else{
			$query = "SELECT user_id FROM users WHERE sector_id = :sector_id ";
			$data  = $user->describe($query,[
									'sector_id'=>Auth::getSector_id(),
							]);
			$userID = array_map(function($value) {
													return $value->user_id;
												}, $data);

					return "'" . implode("','", $userID) . "'";

		}
	}

	private function getPersonnelIDs($personnel, $penempatan)
    {
		$query = "SELECT personnel_id FROM personnels WHERE penempatan = '$penempatan'";
  		$personnelRecords = $personnel->describe($query);
    	if ($personnelRecords) {
      		// Map personnel IDs to add double quotes, then join them with commas
      		$personnelIDs = array_map(fn($record) => "\"{$record->personnel_id}\"", $personnelRecords);
      		return implode(',', $personnelIDs);  // Join with commas to get the desired format
    	}
        return "''";  // Return empty string if no personnel
    }

	function index()
	{
		$year = date("Y");

		if (!Auth::logged_in())
		{
			$this->redirect('/login');
		}

		if (Auth::logged_in() && Auth::is_superadmin())
		{
			$this->redirect('admin/home');
		}

		if (Auth::logged_in() && !Auth::sector_w())
		{

			$user    = new User();
			$userIDs = $this->getUsersIDs($user);

			$personnel            = new Personnel;
			$hakikiPersonnelIDs   = $this->getPersonnelIDs($personnel, 'Hakiki');
			$kumpulanPersonnelIDs = $this->getPersonnelIDs($personnel, 'Kumpulan');

			$transaction = new Transaction();
			$start_time_query = microtime(true);

			// Optimized Query using CTE
 			$sql = "
		 			WITH transaction_counts AS (
				 		SELECT
						COUNT(*) AS Semua,
						 	SUM(CASE WHEN status NOT IN ('Selesai') THEN 1 ELSE 0 END) AS B_Selesai,
						 	SUM(CASE WHEN status IN ('Selesai') THEN 1 ELSE 0 END) AS Selesai,
						 	SUM(CASE WHEN status IN ('Belum Sediakan') THEN 1 ELSE 0 END) AS B_Sediakan,
						 	SUM(CASE WHEN status IN ('Belum Semak') THEN 1 ELSE 0 END) AS B_Semak,
						 	SUM(CASE WHEN status IN ('Belum Hantar') THEN 1 ELSE 0 END) AS B_Hantar,
							SUM(CASE WHEN status IN ('Belum Rekod') THEN 1 ELSE 0 END) AS B_Rekod,
						 	SUM(CASE WHEN status IN ('Dihantar', 'Diagihkan', 'Diterima') THEN 1 ELSE 0 END) AS D_Tindakan,
						 	SUM(CASE WHEN status IN ('Kuiri') THEN 1 ELSE 0 END) AS Kuiri
				 		FROM transactions
				 		WHERE user_id IN ($userIDs)
						AND YEAR(datetime) = $year
		 			),
		 			hakiki_counts AS (
				 	SELECT
					COUNT(*) AS H_Semua,
						SUM(CASE WHEN status IN ('Selesai') THEN 1 ELSE 0 END) AS H_Selesai,
						SUM(CASE WHEN status NOT IN ('Selesai') THEN 1 ELSE 0 END) AS H_B_Selesai
				 	FROM transactions
				 	WHERE personnel_id IN ($hakikiPersonnelIDs)
					AND YEAR(datetime) = $year
		 			),
		 			kumpulan_counts AS (
				 	SELECT
					COUNT(*) AS K_Semua,
						SUM(CASE WHEN status IN ('Selesai') THEN 1 ELSE 0 END) AS K_Selesai,
						SUM(CASE WHEN status NOT IN ('Selesai') THEN 1 ELSE 0 END) AS K_B_Selesai
				 	FROM transactions
				    WHERE personnel_id IN ($kumpulanPersonnelIDs)
					AND YEAR(datetime) = $year
					),
					all_transactions AS (
					SELECT
						COUNT(*) AS total_transactions,
						SUM(CASE WHEN status IN ('Selesai') THEN 1 ELSE 0 END) AS total_Selesai,
						SUM(CASE WHEN status NOT IN ('Selesai') THEN 1 ELSE 0 END) AS total_B_Selesai
					FROM transactions
					WHERE YEAR(datetime) = $year
					)
		 			SELECT * FROM transaction_counts, hakiki_counts, kumpulan_counts, all_transactions
 					";
			$value = $transaction->describe($sql);

			$query = "
					SELECT COUNT(*) AS count, m.name AS module_name, m.link as module_link
					FROM transactions t
					JOIN modules m ON t.module_id = m.id
					WHERE t.user_id IN ($userIDs)
					AND YEAR(t.datetime) = $year
					GROUP BY t.module_id;
					";

			$moduleDatas = $transaction->describe($query);
			// Define queries
			$queries = [
				"select count(*) as count, submodule from transactions where personnel_id in ($hakikiPersonnelIDs) and YEAR(datetime) = $year group by submodule",
				"select count(*) as count, submodule from transactions where personnel_id in ($kumpulanPersonnelIDs) and YEAR(datetime) = $year group by submodule",
				"select count(*) as count, submodule from transactions where personnel_id in ($hakikiPersonnelIDs) and status not in ('Selesai') and YEAR(datetime) = $year group by submodule",
				"select count(*) as count, submodule from transactions where personnel_id in ($kumpulanPersonnelIDs) and status not in ('Selesai') and YEAR(datetime) = $year group by submodule",
				"select count(*) as count, submodule from transactions where personnel_id in ($hakikiPersonnelIDs) and status in ('Selesai') and YEAR(datetime) = $year group by submodule",
				"select count(*) as count, submodule from transactions where personnel_id in ($kumpulanPersonnelIDs) and status in ('Selesai') and YEAR(datetime) = $year group by submodule"
			];

			// Run queries and store results
			$data = [];
			foreach ($queries as $query) {
							$result = $transaction->describe($query);

							if (empty($result)) {
								$result = [(object) ['submodule' => '', 'count' => '']];
					    }

					    $data[] = $result;
			}

			// Assign result sets to variables for easier reference (optional)
			$data1 = $data[0];
			$data2 = $data[1];
			$data3 = $data[2];
			$data4 = $data[3];
			$data5 = $data[4];
			$data6 = $data[5];

			$getUnitID = $user->first('user_id', Auth::getUser_id());
		}

		else
		{
			$data1 = array();
			$data2 = array();
			$data3 = array();
			$data4 = array();
			$data5 = array();
			$data6 = array();

			$transaction = new Transaction();
			// Optimized Query using CTE
			$sql = "
			SELECT
			    COUNT(DISTINCT t.transaction_id) AS all_transactions,
			    COUNT(DISTINCT CASE
			        WHEN t.status IN ('Dihantar', 'Diterima', 'Diagihkan', 'Kuiri', 'Belum Rekod', 'Selesai') THEN t.transaction_id
			    END) AS Semua,
			    COUNT(DISTINCT CASE WHEN t.status = 'Dihantar' THEN t.transaction_id END) AS Dihantar,
			    COUNT(DISTINCT CASE WHEN t.status = 'Diterima' THEN t.transaction_id END) AS Diterima,
			    COUNT(DISTINCT CASE WHEN t.status = 'Diagihkan' THEN t.transaction_id END) AS Diagihkan,
			    COUNT(DISTINCT CASE WHEN t.status = 'Kuiri' THEN t.transaction_id END) AS Kuiri,
			    COUNT(DISTINCT CASE WHEN t.status IN ('Belum Rekod','Selesai') THEN t.transaction_id END) AS B_Rekod,
			    COUNT(DISTINCT CASE
			        WHEN t.status NOT IN ('Belum Rekod') AND t.status IN ('Dihantar', 'Diterima', 'Diagihkan', 'Kuiri')
			        THEN t.transaction_id
			    END) AS B_Selesai
			FROM transactions t
			WHERE YEAR(t.datetime) = $year
			AND t.transaction_id IN (
			    SELECT DISTINCT f.transaction_id
			    FROM files f
			    WHERE f.kategori = 'Tindakan Sektor W'
			);
			";
			$value = $transaction->describe($sql);

			$query = "
			SELECT
			    COUNT(DISTINCT t.transaction_id) AS count,
			    m.name AS module_name,
			    m.link AS module_link
			FROM transactions t
			JOIN modules m ON t.module_id = m.id
			JOIN (
			    SELECT DISTINCT transaction_id
			    FROM files
			    WHERE kategori = 'Tindakan Sektor W'
			) f ON t.transaction_id = f.transaction_id
			WHERE YEAR(t.datetime) = $year
			AND t.status IN ('Dihantar', 'Diterima', 'Diagihkan', 'Kuiri', 'Belum Rekod', 'Selesai')
			GROUP BY t.module_id, m.name, m.link;
			";

			$moduleDatas = $transaction->describe($query);
			$user = new User();
			$getUnitID = $user->first('user_id', Auth::getUser_id());

		}

			$this->view('home', [
				'getUnitID'=>$getUnitID,
				'value'=>$value,
				'moduleDatas'=>$moduleDatas,
				'data1'=>$data1,
				'data2'=>$data2,
				'data3'=>$data3,
				'data4'=>$data4,
				'data5'=>$data5,
				'data6'=>$data6
			]);

	}

	function status($link="")
	{
		$messages = array();
		$user    = new User();
		$userIDs = $this->getUsersIDs($user);

		$transaction = new Transaction();
		$limit       = 10;
		$pager       = new Pager($limit);
		$offset      = $pager->offset;

		$array['status'] = ($link === "dalam_tindakan") ? "'Dihantar', 'Diterima', 'Diagihkan'" : "'" . ucwords(str_replace('_', ' ', $link)) . "'";

		if (Auth::sector_w())
		{
			$query = "
				SELECT
					t.id AS id, t.submodule AS submodule, t.datetime AS datetime, t.user_id AS user_id,
					t.transaction_id AS transaction_id, t.tarikh_dokumen_lengkap AS tarikh_dokumen_lengkap,
					p.name AS name, p.mykad AS mykad, p.file_no AS file_no,
					m.link
				FROM transactions t
				LEFT JOIN personnels p ON t.personnel_id = p.personnel_id
				LEFT JOIN modules m ON t.module_id = m.id
				LEFT JOIN files f ON t.transaction_id = f.transaction_id
				WHERE t.status IN ({$array['status']})
				AND f.kategori IN ('Tindakan Sektor W')
				AND f.kuiri < 1
				ORDER BY t.id DESC
				LIMIT $limit OFFSET $offset

			";
		}
		else
		{

			$query = "
				SELECT
					t.id AS id, t.submodule AS submodule, t.datetime AS datetime, t.user_id AS user_id,
					t.transaction_id AS transaction_id, t.tarikh_dokumen_lengkap AS tarikh_dokumen_lengkap,
					p.name AS name, p.mykad AS mykad, p.file_no AS file_no,
					m.link
				FROM transactions t
				LEFT JOIN personnels p ON t.personnel_id = p.personnel_id
				LEFT JOIN modules m ON t.module_id = m.id
				WHERE t.user_id IN ($userIDs)
				AND t.status IN ({$array['status']})
				ORDER BY t.id DESC
				LIMIT $limit OFFSET $offset
				";
		}

		$data  = $transaction->describe($query);

		$this->view('status', [
				'link'=>$link,
				'rows'=>$data,
				'pager'=>$pager,
	  ]);

	}

}
