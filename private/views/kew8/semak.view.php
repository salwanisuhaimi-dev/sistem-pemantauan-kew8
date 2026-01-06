<?php $this->view('includes/header')?>
<?php $this->view('includes/nav')?>
<?php if(isset($data) && $data):?>
<?php	if(count($_POST) > 0): ?>
	<div class="offcanvas modal d-block p-1" style="background-color: #000000ab; visibility: visible;"tabindex="-1" id="staticBackdrop" role="dialog">
		<div class="modal-dialog">
    		<div class="modal-content">

     		<div class="modal-body">
     			Disimpan
      		</div>
      		<div class="modal-footer">
				<a href="<?= ROOT?>/transactions/display/<?= $data['transaction']->id?>/<?= $data['transaction']->link?>" class="btn btn-secondary">Tutup</a>
      		</div>
    		</div>
  		</div>
    </div>
	<?php endif;?>

	<?php include(views_path('kew8/inc/top')); ?>
<div class="container-fluid p-4 shadow mx-auto mt-2" style="max-width: 1500px;">
		<form method="post">
			<div class="card">
				<div class="card-header">
				Kew. 8
				</div>
                <?php if (!empty($data['transaction']->submodule)):?>
                <div class="card-header" style="background-color: #ffffff">
                    <span><?= strtoupper($data['transaction']->submodule)?></span>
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
                                <input disabled type="text" class="form-control" value="<?=ucwords($data['file']->penyedia_name)?>">
                            </td>
                            <td>
                                <input disabled type="text" class="form-control" value="<?=ucwords($data['file']->penyemak_name)?>">
                            </td>
                            <td>
                                <select class="form-select" name="pengesah_id" style="text-transform: capitalize;">
																	<?php if(empty($data['file']->pengesah_id)):  ?>
																					<option hidden value="<?= empty($penyelia) ? '' : $penyelia->user_id ?>"><?= $penyelia ? $penyelia->name : '' ?></option>
																	<?php else: ?>
																					<option hidden value="<?= $data['file']->pengesah_id?>"><?=ucwords($data['file']->pengesah_name)?></option>
																	<?php endif; ?>
																	<option value="">Pilih..</option>
                                    <?php foreach ($pengesah as $pengesah):?>
  				    		                			<option style="text-transform: capitalize;" value="<?= $pengesah->user_id ?>">[<?= $pengesah->position->short?>]&nbsp;<?= $pengesah->name ?>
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
                                <input class="form-control" type="date" disabled value="<?= $data['file']->tarikh_disediakan?>">
                                <input hidden type="date" id="tarikh_disediakan" class="form-control" id="tarikh_disediakan" value="<?= $data['file']->tarikh_disediakan?>" max="<?= date('Y-m-d'); ?>">
                            </td>
                            <td>

                                <input type="date" class="form-control" id="tarikh_disemak" name="tarikh_disemak" value="<?= $data['file']->tarikh_disemak ?>" required>
                            </td>
                            <td>
                                <input class="form-control" type="date" disabled>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="3">
                                <?= $data['file']->kategori ?>
                            </td>
                        </tr>
					</table>
				</div>
			</div><br>
							<a class="btn btn-danger" href="<?= ROOT?>/transactions/display/<?= $data['transaction']->id?>/<?= $data['transaction']->link ?>">Kembali</a>
							<input type="submit" class="btn btn-primary float-end" value="Simpan"><br>
						</form>
		<?php endif;?>
</div>
<script type="text/javascript">

       let dtFrom = document.querySelector('#tarikh_disediakan').value;

       tarikh_disemak.min = new Date(dtFrom).toISOString().split("T")[0];

</script>
<?php $this->view('includes/footer')?>
