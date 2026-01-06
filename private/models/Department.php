<?php

/**
 *
 */
class Department extends Model
{
	protected $allowedColumns = [
    'id',
		'name',
		'short'
	];

	public $displayName = 'Bahagian';

	public function validate($DATA,$id = '')
    {
        $this->errors = array();

        if(trim($id) == ""){
            if($this->where('dept_name',$DATA['dept_name']))
            {
                $this->errors['dept_name'] = "Bahagian sudah wujud.";
            }
        }else{
            if($this->query("select dept_name from $this->table where dept_name = :dept_name",['dept_name'=>$DATA['dept_name']]))
            {
                $this->errors['dept_name'] = "Bahagian sudah wujud";
            }
        }

        if(count($this->errors) == 0)
        {
            return true;
        }

        return false;
    }
}
