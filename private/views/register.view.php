<?php $this->view('includes/header')?>
<html lang="en" data-bs-theme="auto">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Akaun | Kew. 8 Track</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8f9fa;
            height: 100vh;
            margin: 0;
        }

        .split-container {
            display: flex;
            height: 100vh;
            overflow: hidden;
        }

        /* Left Side: Branding & Image */
        .brand-section {
            flex: 1.2;
            background: linear-gradient(rgba(0, 51, 102, 0.85), rgba(0, 51, 102, 0.85)),
                                url('<?php echo ASSETS; ?>/background.jpg');            background-size: cover;
            background-position: center;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 60px;
            color: white;
        }

        .brand-logo {
            width: 80px;
            margin-bottom: 2rem;
        }

        .system-title {
            font-weight: 700;
            font-size: 2.2rem;
            line-height: 1.2;
            max-width: 500px;
            text-transform: uppercase;
        }

        /* Right Side: Login Form */
        .login-section {
            flex: 0.8;
            background: white;
            display: flex;
            flex-direction: column;
            justify-content: flex-start; /* Tukar dari center ke flex-start supaya scroll bermula dari atas */
            align-items: center;
            padding: 60px 40px; /* Tambah padding atas/bawah */
            overflow-y: auto;   /* Ini akan membolehkan scroll jika borang panjang */
            height: 100vh;      /* Pastikan ia mengikut ketinggian penuh skrin */
       }

       .login-card {
           width: 100%;
           max-width: 400px;
           margin-bottom: 50px;
       }
        .form-label {
            font-weight: 600;
            font-size: 0.9rem;
            color: #495057;
        }

        .form-control {
            padding: 0.75rem 1rem;
            border-radius: 8px;
        }

        .btn-primary {
            background-color: #0056b3;
            border: none;
            padding: 0.75rem;
            font-weight: 600;
            border-radius: 8px;
            transition: all 0.3s;
        }

        .btn-primary:hover {
            background-color: #004494;
            transform: translateY(-1px);
        }

        .secondary-actions {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }

        .btn-outline-secondary {
            flex: 1;
            font-size: 0.85rem;
            border-radius: 8px;
        }

        /* Mobile Adjustments */
        @media (max-width: 992px) {
            .brand-section {
                display: none; /* Hide image side on mobile for better UX */
            }
            .login-section {
                flex: 1;
            }
        }
    </style>
</head>
    <body>
      <div class="split-container">
          <div class="brand-section">
              <img src="https://upload.wikimedia.org/wikipedia/commons/2/26/Coat_of_arms_of_Malaysia.svg" alt="Logo" class="brand-logo">
              <h1 class="system-title">
                  Kew. 8 Track
              </h1>
              <h2>Sistem Pemantauan Pergerakan Penyata Perubahan Mengenai Pendapatan Seseorang Pegawai (Kew. 8)</h2>
              <p class="mt-4 opacity-75">Jabatan Perkhidmatan Awam</p>
          </div>

          <div class="login-section">
              <div class="login-card">
                  <h2 class="fw-bold mb-4">Pendaftaran Akaun</h2>
                  <form method="post">
                    <?php if(count($errors) > 0): ?>
                            <div class="alert alert-danger border-0 shadow-sm" style="font-size: 0.85rem;">
                                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                                <?php foreach($errors as $error):?>
                                    <br><?=$error?>
                                <?php endforeach;?>
                            </div>
                    <?php endif; ?>

                    <?php if(count($messages) > 0):?>
                        <div class="alert alert-primary alert-dismissible fade show p-1" role="alert">
                            <strong>Mesej:</strong>
                                <?php foreach($messages as $message):?>
                                    <br><?=$message?>
                                <?php endforeach;?>
                                <span  type="button" class="close" data-bs-dismiss="alert" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </span>
                        </div>
                    <?php endif;?>

                      <div class="mb-2">
                          <label for="Name" class="form-label">Nama</label>
                          <div class="input-group">
                              <input type="text" class="form-control border-start-0 bg-light" id="Name" name="name">
                          </div>
                      </div>

                      <div class="mb-2 row">
                          <label for="IC" class="form-label">Kad Pengenalan</label>
                          <div class="col-sm-12">
                              <input type="text" class="form-control border-start-0 bg-light" name="mykad" id="IC" onkeypress="if (isNaN(this.value + String.fromCharCode(event.keyCode))) return false;" maxlength="12">
                          </div>
                      </div>
                      <div class="form-text mb-3 text-danger">Cth: 880801102890</div>
                      <div class="mb-2 row">
                          <label for="Sector" class="form-label">Sektor</label>
                              <div class="col-sm-12">
                                  <select class="form-select border-start-0 bg-light"  name="sector_id" required onchange="myFunction(event)" id="sector">
                                      <option value="">Pilih Sektor...</option>
                                          <?php foreach ($sectors as $sector):?>
                                              <option style="text-transform: uppercase;" <?=get_select('sector',$sector->name)?> value="<?= $sector->id ?>"><?= strtoupper($sector->name) ?></option>
                                          <?php endforeach;?>
                                  </select>
                              </div>
                      </div>
                      <div class="mb-2 row">
                          <label for="Unit" class="form-label">Unit</label>
                              <div class="col-sm-12">
                                  <select class="form-select border-start-0 bg-light"  name="unit_id" required id="unit">
                                      <option value="0">Pilih Unit...</option>
                                          <?php foreach ($units as $unit):?>
                                              <option style="text-transform: uppercase;" <?=get_select('unit',$unit->name)?> value="<?= $unit->id ?>" class="<?= $unit->sector_id?>"><?= strtoupper($unit->name) ?></option>
                                          <?php endforeach;?>
                                      <option value="7">---Tidak Berkaitan---</option>
                                  </select>
                              </div>
                      </div>
                      <div class="mb-2 row">
                          <label for="Email" class="form-label">E-mel</label>
                          <div class="col-sm-12">
                              <input type="text" class="form-control border-start-0 bg-light" id="Email" name="email">
                          </div>
                      </div>
                      <div class="mb-2 row">
                          <label for="Position" class="form-label">Jawatan</label>
                          <div class="col-sm-12">
                              <select class="form-select border-start-0 bg-light"  name="position_id" required>
                                  <option value="">Pilih Jawatan...</option>
                                      <?php foreach ($positions as $position):?>
                                          <option style="text-transform: uppercase;" <?=get_select('position',$position->name)?> value="<?= $position->id ?>" class="<?= $position->sector_id?>"><?= strtoupper($position->short) ?></option>
                                      <?php endforeach;?>
                              </select>
                          </div>
                      </div>

                      <button type="submit" class="btn btn-primary w-100 my-3">Daftar</button>

                      <div class="secondary-actions">
                          <a href="reset_password" class="btn btn-outline-secondary">Reset Kata Laluan</a>
                          <a href="login" class="btn btn-outline-secondary">Log Masuk</a>
                      </div>
                  </form>

                  <div class="text-center mt-5">
                      <small class="text-muted">Bantuan? <a href="#" class="text-decoration-none">Hubungi Pentadbir Sistem</a></small>
                  </div>
              </div>
          </div>
      </div>
    </body>
</html>

<script type="text/javascript">


function myFunction(e) {
  var sector = $('#sector').val();

  const sector_s = document.getElementsByClassName("1");
  const sector_w = document.getElementsByClassName("2");
  const sector_x = document.getElementsByClassName("3");

    if (sector==3) {

        for (let i = 0; i < sector_w.length; i++)
        {
             sector_w[i].style.display = "none";
        }

        for (let i = 0; i < sector_s.length; i++)
        {
             sector_s[i].style.display = "none";
        }

        for (let i = 0; i < sector_x.length; i++)
        {
             sector_x[i].style.display = "contents";
        }

    }

    if (sector==2) {

            for (let i = 0; i < sector_w.length; i++)
        {
             sector_w[i].style.display = "contents";
        }

        for (let i = 0; i < sector_s.length; i++)
        {
             sector_s[i].style.display = "none";
        }

        for (let i = 0; i < sector_x.length; i++)
        {
             sector_x[i].style.display = "none";
        }
    }

    if (sector==1) {

            for (let i = 0; i < sector_w.length; i++)
        {
             sector_w[i].style.display = "none";
        }

        for (let i = 0; i < sector_s.length; i++)
        {
             sector_s[i].style.display = "contents";
        }

        for (let i = 0; i < sector_x.length; i++)
        {
             sector_x[i].style.display = "none";
        }
    }
}


</script>


<?php $this->view('includes/footer') ?>
