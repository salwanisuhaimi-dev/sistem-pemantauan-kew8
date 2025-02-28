<?php $this->view('includes/header')?>
<?php $this->view('includes/nav')?>


		<?php if(isset($rows) && $rows):?>
				<?php foreach ($rows as $row): ?>
					<?php	if(count($_POST) > 0): ?>
	<div class="offcanvas modal d-block p-1" style="background-color: #000000ab; visibility: visible;"tabindex="-1" id="staticBackdrop" role="dialog">
		<div class="modal-dialog">
    		<div class="modal-content">

     		<div class="modal-body">
     			Disimpan
      		</div>
      		<div class="modal-footer">
				<a href="<?= ROOT?>/transactions/display/<?= $row->transaction->id?>/<?= $module->link ?>" class="btn btn-secondary">Tutup</a>
      		</div>
    		</div>
  		</div>
    </div>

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
	<div class="container-fluid p-4 shadow mx-auto mt-2" style="max-width: 1500px">
					    <form method="post" name="Form" onsubmit="return validateForm()">
							<div class="card">
								<div class="card-header">
								Kew. 8
								</div>
								<?php if (!empty($row->submodule)):?>
                <div class="card-header" style="background-color: #ffffff">
                    <span><?= $row->submodule?></span>
                </div>
            <?php endif; ?>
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
                      	<input type="date" class="form-control" disabled value="<?= $row->tarikh_disemak?>">
                      </td>
                      <td>
                      	<input type="date" class="form-control" disabled value="<?= $row->tarikh_disahkan?>">
                      </td>
                  </tr>
                  <tr>
                  		<th>Tarikh Hantar Dari S</th>
                  		<th></th>
                  		<th></th>
                  </tr>
                  <tr>
                  	  <td>
                      	<input type="date" class="form-control" disabled value="<?= $row->tarikh_hantar_dari_s?>">
                      </td>
                      <td></td>
                      <td></td>
                  </tr>

							  </table>
							</div><br>

							<div class="card">
								<table class="table table-borderless">
									<tbody>
										<colgroup>
											<col span="3" style="width: 33.33%">
										</colgroup>
										<tr>
											<th>Tarikh Terima Kewangan</th>
											<th>Pembantu Tadbir (Kewangan)</th>
											<th>Tarikh Agihan Fail</th>
										</tr>
										<tr>
											<td>
												<input type="date" class="form-control" name="tarikh_terima_kewangan" value="<?= $row->tarikh_terima_kewangan?>" min="<?= $row->tarikh_hantar_dari_s?>" id="tarikh_terima_kewangan">
											</td>
											<td>
													<select class="form-select" name="pic_sektor_w_id" id="pic_sektor_w_id" style="text-transform: capitalize;">
														  <?php if (!empty($row->pic_sektor_w)):?>
														  				<option hidden value="<?= $row->pic_sektor_w->user_id ?>"><?= ucwords($row->pic_sektor_w->name) ?></option>
                          		<?php endif; ?>
                              <option value="">Pilih...</option>
                                <?php foreach ($pic_sektor_w as $pic_sektor_w):?>
  				    		            <option style="text-transform: capitalize;" <?=get_select('pic_sektor_w',$pic_sektor_w->name)?> value="<?= $pic_sektor_w->user_id ?>">[<?= $pic_sektor_w->position->short?>]&nbsp;<?= $pic_sektor_w->name ?></option>
						                    <?php endforeach;?>
                          </select>
											</td>
											<td>
												 <input type="date" class="form-control" name="tarikh_agihan_fail" value="<?= $row->tarikh_agihan_fail?>" id="tarikh_agihan_fail">
											</td>
										</tr>
									</tbody>
								</table>
							</div><br>
							<a class="btn btn-danger" href="<?= ROOT?>/transactions/display/<?= $row->transaction->id ?>/<?= $module->link ?>">Kembali</a>
							<input type="submit" class="btn btn-primary float-end" value="Simpan"><br>
						</form>

				<?php endforeach;?>
		<?php endif;?>
	</div>

<script>


function validateForm() {
  var pic_sektor_w_id = document.forms["Form"]["pic_sektor_w_id"].value;
  var tarikh_agihan_fail = document.forms["Form"]["tarikh_agihan_fail"].value;

  if(pic_sektor_w_id != "") {
  		if (tarikh_agihan_fail == "") {
  			alert("Sila lengkapkan Tarikh Agihan Fail");
  		return false;
  		}
  }
  else{
  	if (tarikh_agihan_fail != "") {
  			alert("Sila pilih Pembantu Tadbir (Kewangan)");
  		return false;
  		}
  }

}



document.querySelector('#tarikh_terima_kewangan').onchange = function(){
     let dtFrom = document.querySelector('#tarikh_terima_kewangan').value;

     tarikh_agihan_fail.min = new Date(dtFrom).toISOString().split("T")[0];
};

let dtFrom = document.querySelector('#tarikh_terima_kewangan').value;

tarikh_agihan_fail.min = new Date(dtFrom).toISOString().split("T")[0];

</script>
<?php $this->view('includes/footer') ?>
