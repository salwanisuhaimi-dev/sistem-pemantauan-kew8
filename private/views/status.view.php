<?php $this->view('includes/header')?>
<?php $this->view('includes/nav')?>

<title>Status</title>

<div class="container-fluid p-5 shadow bg-white" style="margin-top: 50px;">
		<ul class="nav nav-underline">
  			<li class="nav-item">
    				<a class="nav-link" href="<?= ROOT?>/home">Dashboard</a>
  			</li>
  			<li class="nav-item">
    				<a class="nav-link active" aria-current="page" class="nav-link" href="#">Status</a>
  			</li>
		</ul>

</div>

<div class="clearfix"></div>


<div class="container-fluid p-4 shadow mx-auto" style="margin-top: 10px;max-width: 1200px;" >
	<div class="card-group justify-content-center">
		<table class="table table-striped table-bordered">
			<tr>

				<th>Transaksi</th>
				<th>Tarikh</th>
			</tr>


	 	</table>
	</div>
</div>
<?php $this->view('includes/footer')?>
