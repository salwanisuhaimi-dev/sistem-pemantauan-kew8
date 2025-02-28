<?php $this->view('includes/header')?>
<?php $this->view('includes/nav')?>
<?php if($row):?>

    <?php if(count($_POST) > 0): ?>

	   <?php if(isset($_POST['hantar'])):?>

		        <div class="offcanvas modal d-block p-1" style="background-color: #000000ab; visibility: visible;"tabindex="-1" id="staticBackdrop" role="dialog">
		            <div class="modal-dialog">
    		             <div class="modal-content">
     		                 <div class="modal-body">
     			                    Dihantar
      		                  </div>
      		                  <div class="modal-footer">
				                   <a href="<?= ROOT?>/transactions/display/<?= $row->transaction->id?>/<?= $module->link?>" class="btn btn-secondary">Tutup</a>
      		                  </div>
    		             </div>
  		            </div>
                </div>
	            <?php else: ?>
	                   <div class="offcanvas modal d-block p-1" style="background-color: #000000ab; visibility: visible;"tabindex="-1" id="staticBackdrop" role="dialog">
		                  <div class="modal-dialog">
    		                  <div class="modal-content">
     		                     <div class="modal-body">
     			                    Disimpan
      		                     </div>
      		                     <div class="modal-footer">
				                    <a href="<?= ROOT?>/kew8/sah/<?= $module->link?>/<?= $row->id ?>" class="btn btn-secondary">Tutup</a>
      		                     </div>
    		                  </div>
  		                  </div>
                       </div>
		<?php endif;?>

    <?php endif;?>

    <div class="container-fluid p-5 shadow bg-white" style="margin-top: 50px">
      <span class="align-middle" style="font-weight: bold; font-size: 20px"><?= $data['module']->name?></span>
      <span class="align-bottom float-end">
    		<i class="fa fa-calendar text-primary emphasis"></i><span class="text-primary emphasis"><?php $datetime = new DateTime($row->transaction->datetime);$formatDate = $datetime->format('d/m/y');?>
    			<?= $formatDate?></span>
    	</span>

      <ul class="nav nav-underline">
          <li class="nav-item">
              <a class="nav-link" href="<?= ROOT?>/home">Dashboard</a>
          </li>
          <li class="nav-item">
              <a class="nav-link" href="<?= ROOT?>/transactions/<?= $data['module']->link?>">Indeks</a>
          </li>
          <li class="nav-item">
              <a class="nav-link active" aria-current="page" class="nav-link" href="#">Kew.8</a>
          </li>
      </ul>

      <div class="row row-cols-auto mt-3">
          <div class="col text-secondary pe-0">tagged:</div>
          <div class="col">
            <div class="p-1 text-primary-emphasis bg-primary-subtle border border-primary-subtle rounded-3">
              <?= $row->transaction->submodule?>
            </div>
          </div>
          <div class="col">
            <div class="p-1 text-primary-emphasis bg-primary-subtle border border-primary-subtle rounded-3">
              <?=ucwords($row->transaction->personnel->name)?>
            </div>
          </div>
          <div class="col">
          </div>
      </div>
    </div>

<div class="container-fluid p-4 shadow mx-auto mt-2" style="max-width: 1500px;">

	<form method="post">
		<div class="card">
			<div class="card-header">
				Kew. 8
			</div>
            <?php if (!empty($row->submodule)):?>
                <div class="card-header" style="background-color: #ffffff">
                    <span><?= $row->submodule?></span>
                </div>
            <?php endif; ?>
            <div class="class-body">
                <table class="table table-borderless">
                    <tr>
                        <th>Penyedia</th>
                        <th>Penyemak</th>
                        <th>Pengesah</th>
                    </tr>
                    <tr>
                        <td>
                            <input disabled type="text" class="form-control" value="<?=ucwords($row->penyedia->name)?>">
                        </td>
                        <td>
                            <input disabled type="text" class="form-control" value="<?=ucwords($row->penyemak->name)?>">
                        </td>
                        <td>
                            <input disabled type="text" class="form-control" value="<?=ucwords($row->pengesah->name)?>">
                        </td>
                    </tr>
                    <tr>
                        <th>Tarikh Disediakan</th>
                        <th>Tarikh Disemak</th>
                        <th>Tarikh Disahkan</th>
                    </tr>
                    <tr>
                        <td>
                            <input class="form-control" type="date" disabled value="<?= $row->tarikh_disediakan?>">
                        </td>
                        <td>
                            <input type="date" class="form-control" value="<?= $row->tarikh_disemak?>" disabled >
                            <input hidden type="date" id="tarikh_disemak" class="form-control" id="tarikh_disemak" value="<?= $row->tarikh_disemak?>">
                        </td>
                        <td>
                            <input class="form-control" type="date" name="tarikh_disahkan" id="tarikh_disahkan" value="<?= $row->tarikh_disahkan ?>">
                        </td>
                    </tr>
                    <tr>
                        <td colspan="3">
                           <?= $row->kategori ?>
                        </td>
                    </tr>
                </table>
            </div>

		</div><br>
				<a class="btn btn-danger">Kembali</a>

                <?php if ($row->tarikh_disahkan == "0000-00-00"): ?>

                        <input name="sah" type="submit" class="btn btn-primary float-end"  value="Simpan">

                <?php elseif ($row->kategori == "Tindakan Sektor W" && $row->tarikh_disahkan != "0000-00-00" && $row->tarikh_hantar_dari_s == "0000-00-00"):?>

                        <input name="hantar" type="submit" class="btn btn-primary float-end mx-2" value="Hantar">
                		<input name="sah" type="submit" class="btn btn-primary float-end" value="Simpan">

                <?php endif; ?>
		</form>

		<?php endif;?>
	</div>
<script type="text/javascript">

       let dtFrom = document.querySelector('#tarikh_disemak').value;

       tarikh_disahkan.min = new Date(dtFrom).toISOString().split("T")[0];

</script>
<?php $this->view('includes/footer')?>
