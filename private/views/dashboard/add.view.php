<?php $this->view('includes/header')?>
<?php $this->view('includes/nav')?>
<title>Belum Sediakan</title>
<style type="text/css">
	.mr-2 {
		margin-right: .5rem !important;
	}
	.ml-2 {
		margin-left: .5rem !important;
	}
</style>

<?php	if(isset($_POST['checkbox']) && count($_POST) > 0): ?>
<div class="offcanvas modal d-block p-1" style="background-color: #000000ab; visibility: visible;"tabindex="-1" id="staticBackdrop" role="dialog">
	  <div class="modal-dialog">
    		<div class="modal-content">
     				<div class="modal-body">
     						<span>Disimpan</span>
      			</div>
      			<div class="modal-footer">
								<a href="<?= ROOT?>/dashboard/add" class="btn btn-secondary">Tutup</a>		
      			</div>
    		</div>
  	</div>
</div>

<?php endif;?>

<div class="container-fluid p-4 shadow mx-auto" style="margin-top: 100px">
		<?php if(count($errors) > 0):?>
				<div class="alert alert-warning alert-dismissible fade show p-1" role="alert">
			  		<strong>Errors:</strong>
			   				<?php foreach($errors as $error):?>
			  									<br><?=$error?>
			  				<?php endforeach;?>
			  		<span  type="button" class="close" data-bs-dismiss="alert" aria-label="Close">
			    			<span aria-hidden="true">&times;</span>
			  		</span>
				</div>
		<?php endif;?>
		<nav aria-label="breadcrumb">
  			<ol class="breadcrumb">
    				<li class="breadcrumb-item"><a href="<?= ROOT?>/home">Halaman Utama</a></li>
    				<li class="breadcrumb-item"><a href="<?= ROOT?>"><?= $link?></a></li>    		    
  			</ol>
		</nav>

		<form method="post" class="form-inline" style="width:100%">

				<div class="btn-toolbar">
  					<div class="btn-group mr-2">
    			      <label class="col-form-label mr-2"><b>Tarikh: </b></label>
    			      <input type="date" class="form-control mr-2" value="<?php echo date("Y-m-d")?>" name="tarikh_disediakan">
  					</div>
  					<div class="btn-group mr-2">
  							<label class="col-form-label mr-2"><b>Penyemak: </b></label>
  							<input class="col-form-label mr-2" type="radio" name="penyemak_id" value="<?=$penyelia->name?>" checked>
  							<label class="col-form-label mr-2"><?= ucwords($penyelia->name)?></label>
  					
  					<?php if (Auth::getRole() == "Penyemak" && !empty($user->penyelia_id2)): ?>
								<input class="col-form-label mr-2" type="radio" name="penyemak_id" value="<?= $user->penyelia2->user_id?>">
  							<label class="col-form-label mr-2"><?= ucwords($user->penyelia2->name)?></label>
						<?php endif; ?>

  					</div>
  					<div class="form-check">
  							<label class="col-form-label mr-2"><b>Kategori: </b></label>
  							<input class="col-form-label" type="radio" name="kategori" value="Tindakan Sektor W" checked>
  							<label class="col-form-label mr-2">Tindakan Sektor W</label>
  							<input class="col-form-label" type="radio" name="kategori" value="Rekod">
  							<label class="col-form-label mr-2">Rekod</label>
						</div>
  					<div class="btn-group ml-2">
  							<input type="submit" class="btn btn-primary" value="Simpan">
  					</div>
				</div>

 				<div class="clearfix"></div><br>
				
				<div class="card-group justify-content-center">
					  <?php if($rows):?>
								<table class="table table-striped table-hover">
					          <tr>
												<th><input type="checkbox" class="form-check-input" id="check_all"></th>
						            <th>#</th>
						            <th>No Fail</th>
						            <th>Nama</th>
						            <th>Kad Pengenalan</th>
						            
										</tr>

								<?php foreach ($rows as $row):?>					 
										<tr>
												<?php if ($row->tarikh_dokumen_lengkap == "0000-00-00"): ?>
												<td></td>
												<?php else: ?>
												<td><input type="checkbox" class="form-check-input" value="<?= $row->transaction_id?>" name="checkbox[]"></td>	
												<?php endif; ?>
						  					<td><?= !empty($row->submodule) ? strtoupper($row->submodule) : ''?></td>
						  					<td><?=$row->personnel->file_no?></td>
						  					<td><a style="text-decoration: none" href="<?=ROOT?>/transactions/display/<?=$row->id?>/<?= $row->module->link?>"><?=strtoupper($row->personnel->name)?></a>
												</td>
						  					<td><?=$row->personnel->mykad?></td>
          
										</tr>
		 						<?php endforeach;?>
		 						</table>
	 		      <?php else:?>
   				      <div class="col-md-6 offset-md-3"><i>Tiada transaksi</i></div>
	 					<?php endif;?>	 			
				</div>
	</form>
</div>
<?php $this->view('includes/footer')?>

<script>
  $(document).ready(function () {
    $('#check_all').click(function () {
      $('input').prop('checked', this.checked);
    });
  });
</script>