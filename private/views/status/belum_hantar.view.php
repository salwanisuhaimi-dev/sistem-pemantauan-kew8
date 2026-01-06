<?php $this->view('includes/header')?>
<?php $this->view('includes/nav')?>

<title>Status - Belum Hantar</title>
<div class="container-fluid p-5 shadow bg-white" style="margin-top: 50px;">
    <ul class="nav nav-underline">
        <li class="nav-item">
            <a class="nav-link" href="<?= ROOT?>/home">Dashboard</a>
        </li>
        <li class="nav-item">
            <a class="nav-link active" aria-current="page" class="nav-link" href="<?= ROOT?>/status/belum_hantar">Status</a>
        </li>
    </ul>

    <div class="row row-cols-auto mt-3">
        <div class="col text-secondary pe-0">tagged:</div>
        <div class="col">
            <div class="p-1 text-primary-emphasis bg-primary-subtle border border-primary-subtle rounded-3">
                Belum Hantar
            </div>
        </div>
    </div>
</div>
<div class="clearfix"></div>

<ul class="nav nav-tabs mt-4 mx-4">
  <li class="nav-item">
    <a class="nav-link active" aria-current="page" href="#">Untuk Disahkan</a>
  </li>
  <li class="nav-item">
    <a class="nav-link" href="<?= ROOT?>/status/disahkan">Untuk Dihantar</a>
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
            </div>
            <div class="col col-lg-3">
            </div>
            <div class="col col-lg-3">
                    <div class="input-group">
                        <input class="form-control" type="date" name="tarikh_disahkan" id="tarikh_disahkan" required>
                        <input type="submit" class="btn btn-primary" name="sah" value="Simpan">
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
                    <th  style="width: 10%">Tarikh Disemak</th>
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
                              data-tarikh_disemak="<?= $row->tarikh_disemak ?>"
                              data-pengesah_id="<?= $row->pengesah_id === Auth::getUser_id()? 'true' : 'false';?>">
                             <a href="<?=ROOT?>/transactions/display/<?=$row->t_id?>/<?= $row->link?>" class="btn-sm btn btn-info text-white mx-4">
                                  <i class="fa fa-display"></i>
                             </a>
                         </td>
                         <td>
                             <?php $datetime = new DateTime($row->tarikh_disemak);$formatDate = $datetime->format('d/m/y');?>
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

document.addEventListener('DOMContentLoaded', function () {
    const tarikhDisahkanInput = document.querySelector('#tarikh_disahkan');
    const checkboxes = document.querySelectorAll('.rowCheckbox');

    checkAll.addEventListener('change', function () {
        checkboxes.forEach(function (checkbox) {
            if (!checkbox.disabled) {
                checkbox.checked = checkAll.checked;
            }
        });
    });
    // Listen for changes in the 'tarikh_disahkan' input field
    tarikhDisahkanInput.addEventListener('change', function() {
        const tarikhDisahkanValue = tarikhDisahkanInput.value;  // The selected 'tarikh_disahkan' value
        console.log('Selected Tarikh Disahkan:', tarikhDisahkanValue); // Debugging

        // Get all checkboxes
        const checkboxes = document.querySelectorAll('.rowCheckbox');

        // Loop through each checkbox to check the condition
        checkboxes.forEach(function(checkbox) {
            const tarikhDisemak = checkbox.getAttribute('data-tarikh_disemak');  // Get 'tarikh_disemak' value
            const pengesahId = checkbox.getAttribute('data-pengesah_id');
            console.log('Tarikh Disemak:', tarikhDisemak); // Debugging

            // Parse both dates into Date objects for proper comparison
            const selectedDate = new Date(tarikhDisahkanValue);
            const tarikhDisemakDate = new Date(tarikhDisemak);

            console.log('Selected Date:', selectedDate); // Debugging
            console.log('Tarikh Disemak Date:', tarikhDisemakDate); // Debugging

            // Compare the 'tarikh_disemak' with 'tarikh_disahkan'
            if (selectedDate >= tarikhDisemakDate && pengesahId === "true") {
                checkbox.disabled = false;  // Disable checkbox if 'tarikh_disemak' is less than or equal to 'tarikh_disahkan'
            } else {
                checkbox.disabled = true  // Enable checkbox if 'tarikh_disemak' is greater than 'tarikh_disahkan'
            }
        });
    });
});
</script>


<?php $this->view('includes/footer')?>
