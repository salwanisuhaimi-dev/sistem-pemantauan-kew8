<br>
<div class="card gap mt-4 col-md-11 mx-auto mb-4" style="max-width: 1500px">
	<div class="card-header">
		<span>DOKUMEN</span>
			<?php if($data['row']->user_id == Auth::getUser_id()): ?>
				<a class="float-end" style="font-size: 20px" href="<?=ROOT?>/transactions/edit/penamatan_perkhidmatan/<?=$data['row']->id?>">
				    <i class="fa fa-edit"></i>
			    </a>
			<?php endif; ?>
	</div>
	<div class="card-body">
		<table class="table">
			<colgroup>
					<col span="4" style="width:25%"></col>
			</colgroup>
			<tr>
			    <th>Persaraan</th>
			    <td colspan="3"><input readonly type="text" class="form-control" value="<?= ucwords($data['row']->submodule)?>">
			    </td>
			</tr>
			<tr>
					<th id="label1">
						<?php
						        $sub = $data['row']->submodule;
						        if (in_array($sub, ["Persaraan Paksa", "Persaraan Terbitan", "Persaraan Pilihan"])) {
						            echo "Tarikh Dokumen Diterima";
						        } else {
						            echo "Tarikh Dokumen Lengkap";
						        }
						    ?>				  </th>
					<td>
						<input readonly class="form-control" type="text" value="<?= $data['row']->tarikh_dokumen_lengkap!="0000-00-00"?get_date($data['row']->tarikh_dokumen_lengkap):'';?>"
						<?php if ($data['row']->submodule === "Peletakan Jawatan"): ?>
										 disabled
										 style="background-color: #c0c6cf  !important; cursor: not-allowed;"
						<?php endif; ?>
						>
					</td>
					<td></td>
					<td></td>
				</tr>

  			<tr>
    			<th rowspan="2">Dokumen</th>
    			<td class="fw-semibold text-secondary">Tarikh Persaraan</td>
    			<td class="fw-semibold text-secondary">Tarikh Surat ke KWAP</td>
    			<td class="fw-semibold text-secondary">
												<?php
												        $sub = $data['row']->submodule;
												        if (in_array($sub, ["Peletakan Jawatan"])) {
												            echo "Tarikh Surat Pemakluman";
												        } else {
												            echo "Tarikh Kelulusan Persaraan";
												        }
												    ?>

					</td>
  			</tr>
  			<tr>
    			<td>
				  		<input readonly class="form-control" type="text" value="<?= $data['row']->col_1!="0000-00-00"?get_date($data['row']->col_1):'';?>">
    			</td>
    			<td>
							<input readonly class="form-control" type="text" value="<?= $data['row']->col_2!="0000-00-00"?get_date($data['row']->col_2):'';?>"
							 <?php if ($data['row']->submodule === "Peletakan Jawatan"): ?>
            						disabled
            						style="background-color: #c0c6cf  !important; cursor: not-allowed;"
				       <?php endif; ?>>
    			</td>
    			<td>
							<input readonly class="form-control" type="text" value="<?= $data['row']->col_3!="0000-00-00"?get_date($data['row']->col_3):'';?>"
							<?php if ($data['row']->submodule === "Persaraan Paksa"): ?>
											 disabled
											 style="background-color: #c0c6cf  !important; cursor: not-allowed;"
							<?php endif; ?>

							>
    			</td>
  			</tr>

				<?php include(views_path('transaction/inc/tarikh_terima_fail'))?>


					<tr>
    	        <th rowspan="2" class="">Tempoh (Hari)</th>
    	        <td class="fw-semibold text-secondary">
								<?php
												$sub = $data['row']->submodule;
												if (in_array($sub, ["Persaraan Paksa", "Persaraan Terbitan", "Persaraan Pilihan"])) {
														echo "Tarikh Dokumen Diterima";
												} else {
														echo "Tarikh Dokumen Lengkap";
												}
										?>

								ke Tarikh Surat ke KWAP
							</td>
    	        <td><input readonly class="form-control" type="text" value="<?= $data['row']->kpi_1?>"></td>
							<td></td>
					 </tr>
					 <tr>
						 <?php if($data['row']->submodule == "Persaraan Pilihan" || $data['row']->submodule == "Persaraan ASK" ): ?>
    	        <td class="fw-semibold text-secondary">
								Tarikh Kelulusan ke Tarikh Sah Kew.8
							</td>
							<?php else: ?>
							<td class="fw-semibold text-secondary">
							 Tarikh KWAP ke Tarikh Sah Kew.8
						 	</td>
					 <?php endif; ?>
    	        <td><input readonly class="form-control" type="text" value="<?= $data['row']->kpi_3 ?>"></td>
							<td></td>
  	     	 </tr>
				 </table>
	</div>

</div>
