<?php $this->view('includes/header')?>
<div class="offcanvas modal d-block p-1" style="background-color: #000000ab; visibility: visible;"tabindex="-1" id="staticBackdrop" role="dialog">
		<div class="modal-dialog">
    		<div class="modal-content">
						<div class="modal-body">
     						Access denied!
      			</div>
      			<div class="modal-footer">
								<button class="btn btn-secondary" onclick="goBack()">Tutup</button>
      			</div>
    		</div>
  		</div>
</div>

<script>
    function goBack() {
        window.history.back();
    }
</script>
