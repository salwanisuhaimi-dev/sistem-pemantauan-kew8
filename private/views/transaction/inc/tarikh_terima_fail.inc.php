<tr>
    <th rowspan="2">Fail Peribadi</th>
    <td class="fw-semibold text-secondary">Tarikh Terima</td>
    <td></td>
    <?php if (in_array((int) $data['row']->module_id, [1,2,5,6], true)): ?>
        <td></td>
    <?php endif; ?>
</tr>
<tr>
    <td>
      <input readonly class="form-control" type="text" value="<?= $data['row']->tarikh_terima_fail!="0000-00-00"?get_date($data['row']->tarikh_terima_fail):'';?>">
    </td>
    <td></td>
    <?php if (in_array((int) $data['row']->module_id, [1,2,5,6], true)): ?>
        <td></td>
    <?php endif; ?>
</tr
