
<style>
    .table-corporate {
        border: 1px solid #e2e8f0;
    }
    .table-corporate thead th {
        background-color: #f8fafc;
        color: #475569;
        font-weight: 700;
        font-size: 0.75rem;
        text-transform: uppercase;
        padding: 14px;
        border-bottom: 3px solid #3b82f6; /* Garisan Biru Korporat */
    }
    /* Menetapkan lebar tetap supaya align */
    .col-action { width: 80px; }
    .col-submodule { width: 150px; font-weight: 600; font-size: 0.8rem; }
    .col-name { min-width: 250px; }

    .chart-container {
        background: white;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        border: 1px solid #e2e8f0;
    }

		/* Kolom Transaksi - Kita bagi dia ruang luas */
    .col-transaksi {
        min-width: 300px; /* Biar dia panjang melintang */
        width: 45%;
        white-space: normal; /* Benarkan wrap hanya jika betul-betul tak cukup ruang */
        line-height: 1.4;
    }

    /* Kolom No Fail - Kita kecilkan sikit sebab teks dia pendek & konsisten */
    .col-file {
        width: 180px;
        white-space: nowrap; /* Jangan bagi No Fail pecah baris */
        font-family: 'Roboto Mono', monospace;
    }

    /* Kolom Tarikh & Status - Kecilkan untuk bagi ruang pada Transaksi */
    .col-date, .col-status {
        width: 100px;
        white-space: nowrap;
    }

    /* Kolom Transaksi & No Fail digabung - beri ruang luas */
    .col-transaksi-combined {
        min-width: 350px;
        width: 40%;
    }

    .col-name {
        width: 40%;
    }

    .file-ref {
        font-family: 'Roboto Mono', monospace;
        font-size: 0.75rem;
        background-color: #f1f5f9;
        color: #475569;
        padding: 2px 6px;
        border-radius: 4px;
        display: inline-flex;
        align-items: center;
    }

</style>
<div class="clearfix"></div>

<section class="charts p-4">
    <div class="chart-container rounded-3 col-lg-12 bg-white">
			<div class="row align-items-center mx-2 pt-4 mb-3">
			    <div class="col-md-4">
			        <h3 class="fs-5 fw-bold text-dark m-0">
			            <i class="fa fa-list-check me-2 text-primary"></i>Senarai Tugasan
			        </h3>
			    </div>

			    <div class="col-md-4 d-flex justify-content-center">
			        <div class="pager-container">
			            <?php $pager->display() ?>
			        </div>
			    </div>

			    <!--<div class="col-md-4">
			        <form method="get" class="d-flex justify-content-end">
			            <div class="input-group input-group-sm shadow-sm" style="max-width: 350px;">
			                <input value="<?=isset($_GET['date_start'])?$_GET['date_start']:'';?>" class="form-control" type="date" name="date_start">
			                <span class="input-group-text bg-white">-</span>
			                <input value="<?=isset($_GET['date_end'])?$_GET['date_end']:'';?>" class="form-control" type="date" name="date_end">
			                <button type="submit" class="btn btn-primary px-3 fw-bold">CARI</button>
			            </div>
			        </form>
			    </div>-->
			</div>
			<div class="table-responsive">
        <table class="table table-corporate align-middle m-0">
            <thead>
                <tr>
                    <th class="text-center" style="width: 80px;">Tindakan</th>
                    <th class="text-center" style="width: 100px;">Modul</th>
                    <th class="text-center" style="width: 120px;">Tarikh</th>
                    <th class="text-start col-transaksi-combined">Transaksi & No. Fail</th>
                    <th class="text-start col-name">Maklumat Pegawai</th>
                </tr>
            </thead>
            <tbody>
                <?php if($rows):?>
                    <?php foreach ($rows as $row):?>
                     <tr>
                       <td class="text-center col-action">
                           <div class="d-flex justify-content-center gap-2">
                               <a href="<?=ROOT?>/transactions/display/<?=$row->t_id?>/<?= $row->link?>"
                                  class="btn-action" title="Papar">
                                   <i class="fa fa-eye"></i>
                               </a>
                           </div>
                       </td>
                        <td class="text-center">
                          <div class="fw-bold text-primary mb-1" style="font-size: 0.9rem; letter-spacing: 0.01em;">
                              <?= strtoupper($row->m_name) ?>
                          </div>
                        </td>

                        <td class="text-center">
                            <div class="fw-bold small"><?= (new DateTime($row->t_datetime))->format('d/m/y') ?></div>
                            <div class="text-muted small"><?= (new DateTime($row->t_datetime))->format('H:i') ?></div>
                        </td>

                        <td class="col-transaksi-combined">
                            <div class="fw-bold text-primary mb-1" style="font-size: 0.9rem; letter-spacing: 0.01em;">
                                <?= strtoupper($row->submodule) ?>
                            </div>
                            <div class="file-ref">
                                <i class="fa fa-folder-open me-2 opacity-50"></i>
                                <?= $row->pr_file_no ?>
                            </div>
                        </td>

                        <td class="col-name">
                            <div class="fw-bold text-dark text-uppercase mb-1" style="font-size: 0.9rem;">
                                <?= $row->p_name ?>
                            </div>
                            <div class="text-muted small d-flex align-items-center">
                                <i class="fa fa-id-card me-2 opacity-50"></i>
                                <span class="font-monospace fw-medium"><?= $row->p_mykad ?></span>

                                <?php if (Auth::sector_w() && !Auth::penyedia()): ?>
                                    <span class="mx-2 text-silver">|</span>
                                    <span class="small"><i class="fa fa-user-check me-1"></i><?= $row->pic_sektor_w_name ?></span>
                                <?php endif; ?>
                            </div>
                        </td>
                     </tr>
                    <?php endforeach;?>
                <?php endif;?>
            </tbody>
        </table>
      </div>
    </div>
</section>
