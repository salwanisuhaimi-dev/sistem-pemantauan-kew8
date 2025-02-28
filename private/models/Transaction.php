<?php

/**
 *
 */
class Transaction extends Model
{
	protected $allowedColumns = [
    'transaction_id',
		'personnel_id',
		'col_1',
		'col_2',
		'col_3',
		'col_4',
		'col_5',
		'col_6',
		'col_7',
		'col_8',
		'col_9',
		'tarikh_dokumen_lengkap',
		'tarikh_hrmis',
		'tarikh_bpk',
		'module_id',
		'submodule',
		'status',
		'user_id',
		'kpi_1',
		'kpi_2',
		'kpi_3',
		'kpi_4'
	];

	protected $beforeInsert = [
		'make_user_id'
	];

	protected $afterSelect = [
		'get_personnel',
		'get_module',
	];

	public function make_user_id($data)
    {
        if(isset($_SESSION['USER']->user_id)){
            $data['user_id'] = $_SESSION['USER']->user_id;
        }
        return $data;
    }

    public function get_personnel($data)
    {

        $personnel = new Personnel();
        foreach ($data as $key => $row) {

            $result = $personnel->where('personnel_id',$row->personnel_id);
            $data[$key]->personnel = is_array($result) ? $result[0] : false;
        }

        return $data;
    }

    public function get_module($data)
    {

        $module = new Module();
        foreach ($data as $key => $row) {

            $result = $module->where('id',$row->module_id);
            $data[$key]->module = is_array($result) ? $result[0] : false;
        }

        return $data;
    }



}
