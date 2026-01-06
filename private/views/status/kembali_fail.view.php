<?php $this->view('includes/header')?>
<?php $this->view('includes/nav')?>

<title>Status - Kembali Fail</title>
<div class="container-fluid p-5 shadow bg-white" style="margin-top: 50px;">
    <ul class="nav nav-underline">
        <li class="nav-item">
            <a class="nav-link" href="<?= ROOT?>/home">Dashboard</a>
        </li>
        <li class="nav-item">
            <a class="nav-link active" aria-current="page" class="nav-link" href="<?= ROOT?>/status/kembali_fail">Status</a>
        </li>
    </ul>

    <div class="row row-cols-auto mt-3">
        <div class="col text-secondary pe-0">tagged:</div>
        <div class="col">
            <div class="p-1 text-primary-emphasis bg-primary-subtle border border-primary-subtle rounded-3">
                Kembali Fail
            </div>
        </div>
    </div>
</div>
<div class="clearfix"></div>

<ul class="nav nav-tabs mt-4 mx-4">
  <li class="nav-item">
    <a class="nav-link" href="<?= ROOT?>/status/diagihkan">Diagihkan</a>
  </li>
  <li class="nav-item">
    <a class="nav-link active" aria-current="page" href="<?= ROOT?>/status/kembali_fail">Untuk Kembali Fail</a>
  </li>
</ul>

<form method="post">
<section class="charts p-4">
    <div class="chart-container rounded-2 col-lg-12">
        <div class="row mx-2 mb-1">
            <div class="col col-lg-3">
                <h3 class="fs-6 text-primary">Indeks</h3>
            </div>
            <div class="col col-lg-3">
              <div class="input-group">
               </div>
            </div>
            <div class="col col-lg-4 <?= Auth::penyemak()?'d-none':'' ?>">
              <div class="input-group">
                  <span class="input-group-text" id="basic-addon3">Tarikh Kembali Fail</span>
                  <input class="form-control" type="date" name="tarikh_kembali_fail" id="tarikh_kembali_fail" required>
              </div>
            </div>
            <div class="col col-lg-2 <?= Auth::penyemak()?'d-none':'' ?>">
              <input type="submit" class="btn btn-primary" name="save" value="Simpan">
            </div>
        </div>

        <div class="card-group justify-content-center">
          <table class="table table-bordered">
                <tr class="table-light">
                    <th>
                      <!--<input class="form-check-input" type="checkbox" id="checkAll">-->
                    </th>
                    <th style="width: 8%">Tindakan</th>
                    <th style="width: 8%">Tarikh Selesai</th>
                    <th <?php echo Auth::penyedia() ? 'class="d-none"' : ''; ?>>PIC Sektor W</th>
                    <th>Transaksi</th>
                    <th>No Fail</th>
                    <th>Nama</th>
                </tr>
                <?php if($rows):?>
                    <?php foreach ($rows as $row):?>
                     <tr>
                         <td class="text-start">
                           <input type="checkbox" class="rowCheckbox" name="checkbox[]" value="<?= $row->id?>"
                              data-tarikh_selesai_proses="<?= $row->tarikh_selesai_proses ?>"
                              data-penyedia_id="<?= $row->pic_sektor_w_id === Auth::getUser_id()? 'true' : 'false';?>">

                             <input type="text" name="t_id" value="<?= $row->t_id?>" hidden>
                         </td>
                         <td>
                            <a href="<?=ROOT?>/transactions/display/<?=$row->t_id?>/<?= $row->link?>" class="btn-sm btn btn-info text-white my-1">
                               <i class="fa fa-display"></i>
                            </a>
                            <a href="<?=ROOT?>/kew8/process/<?= $row->link ?>/<?=$row->id?>" class="btn-sm btn btn-primary text-white my-1 <?= Auth::penyemak()?'d-none':'' ?>">
                                <i class="fa fa-edit"></i>
                            </a>
                         </td>
                         <td>
                             <?php $datetime = new DateTime($row->tarikh_selesai_proses);$formatDate = $datetime->format('d/m/y');?>
                                 <?= $formatDate?>
                         </td>
                         <td <?php echo Auth::penyedia() ? 'class="d-none"' : ''; ?>><?= ucwords($row->u_name)?></td>
                         <td><?=strtoupper($row->submodule)?></td>
                         <td><?=$row->file_no?></td>
                         <td><?=strtoupper($row->name)?>
                         </td>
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
document.addEventListener('DOMContentLoaded', function () {
    const tarikhKembaliFailInput = document.querySelector('#tarikh_kembali_fail');

    // Listen for changes in the 'tarikh_agihan_fail' input field
    tarikhKembaliFailInput.addEventListener('change', function() {
        const tarikhKembaliFailValue = tarikhKembaliFailInput.value;  // The selected 'tarikh_agihan_fail' value
        console.log('Selected Tarikh Kembali Fail:', tarikhKembaliFailValue); // Debugging

        // Get all checkboxes
        const checkboxes = document.querySelectorAll('.rowCheckbox');

        // Loop through each checkbox to check the condition
        checkboxes.forEach(function(checkbox) {
            const tarikhSelesaiProses = checkbox.getAttribute('data-tarikh_selesai_proses');  // Get 'tarikh_disemak' value
            const penyediaId = checkbox.getAttribute('data-penyedia_id');
            console.log('Tarikh Selesai Proses:', tarikhSelesaiProses); // Debugging

            // Parse both dates into Date objects for proper comparison
            const selectedDate = new Date(tarikhKembaliFailValue);
            const tarikhSelesaiProsesDate = new Date(tarikhSelesaiProses);

            console.log('Selected Date:', selectedDate); // Debugging
            console.log('Tarikh Agihan Fail Date:', tarikhSelesaiProsesDate); // Debugging

            // Compare the 'tarikh_disemak' with 'tarikh_agihan_fail'
            if (selectedDate >= tarikhSelesaiProsesDate && penyediaId === "true") {
                checkbox.disabled = false;  // Disable checkbox if 'tarikh_disemak' is less than or equal to 'tarikh_agihan_fail'
            } else {
                checkbox.disabled = true  // Enable checkbox if 'tarikh_disemak' is greater than 'tarikh_terima_kewangan'
            }
        });
    });
});

</script>


<?php $this->view('includes/footer')?>
