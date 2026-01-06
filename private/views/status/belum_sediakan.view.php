<?php $this->view('includes/header')?>
<?php $this->view('includes/nav')?>

<title>Status - Belum Sediakan</title>
<div class="container-fluid p-5 shadow bg-white" style="margin-top: 50px;">
    <ul class="nav nav-underline">
        <li class="nav-item">
            <a class="nav-link" href="<?= ROOT?>/home">Dashboard</a>
        </li>
        <li class="nav-item">
            <a class="nav-link active" aria-current="page" class="nav-link" href="<?= ROOT?>/status/belum_sediakan">Status</a>
        </li>
    </ul>

    <div class="row row-cols-auto mt-3">
        <div class="col text-secondary pe-0">tagged:</div>
        <div class="col">
            <div class="p-1 text-primary-emphasis bg-primary-subtle border border-primary-subtle rounded-3">
                Belum Sediakan
            </div>
        </div>
    </div>
</div>
<div class="clearfix"></div>

<form method="post">
<section class="charts p-4">
    <div class="chart-container rounded-2 col-lg-12">
        <div class="row mx-2 pt-3 mb-1">
            <div class="col col-lg-3">
                <h3 class="fs-6 text-primary">Indeks</h3>
            </div>
            <div class="col col-lg-3 <?= Auth::pengesah() || Auth::sector_w()?'d-none':''; ?>">
              <input type="radio" name="kategori" value="Rekod">&nbsp;Rekod
                           &nbsp;&nbsp;&nbsp;&nbsp;
              <input type="radio" name="kategori" value="Tindakan Sektor W">&nbsp;Tindakan Sektor W
            </div>
            <div class="col col-lg-3 <?= Auth::pengesah() || Auth::sector_w()?'d-none':''; ?>">
              <select class="form-select" name="penyemak_id" style="text-transform: capitalize;">
                  <option value="">Pilih Penyemak...</option>
                      <?php foreach ($penyemak as $penyemak):?>
                          <option style="text-transform: capitalize;" value="<?= $penyemak->user_id ?>"><?= $penyemak->name ?></option>
                      <?php endforeach;?>
              </select>
            </div>
            <div class="col col-lg-3 <?= Auth::pengesah() || Auth::sector_w()?'d-none':''; ?>">
                    <div class="input-group">
                        <input value="<?php echo date('Y-m-d'); ?>" class="form-control" type="date" name="tarikh_disediakan">
                        <input type="submit" class="btn btn-primary" value="Simpan">
                    </div>
            </div>
        </div>
        <div class="card-group justify-content-center">
          <table class="table table-bordered">
                <tr class="table-light">
                    <th style="width: 8%">
                      <input class="form-check-input" type="checkbox" id="checkAll">
                      Tindakan
                    </th>
                    <th>Tarikh</th>
                    <th>Transaksi</th>
                    <th>No Fail</th>
                    <th>Nama</th>
                    <th>Kad Pengenalan</th>
                </tr>
                <?php if($rows):?>
                    <?php foreach ($rows as $row):?>
                     <tr>
                         <td class="text-start">
                           <input type="checkbox" class="rowCheckbox" name="checkbox[]" value="<?= $row->transaction_id ?>"
                               <?php if ($row->tarikh_dokumen_lengkap == '0000-00-00' || $row->user_id !== Auth::getUser_id()) echo 'disabled'; ?>>
                             <a href="<?=ROOT?>/transactions/display/<?=$row->id?>/<?= $row->link?>" class="btn-sm btn btn-info text-white mx-4">
                                <i class="fa fa-display"></i>
                             </a>
                         </td>
                         <td>
                             <?php $datetime = new DateTime($row->datetime);$formatDate = $datetime->format('d/m/y');?>
                                 <?= $formatDate?>

                         </td>
                         <td><?=strtoupper($row->submodule)?></td>
                         <td><?=$row->file_no?></td>
                         <td><?=strtoupper($row->name)?>
                         </td>
                         <td><?=$row->mykad?></td>
                     </tr>
                    <?php endforeach;?>
            </form>
                <?php else:?>
                    <tr>
                        <td class="text-center" colspan="6">
                            <i>Tiada transaksi</i>
                        </td>
                    </tr>
                <?php endif;?>
            </table>
            <div class="col-md-6 offset-md-3"><?php $pager->display() ?></div>
        </div>
    </div>
</section>
<script>
document.getElementById('checkAll').addEventListener('change', function() {
  const checkboxes = document.querySelectorAll('input[name="checkbox[]"]:not(:disabled)'); // Select only enabled checkboxes
  checkboxes.forEach(checkbox => {
      checkbox.checked = this.checked;
      // Disable the checkbox if it's unchecked when 'Select All' is unchecked
      if (!this.checked) {
          checkbox.disabled = true;
      } else {
          checkbox.disabled = false;
      }
  });
});

</script>


<?php $this->view('includes/footer')?>
