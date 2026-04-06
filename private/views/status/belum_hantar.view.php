<?php $this->view('includes/header')?>
<?php $this->view('includes/nav')?>

<title>Status - Belum Hantar</title>

<?php include(views_path('status/inc/header')); ?>

<form method="post">
<section class="charts p-4">
    <div class="chart-container rounded-2 col-lg-12">
        <div class="row mx-2 mb-1">
            <div class="col col-lg-3 my-2">
                <h3 class="fs-6 text-primary">Indeks</h3>
            </div>
            <div class="col col-lg-3">
            </div>
            <div class="col col-lg-3">
            </div>
            <!--<div class="col col-lg-3">
                    <div class="input-group">
                        <input type="submit" class="btn btn-success " name="hantar" value="Hantar">
                    </div>
            </div>-->
        </div>
        <div class="card-body p-0 my-2">
          <?php include(views_path('status/inc/table')); ?>
            <div class="col-md-6 offset-md-3"><?php $pager->display() ?></div>
        </div>
    </div>
</section>

<script>

</script>


<?php $this->view('includes/footer')?>
