<?php $this->view('includes/header')?>
<?php $this->view('includes/nav')?>

<title>Elaun Dan Kemudahan Lain</title>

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
			    			<tr>
  			        		<th><span style="color:red">*&nbsp;&nbsp;</span>Elaun & Kemudahan Lain</th>
  			        		<td colspan="2">
  			        			<textarea name="submodule" id="elaun_input" required class="form-control" placeholder="Nyatakan Elaun dan Kemudahan Lain" style="text-transform: uppercase; height: 100px" onkeyup="toggleDateField()"><?= $row->submodule?></textarea>
  			        		</td>
										<td></td>
  			        </tr>
								<?php include(views_path('transaction/inc/tarikh_terima_fail_edit'))?>

  			        <tr>
    			        <th rowspan="2">Dokumen</th>
    			        <td><b>Tarikh Terima Dokumen</b></td>
    			        <td id="label_tarikh_kelulusan"><b>
										<?php
										    // Tukar data dari database ke huruf kecil
										    $sub = strtolower($data['row']->submodule);

										    // Pastikan nilai di dalam array juga huruf kecil
										    if (in_array($sub, ["elaun tanggung kerja"])) {
										        echo "Tarikh Kelulusan HRMIS";
										    } else {
										        echo "Tarikh Kelulusan";
										    }
										?></b>
									</td>
									<td></td>
  			        </tr>
  			        <tr>
    			        <td>
    				        <input  class="form-control" type="date" name="col_1" value="<?= $row->col_1 ?>">
    			        </td>
    			        <td>
    				       <input  class="form-control" type="date" name="col_2" value="<?= $row->col_2 ?>">
    			        </td>
									<td></td>
  			        </tr>

		        </table>
			</div>
			<br>
				<input type="submit" class="btn btn-primary float-end" value="Simpan">
				<a href="<?=ROOT?>/transactions/display/<?= $row->id?>/elaun_kemudahan_lain" class="btn btn-danger float-start">Kembali</a>
		    </form>
		    <br><br>

	<?php else:?>
	 	<h4>something went wrong</h4>
	 <?php endif;?>

</div>
<script>
function toggleDateField() {
		// Ambil nilai daripada textarea elaun
		var elaunValue = document.getElementById("elaun_input").value.toLowerCase();
		var labelLulus = document.getElementById("label_tarikh_kelulusan");

		// Logik: Jika perkataan 'elaun tanggung kerja' wujud dalam ayat yang ditaip
		if (elaunValue.includes("tanggung kerja")) {
				labelLulus.innerHTML = "Tarikh Kelulusan HRMIS"; // Contoh nama baru
		} else {
				labelLulus.innerHTML = "Tarikh Kelulusan"; // Nama asal
		}

		// ... sambungkan dengan logik submodule anda yang sedia ada di bawah ...
}

</script>
<?php $this->view('includes/footer')?>
