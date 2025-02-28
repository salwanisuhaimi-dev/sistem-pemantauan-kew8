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
                        <a class="link-secondary" href="#">
                            <img src="<?= ASSETS?>/logo.png" width="40" height="30">
                        </a>
                    </div>
                    <div class="col-10 text-end">
                        <a class="blog-header-logo text-body-emphasis text-decoration-none " href="#"><i>Sistem Pemantauan Pergerakan Penyata Perubahan Mengenai Pendapatan Seseorang Pegawai (Kew. 8)</i></a>
                    </div>
                </div>
            </header>
            <div class="nav-scroller py-1 mb-3">
                <nav class="nav nav-underline">
                    <a class="nav-item nav-link link-body-emphasis active " href="#">Log Masuk</a>
                    <a class="nav-item nav-link link-body-emphasis " href="register">Pendaftaran Baru</a>
                    <a class="nav-item nav-link link-body-emphasis " href="reset_password">Reset Kata Laluan</a>
                </nav>
            </div>
            <div class="row p-4 p-md-5 mb-4 rounded text-body-emphasis">
                <div class="col-lg-4 col-md-6 px-0 mx-auto">
                    <div class="card card-body" style="margin-left: 30px">
                        <form method="post">
                            <center><h4>Log Masuk</h4></center><br>
                            <?php if(count($errors) > 0):?>
                                <div class="alert alert-warning alert-dismissible fade show p-1" role="alert">
                                    <strong>Errors:</strong>
                                        <?php foreach($errors as $error):?>
                                            <br><?=$error?>
                                        <?php endforeach;?>
                                        <span  type="button" class="close" data-bs-dismiss="alert" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </span>
                                </div>
                            <?php endif;?>

                                
                                <div class="input-group ">
                                    <input type="text" class="form-control" placeholder="Kad Pengenalan" aria-label="Kad Pengenalan" aria-describedby="basic-addon2" value="<?=get_var('mykad')?>" name="mykad" autofocus maxlength="12">
                                    <span class="input-group-text" id="basic-addon2">@</span>

                                </div>
                                <div class="form-text mb-3 text-danger">Cth: 880801102890</div>

                                <div class="input-group mb-3">
                                    <input type="password" class="form-control" placeholder="Kata Laluan" aria-label="Kata Laluan" aria-describedby="basic-addon2" value="<?=get_var('password')?>" name="password">
                                    <span class="input-group-text" id="basic-addon2">
                                        <i class="fa fa-lock"></i>
                                    </span>
                                </div>
                                <div class="row">
                                    <div class="d-grid gap-2">      
                                        <button class="btn btn-primary">Log Masuk</button>
                                    </div>
                                </div>
                                <br>
                                <div class="row">
                                    <div class="col-6">
                                        <a href="reset_password">Reset Kata Laluan</a>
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

<!--<main class="container mt-2">


  <div class="row mb-2">
    <div class="col-md-6">
      <div class="row g-0 border rounded overflow-hidden flex-md-row mb-4 shadow-sm h-md-250 position-relative">
        <div class="col p-4 d-flex flex-column position-static">
          <strong class="d-inline-block mb-2 text-primary-emphasis">World</strong>
          <h3 class="mb-0">Featured post</h3>
          <div class="mb-1 text-body-secondary">Nov 12</div>
          <p class="card-text mb-auto">This is a wider card with supporting text below as a natural lead-in to additional content.</p>
          <a href="#" class="icon-link gap-1 icon-link-hover stretched-link">
            Continue reading
            <svg class="bi"><use xlink:href="#chevron-right"/></svg>
          </a>
        </div>
        <div class="col-auto d-none d-lg-block">
          <svg class="bd-placeholder-img" width="200" height="250" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Placeholder: Thumbnail" preserveAspectRatio="xMidYMid slice" focusable="false"><title>Placeholder</title><rect width="100%" height="100%" fill="#55595c"/><text x="50%" y="50%" fill="#eceeef" dy=".3em">Thumbnail</text></svg>
        </div>
      </div>
    </div>
    <div class="col-md-6">
      <div class="row g-0 border rounded overflow-hidden flex-md-row mb-4 shadow-sm h-md-250 position-relative">
        <div class="col p-4 d-flex flex-column position-static">
          <strong class="d-inline-block mb-2 text-success-emphasis">Design</strong>
          <h3 class="mb-0">Post title</h3>
          <div class="mb-1 text-body-secondary">Nov 11</div>
          <p class="mb-auto">This is a wider card with supporting text below as a natural lead-in to additional content.</p>
          <a href="#" class="icon-link gap-1 icon-link-hover stretched-link">
            Continue reading
            <svg class="bi"><use xlink:href="#chevron-right"/></svg>
          </a>
        </div>
        <div class="col-auto d-none d-lg-block">
          <svg class="bd-placeholder-img" width="200" height="250" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Placeholder: Thumbnail" preserveAspectRatio="xMidYMid slice" focusable="false"><title>Placeholder</title><rect width="100%" height="100%" fill="#55595c"/><text x="50%" y="50%" fill="#eceeef" dy=".3em">Thumbnail</text></svg>
        </div>
      </div>
    </div>
  </div>
</main>-->
    </body>
    <?php $this->view('includes/footer')?>
</html>
