<?php $this->view('includes/header')?>
<?php $this->view('includes/nav')?>

<title>Pelantikan</title>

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
	 				<?= $row->submodule?>
 				</div>
			</div>
    	<div class="col">
				<div class="p-1 text-primary-emphasis bg-primary-subtle border border-primary-subtle rounded-3">
	 				<?=ucwords($row->personnel->name)?>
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
			<form method="post" class="mx-2">
			    <table class="table">
			    			<tr>
  			        		<th><span style="color:red">*&nbsp;&nbsp;</span>Pelantikan</th>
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
  			        <tr style="display: none" id="row_sandangan">
  			        	<th>Tarikh Sandangan Selesai</th>
    			        <td>Tarikh<br><input  class="form-control" type="date" name="col_7" value="<?= $row->col_7 ?>"></td>
    			        <td></td>
    			        <td></td>
  			        </tr>
  			        <tr></tr>
  			         <tr style="display: none" id="row_surat">
  			        	<th>Memo Penempatan</th>
    			        <td>Tarikh Memo<br><input  class="form-control" type="date" name="col_4" value="<?= $row->col_4 ?>" id="tarikh_memo"></td>
    			        <td>Tarikh Terima Memo<br><input class="form-control" type="date" name="col_5" value="<?= $row->col_5 ?>" id="tarikh_terima_memo"></td>
    			        <td>Tarikh Kuatkuasa<br><input class="form-control" type="date" name="col_6" value="<?= $row->col_6 ?>"></td>
  			        </tr>

  			        <tr>
    			        <th rowspan="2">Surat Kelulusan</th>
    			        <td>Tarikh Surat</td>
    			        <td>Tarikh Terima Surat</td>
    			        <td>Tarikh Kuatkuasa</td>
  			        </tr>
  			        <tr>
    			        <td>
    				        <input  class="form-control" type="date" name="col_1" value="<?= $row->col_1 ?>" id="tarikh_surat_kelulusan">
    			        </td>
    			        <td>
    				       <input  required class="form-control" type="date" name="col_2" value="<?= $row->col_2 ?>" id="tarikh_terima_surat_kelulusan">
    			        </td>
    			        <td>
    				       <input  required class="form-control" type="date" name="col_3" value="<?= $row->col_3 ?>">
    			        </td>
  			        </tr>

  			        <?php if($row->submodule == "Pelantikan"): ?>
  			        <tr>
  			        	<th>Tarikh Sandangan Selesai</th>
    			        <td>Tarikh<br><input  class="form-control" type="date" name="col_7" value="<?= $row->col_7 ?>"></td>
    			        <td></td>
    			        <td></td>
  			        </tr>
  			        	<tr>
  			        	<th>Memo Penempatan</th>
    			        <td>Tarikh Memo<br><input  class="form-control" type="date" name="col_4" value="<?= $row->col_4 ?>" id="memo"></td>
    			        <td>Tarikh Terima Memo<br><input  required class="form-control" type="date" name="col_5" value="<?= $row->col_5 ?>" id="terima_memo"></td>
    			        <td>Tarikh Kuatkuasa<br><input  required class="form-control" type="date" name="col_6" value="<?= $row->col_6 ?>"></td>
  			        </tr>
                <?php endif; ?>

  			        <tr>
  			    	    <th>Tarikh Dokumen Lengkap</th>
  			    	    <td><input disabled type="date" class="form-control" value="<?= $row->tarikh_dokumen_lengkap ?>"></td>
  			    	    <td></td>
  			    	    <td></td>
  			       </tr>

		        </table>
		      <input type="submit" class="btn btn-primary float-end" value="Simpan">
						<a href="<?=ROOT?>/transactions/display/<?= $row->id?>/pelantikan" class="btn btn-danger float-start">Kembali</a>
						<br><br>
		    </form>
			</div>
			<br>

		    <br>

	<?php else:?>
	 	<h4>something went wrong</h4>
	 <?php endif;?>

</div>
<script type="text/javascript">

function myFunction(e) {
  var submodule = $('#submodule').val();

  	if (submodule == 'Pelantikan') {
        document.getElementById("row_surat").style.display = "contents";
        document.getElementById("row_sandangan").style.display = "contents";

    } else {
    		document.getElementById("row_surat").style.display = "none";
    		document.getElementById("row_sandangan").style.display = "none";
    }
}

document.querySelector('#tarikh_surat_kelulusan').onchange = function(){
     let dtFrom = document.querySelector('#tarikh_surat_kelulusan').value;
     tarikh_terima_surat_kelulusan.min = new Date(dtFrom).toISOString().split("T")[0];
};

document.querySelector('#tarikh_memo').onchange = function(){
     let dtFrom = document.querySelector('#tarikh_memo').value;
     tarikh_terima_memo.min = new Date(dtFrom).toISOString().split("T")[0];
};

let dtFrom = document.querySelector('#tarikh_surat_kelulusan').value;
tarikh_terima_surat_kelulusan.min = new Date(dtFrom).toISOString().split("T")[0];

let memo = document.querySelector('#memo').value;
terima_memo.min = new Date(memo).toISOString().split("T")[0];
</script>

<?php $this->view('includes/footer')?>
