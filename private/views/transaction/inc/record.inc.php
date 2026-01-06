<br>
<div class="card gap my-3 col-md-11 mx-auto" style="max-width: 1500px">
     <div class="card-header">
	       <span>BPK/ HRMIS</span>
     </div>
     <div class="card-body">
     	<table class="table">
        <form method="post" action="<?= ROOT ?>/transactions/record/<?= $data['row']->id ?>">
  	       <tr>
    	         <th rowspan="2">Tarikh</th>
    	         <th>BPK</th>
    	         <th>HRMIS</th>
  	       </tr>
  	       <tr>
    	        <td>
                  <input class="form-control" type="date" name="tarikh_bpk" value="<?= $data['row']->tarikh_bpk ?>" <?= Auth::getUser_id() === $data['row']->user_id?'':'disabled' ?>>
    	        </td>
    	        <td>
                  <input  class="form-control" type="date" name="tarikh_hrmis" value="<?= $data['row']->tarikh_hrmis ?>" <?= Auth::getUser_id() === $data['row']->user_id?'':'disabled' ?>>
                  <div class="form-check mt-2">
                      <input class="form-check-input" type="checkbox" value="1" id="checkDefault" name="hrmis" <?= $data['row']->hrmis > 0?'checked':''?> <?= Auth::getUser_id() === $data['row']->user_id?'':'disabled' ?>>
                      <label class="form-check-label" for="checkDefault">
                          Tidak Berkaitan
                      </label>
                  </div>
    	        </td>
  	       </tr>
  	       <tr>
    	         <th>Tempoh Selesai (Hari)</th>
    	         <td><input readonly class="form-control" type="text" value="<?= $data['row']->kpi_4 ?>"></td>
    	     </tr>
           <tr>
             <td></td>
             <td class="text-center">
                <input type="submit" class="btn btn-primary mx-2" value="Simpan" <?= Auth::getUser_id() === $data['row']->user_id?'':'disabled' ?>></td>
             <td>
             </td>
           </tr>
        </form>
	     </table>
     </div>
</div>
