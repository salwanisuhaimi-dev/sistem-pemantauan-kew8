<?php

/**
 *
 */



class Reporting extends Controller
{
    private function getPersonnelIDs($personnel, $penempatan)
    {
        $query = "SELECT * from personnels WHERE penempatan = '$penempatan'";
        $personnelRecords = $personnel->describe($query);

        if ($personnelRecords) {
          // Map personnel IDs to add double quotes, then join them with commas
            $personnelIDs = array_map(fn($record) => "\"{$record->personnel_id}\"", $personnelRecords);
            return implode(',', $personnelIDs);  // Join with commas to get the desired format
        }
        return "''";  // Return empty string if no personnel
    }

    private function getPersonnelIDsFromData($transaction, $personnelIDs)
    {
        $query = "
                SELECT *
                FROM transactions
                WHERE personnel_id IN ($personnelIDs)
                AND kpi_3 not in ('0')
                ";
        $personnelData   = $transaction->describe($query);
        if ($personnelData) {
          // Map personnel IDs to add double quotes, then join them with commas
            $personnelIDs = array_map(fn($record) => "\"{$record->personnel_id}\"", $personnelData);
            return implode(',', $personnelIDs);  // Join with commas to get the desired format
        }
        return "''";  // Return empty string if no personnel

    }

    private function getTransactionCount($transaction, $personnelIDs, $condition, $dateFilter)
    {
        $query = "
            SELECT COUNT(*) AS count
            FROM transactions
            WHERE personnel_id IN ($personnelIDs)
            $condition
            $dateFilter
        ";

        return $transaction->describe($query);
    }

    private function getModuleTransactionCount($transaction, $modules, $personnelIDs, $dateFilter)
    {
        $sum   = [];
        $total = [];

        foreach ($modules as $module) {
            $moduleId = $module->id;

            // Numerator
            $query1 = "
                SELECT COUNT(*) AS count
                FROM transactions
                WHERE personnel_id IN ($personnelIDs)
                AND module_id = $moduleId
                AND kpi_3 <= 7
                AND kpi_3 > 0
                $dateFilter
            ";
            $sum[] = $transaction->describe($query1);

            // Denominator
            $query2 = "
                SELECT COUNT(*) AS count
                FROM transactions
                WHERE personnel_id IN ($personnelIDs)
                AND module_id = $moduleId
                AND kpi_3 > 0
                $dateFilter
            ";
            $total[] = $transaction->describe($query2);
        }
        return [$sum, $total];
    }

    public function index()
	  {
        $dateFilter = "";

        if(isset($_GET['date_start']) && isset($_GET['date_end']))
        {
            $time        = "00:00:00";
            $date_start  = $_GET['date_start'];
            $date_end    = $_GET['date_end'];
            $dateFilter  = "
                           and datetime >= '$date_start'
                           AND datetime <= '$date_end'
                           ";
        }
        else
        {
            $year = date("Y");
            $dateFilter = "
                           and YEAR(datetime) = $year
                           ";
        }

        $personnel            = new Personnel;
        $hakikiPersonnelIDs   = $this->getPersonnelIDs($personnel, 'Hakiki');
        $kumpulanPersonnelIDs = $this->getPersonnelIDs($personnel, 'Kumpulan');

        $transaction = new Transaction;

        $hakikiPersonnelData   = $this->getPersonnelIDsFromData($transaction, $hakikiPersonnelIDs);
        $kumpulanPersonnelData = $this->getPersonnelIDsFromData($transaction, $kumpulanPersonnelIDs);

        $result1a = $this->getTransactionCount($transaction, $hakikiPersonnelData, "AND (kpi_3 <= 7 AND kpi_3 > 0)", $dateFilter);
        $result1b = $this->getTransactionCount($transaction, $hakikiPersonnelData, "AND kpi_3 NOT IN ('0')", $dateFilter);
        $result2a = $this->getTransactionCount($transaction, $kumpulanPersonnelData, "AND (kpi_3 <= 7 AND kpi_3 > 0)", $dateFilter);
        $result2b = $this->getTransactionCount($transaction, $kumpulanPersonnelData, "AND kpi_3 NOT IN ('0')", $dateFilter);

        $result1b = $result1b[0];
        $result2b = $result2b[0];

        $module  = new Module();
        $modules = $module->findAll();

        list($sum1, $total1) = $this->getModuleTransactionCount($transaction, $modules, $hakikiPersonnelData, $dateFilter);
        list($sum2, $total2) = $this->getModuleTransactionCount($transaction, $modules, $kumpulanPersonnelData, $dateFilter);

        $data = [
            'result1a' => $result1a,
            'result1b' => $result1b,
            'result2a' => $result2a,
            'result2b' => $result2b
        ];

		    $this->view('reporting', [
            'data'=>$data,
            'sum1'=>$sum1,
            'total1'=>$total1,
            'sum2'=>$sum2,
            'total2'=>$total2,

          ]
        );
	  }

}
