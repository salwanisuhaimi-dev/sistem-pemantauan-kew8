<div class="container-fluid p-5 shadow bg-white" style="margin-top: 50px">
  <span class="align-middle" style="font-weight: bold; font-size: 20px"><?= $data['transaction']->module_name?></span>
  <span class="align-bottom float-end">
    <i class="fa fa-calendar text-primary emphasis"></i><span class="text-primary emphasis"><?php $datetime = new DateTime($data['transaction']->datetime);$formatDate = $datetime->format('d/m/y');?>
      <?= $formatDate?></span>
  </span>
  <ul class="nav nav-underline">
      <li class="nav-item">
          <a class="nav-link" href="<?= ROOT?>/home">Dashboard</a>
      </li>
      <li class="nav-item">
          <a class="nav-link" href="<?= ROOT?>/transactions/<?= $data['transaction']->link?>">Senarai Tugasan</a>
      </li>
      <li class="nav-item">
          <a class="nav-link active" aria-current="page" class="nav-link" href="#">Kew.8</a>
      </li>
  </ul>

  <div class="row row-cols-auto mt-3">
      <div class="col text-secondary pe-0">tagged:</div>
      <div class="col">
        <div class="p-1 text-primary-emphasis bg-primary-subtle border border-primary-subtle rounded-3">
          <?= $data['transaction']->submodule?>
        </div>
      </div>
      <div class="col">
        <div class="p-1 text-primary-emphasis bg-primary-subtle border border-primary-subtle rounded-3">
          <?=ucwords($data['transaction']->personnel_name)?>
        </div>
      </div>
      <div class="col">
      </div>
  </div>
</div>
