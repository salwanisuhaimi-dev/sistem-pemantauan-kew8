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
        <div class="card-body p-0">
          <?php include(views_path('status/inc/table')); ?>
            <div class="col-md-6 offset-md-3 my-2"><?php $pager->display() ?></div>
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
