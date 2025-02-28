<?php $this->view('includes/header')?>
<?php $this->view('includes/alt_nav')?>

<div class="container-fluid p-4 shadow mx-auto" style="margin-top: 100px">
	<?php $this->view('superadmin/tab', ['link'=>$link])?>

	<ul class="nav nav-tabs">
       <li class="nav-item">
           <a class="nav-link" href="<?= ROOT?>/superadmin/<?= $link?>">Fields</a>
       </li>
       <li class="nav-item">
           <a class="nav-link" aria-current="page" href="<?= ROOT?>/superadmin/data/<?= $link ?>">Data</a>
       </li>
       <?php if ($link == "user"): ?>
  			<li class="nav-item">
    			<a class="nav-link active" href="<?= ROOT?>/superadmin/verify/<?= $link ?>">Verify</a>
  			</li>
  		<?php endif; ?>
	</ul>

	<br>

	<form method="post" class="row g-2">
  		<div class="col-auto">
   			<input type="text" readonly class="form-control-plaintext" value="Tindakan: ">
  		</div>
  		<div class="col-auto">
   			<select class="form-select">
   				<option>Sahkan Pengguna</option>
   			</select>
  		</div>
			
  		<div class="col-auto">
    		<button type="submit" class="btn btn-primary mb-3">Simpan</button>
  		</div>

	<div class="card-group" style="max-width: 1800px; overflow-x: auto;">

	<?php if($rows):?>
		<table class="table table-striped">
			<tr>
				<td><input type="checkbox" name="" id="check_all"></td>
				<th>Tindakan</th>
				<th>Nama</th>
				<th>Kad Pengenalan</th>
				<th>E-mel</th>
				<th>Sektor</th>
				<th>Unit</th>
				<th>Jawatan</th>		
			</tr>	
		<?php 
		foreach ($rows as $row):?>					 
			<tr>
				<td>
					<input type="checkbox" value="<?= $row->id?>" name="checkbox[]">
				</td>
				<td>
					<a href="<?=ROOT?>/superadmin/edit/<?= $link ?>/<?=$row->id?>">
					 	<button class="btn-sm btn btn-info text-white"><i class="fa fa-edit"></i></button>
					</a>
					<a href="<?=ROOT?>/superadmin/delete/<?= $link ?>/<?=$row->id?>">
					 	<button class="btn-sm btn btn-danger"><i class="fa fa-trash-alt"></i></button>
					</a>		
				</td>
				<td><?=$row->name?></td>
				<td><?=$row->mykad?></td>
				<td><?=$row->email?></td>
                <td><?=$row->sector->name?></td>
                <td><?=$row->unit->name?></td>
                <td><?=$row->position->name?></td>		
			</tr>

		<?php endforeach;?>	
		</table>
	</form>
	<?php else:?>

   			<div class="col-md-6 offset-md-3">Tiada transaksi</div>

	<?php endif;?>

	</div>
</div>

<script>
  $(document).ready(function () {
    $('#check_all').click(function () {
      $('input').prop('checked', this.checked);
    });
  });
</script>

<?php $this->view('includes/footer')?>
