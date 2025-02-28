<?php $this->view('includes/header')?>
<?php $this->view('includes/nav')?>


	<?php if(isset($rows) && $rows):?>
		<?php foreach ($rows as $row): ?>

<?php   if(count($_POST) > 0): ?>
    <div class="offcanvas modal d-block p-1" style="background-color: #000000ab; visibility: visible;"tabindex="-1" id="staticBackdrop" role="dialog">
        <div class="modal-dialog">
            <div class="modal-content">

            <div class="modal-body">
                Disimpan
            </div>
            <div class="modal-footer">
                <a href="<?= ROOT?>/transactions/display/<?= $row->transaction->id?>/<?= $module->link ?>" class="btn btn-secondary">Tutup</a>
            </div>
            </div>
        </div>
    </div>

<?php endif;?>

<div class="container-fluid p-5 shadow bg-white" style="margin-top: 50px">
	<span class="align-middle" style="font-weight: bold; font-size: 20px"><?= $data['module']->name?></span>
	<span class="align-bottom float-end">
		<i class="fa fa-calendar text-primary emphasis"></i><span class="text-primary emphasis"><?php $datetime = new DateTime($row->transaction->datetime);$formatDate = $datetime->format('d/m/y');?>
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
					<?= $row->transaction->submodule?>
				</div>
			</div>
			<div class="col">
				<div class="p-1 text-primary-emphasis bg-primary-subtle border border-primary-subtle rounded-3">
					<?=ucwords($row->transaction->personnel->name)?>
				</div>
			</div>
			<div class="col">
			</div>
	</div>
</div>

<div class="container-fluid p-4 shadow mx-auto mt-2" style="max-width: 1500px;">
			<form method="post">
				<div class="card">
					<div class="card-header">Kew. 8</div>
                    <?php if (!empty($row->submodule)):?>
                <div class="card-header" style="background-color: #ffffff">
                    <span><?= $row->submodule?></span>
                </div>
            <?php endif; ?>
					<table class="table table-borderless">
                        <colgroup>
                            <col span="3" style="width: 33.33%">
                        </colgroup>
						<tr>
                            <th>Penyedia</th>
                            <th>Penyemak</th>
                            <th>Pengesah</th>
                        </tr>
                        <tr>
                            <td>
                                <input disabled type="text" class="form-control" value="<?=ucwords($row->penyedia->name)?>">
                            </td>
                            <td>
                                <input disabled type="text" class="form-control" value="<?=ucwords($row->penyemak->name)?>">
                            </td>
                            <td>
                                <input disabled type="text" class="form-control" value="<?=ucwords($row->pengesah->name)?>">
                            </td>
                        </tr>
                        <tr>
                            <th>Tarikh Disediakan</th>
                            <th>Tarikh Disemak</th>
                            <th>Tarikh Disahkan</th>
                        </tr>
                       <tr>
                           <td>
                               <input class="form-control" type="date" disabled value="<?= $row->tarikh_disediakan?>">
                           </td>
                           <td>
                               <input type="date" class="form-control" disabled value="<?= $row->tarikh_disemak?>">
                           </td>
                           <td>
                               <input type="date" class="form-control" disabled value="<?= $row->tarikh_disahkan?>">
                           </td>
                        </tr>
                        <tr>
                            <th>Tarikh Terima Kewangan</th>
                            <th>Tarikh Agihan Fail</th>
                            <th>PIC Sektor W</th>
                        </tr>
                        <tr>
                            <td><input type="date" class="form-control" value="<?= $row->tarikh_terima_kewangan ?>" disabled></td>
                            <td><input type="date" class="form-control" value="<?= $row->tarikh_agihan_fail ?>" disabled></td>
                            <td><input type="text" class="form-control" value="<?= ucwords($row->pic_sektor_w->name) ?>" disabled></td>
					    </tr>
					</table>
				</div><br>
				<div class="card">
					<table class="table table-borderless">
						<tbody>
							<tr>
								<th>Tarikh Selesai Proses</th>
								<th>Bulan Larian Gaji</th>
								<th>Tarikh Kembali Fail</th>
							</tr>
							<tr>
						<?php if($row->kuiri < 1):?>
								<td><input type="date" class="form-control" value="<?= $row->tarikh_selesai_proses ?>" name="tarikh_selesai_proses" min="<?= $row->tarikh_disahkan?>" id="tarikh_selesai_proses"></td>
								<td><input type="month" class="form-control" value="<?= $row->bulan_larian_gaji ?>" name="bulan_larian_gaji"></td>
								<td><input type="date" class="form-control" value="<?= $row->tarikh_kembali_fail ?>" name="tarikh_kembali_fail" id="tarikh_kembali_fail"></td>
							</tr>
						<?php else: ?>
								<td><input type="text" class="form-control" name="tarikh_selesai_proses" disabled></td>
								<td><input type="text" class="form-control" name="bulan_larian_gaji" disabled></td>
								<td><input type="text" class="form-control" name="tarikh_kembali_fail" disabled></td>
						<?php endif; ?>
							</tr>
						</tbody>
					</table>
				</div><br>

				<a class="btn btn-danger" href="<?= ROOT?>/transactions/display/<?= $row->transaction->id?>/<?= $module->link ?>">Kembali</a>
            <?php if($row->kuiri < 1): ?>
				    <input type="submit" class="btn btn-primary float-end" value="Simpan" name="save">
                <button type="button" class="btn btn-success float-end mx-3" data-bs-toggle="modal" data-bs-target="#kuiriModal">Kuiri</button>
            <?php endif; ?>

				<br>

       <div class="offcanvas modal d-block p-1" style="background-color: #ffffff26" id="kuiriModal" tabindex="-1" aria-labelledby="kuriModalTitle" aria-hidden="true" role="dialog">
         <div class="modal-dialog">
           <div class="modal-content">
             <div class="modal-header">
               <h1 class="modal-title fs-5" id="kuriModalTitle">Kuiri</h1>
               <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
             </div>
             <div class="modal-body">
               	<div class="form-floating">
  					<textarea class="form-control" name="catatan" id="floatingTextarea" maxlength="100" style="text-transform: uppercase;"></textarea>
  						<label for="floatingTextarea">Catatan (100)</label>
				</div>
             </div>
             <div class="modal-footer">
               	<input type="submit" class="btn btn-primary" value="Simpan" name="kuiri">
             </div>

            </form>
           </div>
         </div>
       </div>
      <?php endforeach;?>
		<?php endif;?>
</div>

<script type="text/javascript">

document.querySelector('#tarikh_selesai_proses').onchange = function(){
    let date = document.querySelector('#tarikh_selesai_proses').value;

    tarikh_kembali_fail.min = new Date(date).toISOString().split("T")[0];
};


</script>

<?php $this->view('includes/footer')?>
