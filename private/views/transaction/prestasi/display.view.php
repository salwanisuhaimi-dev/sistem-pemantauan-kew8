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
<div class="card gap mt-3 col-md-11 mx-auto" style="max-width: 1500px">
	<div class="card-header">
		<span>Dokumen</span>
		<?php if($data['row']->user_id == Auth::getUser_id()): ?>
			<a class="float-end" style="font-size: 20px" href="<?=ROOT?>/transactions/edit/prestasi/<?=$data['row']->id?>">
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
			    <th>Prestasi</th>
			    <td colspan="3">
			    	<input readonly type="text" class="form-control" value="<?= $data['row']->submodule?>">
			    </td>
			</tr>
			<tr>
    			<th rowspan="2">Surat</th>
    			<td class="fw-semibold text-secondary">Tarikh Surat</td>
    			<td class="fw-semibold text-secondary">Tarikh Terima</td>
    			<td class="fw-semibold text-secondary">Tarikh Kuatkuasa</td>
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

  		 <?php if($data['row']->submodule == "Pemangkuan"): ?>

  			<tr>
  			    <th>Tarikh Surat Setuju Terima</th>
  			    <td>
  			       <input readonly class="form-control" type="text" value="<?= $data['row']->col_4!="0000-00-00"?get_date($data['row']->col_4):'';?>">
  			    </td>
  			    <th>Tarikh Genap Pemantaun<br>Selepas 28 Hari</th>
  			    <td>
  			        <input readonly class="form-control" type="text" value="<?= $data['row']->col_5!="0000-00-00"?get_date($data['row']->col_5):'';?>">
  			    </td>
  			</tr>

  		<?php endif; ?>

  			<tr>
  			    <th>Tarikh Dokumen Lengkap</th>
  			    <td>
  			    	<input readonly class="form-control" type="text" value="<?= $data['row']->tarikh_dokumen_lengkap!="0000-00-00"?get_date($data['row']->tarikh_dokumen_lengkap):'';?>">
  			    </td>
  			    <td></td>
  			    <td></td>
  	       </tr>

  	       <?php include(views_path('transaction/display'))?>
		</table>
	</div>
</div>

<?php include(views_path('transaction/record'))?>
<?php endif; ?>
