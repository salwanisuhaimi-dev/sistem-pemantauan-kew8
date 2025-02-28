
<?php $this->view('includes/header')?>
<?php $this->view('includes/alt_nav')?>
<?php if($row):?>
		<div class="card-group justify-content-center">
 			<div class="offcanvas modal d-block p-1" style="background-color: #000000ab; visibility: visible;"tabindex="-1" id="staticBackdrop" role="dialog">
			    <div class="modal-dialog">
    				<div class="modal-content">
    					<form method="post">
     						<div class="modal-body">
     							<span>Padam "<?= $row->id?>" dari <?= $link ?>s?</span>
      						</div>
      						<div class="modal-footer">
								<input class="btn btn-danger float-end" type="submit" value="Padam">
                                    <input type="hidden" name="id">
			 					<a href="<?=ROOT?>/admin/<?= $link ?>">
			 						<input class="btn btn-success" type="button" value="Kembali">
			 					</a>		
      						</div>
      					</form>
    				</div>
  				</div>
    		</div>
			
		</div>
	<?php endif; ?>
 
<?php $this->view('includes/footer')?>














						