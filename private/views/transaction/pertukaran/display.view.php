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
					<a class="float-end" style="font-size: 20px" href="<?=ROOT?>/transactions/edit/pertukaran/<?=$data['row']->id?>">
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
	    			<th>Pertukaran</th>
	    			<td colspan="3">
	    				<input readonly class="form-control" type="text" value="<?= ucwords($data['row']->submodule)?>">
	    			</td>
	    		</tr>
	    		<tr>
    				<th rowspan="2">Surat Arahan Pertukaran</th>
    				<td>Tarikh Surat</td>
    				<td>Tarikh Terima</td>
    				<td>Tarikh Kuatkuasa</td>
  				</tr>
  				<tr>
    				<td>
						<input readonly class="form-control" type="text" value="<?= $data['row']->col_2!="0000-00-00"?get_date($data['row']->col_2):'';?>">
    				</td>
    				<td>
						<input readonly class="form-control" type="text" value="<?= $data['row']->col_3!="0000-00-00"?get_date($data['row']->col_3):'';?>">
    				</td>
    				<td>
 						<input readonly class="form-control" type="text" value="<?= $data['row']->col_4!="0000-00-00"?get_date($data['row']->col_4):'';?>">
    				</td>
  				</tr>

	    		<?php if($data['row']->submodule == "Pertukaran Masuk"):?>

	    		<tr>
	    			<th>Tarikh Sandangan Selesai</th>
	    			<td>
	    				<input readonly class="form-control" type="text" value="<?= $data['row']->col_1!="0000-00-00"?get_date($data['row']->col_1):'';?>">
	    			</td>
	    			<td></td>
	    			<td></td>
	    		</tr>

  				<tr>
    				<th rowspan="2">LPC</th>
    				<td>Tarikh Terima</td>
    				<td></td>
    				<td></td>
  				</tr>
  				<tr>
    				<td>
 						<input readonly class="form-control" type="text" value="<?= $data['row']->col_5!="0000-00-00"?get_date($data['row']->col_5):'';?>">
    				</td>
    				<td>
    				</td>
    				<td>
    				</td>
  				</tr>
  				<tr>
    				<th rowspan="2">Memo</th>
    				<td>Tarikh Memo</td>
    				<td>Tarikh Terima</td>
    				<td></td>
  				</tr>
  				<?php if($data['row']->personnel->penempatan == "Hakiki"): ?>
  				<tr>
    				<td>
 						<input readonly class="form-control" type="text" value="<?= $data['row']->col_6!="0000-00-00"?get_date($data['row']->col_6):'';?>">
    				</td>
    				<td>
    			    	<input readonly class="form-control" type="text" value="<?= $data['row']->col_7!="0000-00-00"?get_date($data['row']->col_7):'';?>">
    				</td>
    				<td>
    				</td>
  			</tr>
    		<?php else: ?>
			<tr>
    			<td>
    				<input disabled class="form-control" type="text"  style="background-color: #c0c6cf;">
    			</td>
    			<td>
    				<input disabled class="form-control" type="text"  style="background-color: #c0c6cf;">
    			</td>
    			<td>
    			</td>
  			 </tr>
    		<?php endif; ?>
    		<tr>
    			<th rowspan="2">Fail Peribadi</th>
    			<td>Jilid</td>
    			<td>Tarikh Terima</td>
    			<td></td>
  			</tr>
  			<tr>
  				<td>
  					<input readonly class="form-control" type="number" value="<?= $data['row']->col_9?>">
  				</td>
  				<td>
  					<input readonly class="form-control" type="text" value="<?= $data['row']->col_8!="0000-00-00"?get_date($data['row']->col_8):'';?>">
  				</td>
  				<td></td>
  			</tr>
		<?php endif;?>

  		<?php if ($data['row']->submodule == "Pertukaran Keluar" && $data['row']->col_5 != "0000-00-00"):?>
  			<tr>
    			<th rowspan="2">Surat Kelulusan Penangguhan</th>
    			<td>Tarikh Surat</td>
    			<td>Tarikh Terima</td>
    			<td></td>
  			</tr>
  			<tr>
    			<td>
					<input readonly class="form-control" type="text" value="<?= $data['row']->col_5!="0000-00-00"?get_date($data['row']->col_5):''; ?>">
    			</td>
    			<td>
					<input readonly class="form-control" type="text" value="<?= $data['row']->col_6!="0000-00-00"?get_date($data['row']->col_6):'';?>">
    			</td>
    			<td>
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
