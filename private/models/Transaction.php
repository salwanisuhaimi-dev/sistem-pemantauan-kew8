<?php

/**
 *
 */
class Transaction extends Model
{
	protected $allowedColumns = [
		'id',
    'transaction_id',
		'personnel_id',
		'p_record_id',
		'col_1',
		'col_2',
		'col_3',
		'col_4',
		'col_5',
		'col_6',
		'col_7',
		'col_8',
		'col_9',
		'tarikh_terima_fail',
		'tarikh_dokumen_lengkap',
		'hrmis',
		'tarikh_hrmis',
		'tarikh_bpk',
		'module_id',
		'submodule',
		'status',
		'user_id',
		'kpi_1',
		'kpi_2',
		'kpi_3',
		'kpi_4',
		'kpi_5'
	];

	public $displayName = 'Transaksi';

	protected $beforeInsert = [
		'make_user_id'
	];

	public function make_user_id($data)
    {
        if(isset($_SESSION['USER']->user_id)){
            $data['user_id'] = $_SESSION['USER']->user_id;
        }
        return $data;
    }

}
