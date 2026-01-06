<?php $this->view('includes/header')?>
<?php $this->view('includes/nav')?>

	<?php if(count($_POST) > 0): ?>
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


<?php if(isset($data) && $data):?>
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
				<table class="table table-borderless">
					<colgroup>
                            <col span="3" width="33.33%">
                    </colgroup>
                        <input hidden type="date" name="" class="form-control" id="tarikh_dokumen_lengkap" value="<?= $data['transaction']->tarikh_dokumen_lengkap?>">
					<tr>
                        <th>Penyedia</th>
                        <th>Penyemak</th>
                        <th>Pengesah</th>
                    </tr>
                    <tr>
                        <td>
                            <input disabled type="text" class="form-control" value="<?= ucwords($data['file']->penyedia_name) ?>">
                        </td>
                        <td>
                            <select class="form-select" style="text-transform: capitalize;" name="penyemak_id">
                                    <option hidden value="<?= ucwords($data['file']->penyemak_id) ?>"><?= ucwords($data['file']->penyemak_name) ?></option>
                                    <option value="">Pilih Penyemak...</option>
                                    	<?php foreach ($penyemak as $penyemak):?>
  				    		            	<option style="text-transform: capitalize;" <?=get_select('penyemak',$penyemak->name)?> value="<?= $penyemak->user_id ?>">[<?= $penyemak->position->short?>]&nbsp;<?= $penyemak->name ?></option>
						                <?php endforeach;?>
                            </select>
                        </td>
                        <td>
                                    		<input type="text" name="" class="form-control" disabled>
                                    	</td>
                                    </tr>
                                    <tr>
                                    	<th>Tarikh Disediakan</th>
                                        <th>Tarikh Disemak</th>
                                        <th>Tarikh Disahkan</th>
                                    </tr>
                                    <tr>
                                    	<td>
                                    		<input class="form-control" type="date" name="tarikh_disediakan" id="tarikh_disediakan" value="<?= $data['file']->tarikh_disediakan?>" min="<?= isset($data['prevFile'])&&$data['prevFile']?$data['prevFile']->tarikh_kuiri:$data['transaction']->tarikh_dokumen_lengkap;?>"
																				max="<?= date('Y-m-d'); ?>">
                                    	</td>
                                    	<td>
                                    		<input type="text" name="" class="form-control" disabled>
                                    	</td>
                                    	<td>
                                    		<input type="text" name="" class="form-control" disabled>
                                    	</td>
                                    </tr>
                                    <tr>
                                        <td colspan="3">
                                        	<?php if($data['file']->kategori == "Tindakan Sektor W"): ?>
                                            <input type="radio" required name="kategori" value="Rekod">&nbsp;Rekod
                                             &nbsp;&nbsp;&nbsp;&nbsp;
                                            <input type="radio" checked name="kategori" value="Tindakan Sektor W">&nbsp;Tindakan Sektor W
                                        <?php else: ?>
                                            <input type="radio" checked name="kategori" value="Rekod">&nbsp;Rekod
                                             &nbsp;&nbsp;&nbsp;&nbsp;
                                            <input type="radio" name="kategori" value="Tindakan Sektor W">&nbsp;Tindakan Sektor W

                                            <?php endif; ?>
                                         </td>
                                    </tr>
							    </table>
							</div><br>
							<a class="btn btn-danger" href="<?= ROOT?>/transactions/display/<?= $data['transaction']->id?>/<?= $data['transaction']->link ?>">Kembali</a>
							<input type="submit" class="btn btn-primary float-end" value="Simpan"><br>
						</form>
		<?php endif;?>
	</div>

<script type="text/javascript">

       let dtFrom = document.querySelector('#tarikh_dokumen_lengkap').value;

       tarikh_disediakan.min = new Date(dtFrom).toISOString().split("T")[0];

</script>
<?php $this->view('includes/footer')?>
