<?php
// app/Controller/ExcelController.php
require_once 'app/Model/ExcelModel.php';

class ExcelController extends Controller
{
    public function downloadTransactions()
    {
        $excelModel = new ExcelModel();
        $transactions = $excelModel->getTransactions();

        // Set CSV headers
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment;filename="transactions.csv"');
        header('Cache-Control: max-age=0');

        $output = fopen('php://output', 'w');

        if (!empty($transactions)) {
            // Write column headers
            fputcsv($output, array_keys($transactions[0]));

            // Write data rows
            foreach ($transactions as $row) {
                fputcsv($output, $row);
            }
        }

        fclose($output);
        exit;
    }
}
