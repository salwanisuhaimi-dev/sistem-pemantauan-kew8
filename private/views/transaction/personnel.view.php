<?php $this->view('includes/header')?>
<?php $this->view('includes/nav')?>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
<link href="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/js/select2.min.js"></script>
<title>Maklumat Peribadi</title>

<div class="container-fluid p-5 shadow bg-white" style="margin-top: 50px">
	<span class="align-middle" style="font-weight: bold; font-size: 20px"><?= $module->name?></span>
	<ul class="nav nav-underline">
			<li class="nav-item">
					<a class="nav-link" href="<?= ROOT?>/home">Dashboard</a>
			</li>
			<li class="nav-item">
					<a class="nav-link" href="<?= ROOT?>/transactions/<?= $module->link?>">Senarai Tugasan</a>
			</li>
			<li class="nav-item">
					<a class="nav-link active" aria-current="page" class="nav-link" href="#">Maklumat Peribadi</a>
			</li>
	</ul>

	<div class="mt-4 mb-0">
			<div class="row">
					<div class="col-6 col-md-4">
							<form>
									<div class="input-group">
										<input
										    value="<?= isset($_GET['find']) ? $_GET['find'] : ''; ?>"
										    autofocus
										    class="form-control"
										    type="text"
										    name="find"
										    placeholder="Kad Pengenalan"
										    maxlength="12"
										    aria-describedby="basic-addon1"
										    pattern="\d*"
										    oninput="this.value = this.value.replace(/\D/g, '')">
											<div class="input-group-text">
												<button id="basic-addon1" style="border:none; background-color: transparent;"><i class="fa fa-search"></i></button>
											</div>
									</div>
							</form>
					</div>
					<div class="col-6 col-md-4">
					</div>
					<div class="col-6 col-md-4 text-end">
					</div>
			</div>
			<div class="row">
			<?php if (isset($_GET['find'])): ?>
				  <?php if ($rows): ?>
						<table class="table table-striped mt-4 col-6 col-md-4">
							<tr>
								<th>Tindakan</th>
								<th>No Fail</th>
								<th>Nama</th>
								<th>Kad Pengenalan</th>
								<th>Gred</th>
								<th>Bahagian</th>
								<th>Penempatan</th>
							</tr>

							<?php foreach ($rows as $row):?>
							<form method="post">
								<input type="text" hidden name="personnel_id" value="<?= $row->personnel_id?>">
								<tr>
									<td><input type="submit" class="btn btn-warning text-light" name="next" value="Pilih"></td>
									<td><?=$row->file_no?></td>
									<td><?=$row->mykad?></td>
									<td><?=strtoupper($row->name)?></td>
				          <td><?=strtoupper($row->grade->name)?></td>
				          <td><?=ucwords($row->department->name)?></td>
				          <td><?=$row->penempatan?></td>
								</tr>
							</form>
							<?php endforeach;?>
						</table>
			  <?php else: ?>
					<div class="alert alert-danger alert-dismissible fade show p-1 mt-4" role="alert">
					 	<strong>Ralat:</strong>
						<br><?=isset($_GET['find'])?'Tiada dalam rekod.':'';?>
					 	<span  type="button" class="close" data-bs-dismiss="alert" aria-label="Close">
							<span aria-hidden="true">&times;</span>
					 	</span>
				</div>
		   <?php endif; ?>
		 <?php endif; ?>
		</div>
	</div>
</div>

<div class="clearfix"></div>

<section class="charts p-4">
	<div class="mt-4 col-md-11 mx-auto" style="max-width: 1500px">
  			<div class="chart-container rounded-2" style="overflow: auto;">
					<?php if(count($errors) > 0):?>
								<div class="alert alert-warning alert-dismissible fade show p-1" role="alert">
									 <strong>Ralat:</strong>
									 <?php foreach($errors as $error):?>
											<br><?=$error?>
									 <?php endforeach;?>
									 <span  type="button" class="close" data-bs-dismiss="alert" aria-label="Close">
											<span aria-hidden="true">&times;</span>
									 </span>
								</div>
					<?php endif;?>
					<form method="post">
						<div class="card">
							<div class="card-header">
								<ul class="nav nav-tabs card-header-tabs">
									<li class="nav-item">
										<a class="nav-link active" aria-current="true" href="#">Pegawai Baru</a>
									</li>
								</ul>
							</div>
							<div class="card-body">
								<table class="table table-bordered">
									<colgroup>
										<col span="4" style="width: 25%">
									</colgroup>
									<tr>
										<td>Nama</td>
										<td colspan="3">
											<input style="text-transform: uppercase;" class="form-control" type="" name="name" value="" autocomplete="off">
										</td>
									</tr>
									<tr>
										<td>No Fail</td>
										<td>
											<div class="input-group">
												<div class="input-group-text">JPA(T)</div>
												<input type="text" class="form-control" autocomplete="off" name="file_no" value="<?=get_var('file_no')?>" maxlength="25">
											</div>
										 </td>
										 <td>Kad Pengenalan</td>
										 <td>
											 <input class="form-control" type="" name="mykad" value="<?=get_var('mykad')?>" onkeypress="if (isNaN(this.value + String.fromCharCode(event.keyCode))) return false;" maxlength="12" autocomplete="off">
									   </td>
									 </tr>
									 <tr>
											<td>Gred</td>
											<td>
												<select id="select_page" class="form-select" style="width: 100%" name="grade_id">
													<option value="">Pilih Gred</option>
													<?php foreach ($grades as $grade):?>
				  				    					<option style="text-transform: uppercase;" <?=get_select('grade',$grade->name)?> value="<?= $grade->id ?>"><?= strtoupper($grade->name) ?></option>
													<?php endforeach;?>
												</select>
											</td>
											<td>Jawatan</td>
											<td>
												 <div class="form-check">
  											 		<input class="form-check-input" type="checkbox" value="(Memangku)" name="grade_desc[]" id="checkMemangku">
  													<label class="form-check-label" for="Memangku">
    														Memangku
  													</label>
												</div>
												<div class="form-check">
  													<input class="form-check-input" type="checkbox" value="(KUP)" name="grade_desc[]" id="checkKUP">
  													<label class="form-check-label" for="KUP">
    														KUP
  													</label>
												</div>
												<div class="form-check">
														<input class="form-check-input" type="checkbox" value="(TBK)" name="grade_desc[]" id="checkTBK">
														<label class="form-check-label" for="TBK">
																TBK
														</label>
												</div>
												<div class="form-check">
														<input class="form-check-input" type="checkbox" value="(KONTRAK)" name="grade_desc[]" id="checkKONTRAK">
														<label class="form-check-label" for="KONTRAK">
																KONTRAK
														</label>
												</div>
												<div class="form-check">
														<input class="form-check-input" type="checkbox" value="(KONTRAK INTERIM)" name="grade_desc[]" id="checkKONTRAKINTERIM">
														<label class="form-check-label" for="KONTRAKINTERIM">
																KONTRAK INTERIM
														</label>
												</div>
										 </td>
									 </tr>
									 <tr>
											<td>Penempatan</td>
											<td>
												<div class="form-check">
													<input class="form-check-input" type="radio" name="penempatan" value="Hakiki" checked>
														<label class="form-check-label ">
															Hakiki
														</label>
												</div>
												<div class="form-check">
													<input class="form-check-input" type="radio" name="penempatan" value="Kumpulan">
														<label class="form-check-label">
															Kumpulan
														</label>
												</div>
										  </td>
											<td>Bahagian</td>
											<td>
												<select style="text-transform: capitalize;" class="form-select" name="department_id">
													<option value="">Pilih Bahagian...</option>
													<?php foreach ($departments as $dept):?>
																<option style="text-transform: capitalize;" <?=get_select('department',$dept->name)?> value="<?= $dept->id ?>"><?= $dept->short ?> - <?= strtoupper($dept->name) ?></option>
													<?php endforeach;?>
												</select>
											</td>
									  </tr>
									</table>
								</div>
							</div>
					 	<br>
				   	<input type="submit" class="btn btn-primary float-end" name="save" value="Simpan">
				   </form>
				   <a class="btn btn-danger float-start" href="<?= ROOT?>/transactions/<?= $module->link?>">Kembali</a>
				</div>
		<div>
</section>

	<br>

<script>
	$(document).ready(function () {
//change selectboxes to selectize mode to be searchable
   $("select").select2();
});


</script>


<?php $this->view('includes/footer')?>
