<?php $this->view('includes/header')?>
<?php $this->view('includes/nav')?>

<?php include(views_path('kew8/inc/top')); ?>

<?php if($data):?>
    <?php if(count($_POST) > 0): ?>
	         <?php if(isset($_POST['hantar'])):?>
		        <div class="offcanvas modal d-block p-1" style="background-color: #000000ab; visibility: visible;"tabindex="-1" id="staticBackdrop" role="dialog">
		            <div class="modal-dialog">
    		             <div class="modal-content">
     		                 <div class="modal-body">
     			                    Dihantar
      		                  </div>
      		                  <div class="modal-footer">
				                   <a href="<?= ROOT?>/transactions/display/<?= $data['transaction']->id?>/<?= $data['transaction']->link?>" class="btn btn-secondary">Tutup</a>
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
				                    <a href="<?= ROOT?>/kew8/sah/<?= $data['transaction']->link?>/<?= $data['file']->id ?>" class="btn btn-secondary">Tutup</a>
      		                     </div>
    		                  </div>
  		                  </div>
                       </div>
		          <?php endif;?>
    <?php endif;?>

<div class="container-fluid p-4 shadow mx-auto mt-2" style="max-width: 1500px;">

	<form method="post">
		<div class="card">
			<div class="card-header">
				Kew. 8
			</div>
            <?php if (!empty($data['transaction']->submodule)):?>
                <div class="card-header" style="background-color: #ffffff">
                    <span><?= $data['transaction']->submodule?></span>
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
                            <input disabled type="text" class="form-control" value="<?=ucwords($data['file']->penyedia_name)?>">
                        </td>
                        <td>
                            <input disabled type="text" class="form-control" value="<?=ucwords($data['file']->penyemak_name)?>">
                        </td>
                        <td>
                            <input disabled type="text" class="form-control" value="<?=ucwords($data['file']->pengesah_name)?>">
                        </td>
                    </tr>
                    <tr>
                        <th>Tarikh Disediakan</th>
                        <th>Tarikh Disemak</th>
                        <th>Tarikh Disahkan</th>
                    </tr>
                    <tr>
                        <td>
                            <input class="form-control" type="date" disabled value="<?= $data['file']->tarikh_disediakan?>">
                        </td>
                        <td>
                            <input type="date" class="form-control" value="<?= $data['file']->tarikh_disemak?>" disabled >
                            <input hidden type="date" id="tarikh_disemak" class="form-control" id="tarikh_disemak" value="<?= $data['file']->tarikh_disemak?>">
                        </td>
                        <td>
                            <input class="form-control" type="date" name="tarikh_disahkan" id="tarikh_disahkan" value="<?= $data['file']->tarikh_disahkan ?>" min="<?= date('Y-m-d'); ?>">
                        </td>
                    </tr>
                    <tr>
                        <td colspan="3">
                           <?= $data['file']->kategori ?>
                        </td>
                    </tr>
                </table>
            </div>

		</div><br>
				<a class="btn btn-danger" href="<?= ROOT?>/transactions/display/<?= $data['transaction']->id?>/<?= $data['transaction']->link ?>">Kembali</a>

                <?php if ($data['file']->tarikh_disahkan == "0000-00-00"): ?>

                        <input name="sah" type="submit" class="btn btn-primary float-end"  value="Simpan">

                <?php elseif ($data['file']->kategori == "Tindakan Sektor W" && $data['file']->tarikh_disahkan != "0000-00-00" && $data['file']->tarikh_hantar_dari_s == "0000-00-00"):?>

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
