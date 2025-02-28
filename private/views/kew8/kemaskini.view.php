<?php $this->view('includes/header')?>
<?php $this->view('includes/nav')?>
<?php if(isset($files) && $files):?>
	<?php foreach ($files as $file): ?>
		<?php if(count($_POST) > 0): ?>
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
				<table class="table table-borderless">
					<colgroup>
                            <col span="3" width="33.33%">
                    </colgroup>
                        <input hidden type="date" name="" class="form-control" id="tarikh_dokumen_lengkap" value="<?= $file->transaction->tarikh_dokumen_lengkap?>">
					<tr>
                        <th>Penyedia</th>
                        <th>Penyemak</th>
                        <th>Pengesah</th>
                    </tr>
                    <tr>
                        <td>
                            <input disabled type="text" class="form-control" value="<?= ucwords($file->penyedia->name) ?>">
                        </td>
                        <td>
                            <select class="form-select" style="text-transform: capitalize;" name="penyemak_id">
                                    <option hidden value="<?= ucwords($file->penyemak->user_id) ?>"><?= ucwords($file->penyemak->name) ?></option>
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
                                    		<input class="form-control" type="date" name="tarikh_disediakan" id="tarikh_disediakan" value="<?= $file->tarikh_disediakan?>" min="<?= isset($items)&&$items?$items[0]->tarikh_kuiri:$row->tarikh_dokumen_lengkap;?>">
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
                                        	<?php if($file->kategori == "Tindakan Sektor W"): ?>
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
							<a class="btn btn-danger" href="<?= ROOT?>/transactions/display/<?= $file->transaction->id?>/<?= $module->link ?>">Kembali</a>
							<input type="submit" class="btn btn-primary float-end" value="Simpan"><br>
						</form>

				<?php endforeach;?>
		<?php endif;?>
	</div>

<script type="text/javascript">

       let dtFrom = document.querySelector('#tarikh_dokumen_lengkap').value;

       tarikh_disediakan.min = new Date(dtFrom).toISOString().split("T")[0];

</script>
<?php $this->view('includes/footer')?>
