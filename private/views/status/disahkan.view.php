<?php $this->view('includes/header')?>
<?php $this->view('includes/nav')?>

<title>Status - Disahkan</title>
<div class="container-fluid p-5 shadow bg-white" style="margin-top: 50px;">
    <ul class="nav nav-underline">
        <li class="nav-item">
            <a class="nav-link" href="<?= ROOT?>/home">Dashboard</a>
        </li>
        <li class="nav-item">
            <a class="nav-link active" aria-current="page" class="nav-link" href="<?= ROOT?>/status/belum_hantar">Status</a>
        </li>
    </ul>

    <div class="row row-cols-auto mt-3">
        <div class="col text-secondary pe-0">tagged:</div>
        <div class="col">
            <div class="p-1 text-primary-emphasis bg-primary-subtle border border-primary-subtle rounded-3">
                Belum Hantar
            </div>
        </div>
    </div>
</div>
<div class="clearfix"></div>

<ul class="nav nav-tabs mt-4 mx-4">
  <li class="nav-item">
    <a class="nav-link" href="<?= ROOT?>/status/belum_hantar">Untuk Disahkan</a>
  </li>
  <li class="nav-item">
    <a class="nav-link active" aria-current="page" href="<?= ROOT?>/status/disahkan">Untuk Dihantar</a>
  </li>
</ul>

<form method="post">
<section class="charts p-4">
    <div class="chart-container rounded-2 col-lg-12">
        <div class="row mx-2 mb-1">
            <div class="col col-lg-3">
                <h3 class="fs-6 text-primary">Indeks</h3>
            </div>
            <div class="col col-lg-3">
            </div>
            <div class="col col-lg-3">
            </div>
            <div class="col col-lg-3">
                    <div class="input-group">
                        <input type="submit" class="btn btn-success " name="hantar" value="Hantar">
                    </div>
            </div>
        </div>
        <div class="card-group justify-content-center">
          <table class="table table-bordered">
                <tr class="table-light">
                    <th>
                      <input class="form-check-input" type="checkbox" id="checkAll">
                    </th>
                    <th>Tarikh Disahkan</th>
                    <th>Transaksi</th>
                    <th>No Fail</th>
                    <th>Nama</th>
                    <th>Kad Pengenalan</th>
                </tr>
                <?php if($rows):?>
                    <?php foreach ($rows as $row):?>
                      <tr>
                         <td class="text-start">
                           <input type="checkbox" class="rowCheckbox" name="checkbox[]" value="<?= $row->id ?>"
                               <?php if ($row->pengesah_id != Auth::getUser_id() || $row->tarikh_disahkan === "0000-00-00") echo 'disabled'; ?>>

                             <a href="<?=ROOT?>/transactions/display/<?=$row->t_id?>/<?= $row->link?>">
                                 <button class="btn-sm btn btn-info text-white mx-4">
                                      <i class="fa fa-display"></i>
                                 </button>
                             </a>
                         </td>
                         <td>
                           <?php
                            if ($row->tarikh_disahkan != '0000-00-00')
                            {
                                $datetime = new DateTime($row->tarikh_disahkan);
                                $formatDate = $datetime->format('d/m/y');
                                echo $formatDate;
                            } else {
                                echo ''; // Or you can display a placeholder like 'N/A'
                            }
                            ?>
                         </td>
                         <td><?=strtoupper($row->submodule)?></td>
                         <td><?=$row->file_no?></td>
                         <td><?=strtoupper($row->name)?>
                         </td>
                         <td><?=$row->mykad?></td>
                     </tr>
                    <?php endforeach;?>
            </form>
                <?php else:?>
                    <tr>
                        <td class="text-center" colspan="6">
                            <i>Tiada transaksi</i>
                        </td>
                    </tr>
                <?php endif;?>
            </table>
            <div class="col-md-6 offset-md-3"><?php $pager->display() ?></div>
        </div>
    </div>
</section>

<script>

</script>


<?php $this->view('includes/footer')?>
