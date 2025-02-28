<?php $this->view('includes/header')?>
<?php $this->view('includes/nav')?>
<title></title>
<div class="container-fluid p-4 shadow mx-auto" style="margin-top: 100px">
	<nav aria-label="breadcrumb">
  		<ol class="breadcrumb">
    		<li class="breadcrumb-item"><a href="<?= ROOT?>/home">Halaman Utama</a></li>
    		<li class="breadcrumb-item"><a href="<?= ROOT?>"><?= $link?></a></li>    		    
  		</ol>
	</nav>

	<div class="clearfix"></div><br>
				
	<div class="card-group justify-content-center">
		<?php if($rows):?>
				<table class="table table-striped table-hover">
					<tr>
						<th>#</th>
						<th>No Fail</th>
						<th>Nama</th>
						<th>Kad Pengenalan</th>
						<th>Gred</th>
						<th>Bahagian</th>
						<th>Penempatan</th>
					</tr>

					<?php foreach ($rows as $row):?>					 
					<tr>
						<td><?= !empty($row->submodule) ? $row->submodule : $row->module->module ;  ?></td>
						<td><?=$row->personnel->file_no?></td>
						<td>
							<a style="text-decoration: none" href="<?=ROOT?>/transactions/display/<?=$row->id?>/<?= $row->module->link?>"><?=strtoupper($row->personnel->name)?></a>
						</td>
						<td><?=$row->personnel->mykad?></td>
          	  			<td><?=strtoupper($row->personnel->grade)?></td>
          	  			<td><?=ucwords($row->personnel->department)?></td>
          	  			<td><?=$row->personnel->penempatan?></td>          
					</tr>
		 			<?php endforeach;?>
		 		</table>
	 	<?php else:?>
   		<div class="col-md-6 offset-md-3"><i>Tiada transaksi</i></div>
	 	<?php endif;?>	 			
	</div>
</div>
<?php $this->view('includes/footer')?>
