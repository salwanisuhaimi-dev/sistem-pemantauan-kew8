<?php $this->view('includes/header')?>
<?php $this->view('includes/nav')?>

<style>
	input[readonly] {
		background-color: white !important;
	}
</style>

<?php if (!Auth::sector_w()): ?>

<div class="card gap mt-4 col-md-11 mx-auto" style="max-width: 1500px">
    <div class="card-header">
			<span>Dokumen</span>
			<?php if($data['row']->user_id == Auth::getUser_id()): ?>
				<a class="float-end" style="font-size: 20px" href="<?=ROOT?>/transactions/edit/cuti/<?=$data['row']->id?>">
		    	<i class="fa fa-edit"></i>
				</a>
			<?php endif; ?>
    </div>
    <div class="card-body">
    	<table class="table" style="width: 100%">
				<colgroup>
						<col span="3" style="width:33.33%"></col>
				</colgroup>
	        <tr>
	        		<th class="">Cuti</th>
	        		<td colspan="2">
									<input readonly type="text" class="form-control" value="<?= ucwords($data['row']->submodule)?>">
							</td>
	        </tr>
	        <tr>
    					<th rowspan="2" class="">DOKUMEN</th>
    					<td class="fw-semibold text-secondary">Tarikh Terima Dokumen</td>
    					<td class="fw-semibold text-secondary">Tarikh Kelulusan</td>
  	     	</tr>
  	     	<tr>
    					<td>
		    					<input readonly class="form-control" type="text" value="<?= $data['row']->col_1!="0000-00-00"?get_date($data['row']->col_1):'';?>">
							</td>
							<td>
		    					<input readonly class="form-control" type="text" value="<?= $data['row']->col_2!="0000-00-00"?get_date($data['row']->col_2):'';?>">
    		    	</td>
  	     	</tr>
					<tr>
    					<th rowspan="2" class="">SPECK</th>
    					<td class="fw-semibold text-secondary">Tarikh Kemuka ke SPECK</td>
    					<td class="fw-semibold text-secondary"></td>
  	     	</tr>
  	     	<tr>
    					<td>
		    					<input readonly class="form-control" type="text" value="<?= $data['row']->col_3!="0000-00-00"?get_date($data['row']->col_3):'';?>">
							</td>
							<td>

    		    	</td>
  	     	</tr>
					<?php include(views_path('transaction/inc/tarikh_terima_fail'))?>

  	     	<tr>
  						<th rowspan="2" class="">Tarikh Dokumen Lengkap</th>
							<td class="fw-semibold text-secondary">Tarikh</td>
  						<td></td>
  	    	</tr>
					<tr>
							<td>
									<input readonly class="form-control" type="text" value="<?= $data['row']->tarikh_dokumen_lengkap!="0000-00-00"?get_date($data['row']->tarikh_dokumen_lengkap):'';?>">
							</td>
							<td></td>
					</tr>
					<tr>
  <th rowspan="4" class="">Tempoh (Hari)</th>
  <td class="fw-semibold text-secondary">Tarikh Dokumen Lengkap ke Tarikh Kelulusan</td>
  <td>
    <input readonly class="form-control" type="text" value="<?= ($data['row']->kpi_1 !== null && $data['row']->kpi_1 !== '' && (int)$data['row']->kpi_1 === 0) ? 'N/A' : $data['row']->kpi_1 ?>">
  </td>
</tr>
<tr>
  <td class="fw-semibold text-secondary">Tarikh Terima Dokumen ke Tarikh Kemuka SPECK</td>
  <td>
    <input readonly class="form-control" type="text" value="<?= ($data['row']->kpi_2 !== null && $data['row']->kpi_2 !== '' && (int)$data['row']->kpi_2 === 0) ? 'N/A' : $data['row']->kpi_2 ?>">
  </td>
</tr>
<tr>
  <td class="fw-semibold text-secondary">Tarikh Dokumen Lengkap ke Tarikh Sedia Kew. 8</td>
  <td>
    <input readonly class="form-control" type="text" value="<?= ($data['row']->kpi_5 !== null && $data['row']->kpi_5 !== '' && (int)$data['row']->kpi_5 === 0) ? 'N/A' : $data['row']->kpi_5 ?>">
  </td>
</tr>
<tr>
  <td class="fw-semibold text-secondary">Tarikh Kelulusan ke Tarikh Sah Kew.8</td>
  <td>
    <input readonly class="form-control" type="text" value="<?= ($data['row']->kpi_3 !== null && $data['row']->kpi_3 !== '' && (int)$data['row']->kpi_3 === 0) ? 'N/A' : $data['row']->kpi_3 ?>">
  </td>
</tr>
			</table>
    </div>
</div>

<?php endif;?>
