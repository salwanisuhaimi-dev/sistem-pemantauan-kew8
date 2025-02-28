<title>Transaksi</title>

<style>

	input[readonly] {

		background-color: white !important;

	}
</style>

<div class="container-fluid p-5 shadow bg-white" style="margin-top: 50px">
	<span class="align-middle" style="font-weight: bold; font-size: 20px"><?= $data['module']->name?></span>
	<span class="align-bottom float-end">
		<i class="fa fa-calendar text-primary emphasis"></i><span class="text-primary emphasis"><?php $datetime = new DateTime($data['row']->datetime);$formatDate = $datetime->format('d/m/y');?>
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
					<a class="nav-link active" aria-current="page" class="nav-link" href="#>">Transaksi</a>
			</li>
	</ul>

  <div class="row row-cols-auto mt-3">
    	<div class="col text-secondary pe-0">tagged:</div>
    	<div class="col">
				<div class="p-1 text-primary-emphasis bg-primary-subtle border border-primary-subtle rounded-3">
	 				<?= ucwords($data['row']->submodule)?>
 				</div>
			</div>
    	<div class="col">
				<div class="p-1 text-primary-emphasis bg-primary-subtle border border-primary-subtle rounded-3">
	 				<?=ucwords($data['row']->personnel->name)?>
 				</div>
			</div>
    	<div class="col">
			</div>
  </div>
</div>

<div class="card gap mt-4 col-md-11 mx-auto" style="max-width: 1500px">
	 <div class="card-header">
		 <span>Pegawai</span>
		 <a class="float-end" href="<?= ROOT?>/personnels/edit/<?= $data['row']->id?>/<?= $data['row']->personnel->id?>" style="">
			 <i class="fa fa-edit"></i>
		 </a>
	 </div>
	 <div class="card-body">
		 <table class="table table-borderless">
    	 <tr>
    			<td><span>Nama</span></td>
    			<td>
    				<input readonly class="form-control" type="" name="" value="<?=ucwords($data['row']->personnel->name)?>">
    			</td>
    			<td><span>No Fail</span></td>
    			<td>
    			    <input readonly class="form-control" type="" name="" value="<?=$data['row']->personnel->file_no?>">
    		  </td>
    	 </tr>
    	 <tr>
    			<td><span>Kad Pengenalan</span></td>
    			<td>
    				<input readonly class="form-control" type="" name="" value="<?=$data['row']->personnel->mykad?>">
    			</td>
    			<td><span>Gred</span></td>
    			<td>
    			    <input readonly class="form-control" type="" name="" value="<?= strtoupper($data['row']->personnel->grade->name)?>">
    			</td>
    	</tr>
    	<tr>
    		 <td><span>Bahagian</span></td>
    		 <td>
    			 <input readonly class="form-control" type="" name="" value="<?=ucwords($data['row']->personnel->department->name)?>">
    		 </td>
    		 <td><span>Penempatan</span></td>
    		 <td>
    			 <input readonly class="form-control" type="" value="<?=$data['row']->personnel->penempatan?>">
    		 </td>
    	</tr>
    </table>
	</div>
</div>

<div class="card gap mt-4 col-md-11 mx-auto" style="max-width: 1500px">
	<div class="card-header">
		<span>Kew. 8</span>
		<a class="float-end" style="font-size: 20px" href="<?=ROOT?>/kew8/add/<?= $data['module']->link ?>/<?=$data['row']->id?>">
				<i class="fa fa-add"></i>
		</a>
	</div>
	<br>
	<div class="card-body">
		<?php if($data['files']): ?>
			<?php foreach ($data['files'] as $data['file']): ?>
	      <div class="card">
		      <div class="card-header">
			       <span>Kew. 8</span>
						 <a class="float-end" style="font-size: 20px" href="<?=ROOT?>/kew8/kemaskini/<?= $data['module']->link?>/<?=$data['file']->id?>"><i class="fa fa-edit"></i></a>
				</div>
		    <div class="card-body">
			     <table class="table table-borderless">
				     <colgroup>
					     <col span="3" style="width: 33.33%;">
				     </colgroup>
						 <tr>
					      <th>Penyedia</th><th>Penyemak</th><th>Pengesah</th>
				     </tr>
				     <tr>
					      <td>
						       <input type="text" class="form-control" value="<?= !empty($data['file']->penyedia)?ucwords($data['file']->penyedia->name):'';?>" readonly>
					      </td>
					      <td>
						       <input type="text" class="form-control" value="<?= !empty($data['file']->penyemak)?ucwords($data['file']->penyemak->name):'';?>" readonly>
					      </td>
					      <td>
						       <input type="text" class="form-control" value="<?= !empty($data['file']->pengesah)?ucwords($data['file']->pengesah->name):'';?>" readonly>
					      </td>
				     </tr>
				     <tr>
					      <th>Tarikh Disediakan</th><th>Tarikh Disemak</th><th>Tarikh Disahkan</th>
				     </tr>
				     <tr>
					      <td>
                   <input type="text" class="form-control" value="<?= $data['file']->tarikh_disediakan!="0000-00-00"?get_date($data['file']->tarikh_disediakan):'';?>" readonly>
                </td>
                <td>
                   <input type="text" class="form-control" value="<?= $data['file']->tarikh_disemak!="0000-00-00"?get_date($data['file']->tarikh_disemak):'';?>" readonly>
                </td>
                <td>
                   <input type="text" class="form-control" value="<?= $data['file']->tarikh_disahkan!="0000-00-00"?get_date($data['file']->tarikh_disahkan):'';?>" readonly>
                </td>
				    </tr>

			<?php if ($data['file']->kategori == "Tindakan Sektor W"): ?>

						<tr>
							 <th>Tarikh Hantar Dari S</th><th>Tarikh Terima Kewangan</th><th>Tarikh Agihan Fail</th>
						</tr>
						<tr>
							 <td>
                  <input type="text" class="form-control" value="<?= $data['file']->tarikh_hantar_dari_s!="0000-00-00"?get_date($data['file']->tarikh_hantar_dari_s):'';?>" readonly>
               </td>
               <td>
                 <input type="text" class="form-control" value="<?= $data['file']->tarikh_terima_kewangan!="0000-00-00"?get_date($data['file']->tarikh_terima_kewangan):'';?>" readonly>
               </td>
               <td>
                 <input type="text" class="form-control" value="<?= $data['file']->tarikh_agihan_fail!="0000-00-00"?get_date($data['file']->tarikh_agihan_fail):'';?>" readonly>
               </td>
						</tr>
            <tr>
								<th>PIC Sektor W</th><th>Tindakan Unit Gaji</th><th><?= $data['file']->kuiri > 0?'Tarikh Kuiri':'Tarikh Selesai Proses'?></th>
						</tr>
						<tr>
								<td>
									<input type="text" class="form-control" value="<?= !empty($data['file']->pic_sektor_w)?ucwords($data['file']->pic_sektor_w->name):'';?>" readonly>
								</td>
								<td>
                   <input type="text" class="form-control" value="<?= $data['file']->kuiri > 0?'Kuiri':''?>" readonly>
							  </td>
							  <td>

								<?php if ($data['file']->kuiri > 0): ?>
										<input type="text" class="form-control" value="<?= $data['file']->tarikh_kuiri!="0000-00-00"?get_date($data['file']->tarikh_kuiri):'';?>" readonly>
								<?php else: ?>
										<input type="text" class="form-control" value="<?= $data['file']->tarikh_selesai_proses!="0000-00-00"?get_date($data['file']->tarikh_selesai_proses):'';?>" readonly>
								<?php endif; ?>

							 </td>

						</tr>
						<tr>
								<th></th>
						</tr>
								<?php if ($data['file']->kuiri > 0): ?>
									<tr>
											<th colspan="3">Catatan: </th>
									</tr>
									<tr>
											<td colspan="3" style="text-transform: uppercase;">
												<div class="alert alert-danger">
													<?= $data['file']->catatan?>
												</div>
											</td>
								  </tr>
						    <?php else: ?>
									<tr>
											<th>Tarikh Kembali Fail</th><th>Bulan Larian Gaji</th>
									</tr>
									<tr>
										<td>
											<input type="text" class="form-control" value="<?= $data['file']->tarikh_kembali_fail!="0000-00-00"?get_date($data['file']->tarikh_kembali_fail):'';?>" readonly>
                    </td>
										<td>
											<input type="text" class="form-control" value="<?= $data['file']->bulan_larian_gaji?get_month($data['file']->bulan_larian_gaji):''; ?>" readonly>
										</td>
									</tr>
							  <?php endif; ?>
			<?php endif;?>

					</table>
				</div>
			</div><br>

		<?php endforeach; ?>
	<?php else: ?>
			<center>Tiada</center>
	<?php endif; ?>
	</div>
</div>
