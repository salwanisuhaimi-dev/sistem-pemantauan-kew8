<?php $this->view('includes/header')?>
<?php $this->view('includes/nav')?>

<title>Urusan-urusan lain</title>

<style>

	input[readonly] {

		background-color: white !important;

	}
</style>

<div class="container-fluid p-5 shadow bg-white" style="margin-top: 50px">
	<span class="align-middle" style="font-weight: bold; font-size: 20px"><?= $data['module']->name?></span>
	<span class="align-bottom float-end">

	</span>

	<ul class="nav nav-underline">
			<li class="nav-item">
					<a class="nav-link" href="<?= ROOT?>/home">Dashboard</a>
			</li>
			<li class="nav-item">
					<a class="nav-link" href="<?= ROOT?>/transactions/<?= $data['module']->link?>">Indeks</a>
			</li>
			<li class="nav-item">
					<a class="nav-link active" aria-current="page" class="nav-link" href="#>">Transaksi</a>
			</li>
	</ul>

  <div class="row row-cols-auto mt-3">
    	<div class="col text-secondary pe-0">tagged:</div>
    	<div class="col">
				<div class="p-1 text-primary-emphasis bg-primary-subtle border border-primary-subtle rounded-3">
	 				<?= $data['row']->submodule?>
 				</div>
			</div>
    	<div class="col">
				<div class="p-1 text-primary-emphasis bg-primary-subtle border border-primary-subtle rounded-3">
	 				<?=ucwords($data['row']->personnel->name)?>
 				</div>
			</div>
    	<div class="col">
			</div>
  </div>
</div>

<div class="container-fluid p-4 shadow mx-auto mt-2" style="max-width: 1500px;">
	 <?php if(count($errors) > 0):?>
		<div class="alert alert-warning alert-dismissible fade show p-1" role="alert">
			<strong>Ralat:</strong>
			<?php foreach($errors as $error):?>
				<br><?=$error?>
			<?php endforeach;?>
			<span  type="button" class="close" data-bs-dismiss="alert" aria-label="Close">
				<span aria-hidden="true">&times;</span>
			</span>
		</div>
	<?php else: ?>
		<?php if($row):?>
				<?php $this->view('transaction/modal', ['row'=>$row,'module'=>$module]) ?>
		<?php endif;?>
	<?php endif; ?>

	<?php if($row):?>
		<div class="card">
			<div class="card-header">
				Dokumen
			</div>
			<form method="post" name="Form" onsubmit="return validateForm()">
			    <table class="table ">
			    			<tr>
  			        		<th><span style="color:red">*&nbsp;&nbsp;</span>Jenis Urusan (60)</th>
  			        		<td colspan="3">
  			        			<?php if($row->submodule == ""): ?>

  			        			<textarea name="submodule" required class="form-control" style="text-transform: uppercase;" placeholder="Nyatakan Urusan" style="height: 100px"></textarea>

  			        			<?php else: ?>
  			        				<input readonly type="text" value="<?= ucwords($row->submodule)?>" class="form-control">
  			        				<input hidden type="text" name="submodule" value="<?= $row->submodule?>" class="form-control">
  			        			<?php endif; ?>

  			        		</td>
  			        </tr>
  			        <tr>
    			        <th rowspan="2">Surat</th>
    			        <td>Tarikh Surat</td>
    			        <td>Tarikh Terima Surat</td>
    			        <td>Tarikh Kuatkuasa</td>
  			        </tr>
  			        <tr>
    			        <td>
    				        <input  class="form-control" type="date" name="col_1" id="tarikh_surat"value="<?= $row->col_1 ?>">
    			        </td>
    			        <td>
    				       <input  required class="form-control" type="date" name="col_2" id="tarikh_terima_surat" value="<?= $row->col_2 ?>">
    			        </td>
    			        <td>
    				       <input  required class="form-control" type="date" name="col_3" value="<?= $row->col_3 ?>">
    			        </td>
  			        </tr>
  			        <tr>
  			        	<th rowspan="2">Kelulusan</th>
  			        	<td>Tarikh</td>
  			        	<td></td>
  			        	<td></td>
  			        </tr>
  			        <tr>
  			        	<td><input  class="form-control" type="date" name="col_4" value="<?= $row->col_4 ?>"></td>
  			        	<td></td>
  			        	<td></td>
  			        </tr>
								<tr>
									<th>Kew.8</th>
									<td>
										<div class="form-check">
  										<input class="form-check-input" type="radio" name="col_9" value="1" <?=$row->col_9<2?'checked':''?>>
  										<label class="form-check-label" for="flexRadioDefault1">
    											Ada
  										</label>
										</div>
									</td>
									<td>
										<div class="form-check">
											<input class="form-check-input" type="radio" name="col_9" value="2" <?=$row->col_9>=2?'checked':''?>>
											<label class="form-check-label" for="flexRadioDefault1">
													Tiada
											</label>
										</div>
									</td>
									<td></td>
								</tr>
  			        <tr>
  			    	    <th>Tarikh Dokumen Lengkap</th>
  			    	    <td><input disabled type="date" class="form-control" value="<?= $row->tarikh_dokumen_lengkap ?>"></td>
  			    	    <td></td>
  			    	    <td></td>
  			       </tr>

		        </table>
			</div>
			<br>
				<input type="submit" class="btn btn-primary float-end" value="Simpan">
				<a href="<?=ROOT?>/transactions/display/<?= $row->id?>/urusan_urusan_lain" class="btn btn-danger float-start">Kembali</a>
		    </form>
		    <br>

	<?php else:?>
	 	<h4>something went wrong</h4>
	 <?php endif;?>

</div>
<script type="text/javascript">
	document.querySelector('#tarikh_surat').onchange = function(){
 	   let dtFrom = document.querySelector('#tarikh_surat').value;

	   tarikh_terima_surat.min = new Date(dtFrom).toISOString().split("T")[0];
  };

  let dtFrom = document.querySelector('#tarikh_surat').value;

	   tarikh_terima_surat.min = new Date(dtFrom).toISOString().split("T")[0];
</script>
<?php $this->view('includes/footer')?>
