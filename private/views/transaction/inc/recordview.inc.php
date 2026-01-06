<br>
<div class="card gap my-3 col-md-11 mx-auto" style="max-width: 1500px">
     <div class="card-header">
	       <span>BPK/ HRMIS</span>
     </div>
     <div class="card-body">
     	<table class="table">
  	       <tr>
    	         <th rowspan="2">Tarikh</th>
    	         <th>BPK</th>
    	         <th>HRMIS</th>
  	       </tr>
  	       <tr>
    	        <td>
                  <input class="form-control" type="text" value="<?= get_date($data['row']->tarikh_bpk )?>" readonly>
    	        </td>
    	        <td>
                  <input  class="form-control" type="text" value="<?= $data['row']->tarikh_hrmis === "0000-00-00"?"Tidak Berkaitan":get_date($data['row']->tarikh_hrmis )?>" readonly>
    	        </td>
  	       </tr>
  	       <tr>
    	         <th>Tempoh Selesai (Hari)</th>
    	         <td><input readonly class="form-control" type="text" value="<?= $data['row']->kpi_4 ?>"></td>
    	     </tr>
	     </table>
     </div>
</div>
