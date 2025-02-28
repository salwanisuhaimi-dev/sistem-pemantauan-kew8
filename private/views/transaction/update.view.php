<?php $this->view('includes/header')?>
<?php $this->view('includes/nav')?>

<title>HRMIS/ BPK</title>

<div class="container-fluid p-5 shadow bg-white" style="margin-top: 50px">
	<span class="align-middle" style="font-weight: bold; font-size: 20px"><?= $row->module->name?></span>
	<span class="align-bottom float-end">
		<i class="fa fa-calendar text-primary emphasis"></i><span class="text-primary emphasis"><?php $datetime = new DateTime($row->datetime);$formatDate = $datetime->format('d/m/y');?>
			<?= $formatDate?></span>
	</span>

	<ul class="nav nav-underline">
			<li class="nav-item">
					<a class="nav-link" href="<?= ROOT?>/home">Dashboard</a>
			</li>
			<li class="nav-item">
					<a class="nav-link" href="<?= ROOT?>/transactions/<?= $row->module->link?>">Indeks</a>
			</li>
			<li class="nav-item">
					<a class="nav-link active" aria-current="page" class="nav-link" href="#">HRMIS / BPK</a>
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
					<?= ucwords($row->personnel->name)?>
				</div>
			</div>
			<div class="col">
			</div>
	</div>
</div>

<div class="container-fluid p-4 shadow mx-auto mt-2" style="max-width: 1500px;">


	<?php if($row):?>

				<?php $this->view('transaction/modal', ['row'=>$row,'module'=>$row->module]) ?>

		<div class="card">
			<div class="card-header">
				HRMIS/ BPK
			</div>
			<form method="post" name="Form" onsubmit="return validateForm()">
			    <table class="table">
  			        <tr>
    			        <th rowspan="2">Tarikh</th>
    			        <td>Tarikh HRMIS</td>
    			        <td>Tarikh BPK</td>
  			        </tr>
  			        <tr>
    			        <td>
    				        <input  class="form-control" type="date" name="tarikh_hrmis" value="<?= $row->tarikh_hrmis ?>">
    			        </td>
    			        <td>
    				       <input class="form-control" type="date" name="tarikh_bpk" value="<?= $row->tarikh_bpk ?>">
    			        </td>
  			        </tr>


		        </table>
			</div>
			<br>
				<input type="submit" class="btn btn-primary float-end" value="Simpan">
				<a href="<?=ROOT?>/transactions/display/<?= $row->id?>/<?= $row->module->link?>" class="btn btn-danger float-start">Kembali</a>
		    </form>
		    <br>

	<?php else:?>
	 	<h4>something went wrong</h4>
	 <?php endif;?>

</div>
<?php $this->view('includes/footer')?>
