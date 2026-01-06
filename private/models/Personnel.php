<?php

/**
 *
 */
class Personnel extends Model
{

    protected $allowedColumns = [
        'personnel_id',
    	  'file_no',
    	  'name',
    	  'mykad',
    	  'grade_id',
    	  'department_id',
    	  'penempatan',
        'user_id',
        'grade_desc'
    ];

    public $displayName = 'Personel';

    protected $beforeInsert = [
        'make_user_id',
        'make_personnel_id'
    ];

    protected $afterSelect = [
        'get_user',
        'get_grade',
        'get_department'

    ];

    public function make_user_id($data)
    {
        if(isset($_SESSION['USER']->user_id)){
            $data['user_id'] = $_SESSION['USER']->user_id;
        }
        return $data;
    }

    public function make_personnel_id($data)
    {
        $data['personnel_id'] = sha1($data['mykad']);
        return $data;
    }


    public function get_user($data)
    {

        $user = new User();
        foreach ($data as $key => $row) {
            // code...
            $result = $user->where('user_id',$row->user_id);
            $data[$key]->user = is_array($result) ? $result[0] : false;
        }

        return $data;
    }

    public function get_grade($data)
    {

        $grade = new Grade();
        foreach ($data as $key => $row) {
            // code...
            $result = $grade->where('id',$row->grade_id);
            $data[$key]->grade = is_array($result) ? $result[0] : false;
        }

        return $data;
    }

    public function get_department($data)
    {

        $department = new Department();
        foreach ($data as $key => $row) {
            // code...
            $result = $department->where('id',$row->department_id);
            $data[$key]->department = is_array($result) ? $result[0] : false;
        }

        return $data;
    }

}
