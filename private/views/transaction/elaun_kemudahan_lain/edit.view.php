<?php $this->view('includes/header')?>
<?php $this->view('includes/nav')?>

<title>Elaun Dan Kemudahan Lain</title>

<?php include(views_path('transaction/inc/top'))?>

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
  			        </tr>
  			        <tr>
    			        <th rowspan="2">Dokumen</th>
    			        <td>Tarikh Terima Dokumen</td>
    			        <td id="label_tarikh_kelulusan">
										<?php
										    // Tukar data dari database ke huruf kecil
										    $sub = strtolower($data['row']->submodule);

										    // Pastikan nilai di dalam array juga huruf kecil
										    if (in_array($sub, ["elaun tanggung kerja"])) {
										        echo "Tarikh Kelulusan HRMIS";
										    } else {
										        echo "Tarikh Kelulusan";
										    }
										?>
									</td>
  			        </tr>
  			        <tr>
    			        <td>
    				        <input  class="form-control" type="date" name="col_1" value="<?= $row->col_1 ?>">
    			        </td>
    			        <td>
    				       <input  class="form-control" type="date" name="col_2" value="<?= $row->col_2 ?>">
    			        </td>
  			        </tr>

		        </table>
			</div>
			<br>
				<input type="submit" class="btn btn-primary float-end" value="Simpan">
				<a href="<?=ROOT?>/transactions/display/<?= $row->id?>/elaun_kemudahan_lain" class="btn btn-danger float-start">Kembali</a>
		    </form>
		    <br>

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
