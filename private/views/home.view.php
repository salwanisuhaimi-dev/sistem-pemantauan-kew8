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

<div class="p-4">
  <section class="statistics mt-1">
    <h3 class="fs-6 mb-3 text-dark"><?= $unitID->unit->name?></h3>
    <div class="row">
        <div class="col-lg-4">
            <div class="box d-flex rounded-2 align-items-center mb-4 mb-lg-0 p-3">
                <i class="fa fa-list text-center bg-primary rounded-circle"></i>
                <div class="ms-3">
                    <div class="d-flex align-items-center">
                        <h3 class="mb-0"><?= $count['result1']->count?></h3>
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
                        <h3 class="mb-0"><?= $count['result2']->count?></h3>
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
                        <h3 class="mb-0"><?= $count['result3']->count?></h3>
                        <span class="d-block ms-2">Selesai</span>
                    </div>
                    <small class="text-body-secondary mb-0">Jumlah transaksi yang selesai</small>
                </div>
            </div>
        </div>
    </div>
  </section>

</div>

<section class="charts mt-4">
    <div class="row p-4">
        <div class="col-lg-6">
            <div class="chart-container rounded-2 p-3">
                <h3 class="fs-6 mb-3">Carta Keseluruhan</h3>
                <div class="pieID--users pie-chart--wrapper">
                    <h2>Belum Selesai</h2>
                    <?php if ($count['result2']->count > 0 ):?>

                    <div class="pie-chart">
                        <div class="pie-chart__pie"></div>
                        <ul class="pie-chart__legend">
                          <li>
                              <em><a href="<?= ROOT?>/status/<?= Auth::sector_w()?'dihantar':'belum_sediakan' ?>"><?= Auth::sector_w()?'Dihantar':'Belum Sediakan' ?></a></em>
                              <span><?= $count['result4']->count?></span>
                          </li>
                          <li>
                              <em><a href="<?= ROOT?>/status/<?= Auth::sector_w()?'diterima':'belum_semak' ?>"><?= Auth::sector_w()?'Diterima':'Belum Semak' ?></a></em>
                              <span><?= $count['result5']->count?></span>
                          </li>
                          <li>
                              <em><a href="<?= ROOT?>/status/<?= Auth::sector_w()?'diagihkan':'belum_hantar' ?>"><?= Auth::sector_w()?'Diagihkan':'Belum Hantar' ?></a></em>
                              <span><?= $count['result6']->count?></span>

                          </li>
                          <li>
                              <em><a href="<?= ROOT?>/status/<?= Auth::sector_w()?'kuiri':'dalam_tindakan' ?>"><?= Auth::sector_w()?'Kuiri':'Dalam Tindakan' ?></a></em>
                              <span><?= $count['result7']->count?></span>
                          </li>
                          <li>
                              <em><a href="<?= ROOT?>/status/<?= Auth::sector_w()?'selesai':'kuiri' ?>"><?= Auth::sector_w()?'Selesai':'Kuiri' ?></a></em>
                              <span><?= $count['result8']->count?></span>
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
                <h3 class="fs-6 mb-3">Carta Keseluruhan</h3>
                <div class="pieID--personnels pie-chart--wrapper">
                    <h2>Transaksi</h2>
                    <div class="pie-chart">
                        <div class="pie-chart__pie"></div>
                        <ul class="pie-chart__legend">

                            <li><em>lorem ipsium</em><span>12</span></li>

                        </ul>
                    </div>
                </div>
                <!--<div>
                    <i>Tiada transaksi yang belum selesai.</i>
                </div>-->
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
                                        <?= $count['result9']->count?>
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
                                         <?= $count['result10']->count?>
                                        </div>
                                    </div>
                                </div>
                                <div class="stats_item half_whole">
                                    <div class="txt_faded">
                                        <label class="txt_label space_n_b">Kumpulan</label>
                                        <div class="txt_serif stats_item_number txt_error">
                                            <?= $count['result11']->count?>
                                        </div>
                                    </div>
                                </div>
                            </section>
                            <section class="card_more">
                                <div class="color_label card_more_content card_division">
                                    <p>Hakiki</p>
                                    <ul class="stats_chart">
                                        <?php if($data['data1']):?>
                                            <?php foreach ($data['data1'] as $row):?>
                                            <li>
                                                <em><?= strtoupper($row->submodule)?></em>
                                                <span><?= $row->count?></span>
                                            </li>
                                            <?php endforeach; ?>
                                        <?php endif;?>

                                    </ul>
                                </div>
                                <div class="color_label card_more_content card_division">
                                    <p>Kumpulan</p>
                                    <ul class="stats_chart">
                                        <?php if($data['data2']):?>
                                            <?php foreach ($data['data2'] as $row):?>
                                            <li>
                                                <em><?= strtoupper($row->submodule)?></em>
                                                <span><?= $row->count?></span>
                                            </li>
                                            <?php endforeach; ?>
                                        <?php endif;?>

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
                                        <?= $count['result14']->count?>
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
                                        <div class="txt_serif stats_item_number txt_success"><?= $count['result12']->count?></div>
                                    </div>
                                </div>
                                <div class="stats_item half_whole">
                                    <div class="txt_faded">
                                        <label class="txt_label space_n_b">Kumpulan</label>
                                        <div class="txt_serif stats_item_number txt_error"><?= $count['result13']->count?></div>
                                    </div>
                                </div>
                            </section>
                            <section class="card_more">
                                <div class="color_label card_more_content card_division">
                                    <p>Hakiki</p>
                                    <ul class="stats_chart">
                                        <?php if($data['data3']):?>
                                            <?php foreach ($data['data3'] as $row):?>
                                            <li>
                                                <em><?= strtoupper($row->submodule)?></em>
                                                <span><?= $row->count?></span>
                                            </li>
                                            <?php endforeach; ?>
                                        <?php endif;?>

                                    </ul>
                                </div>
                                <div class="color_label card_more_content card_division">
                                    <p>Kumpulan</p>
                                    <ul class="stats_chart">
                                         <?php if($data['data4']):?>
                                            <?php foreach ($data['data4'] as $row):?>
                                            <li>
                                                <em><?= strtoupper($row->submodule)?></em>
                                                <span><?= $row->count?></span>
                                            </li>
                                            <?php endforeach; ?>
                                        <?php endif;?>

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
                                        <?= $count['result15']->count?>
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
                                            <div class="txt_serif stats_item_number txt_success"><?= $count['result16']->count?></div>
                                    </div>
                                </div>
                                <div class="stats_item half_whole">
                                    <div class="txt_faded">
                                        <label class="txt_label space_n_b">Kumpulan</label>
                                        <div class="txt_serif stats_item_number txt_error"><?= $count['result17']->count?></div>
                                    </div>
                                </div>
                            </section>
                            <section class="card_more">
                                <div class="color_label card_more_content card_division">
                                    <p>Hakiki</p>
                                    <ul class="stats_chart">
                                       <?php if($data['data5']):?>
                                            <?php foreach ($data['data5'] as $row):?>
                                            <li>
                                                <em><?= strtoupper($row->submodule)?></em>
                                                <span><?= $row->count?></span>
                                            </li>
                                            <?php endforeach; ?>
                                        <?php endif;?>

                                    </ul>
                                </div>
                                <div class="color_label card_more_content card_division">
                                    <p>Kumpulan</p>
                                    <ul class="stats_chart">
                                         <?php if($data['data6']):?>
                                            <?php foreach ($data['data6'] as $row):?>
                                            <li>
                                                <em><?= strtoupper($row->submodule)?></em>
                                                <span><?= $row->count?></span>
                                            </li>
                                            <?php endforeach; ?>
                                        <?php endif;?>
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
function addSlice(sliceSize, pieElement, offset, sliceID, color) {
  $(pieElement).append("<div class='slice "+sliceID+"'><span></span></div>");
  var offset = offset - 1;
  var sizeRotation = -179 + sliceSize;
  $("."+sliceID).css({
    "transform": "rotate("+offset+"deg) translate3d(0,0,0)"
  });
  $("."+sliceID+" span").css({
    "transform"       : "rotate("+sizeRotation+"deg) translate3d(0,0,0)",
    "background-color": color
  });
}
function iterateSlices(sliceSize, pieElement, offset, dataCount, sliceCount, color) {
  var sliceID = "s"+dataCount+"-"+sliceCount;
  var maxSize = 179;
  if(sliceSize<=maxSize) {
    addSlice(sliceSize, pieElement, offset, sliceID, color);
  } else {
    addSlice(maxSize, pieElement, offset, sliceID, color);
    iterateSlices(sliceSize-maxSize, pieElement, offset+maxSize, dataCount, sliceCount+1, color);
  }
}
function createPie(dataElement, pieElement) {
  var listData = [];
  $(dataElement+" span").each(function() {
    listData.push(Number($(this).html()));
  });
  var listTotal = 0;
  for(var i=0; i<listData.length; i++) {
    listTotal += listData[i];
  }
  var offset = 0;
  var color = [
    "cornflowerblue",
    "olivedrab",
    "orange",
    "tomato",
    "crimson",
    "purple",
    "turquoise",
    "forestgreen",
    "navy",
    "gray"
  ];
  for(var i=0; i<listData.length; i++) {
    var size = sliceSize(listData[i], listTotal);
    iterateSlices(size, pieElement, offset, i, 0, color[i]);
    $(dataElement+" li:nth-child("+(i+1)+")").css("border-color", color[i]);
    offset += size;
  }
}
createPie(".pie-chart__legend", ".pie-chart__pie");

</script>


<?php $this->view('includes/footer')?>
