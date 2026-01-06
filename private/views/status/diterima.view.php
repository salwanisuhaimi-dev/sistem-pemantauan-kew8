<?php $this->view('includes/header')?>
<?php $this->view('includes/nav')?>

<title>Status - Diterima</title>
<div class="container-fluid p-5 shadow bg-white" style="margin-top: 50px;">
    <ul class="nav nav-underline">
        <li class="nav-item">
            <a class="nav-link" href="<?= ROOT?>/home">Dashboard</a>
        </li>
        <li class="nav-item">
            <a class="nav-link active" aria-current="page" class="nav-link" href="<?= ROOT?>/status/diterima">Status</a>
        </li>
    </ul>

    <div class="row row-cols-auto mt-3">
        <div class="col text-secondary pe-0">tagged:</div>
        <div class="col">
            <div class="p-1 text-primary-emphasis bg-primary-subtle border border-primary-subtle rounded-3">
                Diterima
            </div>
        </div>
    </div>
</div>
<div class="clearfix"></div>

<form method="post">
<section class="charts p-4">
    <div class="chart-container rounded-2 col-lg-12">
        <div class="row mx-2 mb-1">
            <div class="col col-lg-3">
                <h3 class="fs-6 text-primary">Indeks</h3>
            </div>
            <div class="col col-lg-3">
            </div>
            <div class="col col-lg-3">
              <select class="form-select" name="pic_sektor_w_id" style="text-transform: capitalize;" required>
                  <option value="">Pilih Pembantu Tadbir...</option>
                      <?php foreach ($pic_sektor_w as $pic_sektor_w):?>
                          <option style="text-transform: capitalize;" value="<?= $pic_sektor_w->user_id ?>"><?= $pic_sektor_w->name ?></option>
                      <?php endforeach;?>
              </select>
            </div>
            <div class="col col-lg-3">
                    <div class="input-group">
                        <span class="input-group-text" id="basic-addon3">Tarikh Agihan Fail</span>
                        <input class="form-control" type="date" name="tarikh_agihan_fail" id="tarikh_agihan_fail" required>
                        <input type="submit" class="btn btn-primary" name="sah" value="Simpan">
                    </div>
            </div>
        </div>
        <div class="card-group justify-content-center">
          <table class="table table-bordered my-2">
                <tr class="table-light">
                    <th>
                       <!--<input class="form-check-input" type="checkbox" id="checkAll">-->
                    </th>
                    <th>Tindakan</th>
                    <th>Tarikh Terima Kewangan</th>
                    <th>PIC Sektor S Atau X</th>
                    <th>Transaksi</th>
                    <th>No Fail</th>
                    <th>Nama</th>
                    <th>Kad Pengenalan</th>
                </tr>
                <?php if($rows):?>
                    <?php foreach ($rows as $row):?>
                     <tr>
                         <td class="text-start">
                           <input type="checkbox" class="rowCheckbox" name="checkbox[]" value="<?= $row->id?>"
                              data-tarikh_terima_kewangan="<?= $row->tarikh_terima_kewangan ?>"
                              data-pengesah_id="<?= Auth::sector_w() && Auth::penyemak()? 'true' : 'false';?>">

                             <input type="text" name="t_id" value="<?= $row->t_id?>" hidden>
                         </td>
                         <td>
                            <a href="<?=ROOT?>/transactions/display/<?=$row->t_id?>/<?= $row->link?>" class="btn-sm btn btn-info text-white my-1">
                                <i class="fa fa-display"></i>
                            </a>
                            <a href="<?=ROOT?>/kew8/terima/<?= $row->link ?>/<?=$row->id?>" class="btn-sm btn btn-primary text-white my-1">
                                <i class="fa fa-edit"></i>
                            </a>
                         </td>
                         <td>
                             <?php $datetime = new DateTime($row->tarikh_terima_kewangan);$formatDate = $datetime->format('d/m/y');?>
                                 <?= $formatDate?>
                         </td>
                         <td>
                             <?=strtoupper($row->penyedia_name)?>
                         </td>
                         <td><?=strtoupper($row->submodule)?></td>
                         <td><?=$row->file_no?></td>
                         <td><?=strtoupper($row->personnel_name)?>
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

document.addEventListener('DOMContentLoaded', function () {
    const tarikhAgihanFailInput = document.querySelector('#tarikh_agihan_fail');

    // Listen for changes in the 'tarikh_agihan_fail' input field
    tarikhAgihanFailInput.addEventListener('change', function() {
        const tarikhAgihanFailValue = tarikhAgihanFailInput.value;  // The selected 'tarikh_agihan_fail' value
        console.log('Selected Tarikh Agihan Fail:', tarikhAgihanFailValue); // Debugging

        // Get all checkboxes
        const checkboxes = document.querySelectorAll('.rowCheckbox');

        // Loop through each checkbox to check the condition
        checkboxes.forEach(function(checkbox) {
            const tarikhTerimaKewangan = checkbox.getAttribute('data-tarikh_terima_kewangan');  // Get 'tarikh_disemak' value
            const pengesahId = checkbox.getAttribute('data-pengesah_id');
            console.log('Tarikh Hantar Dari S:', tarikhTerimaKewangan); // Debugging

            // Parse both dates into Date objects for proper comparison
            const selectedDate = new Date(tarikhAgihanFailValue);
            const tarikhTerimaKewanganDate = new Date(tarikhTerimaKewangan);

            console.log('Selected Date:', selectedDate); // Debugging
            console.log('Tarikh Terima Kewangan Date:', tarikhTerimaKewanganDate); // Debugging

            // Compare the 'tarikh_disemak' with 'tarikh_agihan_fail'
            if (selectedDate >= tarikhTerimaKewanganDate && pengesahId === "true") {
                checkbox.disabled = false;  // Disable checkbox if 'tarikh_disemak' is less than or equal to 'tarikh_agihan_fail'
            } else {
                checkbox.disabled = true  // Enable checkbox if 'tarikh_disemak' is greater than 'tarikh_terima_kewangan'
            }
        });
    });
});
</script>


<?php $this->view('includes/footer')?>
