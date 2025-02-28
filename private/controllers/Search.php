<?php

/**
 * 
 */
class Search extends Controller
{
	public function index()
	{
		
		$mykad = $_POST['mykad'];

		$personnel = new Personnel();

		$result = $personnel->first('mykad', $mykad);

		$personnel_id = $result->personnel_id;

		$transaction = new Transaction();

		$data = $transaction->where('personnel_id', $personnel_id);

		$this->view('search', [
				'rows'=>$data,
				'result'=>$result
		]);
		
	}
}