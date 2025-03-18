<?php if($data):?>
			<?php	if(count($_POST) > 0): ?>
						<div class="offcanvas modal d-block p-1" style="background-color: #000000ab; visibility: visible;"tabindex="-1" id="staticBackdrop" role="dialog">
							<div class="modal-dialog">
    							<div class="modal-content">
     								<div class="modal-body">
     									Disimpan
      								</div>
      								<div class="modal-footer">
										<a href="<?= ROOT?>/transactions/display/<?= $data['row']->id?>/<?= $data['module']->link?>" class="btn btn-secondary">Tutup</a>
      								</div>
    							</div>
  							</div>
    					</div>
	      <?php endif;?>
<?php endif;?>
