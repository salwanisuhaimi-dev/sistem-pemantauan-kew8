<div class="container-fluid p-5 shadow bg-white" style="margin-top: 50px">
	<span class="align-middle" style="font-weight: bold; font-size: 20px"><?= $data['module']->name?></span>
	<span class="align-bottom float-end">
		<i class="fa fa-calendar emphasis bold"></i><span class="bold emphasis"><?php $datetime = new DateTime($data['row']->datetime);$formatDate = $datetime->format('d/m/y');?>
			<?= $formatDate?></span>
	</span>

	<ul class="nav nav-underline">
			<li class="nav-item">
					<a class="nav-link" href="<?= ROOT?>/home">Dashboard</a>
			</li>
			<li class="nav-item">
					<a class="nav-link" href="<?= ROOT?>/transactions/<?= $data['module']->link?>">Senarai Tugasan</a>
			</li>
			<li class="nav-item <?= Auth::sector_w() ? 'd-none' : '' ?>">
					<a class="nav-link" href="<?= ROOT?>/transactions/laporan/<?= $data['module']->id?>">Laporan</a>
			</li>
			<li class="nav-item">
					<a class="nav-link active" aria-current="page" class="nav-link" href="#">Transaksi</a>
			</li>
	</ul>

  <div class="row row-cols-auto mt-3">
    	<div class="col text-secondary pe-0">tagged:</div>
    	<div class="col">
				<div class="p-1 text-primary-emphasis bg-primary-subtle border border-primary-subtle rounded-3">
	 				<?= ucwords($data['row']->submodule)?>
 				</div>
			</div>
    	<div class="col">
				<div class="p-1 text-primary-emphasis bg-primary-subtle border border-primary-subtle rounded-3">
	 				<?=ucwords($data['row']->personnel_name)?>
 				</div>
			</div>
    	<div class="col">
			</div>
  </div>

	<?php if (strpos($_SERVER['REQUEST_URI'], '/transactions/edit/') === false): ?>
	    <div class="d-flex justify-content-between align-items-center mt-2">
	        <small class="d-inline-block p-2 rounded-3 bg-light text-success">
	             ID: <?= $data['row']->transaction_id ?>
	        </small>

	        <a href="<?= htmlspecialchars($data['back_url']) ?>" class="btn btn-secondary">
	            Kembali
	        </a>
	    </div>
	<?php endif; ?>
</div>
