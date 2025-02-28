<?php $this->view('includes/header')?>
<html lang="en" data-bs-theme="auto">
    <head>    
   
        <link href="https://fonts.googleapis.com/css?family=Playfair&#43;Display:700,900&amp;display=swap" rel="stylesheet">
        <style type="text/css">
                body {
                     background-image: url('/sistem-pemantauan-kew8/public/assets/background.jpg');

                }
                body {
                      padding: 0;
                }
        </style>
    </head>
    <body>

        <div class="container top" style="max-width: 1800px; height: 500px">
            <header class="border-bottom lh-1 py-3">
                <div class="row flex-nowrap justify-content-between align-items-center">
                    <div class="col-2 pt-1">
                        <a class="link-secondary" href="<?= ROOT?>/home">
                            <img src="<?= ASSETS?>/logo.png" width="40" height="30">
                        </a>
                    </div>
                    <div class="col-10 text-end">
                        <a class="blog-header-logo text-body-emphasis text-decoration-none" href="#"><i>Sistem Pemantauan Pergerakan Penyata Perubahan Mengenai Pendapatan Seseorang Pegawai (Kew. 8)</i></a>
                    </div>
                </div>
            </header>
            <div class="nav-scroller py-1 mb-3">
                <nav class="nav nav-underline">
                    <a class="nav-item nav-link link-body-emphasis" href="<?= ROOT?>">Log Masuk</a>
                    <a class="nav-item nav-link link-body-emphasis active" href="#">Pendaftaran Baru</a>
                    <a class="nav-item nav-link link-body-emphasis" href="reset_password">Reset Kata Laluan</a>
                </nav>
            </div>
            <div class="row p-4 p-md-5 mb-4 rounded text-body-emphasis ">
                <div class="col-lg-4 col-md-6 px-0 mx-auto">
                    <div class="card card-body" style="margin-left: 30px">
                        <form method="post">
                            <center><h4>Pendaftaran Baru</h4></center><br>
                                <?php if(count($errors) > 0):?>
                                    <div class="alert alert-warning alert-dismissible fade show p-1" role="alert">
                                        <strong>Ralat:</strong>
                                            <?php foreach($errors as $error):?>
                                                <br><?=$error?>
                                            <?php endforeach;?>
                                            <span  type="button" class="close" data-bs-dismiss="alert" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </span>
                                    </div>
                                <?php endif;?>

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

                                 <div class="mb-3 row">
                                    <label for="Name" class="col-sm-4 col-form-label">Nama</label>
                                        <div class="col-sm-12">
                                            <input type="text" style="text-transform: uppercase;" class="form-control" id="Name" name="name">
                                        </div>
                                </div>
                                <div class="mb-3 row">
                                    <label for="IC" class="col-sm-6 col-form-label">Kad Pengenalan</label>
                                    <div class="col-sm-12">
                                        <input type="text" class="form-control" name="mykad" id="IC" onkeypress="if (isNaN(this.value + String.fromCharCode(event.keyCode))) return false;" maxlength="12">
                                    </div>
                                </div>
                                <div class="form-text mb-3 text-danger">Cth: 880801102890</div>
                                <div class="mb-3 row">
                                    <label for="Sector" class="col-sm-4 col-form-label">Sektor</label>
                                        <div class="col-sm-12">
                                            <select class="form-select"  name="sector_id" required onchange="myFunction(event)" id="sector">
                                                <option value="">Pilih Sektor...</option>
                                                    <?php foreach ($sectors as $sector):?>
                                                        <option style="text-transform: uppercase;" <?=get_select('sector',$sector->name)?> value="<?= $sector->id ?>"><?= strtoupper($sector->name) ?></option>
                                                    <?php endforeach;?>
                                            </select>
                                        </div>
                                </div>
                                <div class="mb-3 row">
                                    <label for="Unit" class="col-sm-4 col-form-label">Unit</label>
                                        <div class="col-sm-12">
                                            <select class="form-select"  name="unit_id" required id="unit">
                                                <option value="0">Pilih Unit...</option>
                                                    <?php foreach ($units as $unit):?>
                                                        <option style="text-transform: uppercase;" <?=get_select('unit',$unit->name)?> value="<?= $unit->id ?>" class="<?= $unit->sector_id?>"><?= strtoupper($unit->name) ?></option>
                                                    <?php endforeach;?>
                                                <option value="7">---Tidak Berkaitan---</option>
                                            </select>
                                        </div>
                                </div>
                                <div class="mb-3 row">
                                    <label for="Email" class="col-sm-4 col-form-label">E-mel</label>
                                    <div class="col-sm-12">
                                        <input type="text" class="form-control" id="Email" name="email">
                                    </div>
                                </div>
                                <div class="mb-3 row">
                                    <label for="Position" class="col-sm-4 col-form-label">Jawatan</label>
                                    <div class="col-sm-12">
                                        <select class="form-select"  name="position_id" required>
                                            <option value="">Pilih Jawatan...</option>
                                                <?php foreach ($positions as $position):?>
                                                    <option style="text-transform: uppercase;" <?=get_select('position',$position->name)?> value="<?= $position->id ?>" class="<?= $position->sector_id?>"><?= strtoupper($position->short) ?></option>
                                                <?php endforeach;?>
                                        </select>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="d-grid gap-2">      
                                        <button class="btn btn-primary">Daftar</button>
                                    </div>
                                </div>
                                <br>
                        </form>
                               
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