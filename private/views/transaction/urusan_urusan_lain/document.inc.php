
<br>
<div class="card gap mt-4 col-md-11 mx-auto" style="max-width: 1500px">
	<div class="card-header">
		<span>DOKUMEN</span>
	<?php if($data['row']->user_id == Auth::getUser_id()): ?>
		<a class="float-end" style="font-size: 20px" href="<?=ROOT?>/transactions/edit/urusan_urusan_lain/<?=$data['row']->id?>">
			<i class="fa fa-edit"></i>
		</a>
	<?php endif; ?>
	</div>
	<div class="card-body">
		<table class="table">
			<colgroup>
					<col span="4" style="width:25%"></col>
			</colgroup>

			<tr>
			    <th>Jenis Urusan</th>
			    <td colspan="3"><input readonly type="text" class="form-control" value="<?= strtoupper($data['row']->submodule)?>">
			    </td>

			</tr>
  			<tr>
    			<th rowspan="2">Surat</th>
    			<td class="fw-semibold text-secondary">Tarikh Surat</td>
    			<td class="fw-semibold text-secondary">Tarikh Terima Surat</td>
    			<td class="fw-semibold text-secondary">Tarikh Kuatkuasa Surat</td>
  			</tr>
  			<tr>
    			<td>
					<input readonly class="form-control" type="text" value="<?= $data['row']->col_1!="0000-00-00"?get_date($data['row']->col_1):'';?>">
    			</td>
    			<td>
					<input readonly class="form-control" type="text" value="<?= $data['row']->col_2!="0000-00-00"?get_date($data['row']->col_2):'';?>">
    			</td>
    			<td>
					<input readonly class="form-control" type="text" value="<?= $data['row']->col_3!="0000-00-00"?get_date($data['row']->col_3):'';?>">
    			</td>
  			</tr>
				<tr>
					<th rowspan="2">Kelulusan</th>
					<td class="fw-semibold text-secondary">Tarikh</td>
					<td></td>
					<td></td>
				</tr>
				<tr>
  			    <td>
  			    	<input readonly class="form-control" type="text" value="<?= $data['row']->col_4!="0000-00-00"?get_date($data['row']->col_4):''?>">
  			    </td>
  			    <td></td>
  			    <td></td>
  			</tr>
				<tr>
					<th>
						Kew.8
					</th>
					<td><input readonly class="form-control" type="text" value="<?= $data['row']->col_9>1?'Tiada':'Ada';?>"></td>
					<td></td>
					<td></td>
				</tr>
				<?php include(views_path('transaction/inc/tarikh_terima_fail'))?>

				<tr>
						<th rowspan="2" class="">Tarikh Dokumen Lengkap</th>
						<td class="fw-semibold text-secondary">Tarikh</td>
						<td></td>
						<td></td>
				</tr>
				<tr>
						<td>
								<input readonly class="form-control" type="text" value="<?= $data['row']->tarikh_dokumen_lengkap!="0000-00-00"?get_date($data['row']->tarikh_dokumen_lengkap):'';?>">
						</td>
						<td></td>
						<td></td>
				</tr>
				<tr>
				  <th rowspan="4">Tempoh</th>
				  <td class="fw-semibold text-secondary">Tarikh Dokumen Lengkap ke Tarikh Kelulusan (14)</td>
				  <td class="fw-semibold text-secondary">Tarikh Dokumen Lengkap ke Tarikh Sedia Kew.8 (14)</td>
				  <td class="fw-semibold text-secondary">Tarikh Dokumen Lengkap ke Tarikh Sah Kew.8 (7)</td>
				</tr>
				<tr>
				  <td>
				    <input readonly class="form-control" type="text" value="<?= ($data['row']->kpi_1 !== null && $data['row']->kpi_1 !== '' && (int)$data['row']->kpi_1 === 0) ? 'N/A' : $data['row']->kpi_1 ?>">
				  </td>
				  <td>
				    <input readonly class="form-control" type="text" value="<?= ($data['row']->kpi_5 !== null && $data['row']->kpi_5 !== '' && (int)$data['row']->kpi_5 === 0) ? 'N/A' : $data['row']->kpi_5 ?>">
				  </td>
				  <td>
				    <?php
				      $kpi3_val = ($data['row']->col_9 == '1')
				          ? (($data['row']->kpi_3 !== null && $data['row']->kpi_3 !== '' && (int)$data['row']->kpi_3 === 0) ? 'N/A' : $data['row']->kpi_3)
				          : "Tidak Berkaitan";
				    ?>
				    <input readonly class="form-control" type="text" value="<?= $kpi3_val ?>">
				  </td>
				</tr>
				<tr>
				  <td class="fw-semibold text-secondary">HRMIS/ BPK</td>
				  <td></td>
				  <td></td>
				</tr>
				<tr>
				  <td>
				    <input readonly class="form-control" type="text" value="<?= ($data['row']->kpi_4 !== null && $data['row']->kpi_4 !== '' && (int)$data['row']->kpi_4 === 0) ? 'N/A' : $data['row']->kpi_4 ?>">
				  </td>
				  <td></td>
				  <td></td>
				</tr>
			</table>
	</div>

</div>
