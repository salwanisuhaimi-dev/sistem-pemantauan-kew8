<?php $this->view('includes/header')?>
<?php $this->view('includes/nav')?>

<title><?= ucwords($module->name)?> - Senarai Tugasan</title>

<div class="container-fluid p-5 shadow bg-white" style="margin-top: 50px">
		<span class="align-middle" style="font-weight: bold; font-size: 20px"><?= $module->name?></span>
		<span class="align-bottom float-end">

		</span>
		<ul class="nav nav-underline">
  			<li class="nav-item">
    				<a class="nav-link" href="<?= ROOT?>/home">Dashboard</a>
  			</li>
  			<li class="nav-item">
    				<a class="nav-link active" href="<?= ROOT?>/transactions/<?= $module->link?>">Senarai Tugasan</a>
  			</li>
				<?php if($rows): ?>
  			<li class="nav-item <?= Auth::sector_w()? 'd-none' : '' ?>">
    				<a class="nav-link" href="<?= ROOT?>/transactions/laporan/<?= $module->id?>">Laporan</a>
  			</li>
				<?php else: ?>

				<?php endif; ?>

		</ul>
		<?php if($submodules): ?>
		    <div class="submodule-container" style="display: flex; flex-wrap: wrap;">
		        <?php foreach ($submodules as $submodule): ?>
		            <span class="p-2 text-primary-emphasis bg-primary-subtle border border-primary-subtle rounded-3 mx-2 my-2" style="display: inline-block;">
		                <?= $submodule->name ?>
		            </span>
		        <?php endforeach; ?>
		    </div>
		<?php endif; ?>
		<div class="mt-4 mb-0">
  			<div class="row">
    				<div class="col-6 col-md-4">
								<form method="post">
										<div class="input-group">
												<input value="<?=isset($_POST['find'])?$_POST['find']:'';?>" class="form-control" type="text" name="find" placeholder="Kad Pengenalan" aria-describedby="basic-addon1">
												<div class="input-group-text">
														<input type="submit" style="border:none; background-color: transparent;" value="Cari" id="basic-addon1">
												</div>
										</div>
								</form>
						</div>
						<div class="col-6 col-md-4">
						</div>
    				<div class="col-6 col-md-4 text-end <?= !Auth::sector_w()&&!Auth::pengesah() ? '' : 'd-none' ?>">
								<a class="btn btn-primary" href="<?=ROOT?>/transactions/personnel/<?= $module->link?>">
										<i class="fa fa-add"></i>&nbsp;Tambah
								</a>
						</div>
  			</div>
		</div>
</div>

<div class="clearfix"></div>

<section class="charts p-4">
		<div class="chart-container rounded-2 col-lg-12">
			<div class="row mx-2 pt-3 mb-1">
					<div class="col">
							<h3 class="fs-6 text-primary">Senarai Tugasan</h3>
					</div>
					<div class="col-md-auto">

							<?php $pager->display() ?>

					</div>
					<div class="col col-lg-4">
							<form>
									<div class="input-group">
											<input value="<?=isset($_GET['date_start'])?$_GET['date_start']:'';?>" class="form-control" type="date" name="date_start">
											<span>&nbsp;-&nbsp;</span>
											<input value="<?=isset($_GET['date_end'])?$_GET['date_end']:'';?>" class="form-control" type="date" name="date_end">
											<input type="submit" class="btn btn-secondary" value="Cari">
									</div>
							</form>
					</div>
			</div>
			<div class="card-group justify-content-center">
				<table class="table table-bordered">
					<tr class="table-light">
						<th class="text-center">Tindakan</th>
						<th class="text-center">Status</th>
						<th class="text-center">Tarikh</th>
						<?php if (Auth::sector_w() && !Auth::penyedia()): ?>
							<th class="text-center">PIC Sektor W</th>
					 <?php endif; ?>
						<th class="text-center">Transaksi</th>
						<th class="text-center">No Fail</th>
						<th class="text-center">Nama</th>
						<th class="text-center">Kad Pengenalan</th>
					</tr>
					<?php if($rows):?>
						<?php foreach ($rows as $row):?>
						 <tr>
							 <td class="text-center">
								 <a href="<?=ROOT?>/transactions/display/<?=$row->id?>/<?= $module->link?>">
									 <button class="btn-sm btn btn-info text-white"><i class="fa fa-display"></i></button>
								 </a>
								 <?php if(!in_array($row->status, ["Dihantar", "Diterima", "Diagihkan", "Kuiri", "Belum Rekod", "Selesai"]) && Auth::getUser_id() === $row->user_id): ?>
								 <a href="<?=ROOT?>/transactions/delete/<?= $row->id ?>/<?= $row->link ?>">
									 <button class="btn-sm btn btn-danger text-white"><i class="fa fa-trash"></i></button>
								 </a>
							   <?php endif; ?>
							 </td>
							 <td class="text-center">
								 <?= ucwords($row->status) ?>
							 </td>
							 <td class="text-center">
								 <?php $datetime = new DateTime($row->datetime);$formatDate = $datetime->format('d/m/y');?>
									 	<?= $formatDate?>

							 </td>
							 <?php if (Auth::sector_w() && !Auth::penyedia()): ?>
    				 			<td class="text-center"><?= strtoupper($row->pic_sektor_w_name) ?></td>
							<?php endif; ?>
							 <td class="text-center"><?=strtoupper($row->submodule)?></td>
							 <td class="text-center"><?=$row->file_no?></td>
							 <td class="text-center"><?=strtoupper($row->name)?>
							 </td>
							 <td class="text-center"><?=$row->mykad?></td>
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

</section>


<?php $this->view('includes/footer')?>
