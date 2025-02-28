<?php

/**
 * 
 */
class Submodule extends Model
{
	protected $allowedColumns = [
		'id',
		'module_id',
		'name'
	];

	protected $afterSelect = [
        'get_module'

    ];

	public function get_module($data)
    {
        
        $module = new Module();
        foreach ($data as $key => $row) {
            // code...
            $result = $module->where('id',$row->module_id);
            $data[$key]->module = is_array($result) ? $result[0] : false;
        }
       
        return $data;
    }

}