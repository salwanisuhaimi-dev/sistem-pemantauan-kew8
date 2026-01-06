<?php $this->view('includes/header')?>
<?php $this->view('includes/nav')?>

<title>Status - Belum Semak</title>
<div class="container-fluid p-5 shadow bg-white" style="margin-top: 50px;">
    <ul class="nav nav-underline">
        <li class="nav-item">
            <a class="nav-link" href="<?= ROOT?>/home">Dashboard</a>
        </li>
        <li class="nav-item">
            <a class="nav-link active" aria-current="page" class="nav-link" href="<?= ROOT?>/status/belum_semak">Status</a>
        </li>
    </ul>

    <div class="row row-cols-auto mt-3">
        <div class="col text-secondary pe-0">tagged:</div>
        <div class="col">
            <div class="p-1 text-primary-emphasis bg-primary-subtle border border-primary-subtle rounded-3">
                Belum Semak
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
            <div class="col col-lg-3">
            </div>
            <div class="col col-lg-3">
              <select class="form-select" name="pengesah_id" style="text-transform: capitalize;" required>
                  <option value="">Pilih Pengesah...</option>
                      <?php foreach ($pengesah as $pengesah):?>
                          <option style="text-transform: capitalize;" value="<?= $pengesah->user_id ?>"><?= $pengesah->name ?></option>
                      <?php endforeach;?>
              </select>
            </div>
            <div class="col col-lg-3">
                    <div class="input-group">
                        <input class="form-control" type="date" name="tarikh_disemak" id="tarikh_disemak" required>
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
                    <th>Tarikh Disediakan</th>
                    <th>Transaksi</th>
                    <th>No Fail</th>
                    <th>Nama</th>
                    <th>Kad Pengenalan</th>
                </tr>
                <?php if($rows):?>
                    <?php foreach ($rows as $row):?>
                     <tr>
                         <td class="text-start">
                           <input type="checkbox" class="rowCheckbox" name="checkbox[]" value="<?= $row->id ?>"
                              data-tarikh_disediakan="<?= $row->tarikh_disediakan ?>"
                              data-penyemak_id="<?= $row->penyemak_id === Auth::getUser_id()? 'true' : 'false';?>">
                             <a href="<?=ROOT?>/transactions/display/<?=$row->t_id?>/<?= $row->link?>" class="btn-sm btn btn-info text-white mx-4">
                                  <i class="fa fa-display"></i>
                             </a>
                         </td>
                         <td>
                             <?php $datetime = new DateTime($row->tarikh_disediakan);$formatDate = $datetime->format('d/m/y');?>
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
      const tarikhDisemakInput = document.querySelector('#tarikh_disemak');
      const checkboxes = document.querySelectorAll('.rowCheckbox');

      checkAll.addEventListener('change', function () {
          checkboxes.forEach(function (checkbox) {
              if (!checkbox.disabled) {
                  checkbox.checked = checkAll.checked;
              }
          });
      });

      // Listen for changes in the 'tarikh_disemak' input field
      tarikhDisemakInput.addEventListener('change', function() {
          const tarikhDisemakValue = tarikhDisemakInput.value;  // The selected 'tarikh_disemak' value
          console.log('Selected Tarikh Disemak:', tarikhDisemakValue); // Debugging

          // Get all checkboxes
          const checkboxes = document.querySelectorAll('.rowCheckbox');

          // Loop through each checkbox to check the condition
          checkboxes.forEach(function(checkbox) {
              const tarikhDisediakan = checkbox.getAttribute('data-tarikh_disediakan');  // Get 'tarikh_disediakan' value
              const penyemakId = checkbox.getAttribute('data-penyemak_id');
              console.log('Tarikh Disediakan:', tarikhDisediakan); // Debugging

              // Parse both dates into Date objects for proper comparison
              const selectedDate = new Date(tarikhDisemakValue);
              const tarikhDisediakanDate = new Date(tarikhDisediakan);

              console.log('Selected Date:', selectedDate); // Debugging
              console.log('Tarikh Disediakan Date:', tarikhDisediakanDate); // Debugging

              // Compare the 'tarikh_disemak' with 'tarikh_disediakan'
              if (selectedDate >= tarikhDisediakanDate && penyemakId === "true") {
                  checkbox.disabled = false;  // Disable checkbox if 'tarikh_disemak' is less than 'tarikh_disediakan'
              } else {
                  checkbox.disabled = true;  // Enable checkbox if 'tarikh_disemak' is greater or equal to 'tarikh_disediakan'
              }
          });
      });
  });

</script>


<?php $this->view('includes/footer')?>
