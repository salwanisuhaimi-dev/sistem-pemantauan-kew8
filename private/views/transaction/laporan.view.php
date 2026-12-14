<?php $this->view('includes/header')?>
<?php $this->view('includes/nav')?>

<link rel="stylesheet" type="text/css" href="<?=ASSETS?>/home.css">
<title><?= ucwords($module->name)?> - Laporan</title>
<style media="screen">
/* Pastikan background wrapper dan table putih bersih */
.table-responsive.bg-white {
    background-color: #ffffff !important;
}

.custom-table {
    background-color: #ffffff !important;
}

.custom-table tbody tr {
    transition: all 0.2s ease;
    background-color: #ffffff !important;
}

/* Efek bila cursor lalu atas row */
.custom-table tbody tr:hover {
    background-color: #f8fbff !important; /* Biru sangat cair */
    box-shadow: inset 4px 0 0 #0dcaf0; /* Garisan biru kecil di tepi kiri */
}

/* Kecilkan sikit padding untuk elak terlalu tinggi */
.custom-table td {
    padding: 10px 12px !important;
    border-bottom: 1px solid #f2f2f2;
}

.custom-table thead th {
    border-top: none;
    background-color: #fcfcfc;
    color: #495057;
    font-weight: 700;
}
.custom-table {
	border-collapse: separate;
	border-spacing: 0;
	font-size: 0.9rem;
}

/* Button hover effect */
.btn-action-hover {
	border-radius: 6px;
	transition: all 0.2s;
}

.btn-action-hover:hover {
	transform: scale(1.1);
	box-shadow: 0 2px 5px rgba(0,0,0,0.2);
}

/* Warna KPI yang lebih lembut tapi jelas */
.text-danger { color: #dc3545 !important; }
.text-success { color: #198754 !important; }

/* Style asal box */
.kpi-stat-box {
    transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    cursor: default;
    border: 1px solid transparent;
}

/* Efek bila cursor lalu (Hover) */
.kpi-stat-box:hover {
    transform: scale(1.05) translateY(-5px); /* Membesar & naik sikit */
    z-index: 5;
}

/* Tambahan: Animasi nombor (Optional) */
.kpi-stat-box h3 {
    transition: color 0.3s ease;
}

.kpi-stat-box:hover h3 {
    color: #856404 !important; /* Tukar warna teks kpi bila hover */
}

.kpi-stat-box {
  height: 120px; /* Adjust to your desired height */
  overflow: hidden; /* Prevents text from spilling out if it gets too long */
}
</style>
<div class="container-fluid p-5 shadow bg-white" style="margin-top: 50px;">
	<div class="row">
		<span class="align-middle" style="font-weight: bold; font-size: 20px"><?= $module->name?></span>
		<ul class="nav nav-underline">
  			<li class="nav-item">
    				<a class="nav-link" href="<?= ROOT?>/home">Dashboard</a>
  			</li>
  			<li class="nav-item">
    				<a class="nav-link" href="<?= ROOT?>/transactions/<?= $module->link?>">Senarai Tugasan</a>
  			</li>
  			<li class="nav-item">
    				<a class="nav-link active" aria-current="page" class="nav-link" href="<?= ROOT?>/transactions/laporan/<?= $module->id?>">Laporan</a>
  			</li>
		</ul>
	</div>
	<div class="row">
		<div class="col-6 col-md-4">
		</div>
		<div class="col-6 col-md-4">
		</div>
		<div class="col-6 col-md-4 text-end mt-2 gap-2">
				<form>
						<div class="input-group">
								<input value="<?=isset($_GET['date_start'])?$_GET['date_start']:'';?>" class="form-control" type="date" name="date_start">
								<span> - </span>
								<input value="<?=isset($_GET['date_end'])?$_GET['date_end']:'';?>" class="form-control" type="date" name="date_end">
								<input type="submit" class="btn btn-secondary" value="Cari">
								<?php if (Auth::pengesah()): ?>
								<div class="dropdown mx-2">
									<button class="btn btn-outline-primary dropdown-toggle" type="button" id="penapisDropdown" data-bs-toggle="dropdown" aria-expanded="false">
										<?= $dropdownLabel ?>
									</button>
									<ul class="dropdown-menu" aria-labelledby="penapisDropdown">
										<li><a class="dropdown-item <?= strpos($currentURL, '/semua') !== false ? 'active' : '' ?>" href="<?= ROOT?>/transactions/laporan/<?= $module->id?>" data-value="semua">Semua</a></li>
										<li><a class="dropdown-item <?= strpos($currentURL, '/hakiki') !== false ? 'active' : '' ?>" href="<?= ROOT?>/transactions/laporan/<?= $module->id?>/hakiki" data-value="hakiki">Hakiki</a></li>
										<li><a class="dropdown-item <?= strpos($currentURL, '/kumpulan') !== false ? 'active' : '' ?>" href="<?= ROOT?>/transactions/laporan/<?= $module->id?>/kumpulan" data-value="kumpulan">Kumpulan</a></li>
									</ul>
								</div>
							<?php endif; ?>
						</div>
				</form>
		</div>
	</div>
</div>

<div class="clearfix"></div>
<?php if($rows):?>
  <section class="statistics m-4">
      <h3 class="fs-6 mb-3 text-primary">Statistik</h3>
      <div class="row g-4">
          <div class="col-lg-3">
              <div class="box d-flex rounded-2 align-items-center p-3 bg-success-subtle kpi-stat-box h-100">
                  <div class="ms-3">
                      <div class="d-flex align-items-center">
                          <h3 class="mb-0" id="kpi_5"></h3>
                          <script>
                          let value9 = <?php echo $count['result5a'][0]->count; ?>;
                          let value10 = <?php echo $count['result5b'][0]->count; ?>;
                          let result5 = (value9 / value10) * 100;
                          let fresult5 = result5.toFixed(2);

                          if (fresult5 > 0) {
                              document.getElementById('kpi_5').textContent = fresult5 + "%";
                          } else {
                              document.getElementById('kpi_5').innerHTML = "0";
                          }
                          </script>

                          <span class="d-block ms-2">
                              <span class="text-success"><?=$count['result5a'][0]->count;?></span>/<?=$count['result5b'][0]->count;?>
                          </span>
                      </div>
                      <small class="text-body-secondary mb-0">
                          <?= $item['kpi_5']?>
                      </small>
                  </div>
              </div>
          </div>

          <?php if (!in_array($rows[0]->m_id, [1, 2, 5, 7])): ?>
          <div class="col-lg-3">
              <div class="box d-flex rounded-2 align-items-center p-3 bg-warning-subtle kpi-stat-box h-100">
                  <div class="ms-3">
                      <div class="d-flex align-items-center">
                          <h3 class="mb-0" id="kpi_1"></h3>
                          <script>
                          let value1 = <?php echo $count['result1a'][0]->count; ?>;
                          let value2 = <?php echo $count['result1b'][0]->count; ?>;
                          let result1 = (value1 / value2) * 100;
                          let fresult1 = result1.toFixed(2);

                          if (fresult1 > 0) {
                              document.getElementById('kpi_1').textContent = fresult1 + "%";
                          } else {
                              document.getElementById('kpi_1').innerHTML = "0";
                          }
                          </script>

                          <span class="d-block ms-2">
                              <span class="text-success"><?=$count['result1a'][0]->count;?></span>/<?=$count['result1b'][0]->count;?>
                          </span>
                      </div>
                      <small class="text-body-secondary mb-0">
                          <?= $item['kpi_1']?>
                      </small>
                  </div>
              </div>
          </div>
          <?php endif; ?>

          <?php if($rows[0]->link == "cuti" || $rows[0]->link == "penamatan_perkhidmatan"): ?>
          <div class="col-lg-3">
              <div class="box d-flex rounded-2 align-items-center p-3 bg-info-subtle kpi-stat-box h-100">
                  <div class="ms-3">
                      <div class="d-flex align-items-center">
                          <h3 class="mb-0" id="kpi_2"></h3>
                          <script>
                          let value3   = <?php echo $count['result2a'][0]->count; ?>;
                          let value4   = <?php echo $count['result2b'][0]->count; ?>;
                          let result2  = (value3 / value4) * 100;
                          let fresult2 = result2.toFixed(2);

                          if (fresult2 > 0) {
                              document.getElementById('kpi_2').textContent = fresult2 + "%";
                          } else {
                              document.getElementById('kpi_2').innerHTML = "0";
                          }
                          </script>

                          <span class="d-block ms-2">
                              <span class="text-success"><?=$count['result2a'][0]->count;?></span>/<?=$count['result2b'][0]->count;?>
                          </span>
                      </div>
                      <small class="text-body-secondary mb-0">
                          <?= $item['kpi_2'];?>
                      </small>
                  </div>
              </div>
          </div>
          <?php endif; ?>

          <div class="col-lg-3">
              <div class="box d-flex rounded-2 align-items-center p-3 bg-dark-subtle kpi-stat-box h-100">
                  <div class="ms-3">
                      <div class="d-flex align-items-center">
                          <h3 class="mb-0" id="kpi_3"></h3>
                          <script>
                          let value5   = <?php echo $count['result3a'][0]->count; ?>;
                          let value6   = <?php echo $count['result3b'][0]->count; ?>;
                          let result3  = (value5 / value6) * 100;
                          let fresult3 = result3.toFixed(2);

                          if (fresult3 > 0) {
                              document.getElementById('kpi_3').textContent = fresult3 + "%";
                          } else {
                              document.getElementById('kpi_3').innerHTML = "0";
                          }
                          </script>
                          <span class="d-block ms-2">
                              <span class="text-success"><?=$count['result3a'][0]->count;?></span>/<?=$count['result3b'][0]->count;?>
                          </span>
                      </div>
                      <small class="text-body-secondary mb-0">
                          <?= $item['kpi_3'];?>
                      </small>
                  </div>
              </div>
          </div>

          <div class="col-lg-3">
              <div class="box d-flex rounded-2 align-items-center p-3 bg-danger-subtle kpi-stat-box h-100">
                  <div class="ms-3">
                      <div class="d-flex align-items-center">
                          <h3 class="mb-0" id="kpi_4"></h3>
                          <script>
                          let value7   = <?php echo $count['result4a'][0]->count; ?>;
                          let value8   = <?php echo $count['result4b'][0]->count; ?>;
                          let result4  = (value7 / value8) * 100;
                          let fresult4 = result4.toFixed(2);

                          if (fresult4 > 0) {
                              document.getElementById('kpi_4').textContent = fresult4 + "%";
                          } else {
                              document.getElementById('kpi_4').innerHTML = "0";
                          }
                          </script>

                          <span class="d-block ms-2">
                              <span class="text-success"><?=$count['result4a'][0]->count;?></span>/<?=$count['result4b'][0]->count;?>
                          </span>
                      </div>
                      <small class="text-body-secondary mb-0">HRMIS/ BPK <br>(14 Hari)</small>
                  </div>
              </div>
          </div>
      </div>
  </section>
  <div class="d-flex justify-content-end px-4">
	<div class="col-md-auto"><?php $pager->display() ?></div>
</div>

<section class="charts px-4">
		<div class="col-lg-12">
      <div class="rounded-2" style="overflow: visible;">
  <div class="row mx-2 mt-3 mb-1 align-items-center">
      <div class="col">
          <h3 class="fs-6 text-primary mb-0">Laporan</h3>
      </div>

      <div class="col-auto text-end my-2">
          <div class="d-flex justify-content-end align-items-center gap-2">
              <!-- Submodule Filter Dropdown -->
              <!-- Submodule Filter Dropdown -->
              <!-- Submodule Filter Dropdown -->
              <!-- Submodule Filter Dropdown -->
<div class="dropdown">
    <button class="btn btn-outline-secondary btn-sm dropdown-toggle"
            type="button"
            id="submoduleFilterDropdown"
            data-bs-toggle="dropdown"
            aria-expanded="false">
        <i class="fa-solid fa-filter me-1"></i>
        <?= !empty($_GET['submodule']) ? ucwords(htmlspecialchars($_GET['submodule'])) : 'Semua ' . htmlspecialchars($module->name) ?>
    </button>
    <ul class="dropdown-menu dropdown-menu-end shadow-sm"
        aria-labelledby="submoduleFilterDropdown"
        style="max-height: 250px; overflow-y: auto;">
        <?php
        $queryParams = $_GET;
        unset($queryParams['submodule'], $queryParams['page']);
        $allUrl = !empty($queryParams) ? '?' . http_build_query($queryParams) : strtok($_SERVER['REQUEST_URI'], '?');
        ?>
        <li>
            <a class="dropdown-item <?= empty($_GET['submodule']) ? 'active' : '' ?>" href="<?= $allUrl ?>">
                Semua (<?= htmlspecialchars($module->name) ?>)
            </a>
        </li>
        <li><hr class="dropdown-divider"></li>
        <?php if (!empty($submodulesList)): ?>
            <?php foreach ($submodulesList as $sub): ?>
                <?php
                $subParams = $queryParams;
                $subParams['submodule'] = $sub->submodule;
                $subUrl = '?' . http_build_query($subParams);
                $isActive = (isset($_GET['submodule']) && strtolower($_GET['submodule']) === strtolower($sub->submodule));
                ?>
                <li>
                    <a class="dropdown-item <?= $isActive ? 'active' : '' ?>" href="<?= $subUrl ?>">
                        <?= ucwords(htmlspecialchars($sub->submodule)) ?>
                    </a>
                </li>
            <?php endforeach; ?>
        <?php endif; ?>
    </ul>
</div>

              <!-- Muat Turun Excel Form -->
              <form class="d-flex m-0" method="GET">
                  <?php if (!empty($_GET['submodule'])): ?>
                      <input type="hidden" name="submodule" value="<?= htmlspecialchars($_GET['submodule']) ?>">
                  <?php endif; ?>
                  <?php if (!empty($_GET['date_start'])): ?>
                      <input type="hidden" name="date_start" value="<?= htmlspecialchars($_GET['date_start']) ?>">
                  <?php endif; ?>
                  <?php if (!empty($_GET['date_end'])): ?>
                      <input type="hidden" name="date_end" value="<?= htmlspecialchars($_GET['date_end']) ?>">
                  <?php endif; ?>
                  <input type="submit" class="btn btn-success" value="Muat Turun Excel" name="export">
              </form>
          </div>
      </div>
  </div>

						<div class="table-responsive shadow-sm rounded-3 bg-white p-2">
						    <table class="table table-hover align-middle custom-table mb-0">
						        <thead class="table-light">
						            <tr>
						                <th class="text-center" style="width: 60px;">Tindakan</th>
						                <th style="width: 100px;">Tarikh</th>
						                <th>Pegawai & No. Fail</th>
                            <th>
                                <?= !empty($_GET['submodule']) ? ucwords(htmlspecialchars($_GET['submodule'])) : htmlspecialchars($rows[0]->m_name) ?>
                           </th>

						                <?php if (!in_array($rows[0]->m_id, [1, 2, 5, 7])): ?>
						                    <th class="text-center"><?= $item['kpi_1']; ?></th>
						                <?php endif; ?>

						                <th class="text-center" <?= $item['kpi_2']=="" ? 'style="display:none"' : '' ?>><?= $item['kpi_2']; ?></th>
                            <th class="text-center"><?= $item['kpi_5']; ?></th>
						                <th class="text-center"><?= $item['kpi_3']; ?></th>
						                <th class="text-center">HRMIS/BPK</th>
						            </tr>
						        </thead>
						        <tbody class="bg-white">
						            <?php foreach ($rows as $row): ?>
						                <tr>
						                    <td class="text-center">
						                        <a href="<?= ROOT ?>/transactions/display/<?= $row->t_id ?>/<?= $row->link ?>"
						                           class="btn btn-sm btn-outline-info btn-action-hover" title="Papar">
						                            <i class="fa fa-display"></i>
						                        </a>
						                    </td>
						                    <td class="text-muted" style="font-size: 0.85rem;">
						                        <?php $datetime = new DateTime($row->datetime); echo $datetime->format('d/m/Y'); ?>
						                    </td>
						                    <td>
						                        <div class="d-flex flex-column">
						                            <span class="fw-bold text-dark text-uppercase" style="font-size: 0.9rem; line-height: 1.2;">
						                                <?= $row->p_name ?>
						                            </span>
						                            <small class="text-muted mt-1" style="font-size: 0.75rem; letter-spacing: 0.5px;">
						                                <i class="fa-solid fa-folder-open me-1 opacity-50"></i> <?= $row->file_no ?>
						                            </small>
						                        </div>
						                    </td>
						                    <td>
						                        <span class="badge rounded-pill bg-light text-secondary border px-3">
						                            <?= ucwords($row->submodule) ?>
						                        </span>
						                    </td>

						                    <?php if (!in_array($rows[0]->m_id, [1, 2, 5, 7])): ?>
						                        <?php
						                            $isZero1 = ((int)$row->kpi_1 === 0);
						                            $class1  = $isZero1 ? 'text-muted' : (($row->kpi_1 > $item['kpi_1_count']) ? 'text-danger' : 'text-success');
						                        ?>
						                        <td class="text-center fw-bold <?= $class1 ?>">
						                            <?= $isZero1 ? 'N/A' : $row->kpi_1 ?>
						                        </td>
						                    <?php endif; ?>

						                    <?php
						                    $kpi_class = '';
						                    $has_kpi = in_array($rows[0]->m_id, array(4,6));
						                    $isZero2 = ((int)$row->kpi_2 === 0);

						                    if ($has_kpi) {
						                        if ($isZero2) {
						                            $kpi_class = 'text-muted fw-bold';
						                        } else {
						                            $kpi = (int)$row->kpi_2;
						                            if ($row->m_id == 1) {
						                                $kpi_class = ($kpi <= 5) ? 'text-success fw-bold' : 'text-danger fw-bold';
						                            } elseif ($row->m_id == 3) {
						                                $kpi_class = ($kpi <= 7) ? 'text-success fw-bold' : 'text-danger fw-bold';
						                            } elseif ($row->m_id == 4) {
						                                $kpi_class = ($kpi <= 14) ? 'text-success fw-bold' : 'text-danger fw-bold';
						                            }
                                        elseif ($row->m_id == 6) {
                                          if ($kpi === null || $kpi === '' || (int)$kpi === 0) {
                                              $kpi_class = '';
                                          } else {
                                              $kpi_class = ($kpi <= -90) ? 'text-success fw-bold' : 'text-danger fw-bold';
                                          }
                                       }
						                        }
						                    }
						                    ?>

						                    <?php if ($has_kpi): ?>
						                        <td class="text-center <?= $kpi_class ?>">
						                            <?= $isZero2 ? 'N/A' : $row->kpi_2 ?>
						                        </td>
						                    <?php else: ?>
						                    <?php endif; ?>

                                <?php
                                $isZero5 = ((int)$row->kpi_5 === 0);

                                if ($isZero5) {
                                    $class5 = 'text-muted';
                                } elseif ((int) $row->m_id === 1) {
                                    $class5 = ($row->kpi_5 <= 5) ? 'text-success' : 'text-danger';
                                } elseif ((int) $row->m_id === 3) {
                                    $class5 = ($row->kpi_5 <= 10) ? 'text-success' : 'text-danger';
                                }
                                else {
                                  $class5 = ($row->kpi_5 <= 14) ? 'text-success' : 'text-danger';
                                }

                                ?>

                                <td class="<?= $class5 ?> fw-bold">
                                    <?= $isZero5 ? 'N/A' : $row->kpi_5 ?>
                                </td>

                                <?php
						                        $isZero3 = ((int)$row->kpi_3 === 0);
						                        $class3  = $isZero3 ? 'text-muted' : (($row->kpi_3 > 7) ? 'text-danger' : 'text-success');
						                    ?>
						                    <td class="text-center fw-bold <?= $class3 ?>">
						                        <?= $isZero3 ? 'N/A' : $row->kpi_3 ?>
						                    </td>

						                    <?php
						                        $isZero4 = ((int)$row->kpi_4 === 0);
						                        $class4  = $isZero4 ? 'text-muted' : (($row->kpi_4 > 14) ? 'text-danger' : 'text-success');
						                    ?>
						                    <td class="text-center fw-bold <?= $class4 ?>">
						                        <?= $isZero4 ? 'N/A' : $row->kpi_4 ?>
						                    </td>
						                </tr>
						            <?php endforeach; ?>
						        </tbody>
						    </table>
						</div>
				</div>
		</div>
</section>
<?php else: ?>
<section class="m-4">
	<p class="text-center"><i>Tiada Transaksi</i></p>
</section>

<?php endif; ?>


<?php $this->view('includes/footer')?>
