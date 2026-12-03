<style media="screen">
/* Tukar icon minus kepada plus bila collapse card utama */
[aria-expanded="false"] .fa-minus:before {
	content: "\f067"; /* Ikon plus */
}

/* Pusingkan icon chevron bila collapse card kecil */
[aria-expanded="false"] .fa-chevron-down {
	transform: rotate(-90deg);
	transition: transform 0.2s;
}

/* Bagi background card utama nampak beza dengan card kecil */
.bg-light-subtle {
	background-color: #f8f9fa;
	padding: 25px;
}

/* Tajuk Table dalam Kew8 */
.table th {
	font-size: 0.75rem !important;
	padding-top: 15px !important;
	padding-bottom: 5px !important;
	letter-spacing: 0.5px;
}
</style>

<div class="card card-kew8 gap mt-4 col-md-11 mx-auto shadow-sm" style="max-width: 1500px">
    <div class="card-header d-flex justify-content-between align-items-center bg-white py-3">
        <div>
            <span class="fw-bold">REKOD KEW. 8</span>
        </div>
        <div class="d-flex align-items-center">


            <?php if($data['row']->user_id == Auth::getUser_id()): ?>
                <a class="btn btn-primary btn-sm rounded-pill px-3" href="<?=ROOT?>/kew8/add/<?= $data['module']->link ?>/<?=$data['row']->id?>">
                    <i class="fa fa-plus me-1"></i> Tambah Kew. 8
                </a>
            <?php endif; ?>
        </div>
    </div>

    <!-- Wrapper untuk Collapse Card Utama -->
    <div class="collapse show" id="collapseMainKew8">
        <div class="card-body bg-light-subtle">
            <?php if($data['files']): ?>
                <?php foreach ($data['files'] as $index => $file):
                    $kew8 = new Kew8();
                    $link = $kew8->editFile($file->id);
                    $collapseId = "collapseKewItem_" . $file->id; // ID unik untuk setiap item
                ?>

                <div class="card shadow-sm border-0 mb-4 overflow-hidden">
									<div class="card-header bg-white d-flex justify-content-between align-items-center border-bottom-0 py-3">
									    <div class="d-flex align-items-center">
									        <span class="fw-bold text-secondary">KEW. 8 (<?= $index + 1 ?>)</span>
									        <span class="badge rounded-pill bg-danger ms-2 <?= $file->batal > 0 ? '' : 'd-none'; ?>">Batal</span>
									    </div>

									    <div class="d-flex align-items-center gap-2">
									        <?php if (Auth::is_Admin()): ?>
									            <div class="dropdown">
									                <button class="btn btn-sm btn-outline-secondary border-0 dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
									                    <i class="fa fa-user-cog"></i> Kemaskini Pentadbir
									                </button>
									                <ul class="dropdown-menu dropdown-menu-end">
									                    <li><a class="dropdown-item" href="<?= $link['penyedia'] ?>">Bahagian Penyedia</a></li>
									                    <li><a class="dropdown-item" href="<?= $link['penyemak'] ?>">Bahagian Penyemak</a></li>
									                    <li><a class="dropdown-item" href="<?= $link['pengesah'] ?>">Bahagian Pengesah</a></li>
									                    <li><a class="dropdown-item" href="<?= $link['kewangan_1'] ?>">Bahagian Kewangan (1)</a></li>
																			<li><a class="dropdown-item" href="<?= $link['kewangan_2'] ?>">Bahagian Kewangan (2)</a></li>
									                </ul>
									            </div>
									        <?php endif; ?>

									        <a class="btn btn-sm btn-outline-primary border-0" href="<?= $link['default'] ?>">
									            <i class="fa fa-edit"></i> Kemaskini
									        </a>
									    </div>
									</div>
																		                    <!-- Wrapper untuk Collapse Card Kecil -->
                    <div class="collapse show" id="<?= $collapseId ?>">
                        <div class="card-body p-0">
                            <table class="table table-borderless mb-0">
                                <colgroup>
                                    <col style="width: 33.33%;">
                                    <col style="width: 33.33%;">
                                    <col style="width: 33.33%;">
                                </colgroup>
                                <thead class="bg-light shadow-none">
                                    <tr class="text-muted small uppercase">
                                        <th class="ps-4">Penyedia</th>
                                        <th>Penyemak</th>
                                        <th>Pengesah</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td class="ps-4"><input type="text" class="form-control" value="<?= !empty($file->penyedia_id)?ucwords($file->penyedia_name):'';?>" readonly></td>
                                        <td><input type="text" class="form-control" value="<?= !empty($file->penyemak_id)?ucwords($file->penyemak_name):'';?>" readonly></td>
                                        <td><input type="text" class="form-control" value="<?= !empty($file->pengesah_id)?ucwords($file->pengesah_name):'';?>" readonly></td>
                                    </tr>
                                    <tr class="text-muted small uppercase">
                                        <th class="ps-4">Tarikh Disediakan</th>
                                        <th>Tarikh Disemak</th>
                                        <th>Tarikh Disahkan</th>
                                    </tr>
                                    <tr>
                                        <td class="ps-4"><input type="text" class="form-control" value="<?= $file->tarikh_disediakan!="0000-00-00"?get_date($file->tarikh_disediakan):'';?>" readonly></td>
                                        <td><input type="text" class="form-control" value="<?= $file->tarikh_disemak!="0000-00-00"?get_date($file->tarikh_disemak):'';?>" readonly></td>
                                        <td><input type="text" class="form-control" value="<?= $file->tarikh_disahkan!="0000-00-00"?get_date($file->tarikh_disahkan):'';?>" readonly></td>
                                    </tr>

                                    <?php if ($file->kategori == "Tindakan Sektor W"): ?>
                                        <tr class="text-muted small uppercase border-top">
                                            <th class="ps-4">Tarikh Hantar S/X</th>
                                            <th>Tarikh Terima Kewangan</th>
                                            <th>Tarikh Agihan Fail</th>
                                        </tr>
                                        <tr>
                                            <td class="ps-4"><input type="text" class="form-control" value="<?= $file->tarikh_hantar_dari_s!="0000-00-00"?get_date($file->tarikh_hantar_dari_s):'';?>" readonly></td>
                                            <td><input type="text" class="form-control" value="<?= $file->tarikh_terima_kewangan!="0000-00-00"?get_date($file->tarikh_terima_kewangan):'';?>" readonly></td>
                                            <td><input type="text" class="form-control" value="<?= $file->tarikh_agihan_fail!="0000-00-00"?get_date($file->tarikh_agihan_fail):'';?>" readonly></td>
                                        </tr>
                                        <tr class="text-muted small uppercase">
                                            <th class="ps-4">PIC Sektor W</th>
                                            <th>Kuiri</th>
                                            <th><?= $file->kuiri > 0 ? 'Tarikh Kuiri' : 'Tarikh Selesai' ?></th>
                                        </tr>
                                        <tr>
                                            <td class="ps-4"><input type="text" class="form-control" value="<?= !empty($file->pic_sektor_w_id)?ucwords($file->pic_sektor_w_name):'';?>" readonly></td>
                                            <td><input type="text" class="form-control" value="<?= $file->kuiri > 0 ? 'Kuiri' : 'TIADA' ?>" readonly></td>
                                            <td>
                                                <input type="text" class="form-control" value="<?= $file->kuiri > 0 ? ($file->tarikh_kuiri!="0000-00-00"?get_date($file->tarikh_kuiri):'') : ($file->tarikh_selesai_proses!="0000-00-00"?get_date($file->tarikh_selesai_proses):'') ?>" readonly>
                                            </td>
                                        </tr>

                                        <?php if ($file->kuiri > 0 || $file->batal > 0): ?>
                                            <tr>
                                                <td colspan="3" class="px-4 py-3">
                                                    <div class="alert <?= $file->batal > 0 ? 'alert-warning' : 'alert-danger'; ?> mb-0 text-uppercase small fw-bold">
                                                        <i class="fa fa-info-circle me-2"></i><?= $file->batal > 0 ? 'Justifikasi: ' : 'Catatan: '; ?> <?= $file->catatan ?>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php else: ?>
                                            <tr class="text-muted small uppercase">
                                                <th class="ps-4">Kembali Fail</th>
                                                <th>Larian Gaji</th>
                                                <th></th>
                                            </tr>
                                            <tr>
                                                <td class="ps-4"><input type="text" class="form-control" value="<?= $file->tarikh_kembali_fail!="0000-00-00"?get_date($file->tarikh_kembali_fail):'';?>" readonly></td>
                                                <td><input type="text" class="form-control" value="<?= $file->bulan_larian_gaji?get_month($file->bulan_larian_gaji):''; ?>" readonly></td>
                                                <td></td>
                                            </tr>
                                        <?php endif; ?>
                                    <?php endif;?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <?php endforeach; ?>
            <?php else: ?>
                <div class="text-center py-5 text-muted">
                    <i class="fa fa-folder-open fs-2 d-block mb-2 opacity-25"></i>
                    Tiada rekod KEW. 8 dijumpai.
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
