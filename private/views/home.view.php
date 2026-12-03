<?php $this->view('includes/header')?>
<?php $this->view('includes/nav')?>


<title>Dashboard</title>
<link rel="stylesheet" type="text/css" href="<?=ASSETS?>/home.css">
<link href="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.3/Chart.min.css" rel="stylesheet" type="text/css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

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

    .stat-card {
        transition: transform 0.3s ease, box-shadow 0.3s ease; /* Transition supaya tak terkejut */
    }

    .stat-card:hover {
        transform: translateY(-8px); /* Card naik 8px ke atas */
        box-shadow: 0 10px 20px rgba(0,0,0,0.15) !important; /* Tambah bayang sikit bagi nampak real */
    }

    .chart-container {
       transition: transform 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275), box-shadow 0.4s ease;
       background-color: #ffffff; /* Pastikan ada background supaya bayang nampak */
    }

    .chart-container:hover {
      transform: translateY(-5px) scale(1.01); /* Naik sikit & besar sikit (1%) */
      box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1) !important;
      z-index: 10; /* Supaya dia duduk di atas elemen lain kalau ada overlap */
    }

    .pie-chart__legend li {
      transition: transform 0.2s ease, padding-left 0.2s ease;
    }

    .pie-chart__legend li:hover {
      transform: translateX(5px); /* Gerak sikit ke kanan bila hover */
      background-color: rgba(0, 0, 0, 0.02); /* Highlight halus */
    }

    .pie-chart__legend li a {
      text-decoration: none;
      color: inherit;
    }
</style>

<div class="welcome px-4" style="margin-top: 90px">
    <div class="content rounded-4 p-4 bg-white border-0 shadow-sm d-flex align-items-center">
        <div>
            <h1 class="fs-4 fw-bold mb-1 text-dark" style="letter-spacing: -0.5px;">MyDashboard</h1>
            <p class="mb-0 text-muted">
                Hai <span class="fw-bold text-dark"><?= ucwords(Auth::user())?></span>, selamat datang ke dashboard anda!
            </p>
        </div>

    </div>
</div>

<div class="filter-section px-4 mt-3">
    <div class="p-2 px-3 bg-white rounded-3 border shadow-sm d-flex align-items-center justify-content-between">
        <span class="small fw-bold text-secondary">Saring Data:</span>

        <div class="btn-group" role="group">
            <a href="?year=<?= $previousYear ?>"
               class="btn btn-sm btn-outline-dark px-3 <?= ($selectedYear == $previousYear) ? 'active' : '' ?>"
               style="font-size: 0.75rem;">
               <?= $previousYear ?>
            </a>

            <a href="?year=<?= $currentYear ?>"
               class="btn btn-sm btn-outline-dark px-3 <?= ($selectedYear == $currentYear) ? 'active' : '' ?>"
               style="font-size: 0.75rem;">
               <?= $currentYear ?>
            </a>
        </div>
    </div>
</div>

<div class="px-4 mt-3">
  <section class="statistics">
    <h3 class="fs-6 mb-3 text-dark">
        <?php
            if (Auth::sector_w()) {
                echo $getUnitID->unit->name;
            } elseif (Auth::pengesah()) {
                echo $getUnitID->sector->name;
            }
        ?>
    </h3>
    <div class="row g-4">
        <div class="col-lg-4 <?= Auth::sector_w() ? '' : 'd-none' ?>">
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
        <div class="col-lg-4 <?= Auth::sector_w() ? '' : 'd-none' ?>">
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
        <div class="col-lg-4 <?= Auth::sector_w() ? '' : 'd-none' ?>">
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

    <div class="col-12 col-md-6 col-lg-3 <?= !Auth::sector_w() ? '' : 'd-none' ?>">
      <a href="#" class="text-decoration-none h-100">
        <div class="stat-card shadow-sm h-100 p-3">
            <div class="stat-icon bg-primary-light text-primary">
                <i class="fa fa-list"></i>
            </div>
            <div class="ms-3 flex-grow-1">
                <h3 class="stat-number mb-0"><?= $appendix[0]->Semua ?></h3>
                <p class="stat-label mb-1">Keseluruhan</p>
                <small class="stat-desc text-muted">Kew.8 dikunci masuk</small>
            </div>
        </div>
      </a>
    </div>

    <div class="col-12 col-md-6 col-lg-3 <?= !Auth::sector_w() ? '' : 'd-none' ?>">
      <a href="#" class="text-decoration-none h-100">
        <div class="stat-card shadow-sm h-100 p-3">
            <div class="stat-icon bg-danger-light text-danger">
                <i class="fa fa-spinner fa-spin-pulse"></i>
            </div>
            <div class="ms-3 flex-grow-1">
                <h3 class="stat-number mb-0"><?= $appendix[0]->Belum_Selesai ?></h3>
                <p class="stat-label mb-1">Belum Selesai</p>
                <small class="stat-desc text-muted">Jumlah belum selesai</small>
            </div>
        </div>
      </a>
    </div>

    <div class="col-12 col-md-6 col-lg-3 <?= !Auth::sector_w() ? '' : 'd-none' ?>">
        <a href="<?= ROOT ?>/status/display/selesai?year=<?= $selectedYear ?>" class="text-decoration-none h-100">
            <div class="stat-card shadow-sm h-100 p-3">
                <div class="stat-icon bg-success-light text-success">
                    <i class="fa fa-check"></i>
                </div>
                <div class="ms-3 flex-grow-1">
                    <h3 class="stat-number mb-0"><?= $appendix[0]->Selesai ?></h3>
                    <p class="stat-label mb-1">Selesai</p>
                    <small class="stat-desc text-muted">Jumlah selesai</small>
                </div>
            </div>
        </a>
    </div>

    <div class="col-12 col-md-6 col-lg-3 <?= !Auth::sector_w() ? '' : 'd-none' ?>">
        <a href="<?= ROOT ?>/status/display/selesai_dengan_pindaan?year=<?= $selectedYear ?>" class="text-decoration-none h-100">
            <div class="stat-card shadow-sm h-100 p-3">
                <div class="stat-icon bg-info-light text-info">
                    <i class="fa-solid fa-file-circle-check"></i>
                </div>
                <div class="ms-3 flex-grow-1">
                    <h3 class="stat-number mb-0"><?= $appendix[0]->Selesai_w_Pindaan ?></h3>
                    <p class="stat-label mb-1">Dengan Pindaan</p>
                    <small class="stat-desc text-muted">Selesai dengan pindaan</small>
                </div>
            </div>
        </a>
    </div>

    </div>
  </section>
</div>

<section class="charts">
    <div class="row p-4 g-4">
        <div class="col-lg-6">
            <div class="chart-container rounded-3 p-4">
                <h3 class="chart-header-title mb-4">
                    <i class="fa-solid fa-chart-donut me-2"></i>
                    Carta Transaksi <?= Auth::sector_w() ? '' : 'yang Belum Selesai' ?>
                </h3>

                <div class="pieID--users pie-chart--wrapper text-center">
                    <?php if (Auth::sector_w() ? $value[0]->Semua > 0 : $value[0]->B_Selesai > 0): ?>
                        <div class="pie-chart">
                            <div class="pie-chart__pie"></div>
                            <ul class="pie-chart__legend mt-4">
                              <?php if (!(Auth::sector_w() && Auth::penyedia())): ?>
                                <li>
                                    <em><a href="<?= ROOT ?>/status/<?= Auth::sector_w() ? 'dihantar' : 'belum_sediakan' ?>?year=<?= $selectedYear ?>"><?= Auth::sector_w() ? 'Dihantar' : 'Belum Sediakan' ?></a></em>
                                    <span><?= Auth::sector_w() ? $value[0]->Dihantar : $value[0]->B_Sediakan ?></span>
                                </li>
                                <li>
                                    <em><a href="<?= ROOT ?>/status/<?= Auth::sector_w() ? 'diterima' : 'belum_semak' ?>?year=<?= $selectedYear ?>"><?= Auth::sector_w() ? 'Diterima' : 'Belum Semak' ?></a></em>
                                    <span><?= Auth::sector_w() ? $value[0]->Diterima : $value[0]->B_Semak ?></span>
                                </li>
                              <?php endif; ?>
                                <li>
                                    <em><a href="<?= ROOT ?>/status/<?= Auth::sector_w() ? 'diagihkan' : 'belum_hantar' ?>?year=<?= $selectedYear ?>"><?= Auth::sector_w() ? 'Diagihkan' : 'Belum Hantar' ?></a></em>
                                    <span><?= Auth::sector_w() ? $value[0]->Diagihkan : $value[0]->B_Hantar ?></span>
                                </li>
                                <li>
                                    <em><a href="<?= ROOT ?>/status/<?= Auth::sector_w() ? 'kuiri' : 'dalam_tindakan' ?>?year=<?= $selectedYear ?>"><?= Auth::sector_w() ? 'Kuiri' : 'Dalam Tindakan' ?></a></em>
                                    <span><?= Auth::sector_w() ? $value[0]->Kuiri : $value[0]->D_Tindakan ?></span>
                                </li>
                                <?php if (!Auth::sector_w()): ?>
                                    <li>
                                        <em><a href="<?= ROOT ?>/status/belum_rekod/hrmis?year=<?= $selectedYear ?>">Belum Rekod</a></em>
                                        <span><?= $value[0]->B_Rekod ?></span>
                                    </li>
                                <?php endif; ?>
                                <li>
                                    <em><a href="<?= ROOT ?>/status/<?= Auth::sector_w() ? 'selesai' : 'kuiri' ?>?year=<?= $selectedYear ?>"><?= Auth::sector_w() ? 'Selesai' : 'Kuiri' ?></a></em>
                                    <span><?= Auth::sector_w() ? $value[0]->B_Rekod : $value[0]->Kuiri ?></span>
                                </li>
                            </ul>
                        </div>
                    <?php else: ?>
                        <div class="py-5 text-muted">
                            <i class="fa-solid fa-folder-open d-block mb-2 fs-2 opacity-25"></i>
                            <i>Tiada Transaksi yang belum selesai.</i>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="chart-container rounded-3 p-4">
                <h3 class="chart-header-title mb-4">
                    <i class="fa-solid fa-layer-group me-2"></i>
                    Carta Transaksi Mengikut Modul
                </h3>

                <div class="pieID--modules pie-chart--wrapper text-center">
                    <?php if ($moduleDatas): ?>
                        <div class="pie-chart">
                            <div class="pie-chart__pie"></div>
                            <ul class="pie-chart__legend mt-4">
                                <?php foreach ($moduleDatas as $data): ?>
                                    <li>
                                        <em><a href="<?= ROOT ?>/transactions/<?= $data->module_link ?>"><?php echo htmlspecialchars($data->module_name); ?></a></em>
                                        <span><?php echo $data->count; ?></span>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php else: ?>
                        <div class="py-5 text-muted">
                            <i class="fa-solid fa-inbox d-block mb-2 fs-2 opacity-25"></i>
                            <i>Tiada Transaksi.</i>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<?php if (!Auth::sector_w() && !Auth::penyedia()):?>

<section class="charts">
    <div class="row p-4 g-4">
        <div class="col-lg-6">
            <div class="chart-container rounded-3 p-4 shadow-sm bg-white">
                <h3 class="chart-header-title mb-4">
                    <i class="fa-solid fa-clock-rotate-left me-2 text-primary"></i>
                    Statistik Transaksi
                </h3>

                <div class="transaction-list" style="max-height: 400px; overflow-y: auto;">
                    <ul class="list-group list-group-flush">
                        <?php if($countuserBSData): ?>
                            <?php foreach ($countuserBSData as $row): ?>
                                <li class="list-group-item d-flex justify-content-between align-items-center border-0 px-0 py-3 border-bottom">
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-circle bg-light text-primary rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                            <i class="fa-solid fa-user"></i>
                                        </div>
                                        <div>
                                          <a href="status/stats_trans/<?= $row->u_id ?>/?year=<?= $selectedYear ?>">
                                            <h6 class="mb-0 text-uppercase fw-bold" style="font-size: 0.9rem;">
                                                <?= $row->name?>
                                            </h6>
                                          </a>
                                        </div>
                                    </div>
                                    <div class="text-end">
                                        <span class="badge bg-danger-subtle text-danger rounded-pill px-3 py-2">
                                            <?= $row->total_unfinished ?>
                                        </span>
                                    </div>
                                </li>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="text-center py-5">
                                <i class="fa-solid fa-circle-check fa-3x text-success mb-3"></i>
                                <p class="text-muted">Semua transaksi telah selesai!</p>
                            </div>
                        <?php endif; ?>
                    </ul>
                </div>

            </div>
        </div>
        <div class="col-lg-6"></div>
    </div>
</section>
<?php endif; ?>

<?php if (Auth::pengesah()):?>
<div class="mt-0 px-4">
    <section class="statistics">
      <h3 class="chart-header-title mb-4">
          <i class="fa-solid fa-layer-group me-2"></i>
          Keseluruhan
      </h3>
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
                                            <?= strtoupper(strlen($row->submodule) > 18 ? substr($row->submodule, 0, 18) . ".." : $row->submodule) ?>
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
                                            <?= strtoupper(strlen($row->submodule) > 18 ? substr($row->submodule, 0, 18) . ".." : $row->submodule) ?>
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
                                            <?= strtoupper(strlen($row->submodule) > 18 ? substr($row->submodule, 0, 18) . ".." : $row->submodule) ?>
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
                                            <?= strtoupper(strlen($row->submodule) > 18 ? substr($row->submodule, 0, 18) . ".." : $row->submodule) ?>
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
                                            <?= strtoupper(strlen($row->submodule) > 18 ? substr($row->submodule, 0, 18) . ".." : $row->submodule) ?>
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
                                            <?= strtoupper(strlen($row->submodule) > 18 ? substr($row->submodule, 0, 18) . ".." : $row->submodule) ?>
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
