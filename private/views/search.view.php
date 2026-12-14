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

		<?php if (isset($error)): ?>
				<div class="alert alert-danger mt-3">
						<?= $error; ?>
				</div>
		<?php endif; ?>


<?php if(isset($data['personnel'])): ?>
		<div class="row row-cols-auto mt-3">
				<div class="col text-secondary pe-0">tagged:</div>
				<div class="col">
					<div class="p-1 text-primary-emphasis bg-primary-subtle border border-primary-subtle rounded-3">
						<?= ucwords($data['personnel']->name)?>
					</div>
				</div>
				<div class="col">
					<div class="p-1 text-primary-emphasis bg-primary-subtle border border-primary-subtle rounded-3">
						<?=ucwords($data['personnel']->mykad)?>
					</div>
				</div>
				<div class="col">
				</div>
		</div>
</div>

<div class="clearfix"></div>

<section class="charts p-4">
    <div class="chart-container rounded-2 col-lg-12">
      <div class="row mx-2 pt-3 mb-1">
            <div class="col col-lg-3">
                <h3 class="fs-6 text-primary">Indeks</h3>
            </div>
        </div>
        <div class="card-group justify-content-center">
          <table class="table table-bordered">
                <tr class="table-light">
                    <th style="width: 5%">Tindakan</th>
                    <th>Tarikh</th>
                    <th>Modul</th>
										<th>Transaksi</th>
                    <th>PIC</th>
                    <th>Status</th>
                </tr>
                <?php if($data['transaction']):?>
                    <?php foreach ($data['transaction'] as $row):?>
                     <tr>
                         <td class="text-start">
                             <a href="<?=ROOT?>/transactions/display/<?=$row->id?>/<?= $row->link?>">
                                 <button class="btn-sm btn btn-info text-white mx-4">
                                      <i class="fa fa-display"></i>
                                 </button>
                             </a>
                         </td>
                         <td>
                            <?php $datetime = new DateTime($row->datetime);$formatDate = $datetime->format('d/m/y');?>
                            <?= $formatDate?>
                         </td>
                         <td><?=strtoupper($row->module_name)?></td>
                         <td><?=ucwords($row->submodule)?></td>
                         <td><?= ucwords($row->user_name)?></td>
												 <td><?= $row->status?></td>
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
            <div class="col-md-6 offset-md-3">
							<?php $pager->display() ?>
						</div>
        </div>
    </div>
</section>
<?php endif; ?>

<?php $this->view('includes/footer')?>
