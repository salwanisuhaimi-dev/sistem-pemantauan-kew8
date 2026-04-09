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
