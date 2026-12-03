<?php $this->view('includes/header')?>
<?php $this->view('includes/nav')?>

<title>Kemaskini</title>

<?php include(views_path('transaction/inc/top'))?>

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
			    			 <col span="4" style="width: 25%">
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
								<?php include(views_path('transaction/inc/tarikh_terima_fail_edit'))?>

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
		    <br><br>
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
