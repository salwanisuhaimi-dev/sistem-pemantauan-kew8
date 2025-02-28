0<?php $this->view('includes/header')?>
<?php $this->view('includes/alt_nav')?>
	
<div class="container-fluid p-4 shadow mx-auto" style="margin-top: 100px;">
	<?php if($row):?>


		<div>
			 <form method="post">
				<table class="table">
					<tr>
						<td>Name</td>
						<td><input type="text" class="form-control" value="<?= $row['field']?>" name="name"></td>
						<td>Type</td>
						<td>
							<input type="text" class="form-control" value="<?= $row['datatype']?>" name="datatype">
						</td>						
					</tr>
				</table>
			 	<input class="btn btn-primary float-end" type="submit" value="Simpan">

			 	<a href="<?=ROOT?>/superadmin/<?= $link ?>">
			 		<input class="btn btn-danger" type="button" value="Kembali">
			 	</a>
			 </form>
			
		</div>
		<?php else: ?>

			<div style="text-align: center;">
				<h4>404</h4>
				<div class="clearfix"></div>
				<br><br>
				<a href="<?=ROOT?>/superadmin/<?= $link ?>">
			 		<input class="btn btn-danger" type="button" value="Kembali">
			 	</a>
		 	</div>
		<?php endif; ?> 
</div>
 
<?php $this->view('includes/footer')?>