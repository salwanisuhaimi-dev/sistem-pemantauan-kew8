<?php $this->view('includes/header')?>
<?php $this->view('includes/nav')?>

<title>Kemaskini</title>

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
			    <table class="table">
			    		<colgroup>
			    			 <col span="3" style="width: 33%">
			    		</colgroup>
			    			<tr>
  			        		<th>Prestasi</th>
  			        		<td>
  			        			<?php if($row->submodule == ""): ?>
  			        				<select required class="form-select" name="submodule" id="submodule" style="text-transform: capitalize;" onchange="myFunction(event)">
                                    <option value="">Pilih...</option>
                                    	<?php foreach ($submodules as $submodule):?>
  				    		            	<option style="text-transform: capitalize;" value="<?= $submodule->name ?>"><?= $submodule->name ?></option>
						                <?php endforeach;?>
                      </select>
  			        			<?php else: ?>
  			        				<input disabled type="text" value="<?= $row->submodule?>" class="form-control">
  			        				<input hidden type="text" name="submodule" value="<?= $row->submodule?>" class="form-control">
  			        			<?php endif; ?>

  			        		</td>
  			        		<td></td>
  			        		<td></td>
  			        </tr>
  			        <tr>
    			        <th rowspan="2">Surat</th>
    			        <th>Tarikh Surat</th>
    			        <th>Tarikh Terima</th>
    			        <th>Tarikh Kuatkuasa</th>
  			        </tr>
  			        <tr>
    			        <td>
    				        <input class="form-control" type="date" name="col_1" id="tarikh_surat" value="<?= $row->col_1 ?>">
    			        </td>
    			        <td>
    				       <input class="form-control" type="date" name="col_2" id="tarikh_terima_surat" value="<?= $row->col_2 ?>">
    			        </td>
    			        <td>
    				        <input  class="form-control" type="date" name="col_3" value="<?= $row->col_3 ?>">
    			        </td>
  			        </tr>
  			        <tr style="display: none;" id="tarikh_surat_setuju_terima">
  			        	<th>Tarikh Surat Setuju Terima</th>
  			        	<td><input type="date" class="form-control" name="col_4" value="<?= $row->col_4 ?>"></td>
  			        </tr>
  			        <tr style="display: none; color: #ffffff" id="tarikh_genap_pemantauan">
  			        		<th><span style="color:red">*&nbsp;&nbsp;</span>Tarikh Genap Pemantauan<br>Selepas 28 Hari</th>
  			        	  <td><input type="date" class="form-control" name="col_5" value="<?= $row->col_4 ?>"></td>
  			        </tr>

  			        <?php if ($row->submodule == "Pemangkuan"): ?>
  			         <tr>
  			        	<th>Tarikh Surat Setuju Terima</th>
  			        	<td><input type="date" class="form-control" name="col_4" value="<?= $row->col_4 ?>"></td>
  			        	<th><span style="color:red">*&nbsp;&nbsp;</span>Tarikh Genap Pemantauan<br>Selepas 28 Hari</th>
  			        	  <td><input type="date" class="form-control" name="col_5" value="<?= $row->col_5 ?>"></td>
  			        </tr>
  			        <?php endif; ?>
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
				<a href="<?=ROOT?>/transactions/display/<?= $row->id?>/prestasi" class="btn btn-danger float-start">Kembali</a>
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

  function validateForm() {
  	var tarikh_terima_sap = document.forms["Form"]["col_1"].value;
  	var tarikh_surat_sap = document.forms["Form"]["col_2"].value;

  	if((tarikh_terima_surat == "") || (tarikh_surat == "")) {
  		alert("Sila lengkapkan Surat");
  		return false;
  	}

  }

  function myFunction(e) {
  	var submodule = $('#submodule').val();

  	if (submodule == 'Pemangkuan') {
        document.getElementById("tarikh_genap_pemantauan").style.display = "contents";
        document.getElementById("tarikh_surat_setuju_terima").style.display = "contents";
    } else {
    		document.getElementById("tarikh_genap_pemantauan").style.display = "none";
    		document.getElementById("tarikh_surat_setuju_terima").style.display = "none";
    }
  }

</script>

<?php $this->view('includes/footer')?>
