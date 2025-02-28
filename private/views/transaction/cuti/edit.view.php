<?php $this->view('includes/header')?>
<?php $this->view('includes/nav')?>

<style>

	input[readonly] {

		background-color: white !important;

	}
</style>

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

<div class="container-fluid p-4 shadow mx-auto mt-2" style="max-width: 1500px; ">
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
  			        		<th><span style="color:red">*&nbsp;&nbsp;</span>Cuti</th>
  			        		<td colspan="2">
  			        			<?php if($row->submodule == ""): ?>
  			        			<select required class="form-select" name="submodule" id="submodule" style="text-transform: capitalize;" onchange="myFunction(event)">
                            <option value="">Pilih...</option>
                                 <?php foreach ($submodules as $submodule):?>
  				    		          <option style="text-transform: capitalize;" value="<?= $submodule->name ?>"><?= $submodule->name ?></option>
						                     <?php endforeach;?>
						                <option value="others">Cuti-cuti lain</option>
                      </select>
  			        			<?php else: ?>
  			        				<input readonly type="text" value="<?= $row->submodule?>" class="form-control">
  			        				<input hidden type="text" name="submodule" value="<?= $row->submodule?>" class="form-control">
  			        			<?php endif; ?>

  			        		</td>
  			        </tr>
  			        <tr style="display: none;" id="others">
  			        	  <th>Nyatakan</th>
  			        	  <td colspan="2"><input type="text" style="text-transform: uppercase;" class="form-control" name="others" value=""></td>
  			        </tr>
  			        <tr>
    			        <th rowspan="2">Dokumen</th>
    			        <th>Tarikh Terima Dokumen</th>
    			        <th>Tarikh Kelulusan</th>
  			        </tr>
  			        <tr>
    			        <td>
    				        <input  class="form-control" type="date" name="col_1" value="<?= $row->col_1 ?>">
    			        </td>
    			        <td>
    				       <input class="form-control" type="date" name="col_2" value="<?= $row->col_2 ?>">
    			        </td>
  			        </tr>
								<tr>
    			        <th rowspan="2">SPECK</th>
    			        <th>Tarikh Kemuka ke SPECK</th>
    			        <td></td>
  			        </tr>
  			        <tr>
    			        <td>
    				        <input  class="form-control" type="date" name="col_3" value="<?= $row->col_3 ?>">
    			        </td>
    			        <td>
    			        </td>
  			        </tr>
  			        <tr>
  			    	    <th>Tarikh Dokumen Lengkap</th>
  			    	    <td><input disabled type="date" class="form-control" value="<?= $row->tarikh_dokumen_lengkap ?>"></td>
  			    	    <td></td>
  			       </tr>

		        </table>
			</div>
			<br>
				<input type="submit" class="btn btn-primary float-end" value="Simpan">
				<a href="<?=ROOT?>/transactions/display/<?= $row->id?>/cuti" class="btn btn-danger float-start">Kembali</a>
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
</script>
<?php $this->view('includes/footer')?>
