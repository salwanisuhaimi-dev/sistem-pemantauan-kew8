<?php $this->view('includes/header')?>
<?php $this->view('includes/nav')?>

<title>Pertukaran</title>
<style>

	input[readonly] {

		background-color: white !important;

	}

	/* Container Utama */
.container-fluid.p-4.shadow {
    background-color: #ffffff;
    border-radius: 15px;
    border: 1px solid #f0f0f0;
}

/* Card Styling */
.card {
    border: 1px solid #edf2f7;
    border-radius: 12px;
    overflow: hidden;
}

.card-header {
    background-color: #ffffff;
    border-bottom: 2px solid #f8f9fa;
    padding: 15px 20px;
}

/* TABLE - Kekalkan Struktur Tapi Cantikkan Ruang */
.table {
    margin-bottom: 0;
    border-collapse: separate;
}

/* Header Sel (Th) */
.table th {
    background-color: #fcfcfc;
    color: #4a5568;
    font-size: 0.85rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    padding: 20px 15px !important;
    vertical-align: middle;
    border-bottom: 1px solid #f1f5f9;
    width: 250px; /* Kekalkan lebar tajuk supaya seragam */
}

/* Sel Kandungan (Td) */
.table td {
    padding: 15px !important;
    vertical-align: middle;
    border-bottom: 1px solid #f1f5f9;
}

/* INPUT & SELECT - Bagi Tally & "Fat" */
.form-control, .form-select {
    height: 48px !important; /* Paksa semua box sama tinggi */
    border-radius: 8px !important;
    border: 1px solid #e2e8f0 !important;
    font-size: 0.95rem;
    padding: 0.5rem 1rem !important;
    transition: all 0.2s ease;
}

.form-control:focus, .form-select:focus {
    border-color: #3182ce !important;
    box-shadow: 0 0 0 3px rgba(66, 153, 225, 0.15) !important;
    background-color: #fff;
}

/* Styling untuk Label kecil dalam TD (Tarikh Surat, etc) */
.table td b {
    display: inline-block;
    margin-bottom: 5px;
    font-size: 0.75rem;
    color: #718096;
    text-transform: uppercase;
}

/* Radio Button */
.form-check-input {
    width: 1.2rem;
    height: 1.2rem;
    cursor: pointer;
    border: 2px solid #cbd5e0;
}

/* Butang Simpan & Kembali */
.btn-primary {
    padding: 10px 35px;
    border-radius: 8px;
    font-weight: 600;
    box-shadow: 0 4px 6px rgba(49, 130, 206, 0.2);
}

.btn-danger {
    padding: 10px 25px;
    border-radius: 8px;
    font-weight: 600;
}

/* Hover Effect Row */
.table tr:hover {
    background-color: #fbfcfe;
}
</style>

<?php include(views_path('transaction/inc/top'))?>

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
    			         				<?php if ($row->penempatan == "Hakiki"):?>
    			         						<input  class="form-control" type="date" name="tarikh_memo" value="<?= $row->col_6 ?>" id="tarikh_memo">
    			         				<?php else: ?>
    			         						<input  class="form-control" type="date" name="tarikh_memo" value="" id="tarikh_memo" readonly>
    			         				<?php endif; ?>
    			         		</td>
    			         		<td>
    			         				<b>Tarikh Terima</b>
    			         				<br>
    			         				<?php if ($row->penempatan == "Hakiki"):?>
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
												 <b>Tarikh Terima</b>
												 <br>
												 <input class="form-control" name="tarikh_terima_fail" type="date" value="<?= $row->col_8 ?>">
    			         		</td>
    			         		<td>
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
