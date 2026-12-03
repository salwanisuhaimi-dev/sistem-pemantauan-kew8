<div class="card gap my-3 col-md-11 mx-auto" style="max-width: 1500px">

    <!-- Display Error Message if exists -->
    <?php if (!empty($_SESSION['error_msg'])): ?>
        <div class="alert alert-danger m-3">
            <?= $_SESSION['error_msg']; ?>
            <?php unset($_SESSION['error_msg']); // Clear after showing ?>
        </div>
    <?php endif; ?>

    <!-- Display Success Message if exists -->
    <?php if (!empty($_SESSION['success_msg'])): ?>
        <div class="alert alert-success m-3">
            <?= $_SESSION['success_msg']; ?>
            <?php unset($_SESSION['success_msg']); ?>
        </div>
    <?php endif; ?>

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
                           min="<?= $data['tarikh_kembali_fail'] ?? '' ?>"
                           value="<?= $data['row']->tarikh_bpk ?>"
                           <?= Auth::getUser_id() === $data['row']->user_id ? '' : 'disabled' ?>>
                </td>
                <td>
                    <input class="form-control" type="date" name="tarikh_hrmis" id="input_hrmis"
                           min="<?= $data['tarikh_kembali_fail'] ?? '' ?>"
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
                    <input type="submit" class="btn btn-primary mx-2" value="Simpan" <?= Auth::getUser_id() === $data['row']->user_id ? '' : 'disabled' ?>>
                </td>
                <td></td>
            </tr>
        </form>
    </table>
</div>
