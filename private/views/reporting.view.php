<?php $this->view('includes/header')?>
<title>Pelaporan</title>


<div class="row mx-2 p-4" style="margin-top: 100px">
    <div class="col">
        <h3 class="fs-6 text-primary"></h3>
    </div>
    <div class="col-md-auto">
            <!--<button type="button" class="btn btn-primary"><i class="fa fa-download" aria-hidden="true"></i></button>-->
            <!--<button type="button" class="btn btn-success"><i class="fa fa-print" aria-hidden="true"></i></button>-->
    </div>
    <div class="col col-lg-4">
        <form>
            <div class="input-group">
                <input value="<?=isset($_GET['date_start'])?$_GET['date_start']:'';?>" class="form-control" type="date" name="date_start">
                <span>&nbsp;-&nbsp;</span>
                <input value="<?=isset($_GET['date_end'])?$_GET['date_end']:'';?>" class="form-control" type="date" name="date_end">
                <input type="submit" class="btn btn-secondary" value="Cari">
            </div>
        </form>
    </div>
</div>


<div class="p-4">
    <section class="charts mt-1">
        <div class="row">
          <div class="col-lg-6">
            <div class="chart-container rounded-2 p-3" style="height: 1500px">
              <h3 class="fs-6 mb-3">Jawatan Hakiki</h3>
              <div class="row row-cols-1 row-cols-sm-1 row-cols-md-1 g-3 mb-4">
                <div class="col">
                  <div class="card bg-primary-subtle shadow-sm mb-4 mb-lg-0 p-3">
                    <div class="card-body">
                      <h5 class="card-title">Jawatan Hakiki</h5>
                      <div class="d-flex justify-content-between align-items-center">
                        <div class="btn-group">
                          <p class="card-text">Bilangan:</p>
                        </div>
                        <small class="text-body-secondary text-success"><?= $data['result1a'][0]->count ?> / <?= $data['result1b']->count?></small>
                      </div>
                      <div class="d-flex justify-content-between align-items-center">
                        <div class="btn-group">
                          <p class="card-text">Pencapaian:</p>
                        </div>
                        <small class="text-body-secondary text-success" id="div1"></small>
                        <script>
                        let value1   = <?php echo $data['result1a'][0]->count; ?>;
                        let value2   = <?php echo $data['result1b']->count; ?>;
                        let result1  = (value1 / value2) * 100;
                        let fresult1 = result1.toFixed(2);

                        if (fresult1 > 0) {
                            document.getElementById('div1').textContent = fresult1 + "%";
                        } else {
                            document.getElementById('div1').innerHTML = "0";
                        }

                        </script>
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <div class="row row-cols-1 row-cols-sm-1 row-cols-md-2 g-3">
                    <div class="col">
                      <div class="card bg-primary-subtle shadow-sm mb-4 mb-lg-0 p-3">
                        <div class="card-body">
                          <h5 class="card-title">Pertukaran</h5>
                          <div class="d-flex justify-content-between align-items-center">
                            <div class="btn-group">
                              <p class="card-text">Bilangan:</p>
                            </div>
                            <small class="text-body-secondary text-success"><?= $sum1[1][0]->count ?>/<?= $total1[1][0]->count ?></small>
                          </div>
                          <div class="d-flex justify-content-between align-items-center">
                            <div class="btn-group">
                              <p class="card-text">Pencapaian:</p>
                            </div>
                            <small class="text-body-secondary text-success" id="div1a"></small>
                            <script>
                            let value1a   = <?php echo $sum1[1][0]->count; ?>;
                            let value2a   = <?php echo $total1[1][0]->count; ?>;
                            let result1a  = (value1a / value2a) * 100;
                            let fresult1a = result1a.toFixed(2);

                            if (fresult1a > 0) {
                                document.getElementById('div1a').textContent = fresult1a + "%";
                            } else {
                                document.getElementById('div1a').innerHTML = "0";
                            }

                            </script>
                          </div>
                          <div class="d-flex justify-content-between align-items-center mt-2">
                            <div class="btn-group">
                              <a href="<?=ROOT?>/transactions/laporan/1/hakiki" class="btn btn-sm btn-primary">View</a>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="col">
                      <div class="card bg-primary-subtle shadow-sm mb-4 mb-lg-0 p-3">
                        <div class="card-body">
                          <h5 class="card-title">Prestasi</h5>
                          <div class="d-flex justify-content-between align-items-center">
                            <div class="btn-group">
                              <p class="card-text">Bilangan:</p>
                            </div>
                            <small class="text-body-secondary text-success"><?= $sum1[2][0]->count ?>/<?= $total1[2][0]->count ?></small>
                          </div>
                          <div class="d-flex justify-content-between align-items-center">
                            <div class="btn-group">
                              <p class="card-text">Pencapaian:</p>
                            </div>
                            <small class="text-body-secondary text-success" id="div1b"></small>
                            <script>
                            let value1b   = <?php echo $sum1[2][0]->count; ?>;
                            let value2b   = <?php echo $total1[2][0]->count; ?>;
                            let result1b  = (value1b / value2b) * 100;
                            let fresult1b = result1b.toFixed(2);

                            if (fresult1b > 0) {
                                document.getElementById('div1b').textContent = fresult1b + "%";
                            } else {
                                document.getElementById('div1b').innerHTML = "0";
                            }

                            </script>

                          </div>
                          <div class="d-flex justify-content-between align-items-center mt-2">
                            <div class="btn-group">
                              <a href="<?=ROOT?>/transactions/laporan/2/hakiki" class="btn btn-sm btn-primary">View</a>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="col">
                      <div class="card bg-primary-subtle shadow-sm mb-4 mb-lg-0 p-3">
                        <div class="card-body">
                          <h5 class="card-title">Elaun & Kemudahan Lain</h5>
                          <div class="d-flex justify-content-between align-items-center">
                            <div class="btn-group">
                              <p class="card-text">Bilangan:</p>
                            </div>
                            <small class="text-body-secondary text-success"><?= $sum1[3][0]->count ?>/<?= $total1[3][0]->count ?></small>
                          </div>
                          <div class="d-flex justify-content-between align-items-center">
                            <div class="btn-group">
                              <p class="card-text">Pencapaian:</p>
                            </div>
                            <small class="text-body-secondary text-success" id="div1c"></small>
                            <script>
                            let value1c   = <?php echo $sum1[3][0]->count; ?>;
                            let value2c   = <?php echo $total1[3][0]->count; ?>;
                            let result1c  = (value1c / value2c) * 100;
                            let fresult1c = result1c.toFixed(2);

                            if (fresult1c > 0) {
                                document.getElementById('div1c').textContent = fresult1c + "%";
                            } else {
                                document.getElementById('div1c').innerHTML = "0";
                            }

                            </script>
                          </div>
                          <div class="d-flex justify-content-between align-items-center mt-2">
                            <div class="btn-group">
                              <a href="<?=ROOT?>/transactions/laporan/3/hakiki" class="btn btn-sm btn-primary">View</a>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="col">
                      <div class="card bg-primary-subtle shadow-sm mb-4 mb-lg-0 p-3">
                        <div class="card-body">
                          <h5 class="card-title">Cuti</h5>
                          <div class="d-flex justify-content-between align-items-center">
                            <div class="btn-group">
                              <p class="card-text">Bilangan:</p>
                            </div>
                            <small class="text-body-secondary text-success"><?= $sum1[4][0]->count ?>/<?= $total1[4][0]->count ?></small>
                          </div>
                          <div class="d-flex justify-content-between align-items-center">
                            <div class="btn-group">
                              <p class="card-text">Pencapaian:</p>
                            </div>
                            <small class="text-body-secondary text-success" id="div1d"></small>
                            <script>
                            let value1d   = <?php echo $sum1[4][0]->count; ?>;
                            let value2d   = <?php echo $total1[4][0]->count; ?>;
                            let result1d  = (value1d / value2d) * 100;
                            let fresult1d = result1d.toFixed(2);

                            if (fresult1d > 0) {
                                document.getElementById('div1d').textContent = fresult1d + "%";
                            } else {
                                document.getElementById('div1d').innerHTML = "0";
                            }

                            </script>
                          </div>
                          <div class="d-flex justify-content-between align-items-center mt-2">
                            <div class="btn-group">
                              <a href="<?=ROOT?>/transactions/laporan/4/hakiki" class="btn btn-sm btn-primary">View</a>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="col">
                      <div class="card bg-primary-subtle shadow-sm mb-4 mb-lg-0 p-3">
                        <div class="card-body">
                          <h5 class="card-title">Tatatertib</h5>
                          <div class="d-flex justify-content-between align-items-center">
                            <div class="btn-group">
                              <p class="card-text">Bilangan:</p>
                            </div>
                            <small class="text-body-secondary text-success"><?= $sum1[5][0]->count ?>/<?= $total1[5][0]->count ?></small>
                          </div>
                          <div class="d-flex justify-content-between align-items-center">
                            <div class="btn-group">
                              <p class="card-text">Pencapaian:</p>
                            </div>
                            <small class="text-body-secondary text-success" id="div1e"></small>
                            <script>
                            let value1e   = <?php echo $sum1[5][0]->count; ?>;
                            let value2e   = <?php echo $total1[5][0]->count; ?>;
                            let result1e  = (value1e / value2e) * 100;
                            let fresult1e = result1e.toFixed(2);

                            if (fresult1e > 0) {
                                document.getElementById('div1e').textContent = fresult1e + "%";
                            } else {
                                document.getElementById('div1e').innerHTML = "0";
                            }

                            </script>
                          </div>
                          <div class="d-flex justify-content-between align-items-center mt-2">
                            <div class="btn-group">
                              <a href="<?=ROOT?>/transactions/laporan/5/hakiki" class="btn btn-sm btn-primary">View</a>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="col">
                      <div class="card bg-primary-subtle shadow-sm mb-4 mb-lg-0 p-3">
                        <div class="card-body">
                          <h5 class="card-title">Penamatan Perkhidmatan</h5>
                          <div class="d-flex justify-content-between align-items-center">
                            <div class="btn-group">
                              <p class="card-text">Bilangan:</p>
                            </div>
                            <small class="text-body-secondary text-success"><?= $sum1[6][0]->count ?>/<?= $total1[6][0]->count ?></small>
                          </div>
                          <div class="d-flex justify-content-between align-items-center">
                            <div class="btn-group">
                              <p class="card-text">Pencapaian:</p>
                            </div>
                            <small class="text-body-secondary text-success" id="div1f"></small>
                            <script>
                            let value1f   = <?php echo $sum1[6][0]->count; ?>;
                            let value2f   = <?php echo $total1[6][0]->count; ?>;
                            let result1f  = (value1f / value2f) * 100;
                            let fresult1f = result1f.toFixed(2);

                            if (fresult1f > 0) {
                                document.getElementById('div1f').textContent = fresult1f + "%";
                            } else {
                                document.getElementById('div1f').innerHTML = "0";
                            }

                            </script>
                          </div>
                          <div class="d-flex justify-content-between align-items-center mt-2">
                            <div class="btn-group">
                              <a href="<?=ROOT?>/transactions/laporan/6/hakiki" class="btn btn-sm btn-primary">View</a>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="col">
                      <div class="card bg-primary-subtle shadow-sm mb-4 mb-lg-0 p-3">
                        <div class="card-body">
                          <h5 class="card-title">Pelantikan</h5>
                          <div class="d-flex justify-content-between align-items-center">
                            <div class="btn-group">
                              <p class="card-text">Bilangan:</p>
                            </div>
                            <small class="text-body-secondary text-success"><?= $sum1[7][0]->count ?>/<?= $total1[7][0]->count ?></small>
                          </div>
                          <div class="d-flex justify-content-between align-items-center">
                            <div class="btn-group">
                              <p class="card-text">Pencapaian:</p>
                            </div>
                            <small class="text-body-secondary text-success" id="div1g"></small>
                            <script>
                            let value1g   = <?php echo $sum1[7][0]->count; ?>;
                            let value2g   = <?php echo $total1[7][0]->count; ?>;
                            let result1g  = (value1g / value2g) * 100;
                            let fresult1g = result1g.toFixed(2);

                            if (fresult1g > 0) {
                                document.getElementById('div1g').textContent = fresult1g + "%";
                            } else {
                                document.getElementById('div1g').innerHTML = "0";
                            }

                            </script>
                          </div>
                          <div class="d-flex justify-content-between align-items-center mt-2">
                            <div class="btn-group">
                              <a href="<?=ROOT?>/transactions/laporan/7/hakiki" class="btn btn-sm btn-primary">View</a>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="col">
                      <div class="card bg-primary-subtle shadow-sm mb-4 mb-lg-0 p-3">
                        <div class="card-body">
                          <h5 class="card-title">Urusan-urusan lain</h5>
                          <div class="d-flex justify-content-between align-items-center">
                            <div class="btn-group">
                              <p class="card-text">Bilangan:</p>
                            </div>
                            <small class="text-body-secondary text-success"><?= $sum1[8][0]->count ?>/<?= $total1[8][0]->count ?></small>
                          </div>
                          <div class="d-flex justify-content-between align-items-center">
                            <div class="btn-group">
                              <p class="card-text">Pencapaian:</p>
                            </div>
                            <small class="text-body-secondary text-success" id="div1h"></small>
                            <script>
                            let value1h   = <?php echo $sum1[8][0]->count; ?>;
                            let value2h   = <?php echo $total1[8][0]->count; ?>;
                            let result1h  = (value1h / value2h) * 100;
                            let fresult1h = result1h.toFixed(2);

                            if (fresult1h > 0) {
                                document.getElementById('div1h').textContent = fresult1h + "%";
                            } else {
                                document.getElementById('div1h').innerHTML = "0";
                            }

                            </script>
                          </div>
                          <div class="d-flex justify-content-between align-items-center mt-2">
                            <div class="btn-group">
                              <a href="<?=ROOT?>/transactions/laporan/8/hakiki" class="btn btn-sm btn-primary">View</a>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
              </div>

            </div>
         </div>
         <div class="col-lg-6">
           <div class="chart-container rounded-2 p-3" style="height: 1500px">
             <h3 class="fs-6 mb-3">Jawatan Kumpulan</h3>
             <div class="row row-cols-1 row-cols-sm-1 row-cols-md-1 g-3">
               <div class="col">
                 <div class="card bg-warning-subtle shadow-sm mb-4 mb-lg-0 p-3">
                   <div class="card-body">
                     <h5 class="card-title">Jawatan Kumpulan</h5>
                     <div class="d-flex justify-content-between align-items-center">
                       <div class="btn-group">
                         <p class="card-text">Bilangan:</p>
                       </div>
                       <small class="text-body-secondary text-success"><?= $data['result2a'][0]->count ?> / <?= $data['result2b']->count?></small>

                     </div>
                     <div class="d-flex justify-content-between align-items-center">
                       <div class="btn-group">
                         <p class="card-text">Pencapaian:</p>
                       </div>
                       <small class="text-body-secondary text-success" id="div2"></small>
                       <script>
                       let value3   = <?php echo $data['result2a'][0]->count; ?>;
                       let value4   = <?php echo $data['result2b']->count; ?>;
                       let result2  = (value3 / value4) * 100;
                       let fresult2 = result2.toFixed(2);

                       if (fresult2 > 0) {
                           document.getElementById('div2').textContent = fresult2 + "%";
                       } else {
                           document.getElementById('div2').innerHTML = "0";
                       }

                       </script>
                     </div>
                   </div>
                 </div>
               </div>
             </div>
             <div class="row row-cols-1 row-cols-sm-`` row-cols-md-2 g-3 mt-2">
                   <div class="col">
                     <div class="card bg-warning-subtle shadow-sm mb-4 mb-lg-0 p-3">
                       <div class="card-body">
                         <h5 class="card-title">Pertukaran</h5>
                         <div class="d-flex justify-content-between align-items-center">
                           <div class="btn-group">
                             <p class="card-text">Bilangan:</p>
                           </div>
                           <small class="text-body-secondary text-success"><?= $sum2[1][0]->count ?>/<?= $total2[1][0]->count ?></small>
                         </div>
                         <div class="d-flex justify-content-between align-items-center">
                           <div class="btn-group">
                             <p class="card-text">Pencapaian:</p>
                           </div>
                           <small class="text-body-secondary text-success" id="div_2a"></small>
                           <script>
                           let value3a = <?php echo $sum2[1][0]->count; ?>;
                           let value4a = <?php echo $total2[1][0]->count ?>;
                           let result2a = (value3a / value4a) * 100;
                           let fresult2a = result2a.toFixed(2);

                           if (fresult2a > 0) {
                               document.getElementById('div_2a').textContent = fresult2a + "%";
                           } else {
                               document.getElementById('div_2a').innerHTML = "0";
                           }
                           </script>

                         </div>
                         <div class="d-flex justify-content-between align-items-center mt-2">
                           <div class="btn-group">
                             <a href="<?=ROOT?>/transactions/laporan/1/kumpulan" class="btn btn-sm btn-primary">View</a>
                           </div>
                         </div>
                       </div>
                     </div>
                   </div>

                   <div class="col">
                     <div class="card bg-warning-subtle shadow-sm mb-4 mb-lg-0 p-3">
                       <div class="card-body">
                         <h5 class="card-title">Prestasi</h5>
                         <div class="d-flex justify-content-between align-items-center">
                           <div class="btn-group">
                             <p class="card-text">Bilangan:</p>
                           </div>
                           <small class="text-body-secondary text-success"><?= $sum2[2][0]->count ?>/<?= $total2[2][0]->count ?></small>
                         </div>
                         <div class="d-flex justify-content-between align-items-center">
                           <div class="btn-group">
                             <p class="card-text">Pencapaian:</p>
                           </div>
                           <small class="text-body-secondary text-success" id="div_2b"></small>
                           <script>
                           let value3b = <?php echo $sum2[2][0]->count; ?>;
                           let value4b = <?php echo $total2[2][0]->count ?>;
                           let result2b = (value3b / value4b) * 100;
                           let fresult2b = result2b.toFixed(2);

                           if (fresult2b > 0) {
                               document.getElementById('div_2b').textContent = fresult2b + "%";
                           } else {
                               document.getElementById('div_2b').innerHTML = "0";
                           }
                           </script>
                         </div>
                         <div class="d-flex justify-content-between align-items-center mt-2">
                           <div class="btn-group">
                             <a href="<?=ROOT?>/transactions/laporan/2/kumpulan" class="btn btn-sm btn-primary">View</a>
                           </div>
                         </div>
                       </div>
                     </div>
                   </div>
                   <div class="col">
                     <div class="card bg-warning-subtle shadow-sm mb-4 mb-lg-0 p-3">
                       <div class="card-body">
                         <h5 class="card-title">Elaun & Kemudahan Lain</h5>
                         <div class="d-flex justify-content-between align-items-center">
                           <div class="btn-group">
                             <p class="card-text">Bilangan:</p>
                           </div>
                           <small class="text-body-secondary text-success"><?= $sum2[3][0]->count ?>/<?= $total2[3][0]->count ?></small>
                         </div>
                         <div class="d-flex justify-content-between align-items-center">
                           <div class="btn-group">
                             <p class="card-text">Pencapaian:</p>
                           </div>
                           <small class="text-body-secondary text-success" id="div_2c"></small>
                           <script>
                           let value3c = <?php echo $sum2[3][0]->count; ?>;
                           let value4c = <?php echo $total2[3][0]->count ?>;
                           let result2c = (value3c / value4c) * 100;
                           let fresult2c = result2c.toFixed(2);

                           if (fresult2c > 0) {
                               document.getElementById('div_2c').textContent = fresult2c + "%";
                           } else {
                               document.getElementById('div_2c').innerHTML = "0";
                           }
                           </script>
                         </div>
                         <div class="d-flex justify-content-between align-items-center mt-2">
                           <div class="btn-group">
                             <a href="<?=ROOT?>/transactions/laporan/3/kumpulan" class="btn btn-sm btn-primary">View</a>
                           </div>
                         </div>
                       </div>
                     </div>
                   </div>
                   <div class="col">
                     <div class="card bg-warning-subtle shadow-sm mb-4 mb-lg-0 p-3">
                       <div class="card-body">
                         <h5 class="card-title">Cuti</h5>
                         <div class="d-flex justify-content-between align-items-center">
                           <div class="btn-group">
                             <p class="card-text">Bilangan:</p>
                           </div>
                           <small class="text-body-secondary text-success"><?= $sum2[4][0]->count ?>/<?= $total2[4][0]->count ?></small>
                         </div>
                         <div class="d-flex justify-content-between align-items-center">
                           <div class="btn-group">
                             <p class="card-text">Pencapaian:</p>
                           </div>
                           <small class="text-body-secondary text-success" id="div_2d"></small>
                           <script>
                           let value3d = <?php echo $sum2[4][0]->count; ?>;
                           let value4d = <?php echo $total2[4][0]->count ?>;
                           let result2d= (value3d / value4d) * 100;
                           let fresult2d = result2d.toFixed(2);

                           if (fresult2d > 0) {
                               document.getElementById('div_2d').textContent = fresult2d + "%";
                           } else {
                               document.getElementById('div_2d').innerHTML = "0";
                           }
                           </script>
                         </div>
                         <div class="d-flex justify-content-between align-items-center mt-2">
                           <div class="btn-group">
                             <a href="<?=ROOT?>/transactions/laporan/4/kumpulan" class="btn btn-sm btn-primary">View</a>
                           </div>
                         </div>
                       </div>
                     </div>
                   </div>

                   <div class="col">
                     <div class="card bg-warning-subtle shadow-sm mb-4 mb-lg-0 p-3">
                       <div class="card-body">
                         <h5 class="card-title">Tatatertib</h5>
                         <div class="d-flex justify-content-between align-items-center">
                           <div class="btn-group">
                             <p class="card-text">Bilangan:</p>
                           </div>
                           <small class="text-body-secondary text-success"><?= $sum2[5][0]->count ?>/<?= $total2[5][0]->count ?></small>
                         </div>
                         <div class="d-flex justify-content-between align-items-center">
                           <div class="btn-group">
                             <p class="card-text">Pencapaian:</p>
                           </div>
                           <small class="text-body-secondary text-success" id="div_2e"></small>
                           <script>
                           let value3e = <?php echo $sum2[5][0]->count; ?>;
                           let value4e = <?php echo $total2[5][0]->count ?>;
                           let result2e= (value3e / value4e) * 100;
                           let fresult2e = result2e.toFixed(2);

                           if (fresult2e > 0) {
                               document.getElementById('div_2e').textContent = fresult2e + "%";
                           } else {
                               document.getElementById('div_2e').innerHTML = "0";
                           }
                           </script>
                         </div>
                         <div class="d-flex justify-content-between align-items-center mt-2">
                           <div class="btn-group">
                             <a href="<?=ROOT?>/transactions/laporan/5/kumpulan" class="btn btn-sm btn-primary">View</a>
                           </div>
                         </div>
                       </div>
                     </div>
                   </div>
                   <div class="col">
                     <div class="card bg-warning-subtle shadow-sm mb-4 mb-lg-0 p-3">
                       <div class="card-body">
                         <h5 class="card-title">Penamatan Perkhidmatan</h5>
                         <div class="d-flex justify-content-between align-items-center">
                           <div class="btn-group">
                             <p class="card-text">Bilangan:</p>
                           </div>
                           <small class="text-body-secondary text-success"><?= $sum2[6][0]->count ?>/<?= $total2[6][0]->count ?></small>
                         </div>
                         <div class="d-flex justify-content-between align-items-center">
                           <div class="btn-group">
                             <p class="card-text">Pencapaian:</p>
                           </div>
                           <small class="text-body-secondary text-success" id="div_2f"></small>
                           <script>
                           let value3f = <?php echo $sum2[6][0]->count; ?>;
                           let value4f = <?php echo $total2[6][0]->count ?>;
                           let result2f= (value3f / value4f) * 100;
                           let fresult2f = result2f.toFixed(2);

                           if (fresult2f > 0) {
                               document.getElementById('div_2f').textContent = fresult2f + "%";
                           } else {
                               document.getElementById('div_2f').innerHTML = "0";
                           }
                           </script>
                         </div>
                         <div class="d-flex justify-content-between align-items-center mt-2">
                           <div class="btn-group">
                             <a href="<?=ROOT?>/transactions/laporan/6/kumpulan" class="btn btn-sm btn-primary">View</a>
                           </div>
                         </div>
                       </div>
                     </div>
                   </div>
                   <div class="col">
                     <div class="card bg-warning-subtle shadow-sm mb-4 mb-lg-0 p-3">
                       <div class="card-body">
                         <h5 class="card-title">Pelantikan</h5>
                         <div class="d-flex justify-content-between align-items-center">
                           <div class="btn-group">
                             <p class="card-text">Bilangan:</p>
                           </div>
                           <small class="text-body-secondary text-success"><?= $sum2[7][0]->count ?>/<?= $total2[7][0]->count ?></small>
                         </div>
                         <div class="d-flex justify-content-between align-items-center">
                           <div class="btn-group">
                             <p class="card-text">Pencapaian:</p>
                           </div>
                           <small class="text-body-secondary text-success" id="div_2g"></small>
                           <script>
                           let value3g = <?php echo $sum2[7][0]->count; ?>;
                           let value4g = <?php echo $total2[7][0]->count ?>;
                           let result2g= (value3g / value4g) * 100;
                           let fresult2g = result2g.toFixed(2);

                           if (fresult2g > 0) {
                               document.getElementById('div_2g').textContent = fresult2g + "%";
                           } else {
                               document.getElementById('div_2g').innerHTML = "0";
                           }
                           </script>
                         </div>
                         <div class="d-flex justify-content-between align-items-center mt-2">
                           <div class="btn-group">
                             <a href="<?=ROOT?>/transactions/laporan/7/kumpulan" class="btn btn-sm btn-primary">View</a>
                           </div>
                         </div>
                       </div>
                     </div>
                   </div>

                   <div class="col">
                     <div class="card bg-warning-subtle shadow-sm mb-4 mb-lg-0 p-3">
                       <div class="card-body">
                         <h5 class="card-title">Urusan-urusan lain</h5>
                         <div class="d-flex justify-content-between align-items-center">
                           <div class="btn-group">
                             <p class="card-text">Bilangan:</p>
                           </div>
                           <small class="text-body-secondary text-success"><?= $sum2[8][0]->count ?>/<?= $total2[8][0]->count ?></small>
                         </div>
                         <div class="d-flex justify-content-between align-items-center">
                           <div class="btn-group">
                             <p class="card-text">Pencapaian:</p>
                           </div>
                           <small class="text-body-secondary text-success" id="div_2h"></small>
                           <script>
                           let value3h = <?php echo $sum2[8][0]->count; ?>;
                           let value4h = <?php echo $total2[8][0]->count ?>;
                           let result2h= (value3h / value4h) * 100;
                           let fresult2h = result2h.toFixed(2);

                           if (fresult2h > 0) {
                               document.getElementById('div_2h').textContent = fresult2h + "%";
                           } else {
                               document.getElementById('div_2h').innerHTML = "0";
                           }
                           </script>
                         </div>
                         <div class="d-flex justify-content-between align-items-center mt-2">
                           <div class="btn-group">
                             <a href="<?=ROOT?>/transactions/laporan/8/kumpulan" class="btn btn-sm btn-primary">View</a>
                           </div>
                         </div>
                       </div>
                     </div>
                   </div>
             </div>


           </div>
        </div>

      </div>
    </section>
</div>


<?php $this->view('includes/nav')?>
