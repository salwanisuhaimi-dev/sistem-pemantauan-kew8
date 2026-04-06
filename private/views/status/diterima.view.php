<?php $this->view('includes/header')?>
<?php $this->view('includes/nav')?>

<title>Status - Diterima</title>

<?php include(views_path('status/inc/header')); ?>

<form method="post">
<section class="charts p-4">
    <div class="chart-container rounded-2 col-lg-12">
        <div class="row mx-2 mb-1">
            <div class="col col-lg-3 my-3">
                <h3 class="fs-6 text-primary">Indeks</h3>
            </div>
            <!--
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
