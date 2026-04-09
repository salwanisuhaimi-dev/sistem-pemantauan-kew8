<?php $this->view('includes/header')?>
<?php $this->view('includes/nav')?>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
<link href="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/js/select2.min.js"></script>
<title>Maklumat Peribadi</title>

<style media="screen">
/* Container styling */
select.custom-input-field
.custom-input-field {
	border-radius: 10px;
	padding: 10px 15px;
	border: 1px solid #dee2e6;
	transition: all 0.2s ease;
}

.custom-input-field:focus {
	border-color: #0d6efd;
	box-shadow: 0 0 0 4px rgba(13, 110, 253, 0.1);
	background-color: #f8fbff;
}

select.custom-input-field {
    line-height: 1.5 !important;
    vertical-align: middle;
}

/* Butang Simpan Pop Up */
.btn-save-popup {
	transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
}

.btn-save-popup:hover {
	transform: scale(1.05) translateY(-3px);
	box-shadow: 0 10px 20px rgba(13, 110, 253, 0.2) !important;
}

/* Styling Label */
.uppercase {
	text-transform: uppercase;
	letter-spacing: 0.5px;
}

/* Checkbox & Radio adjustment */
.form-check-input:checked {
	background-color: #0d6efd;
	border-color: #0d6efd;
}

/* Card hover effect */
.card:hover {
	box-shadow: 0 15px 35px rgba(0,0,0,0.08) !important;
}
</style>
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
				  <?php if ($findRow): ?>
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
							<form method="post">
								<input type="text" hidden name="personnel_id" value="<?= $findRow->personnel_id?>">
								<tr>
									<td><input type="submit" class="btn btn-warning text-light" name="next" value="Pilih"></td>
									<td><?=$findRow->file_no?></td>
									<td><?=$findRow->mykad?></td>
									<td><?=strtoupper($findRow->name)?></td>
				          <td><?=strtoupper($findRow->grade->name)?></td>
				          <td><?=ucwords($findRow->department->name)?></td>
				          <td><?=$findRow->penempatan?></td>
								</tr>
							</form>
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

<section>
    <div class="container-fluid mt-4 col-md-12" style="max-width: 1500px">
        <?php if(count($errors) > 0):?>
            <div class="alert alert-danger border-0 shadow-sm alert-dismissible fade show mb-4 rounded-3" role="alert">
                <div class="d-flex align-items-center">
                    <i class="fa-solid fa-circle-exclamation me-3 fs-4"></i>
                    <div>
                        <strong class="d-block">Sila betulkan ralat berikut:</strong>
                        <ul class="mb-0 ps-3">
                            <?php foreach($errors as $error):?>
                                <li><?=$error?></li>
                            <?php endforeach;?>
                        </ul>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif;?>

        <form method="post">
            <div class="card shadow-sm border-0 rounded-3 overflow-hidden">
                <div class="card-header bg-white py-3 border-bottom-0">
                    <ul class="nav nav-tabs card-header-tabs border-bottom-0">
                        <li class="nav-item">
                            <a class="nav-link active fw-bold px-4 py-2 border-0" style="border-bottom: 3px solid #0d6efd !important;" href="#">
                                <i class="fa-solid fa-user-plus me-2 text-primary"></i> Pendaftaran Pegawai Baru
                            </a>
                        </li>
                    </ul>
                </div>

                <div class="card-body p-4 bg-white">
                    <div class="row g-4">

                        <div class="col-12">
                            <label class="form-label fw-bold text-muted small uppercase">Nama Penuh</label>
                            <input style="text-transform: uppercase;" class="form-control custom-input-field" type="text" name="name" value="<?=get_var('name')?>" autocomplete="off" placeholder="MASUKKAN NAMA PENUH">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold text-muted small uppercase">No. Fail</label>
                            <div class="input-group shadow-none">
                                <span class="input-group-text bg-light border-end-0 fw-bold">JPA(T)</span>
                                <input type="text" class="form-control border-start-0 custom-input-field" name="file_no" value="<?=get_var('file_no')?>" maxlength="25">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-muted small uppercase">Kad Pengenalan</label>
                            <input class="form-control custom-input-field" type="text" name="mykad" value="<?=get_var('mykad')?>" maxlength="12" onkeypress="if (isNaN(this.value + String.fromCharCode(event.keyCode))) return false;" placeholder="Contoh: 900101101234">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold text-muted small uppercase">Gred</label>
                            <select id="select_page" class="form-select custom-input-field" name="grade_id">
                                <option value="">-- Pilih Gred --</option>
                                <?php foreach ($grades as $grade):?>
                                    <option value="<?= $grade->id ?>" <?=get_select('grade_id',$grade->id)?>><?= strtoupper($grade->name) ?></option>
                                <?php endforeach;?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-muted small uppercase">Status Jawatan</label>
                            <div class="p-3 border rounded-3 bg-light-subtle d-flex flex-wrap gap-3">
                                <?php
                                    $statuses = ['Memangku', 'KUP', 'TBK', 'KONTRAK', 'KONTRAK INTERIM'];
                                    foreach($statuses as $status):
                                ?>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" value="(<?=$status?>)" name="grade_desc[]" id="check<?=$status?>">
                                    <label class="form-check-label small" for="check<?=$status?>"><?=$status?></label>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold text-muted small uppercase">Jenis Penempatan</label>
                            <div class="d-flex gap-4 mt-2">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="penempatan" id="hakiki" value="Hakiki" checked>
                                    <label class="form-check-label" for="hakiki">Hakiki</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="penempatan" id="kumpulan" value="Kumpulan">
                                    <label class="form-check-label" for="kumpulan">Kumpulan</label>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-muted small uppercase">Bahagian / Unit</label>
                            <select class="form-select form-select-lg custom-input-field shadow-sm" name="department_id">
                                <option value="">-- Pilih Bahagian --</option>
                                <?php foreach ($departments as $dept):?>
                                    <option value="<?= $dept->id ?>" <?=get_select('department_id',$dept->id)?>><?= $dept->short ?> - <?= strtoupper($dept->name) ?></option>
                                <?php endforeach;?>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="card-footer bg-light p-4 border-top-0 d-flex justify-content-between align-items-center">
                    <a class="btn btn-link text-decoration-none text-danger fw-bold p-0" href="<?= ROOT?>/transactions/<?= $module->link?>">
                        <i class="fa-solid fa-arrow-left me-1"></i> Kembali
                    </a>
                    <button type="submit" name="save" value="Simpan" class="btn btn-primary px-5 py-2 fw-bold shadow-sm rounded-pill btn-save-popup">
                        <i class="fa-solid fa-floppy-disk me-2"></i> Simpan
                    </button>
                </div>
            </div>
        </form>
    </div>
</section>
	<br>

<script>
	$(document).ready(function () {
//change selectboxes to selectize mode to be searchable
   $("select").select2();
});


</script>


<?php $this->view('includes/footer')?>
