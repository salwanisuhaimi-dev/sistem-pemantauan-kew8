<?php $this->view('includes/header')?>
<?php $this->view('includes/alt_nav')?>

<div class="container-fluid p-4 shadow mx-auto" style="margin-top: 60px;">
	<?php if($row):?>
		<div>
			<nav aria-label="breadcrumb">
  		       <ol class="breadcrumb">
    		      <li class="breadcrumb-item"><a href="<?= ROOT?>/admin/<?= $link ?>"><?= ucwords($link)?></a>
    		      </li>
    		      <li class="breadcrumb-item"><a href="#">Kemaskini</a>
    		      </li>
    		      <li class="breadcrumb-item"><a href="#"><?= $row->id?></a>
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
					<?php foreach ($fields as $field): $column = $field->Field ?>
					<tr>
						<td><?= $field->Field ?></td>
						<td><?= $field->Type?></td>
						<td>
							<input class="form-control" value="<?=get_var($column, $row->$column)?>" type="text" name="<?= $column ?>"
							<?= $column === 'name' ? 'style="text-transform: uppercase;"' : '' ?> >
						</td>
					</tr>
					<?php endforeach;?>
				</table>
			 	<input class="btn btn-primary float-end" type="submit" value="Simpan">

			 	<a href="<?=ROOT?>/admin/<?= $link ?>">
			 		<input class="btn btn-danger" type="button" value="Kembali">
			 	</a>
			 </form>

		</div>
		<?php else: ?>

			<div style="text-align: center;">
				<h4>404</h4>
				<div class="clearfix"></div>
				<br><br>
				<a href="<?=ROOT?>/admin/<?= $link ?>">
			 		<input class="btn btn-danger" type="button" value="Kembali">
			 	</a>
		 	</div>
		<?php endif; ?>
</div>

<?php $this->view('includes/footer')?>
