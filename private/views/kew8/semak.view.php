<?php $this->view('includes/header')?>
<?php $this->view('includes/nav')?>
<?php if(isset($files) && $files):?>
				<?php foreach ($files as $file): ?>
<?php	if(count($_POST) > 0): ?>
	<div class="offcanvas modal d-block p-1" style="background-color: #000000ab; visibility: visible;"tabindex="-1" id="staticBackdrop" role="dialog">
		<div class="modal-dialog">
    		<div class="modal-content">

     		<div class="modal-body">
     			Disimpan
      		</div>
      		<div class="modal-footer">
				<a href="<?= ROOT?>/transactions/display/<?= $file->transaction->id?>/<?= $module->link?>" class="btn btn-secondary">Tutup</a>
      		</div>
    		</div>
  		</div>
    </div>
	<?php endif;?>



<?php if($row): ?>
	<div class="container-fluid p-5 shadow bg-white" style="margin-top: 50px">
		<span class="align-middle" style="font-weight: bold; font-size: 20px"><?= $data['module']->name?></span>
		<span class="align-bottom float-end">
			<i class="fa fa-calendar text-primary emphasis"></i><span class="text-primary emphasis"><?php $datetime = new DateTime($data['row']->datetime);$formatDate = $datetime->format('d/m/y');?>
				<?= $formatDate?></span>
		</span>

		<ul class="nav nav-underline">
				<li class="nav-item">
						<a class="nav-link" href="<?= ROOT?>/home">Dashboard</a>
				</li>
				<li class="nav-item">
						<a class="nav-link" href="<?= ROOT?>/transactions/<?= $data['module']->link?>">Indeks</a>
				</li>
				<li class="nav-item">
						<a class="nav-link active" aria-current="page" class="nav-link" href="#">Kew.8</a>
				</li>
		</ul>

		<div class="row row-cols-auto mt-3">
				<div class="col text-secondary pe-0">tagged:</div>
				<div class="col">
					<div class="p-1 text-primary-emphasis bg-primary-subtle border border-primary-subtle rounded-3">
						<?= $data['row']->submodule?>
					</div>
				</div>
				<div class="col">
					<div class="p-1 text-primary-emphasis bg-primary-subtle border border-primary-subtle rounded-3">
						<?=ucwords($data['row']->personnel->name)?>
					</div>
				</div>
				<div class="col">
				</div>
		</div>
	</div>
<?php endif; ?>

<div class="container-fluid p-4 shadow mx-auto mt-2" style="max-width: 1500px;">
		<form method="post">
			<div class="card">
				<div class="card-header">
				Kew. 8
				</div>
                <?php if (!empty($row->submodule)):?>
                <div class="card-header" style="background-color: #ffffff">
                    <span><?= strtoupper($row->submodule)?></span>
                </div>
            <?php endif; ?>
				<div class="card-body">
					<table class="table table-borderless">
                        <colgroup>
                            <col style="width: 33.33%" span="3">
                        </colgroup>
						<tr>
                            <th>Penyedia</th>
                            <th>Penyemak</th>
                            <th>Pengesah</th>
                        </tr>
                        <tr>
                            <td>
                                <input disabled type="text" class="form-control" value="<?=ucwords($file->penyedia->name)?>">
                            </td>
                            <td>
                                <input disabled type="text" class="form-control" value="<?=ucwords($file->penyemak->name)?>">
                            </td>
                            <td>
                                <select class="form-select" name="pengesah_id" style="text-transform: capitalize;">
                                    <?php if(empty($file->pengesah_id)):  ?>
                                                <option hidden value="<?= empty(Auth::get_penyelia())?'':Auth::get_penyelia();?>"><?= empty($penyelia)?'':$penyelia->name;?></option>
                                    <?php else: ?>
                                                <option hidden value="<?= $file->pengesah->user_id?>"><?= ucwords($file->pengesah->name)?></option>
                                    <?php endif; ?>
                                            <option value="">Pilih..</option>
                                    <?php foreach ($pengesah as $pengesah):?>
  				    		                <option style="text-transform: capitalize;" <?=get_select('pengesah',$pengesah->name)?> value="<?= $pengesah->user_id ?>">[<?= $pengesah->position->short?>]&nbsp;<?= $pengesah->name ?>
  				    		                </option>
						            <?php endforeach;?>
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <th>Tarikh Disediakan</th>
                            <th>Tarikh Disemak</th>
                            <th>Tarikh Disahkan</th>
                        </tr>
                        <tr>
                            <td>
                                <input class="form-control" type="date" disabled value="<?= $file->tarikh_disediakan?>">
                                <input hidden type="date" id="tarikh_disediakan" class="form-control" id="tarikh_disediakan" value="<?= $file->tarikh_disediakan?>">
                            </td>
                            <td>

                                <input type="date" class="form-control" id="tarikh_disemak" name="tarikh_disemak" value="<?= $file->tarikh_disemak ?>">
                            </td>
                            <td>
                                <input class="form-control" type="date" disabled>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="3">
                                <?= $file->kategori ?>
                            </td>
                        </tr>
					</table>
				</div>
			</div><br>
							<a class="btn btn-danger" href="<?= ROOT?>/transactions/display/<?= $file->transaction->id?>/<?= $module->link ?>">Kembali</a>
							<input type="submit" class="btn btn-primary float-end" value="Simpan"><br>
						</form>

				<?php endforeach;?>
		<?php endif;?>
	</div>
<script type="text/javascript">

       let dtFrom = document.querySelector('#tarikh_disediakan').value;

       tarikh_disemak.min = new Date(dtFrom).toISOString().split("T")[0];

</script>
<?php $this->view('includes/footer')?>
