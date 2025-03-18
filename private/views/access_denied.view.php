<?php $this->view('includes/header')?>
<title>Access Denied</title>
<div class="offcanvas modal d-block p-1" style="background-color: #000000ab; visibility: visible;"tabindex="-1" id="staticBackdrop" role="dialog">
		<div class="modal-dialog">
    		<div class="modal-content">
						<div class="modal-body">
							  <!-- Display the message passed from the controller -->
							  <?php  echo isset($message) && !empty($message) ? $message : 'Access denied!'; ?>
						</div>
      			<div class="modal-footer">
								<button class="btn btn-secondary" onclick="goBack()">Tutup</button>
      			</div>
    		</div>
  		</div>
</div>

<script>
var privatePath = "<?php echo PRIVATE_PATH ?>";
function goBack() {
		if (document.referrer !== '') {
				window.history.back();
		} else {
				window.location.href = privatePath + '/home'; // Redirect to the homepage if no history
		}
}
</script>
