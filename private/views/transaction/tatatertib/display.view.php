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
<div class="card gap mt-4 col-md-11 mx-auto" style="max-width: 1500px">
	<div class="card-header">
		<span>Dokumen</span>
		<?php if($data['row']->user_id == Auth::getUser_id()): ?>
			<a class="float-end" style="font-size: 20px" href="<?=ROOT?>/transactions/edit/tatatertib/<?=$data['row']->id?>">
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
			    <th>Hukuman</th>
			    <td><input readonly type="text" class="form-control" value="<?= ucwords($data['row']->submodule)?>">
			    </td>
			    <td></td>
			    <td></td>
			</tr>
			<tr>
    			<th rowspan="2">Surat</th>
    			<td>Tarikh Terima Surat</td>
    			<td>Tarikh Surat</td>
    			<td>Tarikh Kuatkuasa Surat</td>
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

  			<?php include(views_path('transaction/display'))?>
		</table>
	</div>
</div>

<?php include(views_path('transaction/record'))?>
<?php endif; ?>
