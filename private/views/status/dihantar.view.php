<?php $this->view('includes/header')?>
<?php $this->view('includes/nav')?>

<title>Status - Dihantar</title>
<?php include(views_path('status/inc/header')); ?>

<form method="post">
<section class="charts p-4">
    <div class="chart-container rounded-2 col-lg-12">
        <div class="row mx-2 mb-1">
            <div class="col col-lg-3 my-3">
                <h3 class="fs-6 text-primary">Indeks</h3>
            </div>
            <!--<div class="col col-lg-3">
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
            </div>-->
        </div>
        <div class="card-body p-0 my-2">
          <?php include(views_path('status/inc/w_table')); ?>

            <div class="col-md-6 offset-md-3 my-3"><?php $pager->display() ?></div>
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
