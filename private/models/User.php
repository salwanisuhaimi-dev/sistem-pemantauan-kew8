<?php

/**
 *
 */
class User extends Model
{
	protected $allowedColumns = [
    	'user_id',
      'name',
    	'mykad',
    	'email',
    	'password',
    	'sector_id',
      'unit_id',
      'not_unit_id',
      'role_id',
    	'is_admin',
			'is_superadmin',
      'position_id',
      'is_verified',
			'color',
    ];

    protected $beforeInsert = [
    	'make_user_id',
    	'hash_password',
			'make_color'
    ];

    protected $beforeUpdate = [
        'hash_password'
    ];

    protected $afterSelect = [
        'get_sector',
        'get_unit',
        'get_role',
        'get_position',
    ];

    public function make_user_id($data)
    {
    	$data['user_id'] = sha1($data['mykad']);
    	return $data;
    }

		public function make_color($data)
		{
			 $data['color'] = "#000000";
			 return $data;
		}

    public function hash_password($data)
    {
    	if (isset($data['password'])){
            $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        }

        return $data;
    }

    public function validate($DATA)
    {
        $this->errors = array();

        if(strlen($DATA['mykad']) < 12)
        {
            $this->errors['mykad'] = "Kad Pengenalan haruslah tidak melebihi 12 aksara";
        }

        if($this->where('mykad',$DATA['mykad']))
        {
            $this->errors['mykad'] = "Kad Pengenalan sudah wujud";
        }

        $sector = ['Sektor Pengurusan Personel','Sektor Gaji Dan Bayaran'];

        if(empty($DATA['sector']) || !in_array($DATA['sector'], $sector))
        {
            $this->errors['sector'] = "Sektor tidak wujud";
        }


        if(count($this->errors) == 0)
        {
            return true;
        }

        return false;
    }

    public function get_sector($data)
    {
        $sector = new Sector();
        foreach ($data as $key => $row) {
            $result = $sector->where('id', $row->sector_id);
            $data[$key]->sector = is_array($result) ? $result[0] : false;
        }

        return $data;
    }

    public function get_unit($data)
    {
        $unit = new Unit();
        foreach ($data as $key => $row) {
            $result = $unit->where('id', $row->unit_id);
            $data[$key]->unit = is_array($result) ? $result[0] : false;
        }

        return $data;
    }

    public function get_role($data)
    {
        $role = new Role();
        foreach ($data as $key => $row) {
            $result = $role->where('id', $row->role_id);
            $data[$key]->role = is_array($result) ? $result[0] : false;
        }

        return $data;
    }

    public function get_position($data)
    {
        $position = new Position();
        foreach ($data as $key => $row) {
            $result = $position->where('id', $row->position_id);
            $data[$key]->position = is_array($result) ? $result[0] : false;
        }

        return $data;
    }
}
