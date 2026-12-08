
<?php if (!Auth::sector_w()): ?>

<br>
<div class="card gap mt-4 col-md-11 mx-auto" style="max-width: 1500px">
	<div class="card-header">
		<span>DOKUMEN</span>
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
    			<td class="fw-semibold text-secondary">Tarikh Terima Surat</td>
    			<td class="fw-semibold text-secondary">Tarikh Surat</td>
    			<td class="fw-semibold text-secondary">Tarikh Kuatkuasa Surat</td>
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
				<?php include(views_path('transaction/inc/tarikh_terima_fail'))?>

			<tr>
  			    <th rowspan="2">Tarikh Dokumen Lengkap</th>
						<td class="fw-semibold text-secondary">Tarikh</td>
						<td></td>
						<td></td>
			</tr>
			<tr>

  			    <td>
  			    	<input readonly class="form-control" type="text" value="<?= $data['row']->tarikh_dokumen_lengkap!="0000-00-00"?get_date($data['row']->tarikh_dokumen_lengkap):'';?>">
  			    </td>
  			    <td></td>
  			    <td></td>
  			</tr>
				<?php include(views_path('transaction/inc/display'))?>

		</table>
	</div>
</div>
<?php endif; ?>
