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
                    <a class="nav-item nav-link link-body-emphasis" href="register">Pendaftaran Baru</a>
                    <a class="nav-item nav-link link-body-emphasis active" href="confirm_email">Reset Kata Laluan</a>
                </nav>
            </div>
            <div class="row p-4 p-md-5 mb-4 rounded text-body-emphasis ">
                <div class="col-lg-4 col-md-6 px-0 mx-auto">
                    <div class="card card-body" style="margin-left: 30px">
                        <form method="post">
                            <center><h4>Reset Kata Laluan</h4></center><br>
                            <?php if(count($errors) > 0):?>
                                <div class="alert alert-danger alert-dismissible fade show p-1" role="alert">
                                    <strong>Errors:</strong>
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

                                <div class="form-floating mb-3">
                                    <input type="email" name="email" class="form-control" id="floatingInputValue" value="@jpa.gov.my">
  																	<label for="floatingInputValue">Masukkan emel yang berdaftar dengan sistem</label> 
                                </div>
                                <div class="row">
                                    <div class="d-grid gap-2">      
                                        <button class="btn btn-primary">Hantar</button>
                                    </div>
                                </div>
                                <br>
                                <div class="row">
                                    <div class="col-6">
                                        <a href="<?= ROOT?>/home">Log Masuk</a>
                                    </div>
                                    <div class="col-6">
                                        <a href="register" class="float-end">Pendaftaran Baru</a>
                                    </div>
                                </div>
                        </form>         
                    </div>
                </div>
            </div>
        </div>
</body>
</html>
	

<?php $this->view('includes/footer') ?>