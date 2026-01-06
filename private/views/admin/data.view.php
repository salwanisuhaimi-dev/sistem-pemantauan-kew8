<?php $this->view('includes/header')?>
<?php $this->view('includes/alt_nav')?>

<div class="container-fluid p-4 shadow mx-auto" style="margin-top: 60px">
	<?php $this->view('admin/tab', ['link'=>$link])?>

	<ul class="nav nav-tabs">
       <li class="nav-item">
           <a class="nav-link" href="<?= ROOT?>/admin/<?= $link?>">Fields</a>
       </li>
       <li class="nav-item">
           <a class="nav-link active" aria-current="page" href="#">Data</a>
       </li>
			 <?php if ($link == "user"): ?>
				 <li class="nav-item">
					 <a class="nav-link" href="<?= ROOT?>/admin/verify/<?= $link ?>">Verify</a>
				 </li>
			 <?php endif; ?>
	</ul>

	<br>

<form method="post">
		<div class="mt-4 mb-0">
				<div class="row">
						<div class="col-6 col-md-4">
								<div class="input-group">
										<input value="<?=isset($_POST['find'])?$_POST['find']:'';?>" class="form-control" type="text" name="find" placeholder="Masukkan ID" aria-describedby="basic-addon1">
										<div class="input-group-text">
									  		<input type="submit" style="border:none; background-color: transparent;" value="Cari" id="basic-addon1">
										</div>
						 		</div>
						</div>
						<div class="col-6 col-md-4">
								<select id="dropdown" name="option" class="form-select" style="width: 30%">
										<option value="">Pilih</option>
										<?php foreach ($allowed_fields as $allowedfield): ?>
												<option value="<?= $allowedfield ?>"><?= $allowedfield ?></option>
										<?php endforeach;?>
								</select>
						</div>

						<div class="col-6 col-md-4 text-end">
								<a class="btn btn-primary" href="<?=ROOT?>/admin/add/<?= $link?>">
											<i class="fa fa-add"></i>&nbsp;Tambah
								</a>
						</div>
			 </div>
		</div>
</form>

	<br>
	<div class="card-group" style="max-width: 1800px; overflow-x: auto;">

	<?php if($rows):?>
		<table class="table table-striped table-hover">
			<tr>
				<th>Tindakan</th>
				<?php foreach ($fields as $field): ?>
				<th><?= $field->Field ?></th>
				<?php endforeach;?>
			</tr>
		<?php
		foreach ($rows as $row):?>
			<tr>
				<td>
					<a href="<?=ROOT?>/admin/edit/<?= $link ?>/<?=$row->id?>">
					 	<button class="btn-sm btn btn-info text-white"><i class="fa fa-edit"></i></button>
					</a>
					<a href="<?=ROOT?>/admin/delete/<?= $link ?>/<?=$row->id?>">
					 	<button class="btn-sm btn btn-danger"><i class="fa fa-trash-alt"></i></button>
					</a>
				</td>
				<?php foreach ($fields as $field): $column = $field->Field ?>
				<td><?= $column === 'name'
            ? htmlspecialchars(strtoupper($row->$column))
            : htmlspecialchars($row->$column) ?></td>
				<?php endforeach;?>
			</tr>

		<?php endforeach;?>
		</table>
	<?php endif;?>
<div class="col-md-6 offset-md-3"><?php $pager->display() ?></div>
	</div>
</div>
