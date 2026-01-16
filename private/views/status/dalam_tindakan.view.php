<?php $this->view('includes/header')?>
<?php $this->view('includes/nav')?>

<title>Status - Dalam Tindakan</title>
<div class="container-fluid p-5 shadow bg-white" style="margin-top: 50px;">
    <ul class="nav nav-underline">
        <li class="nav-item">
            <a class="nav-link" href="<?= ROOT?>/home">Dashboard</a>
        </li>
        <li class="nav-item">
            <a class="nav-link active" aria-current="page" class="nav-link" href="<?= ROOT?>/status/dalam_tindakan">Status</a>
        </li>
    </ul>

    <div class="row row-cols-auto mt-3">
        <div class="col text-secondary pe-0">tagged:</div>
        <div class="col">
            <div class="p-1 text-primary-emphasis bg-primary-subtle border border-primary-subtle rounded-3">
                Dalam Tindakan
            </div>
        </div>
    </div>
</div>
<div class="clearfix"></div>

<section class="charts p-4">
    <div class="chart-container rounded-2 col-lg-12">
        <div class="row mx-2 mb-1 my-2">
            <div class="col col-lg-4">
                <h3 class="fs-6 text-primary">Indeks</h3>
            </div>
            <div class="col col-lg-4 text-end">
              <form>
                  <div class="input-group">
                      <input value="<?=isset($_GET['date_start'])?$_GET['date_start']:'';?>" class="form-control" type="date" name="date_start">
                      <span>&nbsp;-&nbsp;</span>
                      <input value="<?=isset($_GET['date_end'])?$_GET['date_end']:'';?>" class="form-control" type="date" name="date_end">
                      <input type="submit" class="btn btn-secondary" value="Cari">
                  </div>
              </form>
            </div>
            <div class="col col-lg-4 text-end">
              <form>
                <input type="submit" class="btn btn-success" value="Download As Excel" name="export">
              </form>
            </div>
        </div>
        <div class="card-body p-0">
          <?php include(views_path('status/inc/table')); ?>
            <div class="col-md-6 offset-md-3 my-3"><?php $pager->display() ?></div>
        </div>
    </div>
</section>

<?php $this->view('includes/footer')?>
