<?php

/**
 *
 */
class Position extends Model
{
		protected $allowedColumns = [
				'id',
				'name',
				'sector_id',
    		'role_id',
				'short'
		];

		protected $afterSelect = [
        'get_sector'

    ];

		public $displayName = 'Jawatan';

    public function get_sector($data)
    {

        $sector = new Sector();
        foreach ($data as $key => $row) {
            // code...
            $result = $sector->where('id',$row->sector_id);
            $data[$key]->sector = is_array($result) ? $result[0] : false;
        }

        return $data;
    }

    public function get_role($data)
    {

        $role = new Role();
        foreach ($data as $key => $row) {
            // code...
            $result = $sector->where('id',$row->role_id);
            $data[$key]->sector = is_array($result) ? $result[0] : false;
        }

        return $data;
    }

}
