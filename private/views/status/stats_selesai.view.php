<?php $this->view('includes/header')?>
<?php $this->view('includes/nav')?>

<title>Status - <?= $status?></title>
<div class="container-fluid p-5 shadow bg-white" style="margin-top: 50px;">
    <ul class="nav nav-underline">
        <li class="nav-item">
            <a class="nav-link" href="<?= ROOT?>/home?year=<?= $year ?>">Dashboard</a>
        </li>
        <li class="nav-item">
            <a class="nav-link active" aria-current="page" class="nav-link" href="<?= ROOT?>/status/1">Status</a>
        </li>
    </ul>

    <div class="row row-cols-auto mt-3">
        <div class="col text-secondary pe-0">tagged:</div>
        <div class="col">
            <div class="p-1 text-primary-emphasis bg-primary-subtle border border-primary-subtle rounded-3">
                <?= $status?>
            </div>
        </div>
    </div>
</div>
<div class="clearfix"></div>
<?php include(views_path('status/inc/section')); ?>
<?php $this->view('includes/footer')?>
