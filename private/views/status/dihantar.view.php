<?php $this->view('includes/header')?>
<?php $this->view('includes/nav')?>

<title>Status - Dihantar</title>
<div class="container-fluid p-5 shadow bg-white" style="margin-top: 50px;">
    <ul class="nav nav-underline">
        <li class="nav-item">
            <a class="nav-link" href="<?= ROOT?>/home">Dashboard</a>
        </li>
        <li class="nav-item">
            <a class="nav-link active" aria-current="page" class="nav-link" href="<?= ROOT?>/status/dihantar">Status</a>
        </li>
    </ul>

    <div class="row row-cols-auto mt-3">
        <div class="col text-secondary pe-0">tagged:</div>
        <div class="col">
            <div class="p-1 text-primary-emphasis bg-primary-subtle border border-primary-subtle rounded-3">
                Dihantar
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
              <div class="input-group">
                  <span class="input-group-text" id="basic-addon3">Tarikh Terima Kewangan</span>
                  <input class="form-control" type="date" name="tarikh_terima_kewangan" id="tarikh_terima_kewangan" required>
              </div>
            </div>
            <div class="col col-lg-3">
              <div class="input-group">
                  <input type="submit" class="btn btn-primary" name="sah" value="Simpan">
              </div>
            </div>
        </div>
        <div class="card-group justify-content-center">
          <table class="table table-bordered my-2">
                <tr class="table-light">
                    <th>
                        <!--<input class="form-check-input" type="checkbox" id="checkAll" checked disabled>-->
                    </th>
                    <th>Tindakan</th>
                    <th>Tarikh Hantar</th>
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
                              data-tarikh_hantar_dari_s="<?= $row->tarikh_hantar_dari_s ?>"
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
                             <?php $datetime = new DateTime($row->tarikh_hantar_dari_s);$formatDate = $datetime->format('d/m/y');?>
                                 <?= $formatDate?>
                         </td>
                         <td>
                            <?=strtoupper($row->penyedia_name) ?>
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
    const tarikhTerimaKewanganInput = document.querySelector('#tarikh_terima_kewangan');

    // Listen for changes in the 'tarikh_terima_kewangan' input field
    tarikhTerimaKewanganInput.addEventListener('change', function() {
        const tarikhTerimaKewanganValue = tarikhTerimaKewanganInput.value;  // The selected 'tarikh_terima_kewangan' value
        console.log('Selected Tarikh Terima Kewangan:', tarikhTerimaKewanganValue); // Debugging

        // Get all checkboxes
        const checkboxes = document.querySelectorAll('.rowCheckbox');

        // Loop through each checkbox to check the condition
        checkboxes.forEach(function(checkbox) {
            const tarikhHantarDariS = checkbox.getAttribute('data-tarikh_hantar_dari_s');  // Get 'tarikh_disemak' value
            const pengesahId = checkbox.getAttribute('data-pengesah_id');
            console.log('Tarikh Hantar Dari S:', tarikhHantarDariS); // Debugging

            // Parse both dates into Date objects for proper comparison
            const selectedDate = new Date(tarikhTerimaKewanganValue);
            const tarikhHantarDariSDate = new Date(tarikhHantarDariS);

            console.log('Selected Date:', selectedDate); // Debugging
            console.log('Tarikh Hantar Dari S Date:', tarikhHantarDariSDate); // Debugging

            // Compare the 'tarikh_disemak' with 'tarikh_terima_kewangan'
            if (selectedDate >= tarikhHantarDariSDate && pengesahId === "true") {
                checkbox.disabled = false;  // Disable checkbox if 'tarikh_disemak' is less than or equal to 'tarikh_terima_kewangan'
            } else {
                checkbox.disabled = true  // Enable checkbox if 'tarikh_disemak' is greater than 'tarikh_terima_kewangan'
            }
        });
    });
});
</script>


<?php $this->view('includes/footer')?>
