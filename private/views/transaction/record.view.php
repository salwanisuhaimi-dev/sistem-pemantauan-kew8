<?php $this->view('includes/header')?>
<?php $this->view('includes/nav')?>

<title>HRMIS/ BPK</title>

<?php include(views_path('transaction/inc/top')); ?>

<div class="container-fluid p-4 shadow mx-auto mt-2" style="max-width: 1500px;">

	<?php if($data):?>

				<?php $this->view('transaction/modal', ['data'=>$data]) ?>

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
    				        <input  class="form-control" type="date" name="tarikh_hrmis" value="<?= $data['row']->tarikh_hrmis ?>">
    			        </td>
    			        <td>
    				       <input class="form-control" type="date" name="tarikh_bpk" value="<?= $data['row']->tarikh_bpk ?>">
    			        </td>
  			        </tr>

		        </table>
			</div>
			<br>
				<input type="submit" class="btn btn-primary float-end mx-2" name="save" value="Simpan">
				<input type="submit" class="btn btn-success float-end" name="done" value="Selesai">

				<a href="<?=ROOT?>/transactions/display/<?= $data['row']->id?>/<?= $data['module']->link?>" class="btn btn-danger float-start">Kembali</a>
		    </form>
		    <br>

	<?php else:?>
	 	<h4>something went wrong</h4>
	 <?php endif;?>

</div>
<?php $this->view('includes/footer')?>
