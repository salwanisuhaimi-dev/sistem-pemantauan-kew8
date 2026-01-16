<?php $this->view('includes/header')?>
<?php $this->view('includes/nav')?>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
<link href="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/js/select2.min.js"></script>
<title>Pegawai - Kemaskini</title>

<div class="container-fluid p-5 shadow bg-white" style="margin-top: 50px">
		<span class="align-middle" style="font-weight: bold; font-size: 20px">Pegawai</span>
		<span class="align-bottom float-end"></span>
		<ul class="nav nav-underline">
				<li class="nav-item">
						<a class="nav-link" href="<?= ROOT?>/home">Dashboard</a>
				</li>
				<li class="nav-item">
						<a class="nav-link" href="<?= ROOT?>/transactions/<?= $data['transaction']->link?>">Senarai Tugasan</a>
				</li>
				<li class="nav-item">
						<a class="nav-link active" aria-current="page" class="nav-link" href="#>">Pegawai</a>
				</li>
		</ul>

  	<div class="row row-cols-auto mt-3">
    		<div class="col text-secondary pe-0">tagged:</div>
    		<div class="col">
						<div class="p-1 text-primary-emphasis bg-primary-subtle border border-primary-subtle rounded-3">
	 							<?= ucwords($data['p_record']->personnel_name)?>
 						</div>
				</div>
    		<div class="col">
						<div class="p-1 text-primary-emphasis bg-primary-subtle border border-primary-subtle rounded-3">
								<?= ucwords($data['p_record']->department_name)?>
						</div>
				</div>
  	</div>
</div>

<div class="container-fluid p-4 shadow mx-auto mt-2" style="max-width: 1500px;">
<?php if ($data): ?>
	<?php if (isset($data['status'])): ?>
	    <div class="offcanvas modal d-block p-1" style="background-color: #000000ab; visibility: visible;" tabindex="-1" role="dialog">
	        <div class="modal-dialog">
	            <div class="modal-content">
	                <div class="modal-body text-center p-4">
	                    <?php if ($data['status'] == 'saved'): ?>
	                        <h4 class="text-success">Berjaya!</h4>
	                        <p>Rekod telah berjaya dikemaskini.</p>
	                    <?php else: ?>
	                        <h4 class="text-info">Tiada Perubahan</h4>
	                        <p>Data yang dihantar adalah sama dengan rekod asal.</p>
	                    <?php endif; ?>
	                </div>
	                <div class="modal-footer">
	                    <a href="<?= ROOT?>/transactions/display/<?= $data['transaction']->id?>/<?= $data['transaction']->link?>" class="btn btn-secondary">Tutup</a>
	                    <?php if ($data['status'] == 'no_change'): ?>
	                        <button type="button" class="btn btn-primary" onclick="document.querySelector('.modal').remove()">Teruskan Edit</button>
	                    <?php endif; ?>
	                </div>
	            </div>
	        </div>
	    </div>
	<?php endif; ?>
			<form method="post" id="editForm">
		 		<div class="card">
						<div class="card-header">
								<span>Kemaskini</span>
	        	</div>
						<div class="card-body">
								<table class="table table-borderless">
					  				<colgroup>
												<col span="4" style="width: 25%">
										</colgroup>
    								<tr>
    										<td><span>Nama</span></td>
    										<td colspan="3">
    												<input class="form-control" type="" name="name" value="<?=ucwords($data['p_record']->personnel_name)?>" style="text-transform: uppercase">
    										</td>
    								</tr>
										<tr>
    		        				<td><span>No Fail</span></td>
    										<td>
    												<div class="input-group mb-3">
    														<span class="input-group-text">JPA(T)</span>
  															<input type="text" class="form-control" maxlength="25" name="file_no" value="<?= substr($data['p_record']->file_no, 6)?>">
														</div>
    		    						</td>
    			        			<td><span>Kad Pengenalan</span></td>
    			        			<td>
    				        				<input class="form-control" maxlength="12" type="text" name="mykad" value="<?=$data['p_record']->mykad?>">
    			        			</td>
    			    		 </tr>
    			    		 <tr>
    			        		 <td><span>Gred</span></td>
    			        		 <td>
    			        				 <select class="form-select" name="grade_id" style="width: 100%">
         					    		 		<option hidden value="<?= $data['p_record']->grade_id ?>"><?=strtoupper($data['p_record']->grade_name)?></option>
  				    		     				<?php foreach ($grades as $grade):?>
  				    		     							<option style="text-transform: uppercase;"  value="<?= $grade->id ?>"><?= strtoupper($grade->name) ?></option>
							     						<?php endforeach;?>
  						    				 </select>
    			        	   </td>
    			        		 <td><span>Jawatan</span></td>
    			        		 <td>
												 <div class="form-check">
  											 		<input class="form-check-input" type="checkbox" value="(Memangku)" name="grade_desc[]" id="checkMemangku" <?php if (in_array("(Memangku)", $selectedOptions)) echo "checked"; ?>>
  													<label class="form-check-label" for="Memangku">
    														Memangku
  													</label>
												</div>
												<div class="form-check">
  													<input class="form-check-input" type="checkbox" value="(KUP)" name="grade_desc[]" id="checkKUP" <?php if (in_array("(KUP)", $selectedOptions)) echo "checked"; ?>>
  													<label class="form-check-label" for="checkChecked">
    														KUP
  													</label>
												</div>
												<div class="form-check">
														<input class="form-check-input" type="checkbox" value="(TBK)" name="grade_desc[]" id="checkTBK" <?php if (in_array("(TBK)", $selectedOptions)) echo "checked"; ?>>
														<label class="form-check-label" for="checkChecked">
																TBK
														</label>
												</div>
												<div class="form-check">
														<input class="form-check-input" type="checkbox" value="(KONTRAK)" name="grade_desc[]" id="checkKONTRAK" <?php if (in_array("(KONTRAK)", $selectedOptions)) echo "checked"; ?>>
														<label class="form-check-label" for="checkChecked">
																KONTRAK
														</label>
												</div>
												<div class="form-check">
														<input class="form-check-input" type="checkbox" value="(KONTRAK INTERIM)" name="grade_desc[]" id="checkKONTRAKINTERIM" <?php if (in_array("(KONTRAK INTERIM)", $selectedOptions)) echo "checked"; ?>>
														<label class="form-check-label" for="checkChecked">
																KONTRAK INTERIM
														</label>
												</div>
    			        		 </td>
    		        	 </tr>
    		        	 <tr>
    			        		 <td><span>Penempatan</span></td>
    		            	 <td>
    			            		 <select class="form-select form-select-lg mb-3" name="penempatan" id="penempatan" style="width: 100%">
    										 	 		 <option hidden value="<?=$data['p_record']->penempatan?>"><?=$data['p_record']->penempatan?></option>
        							 				 <option <?=get_select('penempatan','Hakiki')?> value="Hakiki">Hakiki</option>
        							 				 <option <?=get_select('penempatan','Kumpulan')?> value="Kumpulan">Kumpulan</option>
      								     </select>
    		            	</td>
											<td><span>Bahagian</span></td>
											<td>
													<select style="text-transform: capitalize;width: 100%" class="form-select form-select-lg mb-3" name="department_id">
														 <option hidden value="<?= $data['p_record']->department_id ?>"><?=ucwords($data['p_record']->department_name)?></option>
														 <?php foreach ($departments as $dept):?>
																	 <option style="text-transform: capitalize;" value="<?= $dept->id ?>"><?= strtoupper($dept->name) ?></option>
														 <?php endforeach;?>
													</select>
											</td>
    	    				 </tr>
    					  </table>
    						<input id="submitBtn" class="btn btn-primary float-end" type="submit" value="Simpan" disabled>
			 					<a href="<?= ROOT?>/transactions/display/<?= $data['transaction']->id?>/<?= $data['transaction']->link?>"><button type="button" class="btn btn-danger">Kembali</button></a>
						 </div>
				 </div>
		 </form>
<?php endif; ?>

</div>
<script>
$(document).ready(function () {
    const $form = $('#editForm');
    const $submitBtn = $('#submitBtn');

    // 1. Capture the initial state of the form
    const initialState = $form.serialize();

    // 2. Function to compare current state with initial state
    function checkChanges() {
        const currentState = $form.serialize();
        if (currentState === initialState) {
            $submitBtn.prop('disabled', true);
        } else {
            $submitBtn.prop('disabled', false);
        }
    }

    // 3. Listen for changes on inputs and checkboxes
    $form.on('input change', 'input, select', function() {
        checkChanges();
    });

    // 4. Special listener for Select2 (since it doesn't always trigger standard 'change')
    $('select').select2().on('select2:select select2:unselect', function (e) {
        checkChanges();
    });
});
</script>
<?php $this->view('includes/footer')?>
