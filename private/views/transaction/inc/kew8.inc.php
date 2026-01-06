<div class="card gap mt-4 col-md-11 mx-auto" style="max-width: 1500px">
	<div class="card-header">
		<span>Kew. 8</span>
		<?php if($data['row']->user_id == Auth::getUser_id()): ?>
			<a class="float-end" style="font-size: 20px" href="<?=ROOT?>/kew8/add/<?= $data['module']->link ?>/<?=$data['row']->id?>">
					<i class="fa fa-add"></i>
			</a>
		<?php endif; ?>
	</div>
	<br>
	<div class="card-body">
		<?php if($data['files']): ?>
			<?php foreach ($data['files'] as $data['file']):
				$kew8 = new Kew8();
				$link = $kew8->editFile($data['file']->id);
			?>

	      <div class="card">
		      <div class="card-header">
			       <span>Kew. 8</span>
						 <span class="badge text-bg-danger <?= $data['file']->batal > 0 ? '' : 'd-none'; ?>">Batal</span>
						 <a class="float-end" style="font-size: 20px" href="<?= $link?>">
							 	<i class="fa fa-edit"></i>
						 </a>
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
						       <input type="text" class="form-control" value="<?= !empty($data['file']->penyedia_id)?ucwords($data['file']->penyedia_name):'';?>" readonly>
					      </td>
					      <td>
						       <input type="text" class="form-control" value="<?= !empty($data['file']->penyemak_id)?ucwords($data['file']->penyemak_name):'';?>" readonly>
					      </td>
					      <td>
						       <input type="text" class="form-control" value="<?= !empty($data['file']->pengesah_id)?ucwords($data['file']->pengesah_name):'';?>" readonly>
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
							 <th>Tarikh Hantar Dari S Atau X</th><th>Tarikh Terima Kewangan</th><th>Tarikh Agihan Fail</th>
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
								<th>PIC Sektor W</th><th>Kuiri Unit Gaji</th><th><?= $data['file']->kuiri > 0?'Tarikh Kuiri':'Tarikh Selesai Proses'?></th>
						</tr>
						<tr>
								<td>
									<input type="text" class="form-control" value="<?= !empty($data['file']->pic_sektor_w_id)?ucwords($data['file']->pic_sektor_w_name):'';?>" readonly>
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
								<?php if ($data['file']->kuiri > 0 || $data['file']->batal > 0): ?>
									<tr>
											<th colspan="3"><?= $data['file']->batal > 0 ? 'Justifikasi: ' : 'Catatan: '; ?></th>
									</tr>
									<tr>
											<td colspan="3" style="text-transform: uppercase;">
												<div class="alert <?= $data['file']->batal > 0 ? 'alert-warning' : 'alert-danger'; ?>">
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
