
<tr>
  <th rowspan="2">Tempoh (Hari)</th>
    <td class="fw-semibold text-secondary">
        Tarikh Dokumen Lengkap ke Tarikh Sedia Kew.8
        (<?= match ((int) $data['row']->module_id) {
            1 => '5 Hari',
            3 => '10 Hari',
            default => '14 Hari',
        } ?>)
    </td>
  <td class="fw-semibold text-secondary">Tarikh Dokumen Lengkap ke Tarikh Sah Kew.8 (7 Hari)</td>
  <td class="fw-semibold text-secondary">HRMIS/BPK</td>
</tr>

<tr>
     <td><input readonly class="form-control" type="text" value="<?= ((int)$data['row']->kpi_5 === 0) ? 'N/A' : $data['row']->kpi_5 ?>"></td>
     <td><input readonly class="form-control" type="text" value="<?= ((int)$data['row']->kpi_3 === 0) ? 'N/A' : $data['row']->kpi_3 ?>"></td>
     <td><input readonly class="form-control" type="text" value="<?= ((int)$data['row']->kpi_4 === 0) ? 'N/A' : $data['row']->kpi_4 ?>"></td>
</tr>
