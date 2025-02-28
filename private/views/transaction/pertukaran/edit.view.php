<?php $this->view('includes/header')?>
<?php $this->view('includes/nav')?>

<title>Pertukaran</title>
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

<div class="container-fluid p-4 shadow mx-auto mt-2" style="max-width: 1500px">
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

			<form method="post" name="Form" onsubmit="return validateForm()">
					<div class="card">
							<div class="card-header">
					 				<span><b>Dokumen</b></span>
							</div>

			      	<table class="table">
			      			<tr>
			      					<th>Pertukaran</th>
			      					<td colspan="3">
  			        					<?php if($row->submodule == ""): ?>
  			        								<select class="form-select" name="submodule" style="text-transform: capitalize;" id="submodule" onchange="myFunction(event)">
                            				<option value="">Pilih...</option>
                            			<?php foreach ($submodules as $submodule):?>
  				    		      						<option style="text-transform: capitalize;" value="<?= $submodule->name ?>"><?= $submodule->name ?></option>
						            					<?php endforeach;?>
                      					</select>
  			        					<?php else: ?>
  			        							<input readonly type="text" value="<?= $row->submodule?>" class="form-control">
  			        							<input hidden type="text" name="submodule" value="<?= $row->submodule?>" class="form-control">
  			        					<?php endif; ?>
  			        			</td>
			      			</tr>

			      	<?php if ($row->submodule == "Pertukaran Masuk"): ?>
			      		<tr>
			      	<?php else: ?>
			      		<tr style="display: none" id="sandangan">
			      	<?php endif; ?>
  			         		<th>Tarikh Sandangan Selesai</th>
  			         		<td>
  			         			<input class="form-control" type="date" name="tarikh_sandangan_selesai" value="<?= $row->col_1?>">
  			         		</td>
  			         		<td></td>
  			         		<td></td>
  			         	</tr>
  			         	<tr>
    			          	<th>Surat Arahan Pertukaran</th>
    			          	<td><b>Tarikh Surat</b><br><input class="form-control" type="date" name="tarikh_surat_sap" id="tarikh_surat_sap" value="<?= $row->col_2 ?>"></td>
    			          	<td><b>Tarikh Terima</b><br><input class="form-control" type="date" name="tarikh_terima_sap" id="tarikh_terima_sap" value="<?= $row->col_3 ?>"></td>
    			          	<td><b>Tarikh Kuatkuasa</b><br><input class="form-control" type="date" name="tarikh_kuatkuasa_sap" value="<?= $row->col_4 ?>"></td>
  			         	</tr>

  			        <?php if ($row->submodule == "Pertukaran Masuk"): ?>
			      		<tr>
			      	<?php else: ?>
  			         	<tr style="display: none" id="lpc">
  			        <?php endif; ?>
    			          	<th>LPC</th>
    			          	<td>
    			          	  	<b>Tarikh Terima</b>
    			          	  	<br>
    			          	  	<input class="form-control" type="date" name="tarikh_terima_lpc" value="<?= $row->col_5 ?>" id="tarikh_terima_lpc">
    			          	</td>
    			            <td></td>
    			         	  <td></td>
  			         	</tr>
  			         	<tr></tr>
  			        <?php if ($row->submodule == "Pertukaran Masuk"): ?>
			      			<tr>
			      	<?php else: ?>
  			         	<tr style="display: none" id="memo">
  			        <?php endif; ?>
  			        			<th>Memo Penempatan</th>
    			         		<td>
    			         				<b>Tarikh Memo</b>
    			         				<br>
    			         				<?php if ($row->personnel->penempatan == "Hakiki"):?>
    			         						<input  class="form-control" type="date" name="tarikh_memo" value="<?= $row->col_6 ?>" id="tarikh_memo">
    			         				<?php else: ?>
    			         						<input  class="form-control" type="date" name="tarikh_memo" value="" id="tarikh_memo" readonly>
    			         				<?php endif; ?>
    			         		</td>
    			         		<td>
    			         				<b>Tarikh Terima</b>
    			         				<br>
    			         				<?php if ($row->personnel->penempatan == "Hakiki"):?>
    			         						 <input class="form-control" type="date" name="tarikh_terima_memo" value="<?= $row->col_7 ?>" id="tarikh_terima_memo">
    			         				<?php else: ?>
    			         						 <input  class="form-control" type="date" name="tarikh_terima_memo" value="" id="tarikh_terima_memo" readonly>
    			         				<?php endif; ?>
    			         		</td>
    			         		<td></td>
  			         	</tr>
  			         	<tr></tr>


  			        	<?php if ($row->submodule == "Pertukaran Masuk"): ?>
			      			<tr>
			      			<?php else: ?>
  			         	<tr style="display: none" id="fail_peribadi">
  			       		<?php endif; ?>
  			         			<th>Fail Peribadi</th>
  			         			<td>
    			         				<b>Jilid</b>
    			         				<br>
    			         				<input class="form-control" type="number" name="jilid_fail" value="<?= $row->col_9 ?>">
    			         		</td>
    			         		<td>
    			         				<b>Tarikh Terima</b>
    			         				<br>
    			         				<input class="form-control" name="tarikh_terima_fail" type="date" value="<?= $row->col_8 ?>">
    			         		</td>
    			         		<td></td>
  			         	</tr>

  			         	<?php if ($row->submodule == "Pertukaran Keluar"): ?>
			      			<tr>
			      			<?php else: ?>
  			         	<tr style="display: none;" id="penangguhan">
  			         	<?php endif; ?>
  			         			<th>Penangguhan</th>
  			         			<td>
  			         					<input class="form-check-input" type="radio" onclick="truefalseCheck()" id="true" name="option" value="1" <?php if ($row->submodule=="Pertukaran Keluar" && $row->col_9 > 0) echo "checked";?> >&nbsp; Tangguh
  			         			</td>
  			         			<td colspan="2">
  			         					<input class="form-check-input" type="radio" onclick="truefalseCheck()" id="false" name="option" value="0" <?php if ($row->submodule=="Pertukaran Keluar" && $row->col_9 < 1) echo "checked";?> >&nbsp;Tidak Tangguh
  			         			</td>
  			         	</tr>
  			         	<tr></tr>
  			         	<?php if ($row->submodule == "Pertukaran Keluar" && $row->col_9 > 0): ?>
			      			<tr>
			      			<?php else: ?>
  			         	<tr style="display: none" id="surat_kelulusan_penangguhan">
  			         	<?php endif; ?>
  			         			<th>Surat Kelulusan Penangguhan</th>
  			         			<td>
  			         					<b>Tarikh Surat</b>
  			         					<input  class="form-control" type="date" name="tarikh_surat_kelulusan_penangguhan" id="" value="<?= $row->col_5 ?>">
  			         			</td>
  			         			<td>
  			         					<b>Tarikh Terima</b>
  			         					<input  class="form-control" type="date" name="tarikh_terima_surat_kelulusan_penangguhan" id="" value="<?= $row->col_6 ?>">
  			         			</td>
  			         			<td></td>
  			         	</tr>

		         	</table>
					</div>
					<br>
					<input type="submit" class="btn btn-primary float-end" value="Simpan">
					<a href="<?=ROOT?>/transactions/display/<?= $row->id?>/pertukaran" class="btn btn-danger float-start">Kembali</a>
			</form>
			<br>
	<?php else:?>
	 	<h4>something went wrong</h4>
	<?php endif;?>

</div>

<script type="text/javascript">

document.querySelector('#tarikh_memo').onchange = function(){
     let From = document.querySelector('#tarikh_memo').value;

     tarikh_terima_memo.min = new Date(From).toISOString().split("T")[0];
  };

document.querySelector('#tarikh_surat_sap').onchange = function(){
     let dtFrom = document.querySelector('#tarikh_surat_sap').value;

     tarikh_terima_sap.min = new Date(dtFrom).toISOString().split("T")[0];
  };

let sap = document.querySelector('#tarikh_surat_sap').value;
  tarikh_terima_sap.min = new Date(sap).toISOString().split("T")[0];

let memo = document.querySelector('#tarikh_memo').value;
tarikh_terima_memo.min = new Date(memo).toISOString().split("T")[0];

function myFunction(e) {
  var submodule = $('#submodule').val();

  	if (submodule == 'Pertukaran Masuk') {
      	document.getElementById("memo").style.display = "contents";
      	document.getElementById("lpc").style.display = "contents";
      	document.getElementById("fail_peribadi").style.display = "contents";
      	document.getElementById("sandangan").style.display = "contents";
      	document.getElementById("penangguhan").style.display = "none";

    } else if (submodule == 'Pertukaran Keluar') {
    	  document.getElementById("memo").style.display = "none";
    	  document.getElementById("lpc").style.display = "none";
      	document.getElementById("fail_peribadi").style.display = "none";
      	document.getElementById("sandangan").style.display = "none";
		    document.getElementById("penangguhan").style.display = "contents";


    } else if (submodule == 'Pertukaran Dalaman') {

   		  document.getElementById("memo").style.display = "none";
    	  document.getElementById("lpc").style.display = "none";
      	document.getElementById("fail_peribadi").style.display = "none";
      	document.getElementById("sandangan").style.display = "none";
      	document.getElementById("penangguhan").style.display = "none";

    }
}

function truefalseCheck() {
		if (document.getElementById('true').checked) {
        document.getElementById('surat_kelulusan_penangguhan').style.display = "contents";
    }
    else document.getElementById('surat_kelulusan_penangguhan').style.display = "none";
}

</script>

<?php $this->view('includes/footer')?>
