<div class="card gap my-3 col-md-11 mx-auto" style="max-width: 1500px">

<table class="table" style="max-width: 1500px">
    <form method="post" action="<?= ROOT ?>/transactions/record/<?= $data['row']->id ?>">
        <tr>
            <th rowspan="2">Tarikh</th>
            <th>BPK</th>
            <th>HRMIS</th>
        </tr>
        <tr>
            <td>
                <input class="form-control" type="date" name="tarikh_bpk"
                       value="<?= $data['row']->tarikh_bpk ?>"
                       <?= Auth::getUser_id() === $data['row']->user_id?'':'disabled' ?>>
            </td>
            <td>
                <input class="form-control" type="date" name="tarikh_hrmis" id="input_hrmis"
                       value="<?= $data['row']->tarikh_hrmis ?>"
                       <?= (Auth::getUser_id() !== $data['row']->user_id || $data['row']->hrmis > 0) ? 'disabled' : '' ?>>

                <div class="form-check mt-2">
                    <input class="form-check-input" type="checkbox" value="1" id="checkHrmis" name="hrmis"
                           <?= $data['row']->hrmis > 0 ? 'checked' : '' ?>
                           <?= Auth::getUser_id() === $data['row']->user_id ? '' : 'disabled' ?>
                           onclick="toggleHrmis(this)">
                    <label class="form-check-label" for="checkHrmis">
                        Tidak Berkaitan
                    </label>
                </div>
            </td>
        </tr>
        <tr>
            <th>Tempoh Selesai (Hari)</th>
            <td colspan="2"><input readonly class="form-control bg-light" type="text" value="<?= $data['row']->kpi_4 ?>"></td>
        </tr>
        <tr>
            <td></td>
            <td class="text-center">
                <input type="submit" class="btn btn-primary mx-2" value="Simpan" <?= Auth::getUser_id() === $data['row']->user_id?'':'disabled' ?>>
            </td>
            <td></td>
        </tr>
    </form>
</table>
</div>

<script>
function toggleHrmis(checkbox) {
    var dateInput = document.getElementById('input_hrmis');
    if (checkbox.checked) {
        dateInput.disabled = true;
        dateInput.value = ""; // Padam tarikh jika ditanda 'Tidak Berkaitan'
    } else {
        dateInput.disabled = false;
    }
}
</script>
