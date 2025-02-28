<?php $this->view('includes/header')?>
<?php $this->view('includes/alt_nav')?>

<div class="container-fluid p-4 shadow mx-auto" style="margin-top: 100px">
			
		<?php $this->view('admin/tab', ['link'=>$link]);?>
		
	<ul class="nav nav-tabs">
  		<li class="nav-item">
    			<a class="nav-link active" aria-current="page" href="#">Fields</a>
  		</li>
  		<li class="nav-item">
    			<a class="nav-link" href="<?= ROOT?>/admin/data/<?= $link ?>">Data</a>
  		</li>

  		<?php if ($link == "user"): ?>
  			<li class="nav-item">
    			<a class="nav-link" href="<?= ROOT?>/admin/verify/<?= $link ?>">Verify</a>
  			</li>
  		<?php endif; ?>
    </ul>
	 
	 <br>

		<div class="card-group">
	<?php if($rows):?>
				<table class="table table-striped table-hover">
			      <tr>
			      		<th>#</th>
				        <th>Name</th>
				        <th>Type</th>
				        <th>Null</th>
				        <th>Key</th>
				        <th>Default</th>
				        <th>Extra</th>
				        <th>Tindakan</th>
			      </tr>	
		<?php foreach ($rows as $row):?>					 
			      <tr>
			      		<td></td>
				        <td><?= $row->Field?></td>
				        <td><?= $row->Type?></td>
				        <td><?= $row->Null?></td>
				        <td><?= $row->Key?></td>
				        <td><?= $row->Default?></td>
				        <td><?= $row->Extra?></td>
				        <td>
					        <a href="<?=ROOT?>/admin/edit_col/<?= $link?>/<?=$row->Field?>/<?= $row->Type?>">
					 			<button class="btn-sm btn btn-info text-white" <?= Auth::is_admin()?'hidden':''?>><i class="fa fa-edit"></i></button>
					        </a>
							<a href="<?=ROOT?>/admin/delete_col/<?= $link ?>/<?=$row->Field?>">
					 			<button class="btn-sm btn btn-danger" <?= Auth::is_admin()?'hidden':''?>><i class="fa fa-trash-alt"></i></button>
							</a>		
				        </td>
			      </tr>
		<?php endforeach;?>
		<?php if(Auth::is_superadmin()):?>
		<form method="post">
			<tr>
				<td></td>
				<td>
					<input type="text" name="column" class="form-control" id="column" placeholder="column">
				</td>
				<td>
					<input type="text" name="datatype" class="form-control" placeholder="datatype">			
				</td>
				<td>
  					<input class="form-check-input mt-2" type="checkbox" name="null" value="NULL">
				</td>
				<td>
					<button class="btn btn-primary">
						<i class="fa fa-add"></i>
					</button>
				</td>
				<td colspan="3"></td>
			</tr>
		</form>
	<?php endif; ?>
				</table>
	<?php endif;?>
	   </div>
</div>

<?php $this->view('includes/footer')?>