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
    .card-personnel { border-top-color: #0d6efd !important; }
    .card-document  { border-top-color: #198754 !important; }
    .card-record    { border-top-color: #ffc107 !important; }
</style>

<?php include(views_path('kew8/inc/top')); ?>

<?php if($data):?>
    <?php if(count($_POST) > 0): ?>
        <?php if(isset($_POST['hantar'])):?>
            <div class="offcanvas modal d-block p-1" style="background-color: #000000ab; visibility: visible;" tabindex="-1" id="staticBackdrop" role="dialog">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-body">
                            Dihantar
                        </div>
                        <div class="modal-footer">
                            <a href="<?= ROOT?>/transactions/display/<?= $data['transaction']->id?>/<?= $data['transaction']->link?>" class="btn btn-secondary">Tutup</a>
                        </div>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <div class="offcanvas modal d-block p-1" style="background-color: #000000ab; visibility: visible;" tabindex="-1" id="staticBackdrop" role="dialog">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-body">
                            Disimpan
                        </div>
                        <div class="modal-footer">
                            <a href="<?= ROOT?>/kew8/sah/<?= $data['transaction']->link?>/<?= $data['file']->id ?><?= !empty($isAdminMode) ? '?admin=1' : '' ?>" class="btn btn-secondary">Tutup</a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif;?>
    <?php endif;?>

    <div class="container-fluid p-4 shadow mx-auto mt-2" style="max-width: 1500px;">

        <form method="post">
            <?php if (!empty($isAdminMode)): ?>
                <!--<input type="hidden" name="is_admin_mode" value="1">
                <div class="alert alert-warning d-flex align-items-center mb-3" role="alert">
                    <i class="fa fa-user-cog me-2"></i>
                    <div>
                        <strong>Mod Kemaskini Pentadbir:</strong> Perubahan dan pengiraan KPI akan disimpan secara terus tanpa menghantar notifikasi emel baharu.
                    </div>
                </div>-->
            <?php endif; ?>

            <div class="card">
                <div class="card-header">
                    Kew. 8
                </div>
                <?php if (!empty($data['transaction']->submodule)):?>
                    <div class="card-header" style="background-color: #ffffff">
                        <span><?= $data['transaction']->submodule?></span>
                    </div>
                <?php endif; ?>
                <div class="class-body">
                    <table class="table table-borderless">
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
                                <input class="form-control" type="date" disabled value="<?= $data['file']->tarikh_disediakan?>">
                            </td>
                            <td>
                                <input type="date" class="form-control" value="<?= $data['file']->tarikh_disemak?>" disabled>
                                <input hidden type="date" id="tarikh_disemak" class="form-control" value="<?= $data['file']->tarikh_disemak?>">
                            </td>
                            <td>
                                <input class="form-control" type="date" name="tarikh_disahkan" id="tarikh_disahkan" value="<?= $data['file']->tarikh_disahkan ?>" <?= empty($isAdminMode) ? 'min="' . date('Y-m-d') . '"' : '' ?>>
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

            <?php if (!empty($isAdminMode)): ?>

                <input name="hantar" type="submit" class="btn btn-primary float-end mx-2" value="Hantar">
                <input name="sah" type="submit" class="btn btn-primary float-end" value="Simpan">

            <?php elseif ($data['file']->tarikh_disahkan == "0000-00-00"): ?>

                <input name="sah" type="submit" class="btn btn-primary float-end" value="Simpan">

            <?php elseif ($data['file']->kategori == "Tindakan Sektor W" && $data['file']->tarikh_disahkan != "0000-00-00" && $data['file']->tarikh_hantar_dari_s == "0000-00-00"):?>

                <input name="hantar" type="submit" class="btn btn-primary float-end mx-2" value="Hantar">
                <input name="sah" type="submit" class="btn btn-primary float-end" value="Simpan">

            <?php endif; ?>
        </form>

    </div>
<?php endif;?>

<script type="text/javascript">
    const isAdminMode = <?= !empty($isAdminMode) ? 'true' : 'false' ?>;
    let dtFrom = document.querySelector('#tarikh_disemak')?.value;
    let tarikhDisahkan = document.querySelector('#tarikh_disahkan');

    if (!isAdminMode && dtFrom && dtFrom !== "0000-00-00" && tarikhDisahkan) {
        tarikhDisahkan.min = new Date(dtFrom).toISOString().split("T")[0];
    }
</script>
<?php $this->view('includes/footer')?>
