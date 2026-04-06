<style>
.col-transaksi-combined {
  padding: 12px 15px !important;
  vertical-align: middle;
}

.file-ref {
  display: flex;
  align-items: center;
  color: #475569; /* Slate grey yang lebih korporat */
}

.penyedia-info {
  padding-top: 4px;
  margin-top: 4px;
}
</style>

<div class="table-responsive">
  <table class="table table-corporate align-middle m-0">
      <thead>
          <tr>
              <th class="text-center" style="width: 80px;">
                Tindakan
              </th>
              <th class="text-center" style="width: 100px;"><?= strtoupper($tarikh) ?></th>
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
                         <a href="<?=ROOT?>/kew8/<?= $row->pic_sektor_w_id === Auth::getUser_id()? 'process' : 'terima';?>/<?= $row->link ?>/<?=$row->id?>"
                            class="btn-action" title="Edit">
                             <i class="fa fa-edit"></i>
                         </a>
                     </div>
                 </td>
                  <td class="text-center">
                      <div class="fw-bold small"><?= ($row->$link_tarikh && $row->$link_tarikh !== '0000-00-00') ? (new DateTime($row->$link_tarikh))->format('d/m/y') : '-' ?></div>
                  </td>

                  <td class="col-transaksi-combined">
                      <div class="fw-bold text-primary mb-1" style="font-size: 0.85rem; letter-spacing: 0.02em; line-height: 1.2;">
                          <?= strtoupper($row->submodule) ?>
                      </div>

                      <div class="file-ref mb-1" style="font-size: 0.9rem; color: #334155;">
                          <i class="fa fa-folder-open me-2 opacity-50"></i>
                          <span class="fw-semibold"><?= $row->file_no ?></span>
                      </div>

                      <div class="penyedia-info d-flex align-items-center text-muted" style="font-size: 0.8rem;">
                          <i class="fa fa-user-circle me-2 opacity-50"></i>
                          <span>Penyedia: <span class="text-dark"><?= strtoupper($row->penyedia_name) ?></span></span>
                      </div>
                 </td>

                  <td class="col-name">
                      <div class="fw-bold text-dark text-uppercase mb-1" style="font-size: 0.9rem;">
                          <?= $row->personnel_name ?>
                      </div>
                      <div class="text-muted small d-flex align-items-center">
                          <i class="fa fa-id-card me-2 opacity-50"></i>
                          <span class="font-monospace fw-medium"><?= $row->mykad ?></span>
                      </div>
                  </td>
               </tr>
              <?php endforeach;?>
          <?php endif;?>
      </tbody>
  </table>

</div>
