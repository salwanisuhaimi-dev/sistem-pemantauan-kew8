<?php $this->view('includes/header')?>
<?php $this->view('includes/nav')?>

<title>Penamatan Perkhidmatan</title>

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

<div class="container-fluid p-4 shadow mx-auto mt-2" style="max-width: 1500px;">
		<div class="card">
			<div class="card-header">
				Dokumen
			</div>
			<form method="post" name="Form" onsubmit="return validateForm()">
			    <table class="table">
			    			<tr>
  			        		<th><span style="color:red">*&nbsp;&nbsp;</span>Persaraan</th>
  			        		<td colspan="3">
  			        			<?php if($row->submodule == ""): ?>
  			        			<select required class="form-select" name="submodule" id="submodule" style="text-transform: capitalize;" onchange="toggleDateField()">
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
  			        </tr>
								<?php include(views_path('transaction/inc/tarikh_terima_fail_edit'))?>

								<tr>
  			    	    <th id="label1">Tarikh Dokumen Diterima</th>
  			    	    <td><input id="tarikh_dokumen_lengkap" type="date" class="form-control" name="tarikh_dokumen_lengkap" value="<?= $row->tarikh_dokumen_lengkap ?>" 							<?php if ($data['row']->submodule === "Peletakan Jawatan"): ?>
																				 disabled
																				 style="background-color: #c0c6cf  !important; cursor: not-allowed;"
																<?php endif; ?>>
									</td>
  			    	    <td></td>
									<td></td>
  			       </tr>

								<tr>
    			        <th>Tarikh Persaraan</th>
    			        <td><input  class="form-control" type="date" name="col_1" value="<?= $row->col_1 ?>"></td>
    			        <th>Tarikh Surat ke KWAP</th>
    			        <td>
    				       		<input id="tarikh_KWAP" required class="form-control" type="date" name="col_2" value="<?= $row->col_2 ?>"
											<?php if ($data['row']->submodule === "Peletakan Jawatan"): ?>
																						 disabled
																						 style="background-color: #c0c6cf  !important; cursor: not-allowed;"
											<?php endif; ?>
											>
    			        </td>
  			        </tr>

  			        <tr>
    			        <th rowspan="2" id="label2">
										<?php
														$sub = $data['row']->submodule;
														if (in_array($sub, ["Peletakan Jawatan"])) {
																echo "Tarikh Surat Pemakluman";
														} else {
																echo "Tarikh Kelulusan Persaraan";
														}
												?>

    			        </th>
    			        <th>Tarikh Surat</th>
    			        <td>
    			        </td>
    			        <td>
    			        </td>
  			        </tr>
								<tr>
									<td>
    				       		<input id="surat_kelulusan" required class="form-control" type="date" name="col_3" value="<?= $row->col_3 ?>"
											<?php if ($data['row']->submodule === "Persaraan Paksa"): ?>
																						 disabled
																						 style="background-color: #c0c6cf  !important; cursor: not-allowed;"
											<?php endif; ?>

											>
    			        </td>
									<td></td>
									<td></td>
								</tr>
		        </table>
			</div>
			<br>
				<input type="submit" class="btn btn-primary float-end" value="Simpan">
				<a href="<?=ROOT?>/transactions/display/<?= $row->id?>/penamatan_perkhidmatan" class="btn btn-danger float-start">Kembali</a>
		    </form>
		    <br>

<?php else:?>
	 	<h4>something went wrong</h4>
	 <?php endif;?>

</div>
<script type="text/javascript">
	function myFunction(e) {
  	var submodule = $('#submodule').val();

  	if (submodule == 'others') {
        document.getElementById("others").style.display = "contents";
    } else {
    		document.getElementById("others").style.display = "none";
    }
  }

	function toggleDateField() {
		var submodule = document.getElementById("submodule").value;
		var label1 = document.getElementById("label1");
		var label2 = document.getElementById("label2");

		var dateField1 = document.getElementById("tarikh_KWAP");
		var dateField2 = document.getElementById("tarikh_dokumen_lengkap");
		var dateField3 = document.getElementById("surat_kelulusan");

		console.log("Nilai submodule sekarang:", submodule);

		// Fungsi pembantu untuk "lock" field
		function lockField(field, isLocked) {
				field.readOnly = isLocked; // Guna readOnly supaya data tetap boleh di-POST
				field.style.backgroundColor = isLocked ? "#c0c6cf" : "";
				field.style.cursor = isLocked ? "not-allowed" : "default";
				if (isLocked) {
					field.value = "";
					field.required = false;
				} else {
					field.required = true;
				}
		}

	// Logik Peletakan Jawatan
	if (submodule === "Peletakan Jawatan") {
		label2.innerHTML = "Tarikh Surat Pemakluman";
		lockField(dateField1, true);
		lockField(dateField2, true);
	} else {
		lockField(dateField1, false);
		lockField(dateField2, false);
	}

	if (submodule === "Persaraan ASK" || submodule === "PDKA") {
		label1.innerHTML = "Tarikh Terima Dokumen Lengkap";
	} else {
		label1.innerHTML = "Tarikh Dokumen Diterima";
	}

	// Logik Persaraan Paksa
	if (submodule === "Persaraan Paksa") {
		lockField(dateField3, true);
	} else {
		lockField(dateField3, false);
	}
}

// Jalankan fungsi ini semasa halaman mula dimuatkan (jika data sudah ada)
window.onload = toggleDateField;
</script>
<?php $this->view('includes/footer')?>
