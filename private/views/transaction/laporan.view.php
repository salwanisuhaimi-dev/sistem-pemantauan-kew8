<?php $this->view('includes/header')?>
<?php $this->view('includes/nav')?>

<link rel="stylesheet" type="text/css" href="<?=ASSETS?>/home.css">
<title><?= ucwords($module->name)?> - Laporan</title>

<div class="container-fluid p-5 shadow bg-white" style="margin-top: 50px;">
	<div class="row">
		<span class="align-middle" style="font-weight: bold; font-size: 20px"><?= $module->name?></span>
		<ul class="nav nav-underline">
  			<li class="nav-item">
    				<a class="nav-link" href="<?= ROOT?>/home">Dashboard</a>
  			</li>
  			<li class="nav-item">
    				<a class="nav-link" href="<?= ROOT?>/transactions/<?= $module->link?>">Senarai Tugasan</a>
  			</li>
  			<li class="nav-item">
    				<a class="nav-link active" aria-current="page" class="nav-link" href="<?= ROOT?>/transactions/laporan/<?= $module->id?>">Laporan</a>
  			</li>
		</ul>
	</div>
	<div class="row">
		<div class="col-6 col-md-4">
		</div>
		<div class="col-6 col-md-4">
		</div>
		<div class="col-6 col-md-4 text-end mt-2 gap-2">
				<form>
						<div class="input-group">
								<input value="<?=isset($_GET['date_start'])?$_GET['date_start']:'';?>" class="form-control" type="date" name="date_start">
								<span>&nbsp;-&nbsp;</span>
								<input value="<?=isset($_GET['date_end'])?$_GET['date_end']:'';?>" class="form-control" type="date" name="date_end">
								<input type="submit" class="btn btn-secondary" value="Cari">
								<div class="dropdown mx-2">
									<button class="btn btn-outline-primary dropdown-toggle" type="button" id="penapisDropdown" data-bs-toggle="dropdown" aria-expanded="false">
										<?= $dropdownLabel ?>
									</button>
									<ul class="dropdown-menu" aria-labelledby="penapisDropdown">
										<li><a class="dropdown-item <?= strpos($currentURL, '/semua') !== false ? 'active' : '' ?>" href="<?= ROOT?>/transactions/laporan/<?= $module->id?>" data-value="semua">Semua</a></li>
										<li><a class="dropdown-item <?= strpos($currentURL, '/hakiki') !== false ? 'active' : '' ?>" href="<?= ROOT?>/transactions/laporan/<?= $module->id?>/hakiki" data-value="hakiki">Hakiki</a></li>
										<li><a class="dropdown-item <?= strpos($currentURL, '/kumpulan') !== false ? 'active' : '' ?>" href="<?= ROOT?>/transactions/laporan/<?= $module->id?>/kumpulan" data-value="kumpulan">Kumpulan</a></li>
									</ul>
								</div>
						</div>
				</form>
		</div>
	</div>
</div>

<div class="clearfix"></div>
<?php if($rows):?>
<section class="statistics m-4">
		<h3 class="fs-6 mb-3 text-primary">Stats</h3>
				<div class="row">
					<?php if (!in_array($rows[0]->m_id, [1, 2, 5, 7])): ?>
						<div class="col-lg-3">
								<div class="box d-flex rounded-2 align-items-center mb-4 mb-lg-0 p-3 bg-warning-subtle">
										<div class="ms-3">
												<div class="d-flex align-items-center">
														<h3 class="mb-0" id="kpi_1"></h3>
														<script>
														let value1 = <?php echo $count['result1a'][0]->count; ?>;
														let value2 = <?php echo $count['result1b'][0]->count; ?>;
														let result1 = (value1 / value2) * 100;
														let fresult1 = result1.toFixed(2);

														if (fresult1 > 0) {
    														document.getElementById('kpi_1').textContent = fresult1 + "%";
														} else {
    														document.getElementById('kpi_1').innerHTML = "0";
														}
														</script>

														<span class="d-block ms-2">
														<span class="text-success"><?=$count['result1a'][0]->count;?></span>/<?=$count['result1b'][0]->count;?></span>
												</div>
												<small class="text-body-secondary mb-0">
													<?= $item['kpi_1']?>
												</small>
										</div>
								</div>
						</div>
					<?php endif; ?>
						<?php if($rows[0]->link == "cuti"): ?>
						<div class="col-lg-3">
								<div class="box d-flex rounded-2 align-items-center mb-4 mb-lg-0 p-3 bg-info-subtle">
										<div class="ms-3">
												<div class="d-flex align-items-center">
														<h3 class="mb-0" id="kpi_2"></h3>
														<script>
														let value3   = <?php echo $count['result2a'][0]->count; ?>;
														let value4   = <?php echo $count['result2b'][0]->count; ?>;
														let result2  = (value3 / value4) * 100;
														let fresult2 = result2.toFixed(2);

														if (fresult2 > 0) {
																document.getElementById('kpi_2').textContent = fresult2 + "%";
														} else {
																document.getElementById('kpi_2').innerHTML = "0";
														}

														</script>

														<span class="d-block ms-2">
														<span class="text-success"><?=$count['result2a'][0]->count;?></span>/<?=$count['result2b'][0]->count;?></span>
												</div>
												<small class="text-body-secondary mb-0">
													<?= $item['kpi_2'];?>
												</small>
										</div>
								</div>
						</div>
					<?php endif; ?>
						<div class="col-lg-3">
								<div class="box d-flex rounded-2 align-items-center mb-4 mb-lg-0 p-3 bg-dark-subtle">
										<div class="ms-3">
												<div class="d-flex align-items-center">
														<h3 class="mb-0" id="kpi_3"></h3>
														<script>
														let value5   = <?php echo $count['result3a'][0]->count; ?>;
														let value6   = <?php echo $count['result3b'][0]->count; ?>;
														let result3  = (value5 / value6) * 100;
														let fresult3 = result3.toFixed(2);

														if (fresult3 > 0) {
    														document.getElementById('kpi_3').textContent = fresult3 + "%";
														} else {
    														document.getElementById('kpi_3').innerHTML = "0";
														}

														</script>
														<span class="d-block ms-2">
														<span class="text-success"><?=$count['result3a'][0]->count;?></span>/<?=$count['result3b'][0]->count;?></span>
												</div>
												<small class="text-body-secondary mb-0">
													<?= $item['kpi_3'];?>
												</small>
										</div>
								</div>
						</div>
						<div class="col-lg-3">
								<div class="box d-flex rounded-2 align-items-center mb-4 mb-lg-0 p-3 bg-danger-subtle">
										<div class="ms-3">
												<div class="d-flex align-items-center">
													<h3 class="mb-0" id="kpi_4"></h3>
														<script>
														let value7   = <?php echo $count['result4a'][0]->count; ?>;
														let value8   = <?php echo $count['result4b'][0]->count; ?>;
														let result4  = (value7 / value8) * 100;
														let fresult4 = result4.toFixed(2);

														if (fresult4 > 0) {
																document.getElementById('kpi_4').textContent = fresult4 + "%";
														} else {
																document.getElementById('kpi_4').innerHTML = "0";
														}

														</script>

														<span class="d-block ms-2">
														<span class="text-success"><?=$count['result4a'][0]->count;?></span>/<?=$count['result4b'][0]->count;?></span>
												</div>
												<small class="text-body-secondary mb-0">HRMIS/ BPK <br>(14 Hari)</small>
										</div>
								</div>
						</div>
				</div>
</section>
<div class="d-flex justify-content-end px-4">
	<div class="col-md-auto"><?php $pager->display() ?></div>
</div>

<section class="charts px-4">
		<div class="col-lg-12">
  			<div class="rounded-2" style="overflow: auto;">
						<div class="row  mx-2 mt-3 mb-1">
				        <div class="col">
										<h3 class="fs-6 text-primary">Laporan</h3>
								</div>
				        <div class="col-md-auto">
								</div>
				        <div class="col col-lg-4 text-end">
									<form class="d-flex justify-content-end gap-2">
										<input type="submit" class="btn btn-success" value="Muat Turun Excel" name="export">
										</div>
									</form>
				        </div>
				    </div>

  					<table class="table table-bordered">
  						<thead class="table-light">
    							<tr>
										 <th>Tindakan</th>
										 <th>Tarikh</th>
    								 <th>No Fail</th>
    								 <th>Nama Pegawai</th>
    								 <th><?=$rows[0]->m_name?></th>
										 <?php if (!in_array($rows[0]->m_id, [1, 2, 5, 7])): ?>
											 	<th><?=$item['kpi_1'];?></th>
										<?php endif; ?>
                		 <th <?=$item['kpi_2']==""?'style="display:none"':'' ?>><?=$item['kpi_2'];?></th>
										 <th><?=$item['kpi_3'];?></th>
                		 <th>HRMIS/BPK (14 Hari)</th>
    						  </tr>
							</thead>
							<tbody>
							<?php foreach ($rows as $row):?>
    							<tr>
											<td class="text-center">
		 								 		<a href="<?=ROOT?>/transactions/display/<?=$row->t_id?>/<?= $row->link?>">
		 									 		<button class="btn-sm btn btn-info text-white"><i class="fa fa-display"></i></button>
		 								 		</a>
		 							 		</td>
											<td>
												<?php $datetime = new DateTime($row->datetime);$formatDate = $datetime->format('d/m/y');?>
													<?= $formatDate?>

											</td>
											<td><?= $row->file_no ?></td>
  									  <td>&nbsp;<?= strtoupper($row->p_name)?></td>
  									  <td>&nbsp;<?=ucwords($row->submodule)?></td>
											<?php if (!in_array($rows[0]->m_id, [1, 2, 5, 7])): ?>
  									  <td <?=$row->kpi_1>$item['kpi_1_count']||$row->kpi_1==0?'style="color: red"':'style="color: green"'?>>&nbsp;<?=$row->kpi_1?></td>
										  <?php endif; ?>
											<td <?=$item['kpi_2']==""?'style="display:none"':'' ?>>
												&nbsp;<?= $row->kpi_2?>
											</td>
											<td <?=$row->kpi_3>7||$row->kpi_3==0?'style="color: red"':'style="color: green"'?>>&nbsp;<?=$row->kpi_3?></td>
                		  <td <?=$row->kpi_4>14||$row->kpi_4==0?'style="color: red"':'style="color: green"'?>>&nbsp;<?=$row->kpi_4?></td>
						 			</tr>
							<?php endforeach; ?>
  						</tbody>
					 </table>
  		  </div>
		</div>
</section>
<?php else: ?>
<section class="m-4">
	<p class="text-center"><i>Tiada Transaksi</i></p>
</section>

<?php endif; ?>


<?php $this->view('includes/footer')?>
