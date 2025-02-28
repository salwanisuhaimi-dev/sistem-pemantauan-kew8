<?php

/**
 * main model
 */
class Model extends Database
{
	public $errors = array();

	public function __construct()
	{
		// code...
		if(!property_exists($this, 'table'))
		{
			$this->table = strtolower($this::class) . "s";
		}
	}

	protected function get_primary_key($table)
	{

		$query = "SHOW KEYS from $table WHERE Key_name = 'PRIMARY' ";
		$db = new Database();
		$data = $db->query($query);

		if(!empty($data[0]))
		{
			return $data[0]->Column_name;
		}
		return 'id';
	}

	public function where($column,$value,$orderby = 'desc',$limit = 10,$offset = 0)
	{

		$column = addslashes($column);
		$primary_key = $this->get_primary_key($this->table);

		$query  = "select * from $this->table where $column in (:value) order by $primary_key $orderby limit $limit offset $offset";
		$data   = $this->query($query,[
			'value'=>$value
		]);

		//run functions after select
		if(is_array($data)){
			if(property_exists($this, 'afterSelect'))
			{
				foreach($this->afterSelect as $func)
				{
					$data = $this->$func($data);
				}
			}
		}

		return $data;
	}

	public function where_or($column1,$value1, $column2, $value2)
	{

		$column1 = addslashes($column1);
		$column2 = addslashes($column2);

		$query  = "select * from $this->table where $column1 = :value1 or $column2 = :value2";
		$data   = $this->query($query,[
			'value1'=>$value1,
			'value2'=>$value2
		]);

		//run functions after select
		if(is_array($data)){
			if(property_exists($this, 'afterSelect'))
			{
				foreach($this->afterSelect as $func)
				{
					$data = $this->$func($data);
				}
			}
		}

		return $data;
	}

	public function where_not($column1,$value1, $column2, $value2)
	{

		$column1 = addslashes($column1);
		$column2 = addslashes($column2);

		$query  = "select * from $this->table where $column1 = :value1 and $column2 not in  (:value2)";
		$data   = $this->query($query,[
			'value1'=>$value1,
			'value2'=>$value2
		]);

		//run functions after select
		if(is_array($data)){
			if(property_exists($this, 'afterSelect'))
			{
				foreach($this->afterSelect as $func)
				{
					$data = $this->$func($data);
				}
			}
		}

		return $data;
	}

	public function where_and_not($column1,$value1, $column2, $value2)
	{

		$column1 = addslashes($column1);
		$column2 = addslashes($column2);

		$query  = "select * from $this->table where $column1 in ($value1) and $column2 not in  ($value2)";
		$data   = $this->query($query);

		//run functions after select
		if(is_array($data)){
			if(property_exists($this, 'afterSelect'))
			{
				foreach($this->afterSelect as $func)
				{
					$data = $this->$func($data);
				}
			}
		}

		return $data;
	}

	public function where_and($column1,$value1, $column2, $value2)
	{

		$column1 = addslashes($column1);
		$column2 = addslashes($column2);

		$query  = "select * from $this->table where $column1 = :value1 and $column2 = :value2";
		$data   = $this->query($query,[
			'value1'=>$value1,
			'value2'=>$value2
		]);

		//run functions after select
		if(is_array($data)){
			if(property_exists($this, 'afterSelect'))
			{
				foreach($this->afterSelect as $func)
				{
					$data = $this->$func($data);
				}
			}
		}

		return $data;
	}

	public function where_and_in($column1,$value1, $column2, $value2)
	{

		$column1 = addslashes($column1);
		$column2 = addslashes($column2);

		$query  = "select * from $this->table where $column1 in ($value1) and $column2 = :value2";
		$data   = $this->query($query,[
			'value2'=>$value2
		]);

		//run functions after select
		if(is_array($data)){
			if(property_exists($this, 'afterSelect'))
			{
				foreach($this->afterSelect as $func)
				{
					$data = $this->$func($data);
				}
			}
		}

		return $data;
	}

	public function first($column,$value,$orderby = 'desc')
	{
		$column = addslashes($column);
		$primary_key = $this->get_primary_key($this->table);

		$query = "select * from $this->table where $column = :value order by $primary_key $orderby";
		$data = $this->query($query,[
			'value'=>$value
		]);

		//run functions after select
		if(is_array($data)){
			if(property_exists($this, 'afterSelect'))
			{
				foreach($this->afterSelect as $func)
				{
					$data = $this->$func($data);
				}
			}
		}

		if(is_array($data)){
			$data = $data[0];
		}
		return $data;
	}

	public function last($column,$value,$orderby = 'asc')
	{
		$column = addslashes($column);
		$primary_key = $this->get_primary_key($this->table);

		$query = "select * from $this->table where $column = :value order by $primary_key $orderby";
		$data = $this->query($query,[
			'value'=>$value
		]);

		//run functions after select
		if(is_array($data)){
			if(property_exists($this, 'afterSelect'))
			{
				foreach($this->afterSelect as $func)
				{
					$data = $this->$func($data);
				}
			}
		}

		if(is_array($data)){
			$data = end($data);
		}
		return $data;
	}

	public function findAll()
	{

		$query = "select * from $this->table order by id ASC";
		$data = $this->query($query);

		//run functions after select
		if(is_array($data)){
			if(property_exists($this, 'afterSelect'))
			{
				foreach($this->afterSelect as $func)
				{
					$data = $this->$func($data);
				}
			}
		}

		return $data;

	}

	public function insert($data)
	{
		//remove unwanted columns
		if(property_exists($this, 'allowedColumns'))
		{
			foreach($data as $key => $column)
			{
				if(!in_array($key, $this->allowedColumns))
				{
					unset($data[$key]);
				}
			}

		}

		//run functions before insert
		if(property_exists($this, 'beforeInsert'))
		{
			foreach($this->beforeInsert as $func)
			{
				$data = $this->$func($data);
			}
		}

		$keys = array_keys($data);
		$columns = implode(',', $keys);
		$values = implode(',:', $keys);

		$query = "insert into $this->table ($columns) values (:$values)";

		return $this->query($query,$data);
	}

	public function update($id,$data)
	{

		if(property_exists($this, 'allowedColumns'))
		{
			foreach($data as $key => $column)
			{
				if(!in_array($key, $this->allowedColumns))
				{
					unset($data[$key]);
				}
			}

		}

		//run functions before insert
		if(property_exists($this, 'beforeUpdate'))
		{
			foreach($this->beforeUpdate as $func)
			{
				$data = $this->$func($data);
			}
		}

		$str = "";
		foreach ($data as $key => $value) {
			// code...
			$str .= $key. "=:". $key.",";
		}

		$str = trim($str,",");

		$data['id'] = $id;
		$query = "update $this->table set $str where id = :id";

		return $this->query($query,$data);

	}

	public function delete($id)
	{

		$query = "delete from $this->table where id = :id";
		$data['id'] = $id;
		return $this->query($query,$data);
	}

	public function paginate($limit,$offset)
	{

		$query = "select * from $this->table order by id desc limit $limit offset $offset";
		$data = $this->query($query);

		//run functions after select
		if(is_array($data)){
			if(property_exists($this, 'afterSelect'))
			{
				foreach($this->afterSelect as $func)
				{
					$data = $this->$func($data);
				}
			}
		}

		return $data;
	}

	public function add_column($column, $datatype, $null)
	{
		$query = "alter table $this->table add $column $datatype $null";
		$data = $this->query($query);

		return $data;
	}

	public function drop_column($field)
	{
		$query = "alter table $this->table drop $field";
		$data = $this->query($query);

		return $data;
	}

	public function modify_column($field, $name, $datatype)
	{
		$query = "alter table $this->table change $field $name $datatype not null";
		$data = $this->query($query);

		return $data;

	}

	public function countAll()
	{

		$query = "select count(*) as count from $this->table";
		$data = $this->describe($query);

		if(is_array($data)){
			$data = $data[0];
		}

		return $data;

	}

	public function count_where($column, $value)
	{

		$query = "select count(*) as count from $this->table where $column in ($value)";
		$data = $this->describe($query);

		if(is_array($data)){
			$data = $data[0];
		}

		return $data;

	}

	public function count_where_not($column, $value)
	{

		$query = "select count(*) as count from $this->table where $column not in ($value)";
		$data = $this->describe($query);

		if(is_array($data)){
			$data = $data[0];
		}

		return $data;

	}

	public function count_where_and($column1, $value1, $column2, $value2)
	{

		$query = "select count(*) as count from $this->table where $column1 in ($value1) and $column2 in ('$value2')";
		$data = $this->describe($query);

		if(is_array($data)){
			$data = $data[0];
		}

		return $data;

	}

	public function count_where_and_not($column1, $value1, $column2, $value2)
	{

		$query = "select count(*) as count from $this->table where $column1 in ($value1) and $column2 not in ('$value2')";
		$data = $this->describe($query);

		if(is_array($data)){
			$data = $data[0];
		}


		return $data;

	}


}
