<br>
<div class="card gap my-3 col-md-11 mx-auto" style="max-width: 1500px">
     <div class="card-header">
	       <span>HRMIS/ BPK</spam>
	       <?php if($data['row']->user_id == Auth::getUser_id()): ?>
	     	 <a class="float-end" style="font-size: 20px" href="<?=ROOT?>/transactions/record/<?=$data['module']->link?>/<?=$data['row']->id?>">
		        <i class="fa fa-edit"></i>
		     </a>
	       <?php endif; ?>
     </div>
     <div class="card-body">
     	<table class="table">
  	     <tr>
    	       <th rowspan="2">Tarikh</th>
    	       <td>HRMIS</td>
    	       <td>BPK</td>
  	     </tr>
  	     <tr>
    	       <td>
		             <input readonly class="form-control" type="text" value="<?= $data['row']->tarikh_hrmis!="0000-00-00"?get_date($data['row']->tarikh_hrmis):'';?>">
    	       </td>
    	       <td>
		             <input readonly class="form-control" type="text" value="<?= $data['row']->tarikh_bpk!="0000-00-00"?get_date($data['row']->tarikh_bpk):'';?>">
    	       </td>
  	     </tr>
  	     <tr>
    	       <th>Tempoh Selesai (Hari)</th>
    	       <td><input readonly class="form-control" type="text" value="<?= $data['row']->kpi_4 ?>"></td>
    	    </tr>
	     </table>
     </div>
</div>
