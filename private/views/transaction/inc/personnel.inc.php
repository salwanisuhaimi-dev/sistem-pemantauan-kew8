<div class="card gap mt-4 col-md-11 mx-auto" style="max-width: 1500px">
	 <div class="card-header">
		 <span>MAKLUMAT PEGAWAI</span>
		 <?php if($data['row']->user_id == Auth::getUser_id()): ?>
			 <a class="float-end" href="<?= ROOT?>/personnelrecords/edit/<?= $data['row']->id?>/<?= $data['row']->pr_id?>" style="">
				 <i class="fa fa-edit"></i>
			 </a>
		 <?php endif; ?>
	 </div>
	 <div class="card-body">
		 <table class="table table-borderless">
    	 <tr>
    			<td><span>Nama</span></td>
    			<td>
    				<input readonly class="form-control" type="" name="" value="<?=ucwords($data['row']->personnel_name)?>">
    			</td>
    			<td><span>No Fail</span></td>
    			<td>
    			    <input readonly class="form-control" type="" name="" value="<?=$data['row']->file_no?>">
    		  </td>
    	 </tr>
    	 <tr>
    			<td><span>Kad Pengenalan</span></td>
    			<td>
    				<input readonly class="form-control" type="" name="" value="<?=$data['row']->mykad?>">
    			</td>
    			<td><span>Gred</span></td>
    			<td>
    			    <input readonly class="form-control" type="" name="" value="<?= strtoupper($data['row']->grade_name)?> <?= $data['row']->grade_desc?>">
    			</td>
    	</tr>
    	<tr>
    		 <td><span>Bahagian</span></td>
    		 <td>
    			 <input readonly class="form-control" type="" name="" value="<?=ucwords($data['row']->department_name)?>">
    		 </td>
    		 <td><span>Penempatan</span></td>
    		 <td>
    			 <input readonly class="form-control" type="" value="<?=$data['row']->penempatan?>">
    		 </td>
    	</tr>
    </table>
	</div>
</div>
