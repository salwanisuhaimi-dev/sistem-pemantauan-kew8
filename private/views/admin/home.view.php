<?php $this->view('includes/header')?>
<?php $this->view('includes/alt_nav')?>
<title>Super Admin Dashboard</title>
<link rel="stylesheet" type="text/css" href="<?=ASSETS?>/home.css">
<style>

.rounded-4 { border-radius: 1.25rem !important; }
.shadow-sm { box-shadow: 0 .125rem .25rem rgba(0,0,0,.040) !important; }
.content {
    border: 1px solid rgba(0,0,0,0.05) !important; /* Border nipis supaya tak nampak kosong sangat */
}
    /* Improved Chart Card Container */
    .chart-container {
        background: #ffffff;
        border: 1px solid rgba(0,0,0,0.08);
        display: flex;
        flex-direction: column;
        height: 100%;
        transition: box-shadow 0.3s ease;
    }

    .chart-container:hover {
        box-shadow: 0 8px 20px rgba(0,0,0,0.06) !important;
    }

    /* Professional Chart Titles */
    .chart-header-title {
        font-size: 0.9rem;
        font-weight: 700;
        color: #344767;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border-bottom: 1px solid #f0f2f5;
        padding-bottom: 12px;
    }

    /* Centering the Pie Chart */
    .pie-chart__pie {
        margin: 0 auto !important;
        float: none !important; /* Prevents unwanted shifts */
    }

    /* Organized Legend Grid */
    .pie-chart__legend {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
        gap: 8px;
        padding: 0;
        list-style: none;
    }

    .pie-chart__legend li {
        border-left: 1.25em solid black;
        padding: 8px 12px;
        display: flex;
        justify-content: space-between;
        align-items: center;

    }

    .pie-chart__legend li em a {
        font-style: normal;
        font-size: 0.8rem;
        font-weight: 600;
        color: #495057;
        text-decoration: none;
    }

    .pie-chart__legend li span {
        font-size: 0.75rem;
        font-weight: 700;
        background: #dee2e6;
        padding: 2px 8px;
        border-radius: 12px;
        color: #212529;
    }

    /* Hide the original H2 inside the wrapper as it's often too bulky */
    .pie-chart--wrapper h2 {
        display: none;
    }
</style>

<section style="margin-top: 80px; height: 100%">
    <div class="p-4">
        <div class="welcome mt-2">
            <div class="content rounded-3 p-3">
                <h1 class="fs-3"><?= Auth::is_superadmin()?'Super Admin':'Admin'?>&nbsp;Dashboard</h1>
                <p class="mb-0">Hai <?= ucwords(Auth::user())?>, selamat datang ke dashboard anda!</p>
            </div>
        </div>
        <div class="mt-3">
            <section class="statistics mt-1">
                <h3 class="fs-6 mb-3 text-dark">
                    Transaksi
                </h3>

                <div class="row">
                    <div class="col-lg-4">
                        <div class="box d-flex rounded-2 align-items-center mb-4 mb-lg-0 p-3">
                            <i class="fa fa-list text-center bg-primary rounded-circle"></i>
                            <div class="ms-3">
                                 <div class="d-flex align-items-center">
                                    <h3 class="mb-0"><?= $valueStats[0]->Semua?></h3>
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
                                    <h3 class="mb-0"><?= $valueStats[0]->Belum_Selesai?></h3>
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
                                    <h3 class="mb-0"><?= $valueStats[0]->Selesai;?></h3>
                                    <span class="d-block ms-2">Selesai</span>
                                </div>
                                <small class="text-body-secondary mb-0">Jumlah transaksi yang selesai</small>
                            </div>
                        </div>
                    </div>
                </div>
              </section>
        </div>

      <!--  <section class="statistics mt-4">
            <div class="row">
                <div class="col-lg-4">
                    <div class="box d-flex rounded-2 align-items-center mb-4 mb-lg-0 p-3">
                      <a href="<?= ROOT?>/admin/user" class="text-decoration-none text-white">
                        <i class="fa fa-users text-center bg-primary rounded-circle text-white"></i>
                      </a>
                        <div class="ms-3">
                            <div class="d-flex align-items-center">
                                <h3 class="mb-0"><?= $data['total_users']->count?></h3> <span class="d-block ms-2">Pengguna</span>
                            </div>
                            <small class="text-body-secondary mb-0">Keseluruhan pengguna yang berdaftar</small>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="box d-flex rounded-2 align-items-center mb-4 mb-lg-0 p-3">
                      <a href="<?= ROOT?>/admin/personnel" class="text-decoration-none text-white">
                        <i class="fa-solid fa-user-tie text-center bg-warning rounded-circle text-white"></i>
                      </a>
                        <div class="ms-3">
                            <div class="d-flex align-items-center">
                                <h3 class="mb-0"><?= $data['total_personnels']->count ?></h3>
                                <span class="d-block ms-2">Personel</span>
                            </div>
                            <small class="text-body-secondary mb-0">Keseluruhan personel yang berdaftar</small>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="box d-flex rounded-2 align-items-center p-3">
                      <a href="<?= ROOT?>/admin/transaction" class="text-decoration-none text-white">
                        <i class="fa-solid fa-file-lines text-center bg-success rounded-circle text-white"></i>
                      </a>
                        <div class="ms-3">
                            <div class="d-flex align-items-center">
                                <h3 class="mb-0"><?= $data['total_transactions']->count ?></h3> <span class="d-block ms-2">Transaksi</span>
                            </div>
                            <small class="text-body-secondary mb-0">Keseluruhan transaksi yang dikunci masuk</small>
                        </div>
                    </div>
                </div>
            </div>
        </section>-->

        <section class="charts mt-4">
            <div class="row">
                <div class="col-lg-6">
                    <div class="chart-container rounded-2 p-3">
                        <h3 class="fs-6 mb-3">Carta status</h3>
                        <div class="pieID--users pie-chart--wrapper">
                            <h2>Status Transaksi</h2>
                            <div class="pie-chart">
                                <div class="pie-chart__pie"></div>
                                <ul class="pie-chart__legend mt-4" style="max-height: 200px; overflow-y: auto; overflow-x: hidden; padding-right: 10px;">
                                  <?php foreach ($valueStatus as $row):
                                      $slug = strtolower(str_replace(' ', '_', $row->status));
                                  ?>
                                  <li>
                                      <em><a href="<?= ROOT ?>/status/<?= $slug ?>"><?= htmlspecialchars($row->status) ?></a></em>
                                      <span><?= $row->total ?></span>
                                  </li>
                                <?php endforeach; ?>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="chart-container rounded-2 p-3">
                        <h3 class="fs-6 mb-3">Carta modul</h3>
                        <div class="pieID--personnels pie-chart--wrapper">
                            <h2>Modul</h2>
                            <div class="pie-chart">
                                <div class="pie-chart__pie"></div>
                                <ul class="pie-chart__legend" style="max-height: 200px; overflow-y: auto; overflow-x: hidden; padding-right: 10px;">
                                    <?php foreach ($valueModule as $row): ?>
                                      <li>
                                      <em><a href="<?= ROOT ?>/status/"><?= htmlspecialchars($row->module_name) ?></a></em>
                                      <span><?= $row->count ?></span>
                                      </li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>


        <section class="charts mt-4">
            <div class="row">
                <div class="col-lg-6">
                    <div class="chart-container rounded-2 p-3">
                        <h3 class="fs-6 mb-3">Carta pengguna</h3>
                        <?php if($data['result1']): ?>
                        <div class="pieID--users pie-chart--wrapper">
                            <h2>Pengguna</h2>
                            <div class="pie-chart">
                                <div class="pie-chart__pie"></div>
                                <ul class="pie-chart__legend">

                                    <?php foreach ($data['result1'] as $row): ?>

                                    <li><em><?= $row->name?></em><span><?= $row->count?></span></li>

                                    <?php endforeach; ?>

                                </ul>
                            </div>
                        </div>
                      <?php else: ?>
                        <div>
                            <i>Tiada pengguna.</i>
                        </div>
                      <?php endif; ?>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="chart-container rounded-2 p-3">
                        <h3 class="fs-6 mb-3">Carta personel</h3>
                        <?php if($data['result2']): ?>
                        <div class="pieID--personnels pie-chart--wrapper">
                            <h2>Personel</h2>
                            <div class="pie-chart">
                                <div class="pie-chart__pie"></div>
                                <ul class="pie-chart__legend" style="max-height: 200px; overflow-y: auto; overflow-x: hidden; padding-right: 10px;">
                                    <?php foreach ($data['result2'] as $row): ?>

                                    <li><em><?= $row->short?></em><span><?= $row->count?></span></li>

                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        </div>
                      <?php else: ?>
                      <div>
                            <i>Tiada personel.</i>
                      </div>
                      <?php endif; ?>
                    </div>
                </div>
            </div>
        </section>

        <section class="statis mt-4 text-center">
            <div class="row">

                <div class="col-md-6 col-lg-3 mb-4 mb-lg-0">
                    <a href="<?= ROOT?>/admin/mail" class="text-decoration-none text-white">
                        <div class="box bg-primary p-3">
                            <i></i>
                            <h3><?= $data['total_mails']->count ?></h3>
                            <p class="lead">Mel</p>
                        </div>
                    </a>
                </div>
                <div class="col-md-6 col-lg-3 mb-4 mb-lg-0">
                    <a href="<?= ROOT?>/admin/module" class="text-decoration-none text-white">
                        <div class="box bg-success p-3">
                            <i></i>
                            <h3><?= $data['total_modules']->count ?></h3>
                            <p class="lead">Modul</p>
                        </div>
                    </a>
                </div>
                 <div class="col-md-6 col-lg-3 mb-4 mb-lg-0">
                    <a href="<?= ROOT?>/admin/file" class="text-decoration-none text-white">
                        <div class="box bg-info p-3">
                            <i></i>
                            <h3><?= $data['total_files']->count ?></h3>
                            <p class="lead">Penyata Kew. 8</p>
                        </div>
                    </a>
                </div>

                 <div class="col-md-6 col-lg-3 mb-4 mb-lg-0">
                    <a href="<?= ROOT?>/admin/verify/user" class="text-decoration-none text-white">
                        <div class="box bg-danger p-3">
                            <i></i>
                            <h3><?= $data['total_users_to_verify']->count ?></h3>
                            <p class="lead">Pengguna untuk disahkan</p>
                        </div>
                    </a>
                </div>

            </div>
        </section>


    </div>
</section>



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

    color = [
      "cornflowerblue",
      "olivedrab",
      "orange",
      "tomato",
      "crimson",
      "purple",
      "turquoise",
      "forestgreen",
      "navy",
      "gold",
      "mediumslateblue",
      "deeppink",
      "darkcyan",
      "salmon",
      "indigo",
      "darkmagenta",
      "steelblue",
      "mediumvioletred",
      "limegreen",
      "chocolate",
      "teal",
      "darkorange",
      "dodgerblue",
      "lightcoral"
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
  createPie('.pieID--personnels' );
}

createPieCharts();

</script>
<?php $this->view('includes/footer')?>
