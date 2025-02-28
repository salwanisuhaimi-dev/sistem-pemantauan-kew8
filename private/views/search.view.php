<?php $this->view('includes/header')?>
<?php $this->view('includes/nav')?>

<title>Carian</title>

<div class="container-fluid p-5 shadow bg-white" style="margin-top: 50px;">
		<ul class="nav nav-underline">
  			<li class="nav-item">
    				<a class="nav-link" href="<?= ROOT?>/home">Dashboard</a>
  			</li>
  			<li class="nav-item">
    				<a class="nav-link active" aria-current="page" class="nav-link" href="#">Carian</a>
  			</li>
		</ul>

		<div class="row row-cols-auto mt-3">
				<div class="col text-secondary pe-0">tagged:</div>
				<div class="col">
					<div class="p-1 text-primary-emphasis bg-primary-subtle border border-primary-subtle rounded-3">
						<?= ucwords($result->name)?>
					</div>
				</div>
				<div class="col">
					<div class="p-1 text-primary-emphasis bg-primary-subtle border border-primary-subtle rounded-3">
						<?=ucwords($result->mykad)?>
					</div>
				</div>
				<div class="col">
				</div>
		</div>

</div>

<div class="clearfix"></div>


<div class="container-fluid p-4 shadow mx-auto" style="margin-top: 10px;max-width: 1200px;" >
	<div class="card-group justify-content-center">
		<table class="table table-striped table-bordered">
			<tr>

				<th>Transaksi</th>
				<th>Tarikh</th>
			</tr>
				<?php if($rows):?>
				    <?php foreach ($rows as $row):?>
					 <tr>

                    	<td><a style="text-decoration: none" href="<?=ROOT?>/transactions/display/<?=$row->id?>/<?= $row->module->link?>"><?= strtoupper($row->submodule)?></a></td>
                    	<td><i><?= $row->datetime?></i></td>
					 </tr>
		 			<?php endforeach;?>

	 			<?php else:?>
	 				<tr>
	 					<td class="text-center" colspan="6">
	 						<i>Tiada transaksi</i>
	 					</td>
	 				</tr>

	 			<?php endif;?>
	 	</table>
	</div>
</div>
<?php $this->view('includes/footer')?>
