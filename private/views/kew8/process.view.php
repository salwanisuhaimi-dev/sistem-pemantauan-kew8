<?php $this->view('includes/header')?>
<?php $this->view('includes/nav')?>


<?php if(isset($data) && $data):?>

<?php if(count($_POST) > 0): ?>
<div class="offcanvas modal d-block p-1" style="background-color: #000000ab; visibility: visible;"tabindex="-1" id="staticBackdrop" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
						<div class="modal-body">
                Disimpan
            </div>
            <div class="modal-footer">
                <a href="<?= ROOT?>/transactions/display/<?= $data['transaction']->id?>/<?= $data['transaction']->link ?>" class="btn btn-secondary">Tutup</a>
            </div>
        </div>
    </div>
</div>
<?php endif;?>

<?php include(views_path('kew8/inc/top')); ?>

<div class="container-fluid p-4 shadow mx-auto mt-2" style="max-width: 1500px;">
		<form method="post">
				<div class="card">
						<div class="card-header">Kew. 8</div>
                <?php if (!empty($data['transaction']->submodule)):?>
                <div class="card-header" style="background-color: #ffffff">
                    <span><?= $data['transaction']->submodule?></span>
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
                            <input disabled type="text" class="form-control" value="<?=ucwords($data['file']->penyedia_name)?>">
                        </td>
                        <td>
                            <input disabled type="text" class="form-control" value="<?=ucwords($data['file']->penyemak_name)?>">
                        </td>
                        <td>
                            <input disabled type="text" class="form-control" value="<?=ucwords($data['file']->pengesah_name)?>">
                        </td>
                    </tr>
                    <tr>
                        <th>Tarikh Disediakan</th>
                        <th>Tarikh Disemak</th>
                        <th>Tarikh Disahkan</th>
                    </tr>
                    <tr>
                        <td>
                            <input class="form-control" type="text" disabled value="<?= get_date($data['file']->tarikh_disediakan)?>">
                        </td>
                        <td>
                            <input type="text" class="form-control" disabled value="<?= get_date($data['file']->tarikh_disemak)?>">
                        </td>
                        <td>
                            <input type="text" class="form-control" disabled value="<?= get_date($data['file']->tarikh_disahkan)?>">
                        </td>
                    </tr>
                    <tr>
                        <th>Tarikh Terima Kewangan</th>
                        <th>Tarikh Agihan Fail</th>
                        <th>PIC Sektor W</th>
                   </tr>
                   <tr>
                       <td><input type="text" class="form-control" value="<?= get_date($data['file']->tarikh_terima_kewangan) ?>" disabled></td>
                       <td><input type="text" class="form-control" value="<?= get_date($data['file']->tarikh_agihan_fail) ?>" disabled></td>
                       <td><input type="text" class="form-control" value="<?= ucwords($data['file']->pic_sektor_w_name) ?>" disabled></td>
					    	 	 </tr>
							  </table>
				</div>
				<br>
				<div class="card">
						<table class="table table-borderless">
								<tbody>
										<tr>
												<th>Tarikh Selesai Proses</th>
												<th>Bulan Larian Gaji</th>
												<th>Tarikh Kembali Fail</th>
										</tr>
										<tr>
                      <?php if ($data['file']->kuiri > 0): ?>
                          <!-- All fields disabled when kuiri > 0 -->
                          <td><input type="date" class="form-control" value="<?= $data['file']->tarikh_selesai_proses ?>" disabled></td>
                          <td><input type="month" class="form-control" value="<?= $data['file']->bulan_larian_gaji ?>" disabled></td>
                          <td><input type="date" class="form-control" value="<?= $data['file']->tarikh_kembali_fail ?>" disabled></td>

                      <?php elseif ($data['file']->batal > 0): ?>
                          <!-- Only tarikh_kembali_fail is editable when batal > 0 -->
                          <td><input type="date" class="form-control" value="<?= $data['file']->tarikh_selesai_proses ?>" readonly></td>
                          <td><input type="month" class="form-control" value="<?= $data['file']->bulan_larian_gaji ?>" readonly></td>
                          <td><input type="date" class="form-control" value="<?= $data['file']->tarikh_kembali_fail ?>" name="tarikh_kembali_fail" id="tarikh_kembali_fail"></td>

                      <?php else: ?>
                          <!-- All fields editable when kuiri and batal are both 0 -->
                          <td><input type="date" class="form-control" value="<?= $data['file']->tarikh_selesai_proses ?>" name="tarikh_selesai_proses" min="<?= $data['file']->tarikh_disahkan ?>" id="tarikh_selesai_proses"></td>
                          <td><input type="month" class="form-control" value="<?= $data['file']->bulan_larian_gaji ?>" name="bulan_larian_gaji"></td>
                          <td><input type="date" class="form-control" value="<?= $data['file']->tarikh_kembali_fail ?>" name="tarikh_kembali_fail" id="tarikh_kembali_fail"></td>
                      <?php endif; ?>

										</tr>
								</tbody>
						</table>
				</div>
				<br>

				<a class="btn btn-danger" href="<?= ROOT?>/transactions/display/<?= $data['transaction']->id?>/<?= $data['transaction']->link ?>">Kembali</a>

				<?php if($data['file']->kuiri < 1 || $data['file']->batal < 1): ?>
				    		<input type="submit" class="btn btn-primary float-end" value="Simpan" name="save">
                <button type="button" class="btn btn-danger float-end mx-3" data-bs-toggle="modal" data-bs-target="#batalModal">Batal</button>
								<button type="button" class="btn btn-warning float-end mx-3" data-bs-toggle="modal" data-bs-target="#kuiriModal">Kuiri</button>
        <?php endif; ?>
		</form>
		<br>

    <div class="offcanvas modal d-block p-1" style="background-color: #ffffff26" id="kuiriModal" tabindex="-1" aria-labelledby="kuiriModalTitle" aria-hidden="true" role="dialog">
        <div class="modal-dialog">
            <div class="modal-content">
               <div class="modal-header">
                   <h1 class="modal-title fs-5" id="kuiriModalTitle">Kuiri</h1>
                   <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
               </div>
							 <form method="post">
               		 <div class="modal-body">
               	   		 <div class="form-floating">
														<textarea class="form-control" name="catatan" id="floatingTextarea" rows="5" maxlength="100" style="text-transform: uppercase;" required></textarea>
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

			 <div class="offcanvas modal d-block p-1" style="background-color: #ffffff26" id="batalModal" tabindex="-1" aria-labelledby="batalModalTitle" aria-hidden="true" role="dialog">
         <div class="modal-dialog">
           <div class="modal-content">
             <div class="modal-header">
               <h1 class="modal-title fs-5" id="batalModalTitle">Batal</h1>
               <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
             </div>
             <form method="post">
             <div class="modal-body">
               	<div class="form-floating">
  									<textarea class="form-control" name="catatan" id="floatingTextarea" rows="5" maxlength="100" style="text-transform: uppercase;" required></textarea>
  									<label for="floatingTextarea">Justifikasi (100)</label>
								</div>
             </div>
             <div class="modal-footer">
               	<input type="submit" class="btn btn-primary" value="Simpan" name="batal">
             </div>
             </form>
           </div>
         </div>
       </div>
		<?php endif;?>
</div>

<script type="text/javascript">

document.querySelector('#tarikh_selesai_proses').onchange = function(){
    let date = document.querySelector('#tarikh_selesai_proses').value;

    tarikh_kembali_fail.min = new Date(date).toISOString().split("T")[0];
};


</script>

<?php $this->view('includes/footer')?>
