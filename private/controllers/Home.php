<?php

/**
 * home controller
 */
class Home extends Controller
{
		function index()
		{

				if (!Auth::logged_in())
				{
						$this->redirect('/login');
				}

				if (Auth::logged_in() && Auth::is_superadmin())
				{
						$this->redirect('admin/home');
				}

				if (Auth::logged_in() && !Auth::sector_w())
				{
						$transaction = new Transaction();

						if (Auth::penyedia())
						{
								$user_id = Auth::getUser_id();
								$string = "'$user_id'";
						}

						else
						{
								$user = new User();
								$data = $user->where_not('sector_id', Auth::getSector_id(), 'unit_id', Auth::getNot_unit_id());

								foreach ($data as $value) {
										$array[] = $value->user_id;
								}

								$string = "";

								foreach ($array as $key) {
										$string .= "'" .$key. "',";
								}

								$string = trim($string,",");

				    }

					 $personnel = new Personnel();

					 $Hakiki    = $personnel->where('penempatan', 'Hakiki');
					 $Kumpulan  = $personnel->where('penempatan', 'Kumpulan');

					 $count_hakiki   = $personnel->count_where('penempatan', '"Hakiki"');
					 $count_kumpulan = $personnel->count_where('penempatan', '"Kumpulan"');

				   if($count_hakiki->count > 0)
					 {
						 		foreach ($Hakiki as $value1) {
									 $array1[] = $value1->personnel_id;
								}

								$string1 = "";

								foreach ($array1 as $key1) {
									$string1 .= "'" .$key1. "',";
								}

								$string1 = trim($string1,",");
					 }
					 else
					 {
							$string1 = "''";
					 }

					if($count_kumpulan->count > 0)
					{
							foreach ($Kumpulan as $value2) {
									$array2[] = $value2->personnel_id;
							}

							$string2 = "";

							foreach ($array2 as $key2) {
									$string2 .= "'" .$key2. "',";
							}

							$string2 = trim($string2,",");
				  }
				  else
				  {
					 		$string2 = "''";
				  }

					$kpi_hakiki   = $transaction->where_and_not('personnel_id', $string1, 'kpi_3', '0');
					$kpi_kumpulan = $transaction->where_and_not('personnel_id', $string2, 'kpi_3', '0');

					$count_kpi_hakiki   = $transaction->count_where_and_not('personnel_id', $string1, 'kpi_3', '0');
					$count_kpi_kumpulan = $transaction->count_where_and_not('personnel_id', $string2, 'kpi_3', '0');

					if($count_kpi_hakiki->count > 0)
					{
							 foreach ($kpi_hakiki as $value3) {
									$array3[] = $value3->personnel_id;
							 }

							 $string3 = "";

							 foreach ($array3 as $key3) {
								 $string3 .= "'" .$key3. "',";
							 }

							 $string3 = trim($string3,",");
					}
					else
					{
						 $string3 = "''";
					}

					if($count_kpi_kumpulan->count > 0)
					{
							 foreach ($kpi_kumpulan as $value4) {
									$array4[] = $value4->personnel_id;
							 }

							 $string4 = "";

							 foreach ($array4 as $key4) {
								 $string4 .= "'" .$key4. "',";
							 }

							 $string4 = trim($string4,",");
					}
					else
					{
						 $string4 = "''";
					}

				 $result1  = $transaction->count_where('user_id', $string);
				 $result2  = $transaction->count_where_and_not('user_id', $string, 'status', 'Selesai');
				 $result3  = $transaction->count_where_and('user_id', $string, 'status', 'Selesai');
				 $result4  = $transaction->count_where_and('user_id', $string, 'status', 'Belum Sediakan');
				 $result5  = $transaction->count_where_and('user_id', $string, 'status', 'Belum Semak');
				 $result6  = $transaction->count_where_and('user_id', $string, 'status', 'Belum Hantar');
				 $status   = "Dihantar' , 'Diagihkan', 'Diterima";
				 $result7  = $transaction->count_where_and('user_id', $string, 'status', $status);
				 $result8  = $transaction->count_where_and('user_id', $string, 'status', 'Kuiri');
				 $result9  = $transaction->countAll();
				 $result10 = $transaction->count_where('personnel_id', $string1);
				 $result11 = $transaction->count_where('personnel_id', $string2);
				 $result12 = $transaction->count_where_and_not('personnel_id', $string1, 'status', 'Selesai');
				 $result13 = $transaction->count_where_and_not('personnel_id', $string2, 'status', 'Selesai');
				 $result14 = $transaction->count_where_not('status', '"Selesai"');
				 $result15 = $transaction->count_where('status', '"Selesai"');
				 $result16 = $transaction->count_where_and('personnel_id', $string1, 'status', 'Selesai');
				 $result17 = $transaction->count_where_and('personnel_id', $string2, 'status', 'Selesai');

				 $query1  = "select count(*) as count, submodule from transactions where personnel_id in ($string1) group by submodule";
				 $data1   = $transaction->describe($query1);

				 $query2  = "select count(*) as count, submodule from transactions where personnel_id in ($string2) group by submodule";
				 $data2   = $transaction->describe($query2);

				 $query3  = "select count(*) as count, submodule from transactions where personnel_id in ($string1) and status not in ('Selesai') group by submodule";
				 $data3   = $transaction->describe($query3);

				 $query4  = "select count(*) as count, submodule from transactions where personnel_id in ($string2) and status not in ('Selesai') group by submodule";
				 $data4   = $transaction->describe($query4);

				 $query5  = "select count(*) as count, submodule from transactions where personnel_id in ($string1) and status in ('Selesai') group by submodule";
				 $data5   = $transaction->describe($query5);

				 $query6  = "select count(*) as count, submodule from transactions where personnel_id in ($string2) and status in ('Selesai') group by submodule";
				 $data6   = $transaction->describe($query6);

				 $module   = new Module();
				 $modules  = $module->findAll();


				 //bilangan sah kew.8



			} else
			{
					$file        = new File();
					$count_files = $file->count_where_and_not('kategori', '"Tindakan Sektor W"', 'tarikh_hantar_dari_s', '0000-00-00');

					if ($count_files->count > 0)
					{
							$files  = $file->where_not('kategori', 'Tindakan Sektor W', 'tarikh_hantar_dari_s', '0000-00-00');

							foreach ($files as $value) {
								$array[] = $value->transaction_id;
						 }

						 $string = "";

						 foreach ($array as $key) {
							 	$string .= "'" .$key. "',";
						 }

						 $string = trim($string,",");
				  } else
					{
							$string = "''";
					}

					$transaction = new Transaction();
					$result1     = $transaction->count_where('transaction_id', $string);
					$result2     = $transaction->count_where_and_not('transaction_id', $string, 'status', 'Selesai');
					$result3     = $transaction->count_where_and('transaction_id', $string, 'status', 'Selesai');
					$result4     = $transaction->count_where_and('transaction_id', $string, 'status', 'Dihantar');
					$result5     = $transaction->count_where_and('transaction_id', $string, 'status', 'Diterima');
					$result6 		 = $transaction->count_where_and('transaction_id', $string, 'status', 'Diagihkan');
					$result7 		 = $transaction->count_where_and('transaction_id', $string, 'status', 'Kuiri');
					$result8 		 = $transaction->count_where_and('transaction_id', $string, 'status', 'Kuiri');
					$result9 		 = $result10 = $result11 = $result12 = $result13 = $result14 = $result15 = $result16 = $result17 = array();

					$data1 = $data2 = $data3 = $data4 = $data5 = $data6 = array();

			}

				$module  = new Module();
				$modules = $module->findAll();

				$count['result1']  = $result1;
				$count['result2']  = $result2;
				$count['result3']  = $result3;
				$count['result4']  = $result4;
				$count['result5']  = $result5;
				$count['result6']  = $result6;
				$count['result7']  = $result7;
				$count['result8']  = $result8;
				$count['result9']  = $result9;
				$count['result10'] = $result10;
				$count['result11'] = $result11;
				$count['result12'] = $result12;
				$count['result13'] = $result13;
				$count['result14'] = $result14;
				$count['result15'] = $result15;
				$count['result16'] = $result16;
				$count['result17'] = $result17;

				$data['data1'] = $data1;
				$data['data2'] = $data2;
				$data['data3'] = $data3;
				$data['data4'] = $data4;
				$data['data5'] = $data5;
				$data['data6'] = $data6;

				$std = new User();
				$getUnitID = $std->first('user_id', Auth::getUser_id());

				$this->view('home', [
					'data'=>$data,
					'count'=>$count,
					'unitID'=>$getUnitID,
					'modules'=>$modules,
				]);
		}
}
