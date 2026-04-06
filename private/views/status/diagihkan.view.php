<?php $this->view('includes/header')?>
<?php $this->view('includes/nav')?>

<title>Status - Diagihkan</title>
<?php include(views_path('status/inc/header')); ?>

<!--<ul class="nav nav-tabs mt-4 mx-4">
  <li class="nav-item">
    <a class="nav-link active" aria-current="page" href="<?= ROOT?>/status/diagihkan">Diagihkan</a>
  </li>
  <li class="nav-item">
    <a class="nav-link" href="<?= ROOT?>/status/kembali_fail">Untuk Kembali Fail</a>
  </li>
</ul>-->

<form method="post">
<section class="charts p-4">
    <div class="chart-container rounded-2 col-lg-12">
        <div class="row mx-2 mb-1">
            <div class="col col-lg-3">
                <h3 class="fs-6 text-primary my-3">Indeks</h3>
            </div>
            <!--<div class="col col-lg-3 <?= Auth::penyemak()?'d-none':'' ?>">
              <div class="input-group">
                 <span class="input-group-text" id="basic-addon3">Bulan Larian Gaji</span>
                 <input class="form-control" type="month" name="bulan_larian_gaji" id="bulan_larian_gaji" required>
               </div>
            </div>
            <div class="col col-lg-4 <?= Auth::penyemak()?'d-none':'' ?>">
              <div class="input-group">
                  <span class="input-group-text" id="basic-addon3">Tarikh Selesai Proses</span>
                  <input class="form-control" type="date" name="tarikh_selesai_proses" id="tarikh_selesai_proses" required>
              </div>
            </div>
            <div class="col col-lg-2 <?= Auth::penyemak()?'d-none':'' ?>">
              <input type="submit" class="btn btn-primary" name="save" value="Simpan">
              <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#kuiriModal" id="kuiriBtn">Kuiri</button>
            </div>-->
        </div>

        <!--<div class="offcanvas modal d-block p-1" style="background-color: #ffffff26" id="kuiriModal" tabindex="-1" aria-labelledby="kuriModalTitle" aria-hidden="true" role="dialog">
          <div class="modal-dialog">
            <div class="modal-content">
              <div class="modal-header">
                <h1 class="modal-title fs-5" id="kuriModalTitle">Kuiri</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">
                 <div class="form-floating">
             <textarea class="form-control" name="catatan" id="floatingTextarea" maxlength="100" style="text-transform: uppercase;"></textarea>
               <label for="floatingTextarea">Catatan (100)</label>
         </div>
              </div>
              <div class="modal-footer">
                 <input type="submit" class="btn btn-primary" value="Simpan" name="kuiri">
              </div>
             </div>
          </div>
        </div>-->

        <div class="card-body p-0 my-2">
          <?php include(views_path('status/inc/w_table')); ?>

            <div class="col-md-6 offset-md-3 my-3"><?php $pager->display() ?></div>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const tarikhSelesaiProsesInput = document.querySelector('#tarikh_selesai_proses');

    // Listen for changes in the 'tarikh_agihan_fail' input field
    tarikhSelesaiProsesInput.addEventListener('change', function() {
        const tarikhSelesaiProsesValue = tarikhSelesaiProsesInput.value;  // The selected 'tarikh_agihan_fail' value
        console.log('Selected Tarikh Selesai Proses:', tarikhSelesaiProsesValue); // Debugging

        // Get all checkboxes
        const checkboxes = document.querySelectorAll('.rowCheckbox');

        // Loop through each checkbox to check the condition
        checkboxes.forEach(function(checkbox) {
            const tarikhAgihanFail = checkbox.getAttribute('data-tarikh_agihan_fail');  // Get 'tarikh_disemak' value
            const penyediaId = checkbox.getAttribute('data-penyedia_id');
            console.log('Tarikh Agihan Fail:', tarikhAgihanFail); // Debugging

            // Parse both dates into Date objects for proper comparison
            const selectedDate = new Date(tarikhSelesaiProsesValue);
            const tarikhAgihanFailDate = new Date(tarikhAgihanFail);

            console.log('Selected Date:', selectedDate); // Debugging
            console.log('Tarikh Agihan Fail Date:', tarikhAgihanFailDate); // Debugging

            // Compare the 'tarikh_disemak' with 'tarikh_agihan_fail'
            if (selectedDate >= tarikhAgihanFailDate && penyediaId === "true") {
                checkbox.disabled = false;  // Disable checkbox if 'tarikh_disemak' is less than or equal to 'tarikh_agihan_fail'
            } else {
                checkbox.disabled = true  // Enable checkbox if 'tarikh_disemak' is greater than 'tarikh_terima_kewangan'
            }
        });
    });
});

document.addEventListener('DOMContentLoaded', function() {
    const kuiriBtn = document.getElementById('kuiriBtn');
    const bulanLarianGajiInput = document.getElementById('bulan_larian_gaji');
    const tarikhSelesaiProsesInput = document.getElementById('tarikh_selesai_proses');

    // When the "Kuiri" button is clicked, disable the 'required' attribute
    kuiriBtn.addEventListener('click', function() {
        bulanLarianGajiInput.removeAttribute('required');
        tarikhSelesaiProsesInput.removeAttribute('required');
    });
});
</script>


<?php $this->view('includes/footer')?>
