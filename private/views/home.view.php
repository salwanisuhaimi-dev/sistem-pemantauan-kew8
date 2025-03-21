<?php $this->view('includes/header')?>
<?php $this->view('includes/nav')?>

<title>Dashboard</title>
<link rel="stylesheet" type="text/css" href="<?=ASSETS?>/home.css">
<link href="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.3/Chart.min.css" rel="stylesheet" type="text/css">

<div class="welcome p-4" style="margin-top: 80px">
    <div class="content rounded-3 p-3">
        <h1 class="fs-3">MyDashboard</h1>
        <p class="mb-0">Hai <?= ucwords(Auth::user())?>, selamat datang ke dashboard anda!</p>
    </div>
</div>

<div class="px-4 mt-3">
  <section class="statistics mt-1">
    <h3 class="fs-6 mb-3 text-dark"><?= $getUnitID->unit->name?></h3>
    <div class="row">
        <div class="col-lg-4">
            <div class="box d-flex rounded-2 align-items-center mb-4 mb-lg-0 p-3">
                <i class="fa fa-list text-center bg-primary rounded-circle"></i>
                <div class="ms-3">
                    <div class="d-flex align-items-center">
                        <h3 class="mb-0"><?= $value[0]->Semua?></h3>
                        <span class="d-block ms-2">Keseluruhan</span>
                    </div>
                    <small class="text-body-secondary mb-0">Keseluruhan transaksi yang dikunci masuk</small>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="box d-flex rounded-2 align-items-center mb-4 mb-lg-0 p-3">
                <i class="fa fa-spinner text-center bg-danger rounded-circle"></i>
                <div class="ms-3">
                    <div class="d-flex align-items-center">
                        <h3 class="mb-0"><?= $value[0]->B_Selesai?></h3>
                        <span class="d-block ms-2">Belum Selesai</span>
                    </div>
                    <small class="text-body-secondary mb-0">Jumlah transaksi yang belum selesai</small>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="box d-flex rounded-2 align-items-center p-3">
                <i class="fa fa-check text-center bg-success rounded-circle"></i>
                <div class="ms-3">
                    <div class="d-flex align-items-center">
                        <h3 class="mb-0"><?= Auth::sector_w()?$value[0]->B_Rekod:$value[0]->Selesai;?></h3>
                        <span class="d-block ms-2">Selesai</span>
                    </div>
                    <small class="text-body-secondary mb-0">Jumlah transaksi yang selesai</small>
                </div>
            </div>
        </div>
    </div>
  </section>
</div>

<section class="charts mt-3">
    <div class="row p-4">
        <div class="col-lg-6">
            <div class="chart-container rounded-2 p-3">
                <h3 class="fs-6 mb-3">Carta Transaksi yang Belum Selesai</h3>
                <div class="pieID--users pie-chart--wrapper">
                    <h2>Belum Selesai</h2>
                    <?php if (Auth::sector_w()?$value[0]->Semua > 0:$value[0]->B_Selesai > 0 ):?>

                    <div class="pie-chart">
                        <div class="pie-chart__pie"></div>
                        <ul class="pie-chart__legend">
                          <li>
                              <em><a href="<?= ROOT?>/status/<?= Auth::sector_w()?'dihantar':'belum_sediakan' ?>"><?= Auth::sector_w()?'Dihantar':'Belum Sediakan' ?></a></em>
                              <span><?= Auth::sector_w()?$value[0]->Dihantar:$value[0]->B_Sediakan?></span>
                          </li>
                          <li>
                              <em><a href="<?= ROOT?>/status/<?= Auth::sector_w()?'diterima':'belum_semak' ?>"><?= Auth::sector_w()?'Diterima':'Belum Semak' ?></a></em>
                              <span><?= Auth::sector_w()?$value[0]->Diterima:$value[0]->B_Semak?></span>
                          </li>
                          <li>
                              <em><a href="<?= ROOT?>/status/<?= Auth::sector_w()?'diagihkan':'belum_hantar' ?>"><?= Auth::sector_w()?'Diagihkan':'Belum Hantar' ?></a></em>
                              <span><?= Auth::sector_w()?$value[0]->Diagihkan:$value[0]->B_Hantar?></span>

                          </li>
                          <li>
                              <em><a href="<?= ROOT?>/status/<?= Auth::sector_w()?'kuiri':'dalam_tindakan' ?>"><?= Auth::sector_w()?'Kuiri':'Dalam Tindakan' ?></a></em>
                              <span><?= Auth::sector_w()?$value[0]->Kuiri:$value[0]->D_Tindakan?></span>
                          </li>
                          <?php if(!Auth::sector_w()): ?>
                          <li>
                              <em><a href="<?= ROOT?>/status/belum_rekod/hrmis">Belum Rekod</a></em>
                              <span><?= $value[0]->B_Rekod ?></span>
                          </li>
                        <?php endif; ?>
                          <li>
                              <em><a href="<?= ROOT?>/status/<?= Auth::sector_w()?'selesai':'kuiri' ?>"><?= Auth::sector_w()?'Selesai':'Kuiri' ?></a></em>
                              <span><?= Auth::sector_w()?$value[0]->B_Rekod:$value[0]->Kuiri?></span>
                          </li>
                        </ul>
                    </div>
                  <?php else: ?>
                    <i>Tiada Transaksi yang belum selesai.</i>
                  <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="chart-container rounded-2 p-3">
                <h3 class="fs-6 mb-3">Carta Transaksi Mengikut Modul</h3>
                <div class="pieID--modules pie-chart--wrapper">
                    <h2>Modul</h2>
                    <?php if ($moduleDatas):?>
                    <div class="pie-chart">
                        <div class="pie-chart__pie"></div>
                        <ul class="pie-chart__legend">
                          <?php foreach ($moduleDatas as $data): ?>
                              <li>
                                  <em><a href="<?=ROOT?>/transactions/<?= $data->module_link ?>"><?php echo htmlspecialchars($data->module_name); ?></a></em>
                                  <span><?php echo $data->count; ?></span>
                              </li>
                          <?php endforeach; ?>
                        </ul>
                    </div>
                  <?php else: ?>
                    <i>Tiada Transaksi.</i>
                  <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<?php if (Auth::pengesah()):?>
<div class="p-4">
    <section class="statistics">
        <h3 class="fs-6 mb-3 text-dark">Semua</h3>
        <div class="row">
                <div class="col-lg-4">
                    <div class="column half_whole">
                        <article class="card box_panel mb-4 mb-lg-0 p-3">
                            <section class="card_body">
                                <div class="graph">
                                    <div class="text-primary graph_data txt_serif">
                                        <?= $value[0]->total_transactions?>
                                        <br>
                                        <label class="card_label">
                                             <p class="lead text-dark"><b>Keseluruhan</b></p>
                                        </label>
                                    </div>
                                </div>
                            </section>
                            <section class="stats stats_row">
                                <div class="stats_item half_whole">
                                    <div class="txt_faded">
                                        <label class="txt_label space_n_b">Hakiki</label>
                                        <div class="txt_serif stats_item_number txt_success">
                                         <?= $value[0]->H_Semua?>
                                        </div>
                                    </div>
                                </div>
                                <div class="stats_item half_whole">
                                    <div class="txt_faded">
                                        <label class="txt_label space_n_b">Kumpulan</label>
                                        <div class="txt_serif stats_item_number txt_error">
                                            <?= $value[0]->K_Semua?>
                                        </div>
                                    </div>
                                </div>
                            </section>
                            <section class="card_more">
                                <div class="color_label card_more_content card_division">
                                    <p>Hakiki</p>
                                    <ul class="stats_chart">
                                      <?php foreach ($data1 as $row):?>
                                        <li>
                                          <em>
                                            <?= strtoupper(strlen($row->submodule) > 20 ? substr($row->submodule, 0, 20) . ".." : $row->submodule) ?>
                                          </em>
                                          <span><?= $row->count?></span>
                                        </li>
                                      <?php endforeach; ?>
                                    </ul>
                                </div>
                                <div class="color_label card_more_content card_division">
                                    <p>Kumpulan</p>
                                    <ul class="stats_chart">
                                      <?php foreach ($data2 as $row):?>
                                        <li>
                                          <em>
                                            <?= strtoupper(strlen($row->submodule) > 23 ? substr($row->submodule, 0, 23) . ".." : $row->submodule) ?>
                                          </em>
                                          <span><?= $row->count?></span>
                                        </li>
                                      <?php endforeach; ?>

                                    </ul>
                                </div>
                                <a class="toggle_button"><i class="fa-solid fa-chevron-down"></i></a>
                            </section>
                        </article>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="column half_whole">
                        <article class="card box_panel mb-4 mb-lg-0 p-3">
                            <section class="card_body">
                                <div class="graph">
                                    <div class="text-danger graph_data txt_serif">
                                        <?= $value[0]->total_B_Selesai?>
                                        <br>
                                        <label class="card_label">
                                            <p class="lead text-dark"><b>Belum Selesai</b></p>
                                        </label>
                                    </div>
                                </div>
                            </section>
                            <section class="stats stats_row">
                                <div class="stats_item half_whole">
                                    <div class="txt_faded">
                                        <label class="txt_label space_n_b">Hakiki</label>
                                        <div class="txt_serif stats_item_number txt_success"><?= $value[0]->H_B_Selesai?></div>
                                    </div>
                                </div>
                                <div class="stats_item half_whole">
                                    <div class="txt_faded">
                                        <label class="txt_label space_n_b">Kumpulan</label>
                                        <div class="txt_serif stats_item_number txt_error"><?= $value[0]->K_B_Selesai?></div>
                                    </div>
                                </div>
                            </section>
                            <section class="card_more">
                                <div class="color_label card_more_content card_division">
                                    <p>Hakiki</p>
                                    <ul class="stats_chart">
                                      <?php foreach ($data3 as $row):?>
                                        <li>
                                          <em>
                                            <?= strtoupper(strlen($row->submodule) > 23 ? substr($row->submodule, 0, 23) . ".." : $row->submodule) ?>
                                          </em>
                                          <span><?= $row->count?></span>
                                        </li>
                                      <?php endforeach; ?>

                                    </ul>
                                </div>
                                <div class="color_label card_more_content card_division">
                                    <p>Kumpulan</p>
                                    <ul class="stats_chart">
                                      <?php foreach ($data4 as $row):?>
                                        <li>
                                          <em>
                                            <?= strtoupper(strlen($row->submodule) > 23 ? substr($row->submodule, 0, 23) . ".." : $row->submodule) ?>
                                          </em>
                                          <span><?= $row->count?></span>
                                        </li>
                                      <?php endforeach; ?>
                                    </ul>
                                </div>
                                <a class="toggle_button"><i class="fa-solid fa-chevron-down"></i></a>
                            </section>
                        </article>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="column half_whole">
                        <article class="card box_panel  mb-4 mb-lg-0 p-3">
                            <section class="card_body">
                                <div class="graph">
                                    <div class="text-success graph_data txt_serif">
                                        <?= $value[0]->total_Selesai?>
                                        <br>
                                        <label class="card_label">
                                            <p class="lead text-dark"><b>Selesai</b></p>
                                        </label>
                                    </div>
                                </div>
                            </section>
                            <section class="stats stats_row">
                                <div class="stats_item half_whole">
                                    <div class="txt_faded">
                                        <label class="txt_label space_n_b">Hakiki</label>
                                            <div class="txt_serif stats_item_number txt_success"><?= $value[0]->H_Selesai?></div>
                                    </div>
                                </div>
                                <div class="stats_item half_whole">
                                    <div class="txt_faded">
                                        <label class="txt_label space_n_b">Kumpulan</label>
                                        <div class="txt_serif stats_item_number txt_error"><?= $value[0]->K_Selesai?></div>
                                    </div>
                                </div>
                            </section>
                            <section class="card_more">
                                <div class="color_label card_more_content card_division">
                                    <p>Hakiki</p>
                                    <ul class="stats_chart">
                                      <?php foreach ($data5 as $row):?>
                                        <li>
                                          <em>
                                            <?= strtoupper(strlen($row->submodule) > 23 ? substr($row->submodule, 0, 23) . ".." : $row->submodule) ?>
                                          </em>
                                          <span><?= $row->count?></span>
                                        </li>
                                      <?php endforeach; ?>
                                    </ul>
                                </div>
                                <div class="color_label card_more_content card_division">
                                    <p>Kumpulan</p>
                                    <ul class="stats_chart">
                                      <?php foreach ($data6 as $row):?>
                                        <li>
                                          <em>
                                            <?= strtoupper(strlen($row->submodule) > 23 ? substr($row->submodule, 0, 23) . ".." : $row->submodule) ?>
                                          </em>
                                          <span><?= $row->count?></span>
                                        </li>
                                      <?php endforeach; ?>
                                    </ul>
                                </div>
                                <a class="toggle_button"><i class="fa-solid fa-chevron-down"></i></a>
                            </section>
                        </article>
                    </div>
                </div>
        </div>
    </section>
</div>

<?php endif; ?>




<script>
$(function(){
  $('.toggle_button').on('click',
    function() {
      $(this).closest('.card').toggleClass('card_full');
      $(this).siblings('.card_more_content').slideToggle('fast');
      $(this).toggleClass('flipY');
    }
   )
}(jQuery));

function sliceSize(dataNum, dataTotal) {
  return (dataNum / dataTotal) * 360;
}

function addSlice(id, sliceSize, pieElement, offset, sliceID, color) {
  $(pieElement).append("<div class='slice "+ sliceID + "'><span></span></div>");
  var offset = offset - 1;
  var sizeRotation = -179 + sliceSize;

  $(id + " ." + sliceID).css({
    "transform": "rotate(" + offset + "deg) translate3d(0,0,0)"
  });

  $(id + " ." + sliceID + " span").css({
    "transform"       : "rotate(" + sizeRotation + "deg) translate3d(0,0,0)",
    "background-color": color
  });
}

function iterateSlices(id, sliceSize, pieElement, offset, dataCount, sliceCount, color) {
  var
    maxSize = 179,
    sliceID = "s" + dataCount + "-" + sliceCount;

  if( sliceSize <= maxSize ) {
    addSlice(id, sliceSize, pieElement, offset, sliceID, color);
  } else {
    addSlice(id, maxSize, pieElement, offset, sliceID, color);
    iterateSlices(id, sliceSize-maxSize, pieElement, offset+maxSize, dataCount, sliceCount+1, color);
  }
}

function createPie(id) {
  var
    listData      = [],
    listTotal     = 0,
    offset        = 0,
    i             = 0,
    pieElement    = id + " .pie-chart__pie"
    dataElement   = id + " .pie-chart__legend"

    color         = [
      "cornflowerblue",
      "olivedrab",
      "orange",
      "tomato",
      "crimson",
      "purple",
      "turquoise",
      "forestgreen",
      "navy"
    ];

  color = shuffle( color );

  $(dataElement+" span").each(function() {
    listData.push(Number($(this).html()));
  });

  for(i = 0; i < listData.length; i++) {
    listTotal += listData[i];
  }

  for(i=0; i < listData.length; i++) {
    var size = sliceSize(listData[i], listTotal);
    iterateSlices(id, size, pieElement, offset, i, 0, color[i]);
    $(dataElement + " li:nth-child(" + (i + 1) + ")").css("border-color", color[i]);
    offset += size;
  }
}

function shuffle(a) {
    var j, x, i;
    for (i = a.length; i; i--) {
        j = Math.floor(Math.random() * i);
        x = a[i - 1];
        a[i - 1] = a[j];
        a[j] = x;
    }

    return a;
}

function createPieCharts() {
  createPie('.pieID--users' );
  createPie('.pieID--modules' );
}

createPieCharts();

</script>


<?php $this->view('includes/footer')?>
