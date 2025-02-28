<?php $this->view('includes/header')?>
<?php $this->view('includes/alt_nav')?>
 	
<div class="container-fluid p-4 shadow mx-auto" style="margin-top: 100px;">
		<div>
			<nav aria-label="breadcrumb">
  		       <ol class="breadcrumb">
    		      <li class="breadcrumb-item"><a href="<?= ROOT?>/admin/<?= $link ?>"><?= $link ?></a>
    		      </li>
    		      <li class="breadcrumb-item"><a href="#">Tambah</a>
    		      </li>		    
  		       </ol>
	       </nav>
 
			 <form method="post">

			 	<?php if(count($errors) > 0):?>
				<div class="alert alert-warning alert-dismissible fade show p-1" role="alert">
				  <strong>Errors:</strong>
				   <?php foreach($errors as $error):?>
				  	<br><?=$error?>
				  <?php endforeach;?>
				  <span  type="button" class="close" data-bs-dismiss="alert" aria-label="Close">
				    <span aria-hidden="true">&times;</span>
				  </span>
				</div>
				<?php endif;?>

				<table class="table">
					<thead class="table-light">
						<th>Column</th>
						<th>Type</th>
						<th>Value</th>
					</thead>
					<tr>
						<?php foreach ($fields as $field): $column = $field->Field ?>
					<tr>
						<td><?= $field->Field ?></td>
						<td><?= $field->Type?></td>
						<td>
							<input class="form-control" type="text" name="<?= $column ?>">
						</td>					
					</tr>
					<?php endforeach;?>
						
					</tr>
				</table>
			 	<input class="btn btn-primary float-end" type="submit" value="Simpan">

			 	<a href="<?=ROOT?>/admin/data/<?= $link ?>">
			 		<input class="btn btn-danger" type="button" value="Kembali">
			 	</a>
			 </form>
			
		</div>
</div>
 
<?php $this->view('includes/footer')?>