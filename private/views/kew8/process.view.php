<?php $this->view('includes/header')?>
<?php $this->view('includes/nav')?>

<style>
	input[readonly] {
		background-color: white !important;
	}
	/* 1. Khas untuk Input Readonly - bagi nampak bersih */
    input[readonly], input[disabled] {
        background-color: #f8fafc !important; /* Warna kelabu sangat lembut */
        border: 1px solid #e2e8f0 !important;
        color: #475569 !important;
        font-weight: 500;
        cursor: default;
    }

    /* 2. Selaraskan Ketinggian Input & Select (Tally) */
    .form-control, .form-select {
        height: 45px !important;
        border-radius: 8px !important;
        border: 1px solid #cbd5e0 !important;
        transition: all 0.2s ease;
    }

    /* 3. Cantikkan Table tanpa ubah struktur */
    .table {
        border-collapse: separate;
        border-spacing: 0 5px; /* Bagi ruang sikit antara row */
    }

    .table th {
        background-color: #f1f5f9 !important;
        color: #334155;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 0.025em;
        padding: 15px !important;
        vertical-align: middle;
        border: none !important;
    }

    .table td {
        padding: 12px 15px !important;
        vertical-align: middle;
        border-top: 1px solid #f1f5f9 !important;
    }

    /* 4. Card Styling (Bagi nampak timbul sikit) */
    .card {
        border: none !important;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06) !important;
        border-radius: 12px !important;
        overflow: hidden;
        margin-bottom: 2rem;
    }

    .card-header {
        background-color: #ffffff !important;
        border-bottom: 2px solid #f1f5f9 !important;
        padding: 15px 20px !important;
        font-weight: 700;
        color: #1e293b;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    /* 5. Tajuk Top Section */
    .container-fluid.p-5.shadow.bg-white {
        border-radius: 0 0 20px 20px;
        border-top: 5px solid #0d6efd; /* Garisan biru kat atas */
    }

    /* 6. Nav Underline (Bagi nampak moden) */
    .nav-underline .nav-link {
        color: #64748b;
        font-weight: 500;
        padding: 10px 20px;
    }

    .nav-underline .nav-link.active {
        color: #0d6efd;
        font-weight: 700;
    }

    /* 7. Tag/Badge styling */
    .text-primary-emphasis.bg-primary-subtle {
        padding: 6px 12px !important;
        font-weight: 600;
        font-size: 0.8rem;
    }

		/* 1. Paksa border atas muncul balik dengan warna tema */
    .card {
        border: none !important; /* Kekalkan tiada border tepi/bawah */
        border-top: 4px solid #0d6efd !important; /* Tambah border tebal kat ATAS sahaja */
        box-shadow: 0 4px 12px rgba(0,0,0,0.08) !important;
        border-radius: 8px !important;
        margin-top: 20px;
    }

    /* 2. Pastikan card-header tak tutup border atas tu */
    .card-header {
        background-color: transparent !important;
        border-bottom: 1px solid #edf2f7 !important;
        padding: 15px 20px !important;
        font-weight: bold;
        color: #334155;
    }

    /* 3. Kalau nak warna border berbeza ikut jenis card (Optional) */
    /* Contoh: Card Personnel warna Biru, Card Dokumen warna Hijau */

    .card-personnel { border-top-color: #0d6efd !important; }
    .card-document  { border-top-color: #198754 !important; }
    .card-record    { border-top-color: #ffc107 !important; }
</style>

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
                          <td><input type="date" class="form-control" value="<?= $data['file']->tarikh_kembali_fail ?>" min="<?= $data['file']->tarikh_selesai_proses ?>" name="tarikh_kembali_fail" id="tarikh_kembali_fail"></td>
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
