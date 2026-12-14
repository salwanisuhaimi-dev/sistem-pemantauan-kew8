<?php $this->view('includes/header')?>
<?php $this->view('includes/nav')?>

<style>
	input[readonly] {
		background-color: white !important;
	}
</style>

<?php if (!Auth::sector_w()): ?>
	<br>
	<div class="card gap mt-4 col-md-11 mx-auto" style="max-width: 1500px">
		<div class="card-header">
		    <span>DOKUMEN</span>

		    <div class="d-flex align-items-center gap-2">
		        <?php if (Auth::is_Admin()): ?>
		            <a class="btn btn-sm btn-outline-secondary border-0" href="<?= ROOT ?>/transactions/edit/pertukaran/<?= $data['row']->id ?>?admin=1">
		                <i class="fa fa-user-cog"></i> Kemaskini Pentadbir
		            </a>
		        <?php endif; ?>

		        <?php if ($data['row']->user_id == Auth::getUser_id()): ?>
		            <a style="font-size: 20px" href="<?= ROOT ?>/transactions/edit/pertukaran/<?= $data['row']->id ?>">
		                <i class="fa fa-edit"></i>
		            </a>
		        <?php endif; ?>
		    </div>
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
    				<td class="fw-semibold text-secondary">Tarikh Surat</td>
    				<td class="fw-semibold text-secondary">Tarikh Terima</td>
    				<td class="fw-semibold text-secondary">Tarikh Kuatkuasa</td>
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
		    			<th rowspan="2">Tarikh Sandangan Selesai</th>
		    			<td class="fw-semibold text-secondary">Tarikh</td>
		    			<td></td>
		    			<td></td>
		    		</tr>
					<tr>
						<td>
							<input readonly class="form-control" type="text" value="<?= $data['row']->col_1!="0000-00-00"?get_date($data['row']->col_1):'';?>">
						</td>
						<td></td>
						<td></td>
					</tr>

	  				<tr>
	    				<th rowspan="2">LPC/BPK</th>
	    				<td class="fw-semibold text-secondary">Tarikh Terima</td>
	    				<td></td>
	    				<td></td>
	  				</tr>
	  				<tr>
	    				<td>
	 						<input readonly class="form-control" type="text" value="<?= $data['row']->col_5!="0000-00-00"?get_date($data['row']->col_5):'';?>">
	    				</td>
	    				<td></td>
	    				<td></td>
	  				</tr>
				<?php endif;?>

				<?php if($data['row']->submodule == "Pertukaran Masuk" || $data['row']->submodule == "Pertukaran Dalaman"):?>
	  				<tr>
	    				<th rowspan="2">Memo</th>
	    				<td class="fw-semibold text-secondary">Tarikh Memo</td>
	    				<td class="fw-semibold text-secondary">Tarikh Terima</td>
	    				<td></td>
	  				</tr>
	  				<?php if($data['row']->penempatan == "Hakiki"): ?>
		  				<tr>
		    				<td>
		 						<input readonly class="form-control" type="text" value="<?= !empty($data['row']->col_6) && $data['row']->col_6!="0000-00-00"?get_date($data['row']->col_6):'';?>">
		    				</td>
		    				<td>
		    			    	<input readonly class="form-control" type="text" value="<?= !empty($data['row']->col_7) && $data['row']->col_7!="0000-00-00"?get_date($data['row']->col_7):'';?>">
		    				</td>
		    				<td></td>
		  				</tr>
	    			<?php else: ?>
						<tr>
			    			<td>
			    				<input disabled class="form-control" type="text" style="background-color: #c0c6cf;">
			    			</td>
			    			<td>
			    				<input disabled class="form-control" type="text" style="background-color: #c0c6cf;">
			    			</td>
			    			<td></td>
			  			</tr>
	    			<?php endif; ?>
				<?php endif;?>

		  		<?php if ($data['row']->submodule == "Pertukaran Keluar" && $data['row']->col_5 != "0000-00-00"):?>
		  			<tr>
		    			<th rowspan="2">Surat Kelulusan Penangguhan</th>
		    			<td class="fw-semibold text-secondary">Tarikh Surat</td>
		    			<td class="fw-semibold text-secondary">Tarikh Terima</td>
		    			<td></td>
		  			</tr>
		  			<tr>
		    			<td>
							<input readonly class="form-control" type="text" value="<?= $data['row']->col_5!="0000-00-00"?get_date($data['row']->col_5):''; ?>">
		    			</td>
		    			<td>
							<input readonly class="form-control" type="text" value="<?= $data['row']->col_6!="0000-00-00"?get_date($data['row']->col_6):'';?>">
		    			</td>
		    			<td></td>
		  			</tr>
		  		<?php endif; ?>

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
