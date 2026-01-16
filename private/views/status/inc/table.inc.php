<div class="table-responsive">
  <table class="table table-corporate align-middle m-0">
      <thead>
          <tr>
              <th class="text-center" style="width: 80px;">
                Tindakan
              </th>
              <th class="text-center" style="width: 100px;">Status</th>
              <th class="text-center" style="width: 100px;">Tarikh</th>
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
                     <?php
                         $s = strtolower($row->status);
                         $badgeStyle = ($s == 'selesai') ? 'bg-success text-white' : 'bg-light text-dark border';
                     ?>
                     <span class="badge <?= $badgeStyle ?> text-uppercase px-2 py-1" style="font-size: 0.65rem;">
                         <?= $row->status ?>
                     </span>
                 </td>

                  <td class="text-center">
                      <div class="fw-bold small"><?= (new DateTime($row->datetime))->format('d/m/y') ?></div>
                      <div class="text-muted small"><?= (new DateTime($row->datetime))->format('H:i') ?></div>
                  </td>

                  <td class="col-transaksi-combined">
                      <div class="fw-bold text-primary mb-1" style="font-size: 0.9rem; letter-spacing: 0.01em;">
                          <?= strtoupper($row->submodule) ?>
                      </div>
                      <div class="file-ref">
                          <i class="fa fa-folder-open me-2 opacity-50"></i>
                          <?= $row->file_no ?>
                      </div>
                  </td>

                  <td class="col-name">
                      <div class="fw-bold text-dark text-uppercase mb-1" style="font-size: 0.9rem;">
                          <?= $row->name ?>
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
