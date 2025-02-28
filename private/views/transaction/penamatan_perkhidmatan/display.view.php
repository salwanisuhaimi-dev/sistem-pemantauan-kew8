<?php $this->view('includes/header')?>
<?php $this->view('includes/nav')?>

<style>
	input[readonly] {
		background-color: white !important;
	}
</style>

	<?php $this->view('transaction/header', ['data'=>$data]); ?>

<?php if (!Auth::sector_w()): ?>
<br>
<div class="card gap mt-4 col-md-11 mx-auto mb-4" style="max-width: 1500px">
	<div class="card-header">
		<span>Dokumen</span>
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
    			<th rowspan="2">Dokumen</th>
    			<td class="fw-semibold text-secondary">Tarikh Persaraan</td>
    			<td class="fw-semibold text-secondary">Tarikh Surat ke KWAP</td>
    			<td class="fw-semibold text-secondary">Tarikh Kelulusan Persaraan</td>
  			</tr>
  			<tr>
    			<td>
				  	<input readonly class="form-control" type="text" value="<?= $data['row']->col_1!="0000-00-00"?get_date($data['row']->col_1):'';?>">
    			</td>
    			<td>
					<input readonly class="form-control" type="text" value="<?= $data['row']->col_2!="0000-00-00"?get_date($data['row']->col_2):'';?>">
    			</td>
    			<td>
					<input readonly class="form-control" type="text" value="<?= $data['row']->col_3!="0000-00-00"?get_date($data['row']->col_3):'';?>">
    			</td>
  			</tr>

  			<tr>
  			    <th>Tarikh Dokumen Lengkap</th>
  			    <td>
  			    	<input readonly class="form-control" type="text" value="<?= $data['row']->tarikh_dokumen_lengkap!="0000-00-00"?get_date($data['row']->tarikh_dokumen_lengkap):'';?>">

  			    </td>
  			    <td></td>
  			    <td></td>
  		    </tr>
					<tr>
    	        <th rowspan="2" class="">Tempoh (Hari)</th>
    	        <td class="fw-semibold text-secondary">Tarikh Dokumen Lengkap ke Tarikh Surat ke KWAP</td>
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

<?php include(views_path('transaction/record'))?>

<?php endif; ?>
