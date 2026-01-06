
<?php $this->view('includes/header')?>
<?php $this->view('includes/nav')?>
<title>Peti Mel</title>
<style type="text/css">
  a {
    text-decoration: none;
    color: #000;
  }

  .read-mail {
    background-color: #ffffff;
  }

  .unread-mail {
    background-color: #bcd7ff;
    font-weight: 500;
  }

  .btn-outline-black {
  border: 1px solid black;
  color: black;
  background-color: transparent;
  }

</style>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<link rel="stylesheet" type="text/css" href="<?=ASSETS?>/mailbox.css">

<div class="container" style="max-width: 1750px;margin-top:100px">
    <div class="mail-box">
        <aside class="lg-side">
            <div class="inbox-body">
                <form method="post">
                     <div class="mail-option">
                        <div class="chk-all">
                            <input type="checkbox" class="mail-checkbox mail-group-checkbox" id="check_all">
                            <div class="btn-group">
                                <a href="#" class="btn mini all">
                                    <span>&nbsp;Semua</span>
                                </a>
                            </div>
                        </div>
                        <div class="btn-group">
                            <a data-original-title="Refresh" data-placement="top" data-toggle="dropdown" href="<?= ROOT?>/mails" class="btn mini tooltips">
                               <i class="fa fa-refresh"></i>
                            </a>
                        </div>
                        <div class="btn-group hidden-phone">
                            <input type="submit" name="delete" class="btn btn-danger" value="Padam">
                        </div>
                        <div class="btn-group hidden-phone">
                            <input type="submit" name="read" class="btn btn-outline-secondary" value="Mark as Read">
                        </div>
                        <div style="display: inline-block; float:right">
                          <?php $pager->mail() ?>
                        </div>
                        <div class="dropdown m-2" style="display: inline-block;">
                            <button class="btn btn-primary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                Filter status
                            </button>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="<?= ROOT ?>/mails/belum_semak">Belum Semak</a></li>
                                <li><a class="dropdown-item" href="<?= ROOT ?>/mails/belum_hantar">Belum Hantar</a></li>
                                <li><a class="dropdown-item" href="<?= ROOT ?>/mails/dihantar">Dihantar</a></li>
                                <li><a class="dropdown-item" href="<?= ROOT ?>/mails/diterima">Diterima</a></li>
                                <li><a class="dropdown-item" href="<?= ROOT ?>/mails/diagihkan">Diagihkan</a></li>
                                <li><a class="dropdown-item" href="<?= ROOT ?>/mails/belum_rekod">Belum Rekod</a></li>
                                <li><a class="dropdown-item" href="<?= ROOT ?>/mails/selesai">Selesai</a></li>
                                <li><a class="dropdown-item" href="<?= ROOT ?>/mails/kuiri">Kuiri</a></li>
                            </ul>
                          </div>
                    </div>
                           <table class="table table-inbox table-hover">
                              <tbody>
                              <?php if(!empty($mails)):?>
                                  <?php foreach ($mails as $row):?>
                                        <tr class="<?= $row['is_read'] > 0 ? 'read-mail' : 'unread-mail' ?>">
                                              <td class="inbox-small-cells">
                                                  <input type="checkbox" class="mail-checkbox" value="<?= "{$row['id']}" ?>" name="checkbox[]">
                                              </td>
                                              <td class="view-message dont-show">
                                                <?= $row['user_name'] ?>
                                              </td>
                                              <td class="view-message">
                                                  <a href="<?= ROOT ?>/mails/content/<?= "{$row['id']}" ?>">
                                                    <span class="badge text-bg-<?= $row['status_color'] ?>"><?= "{$row['status']}"?></span>

                                                    <?= "{$row['module_name']}: {$row['file_no']} {$row['personnel_name']} - {$row['post']}" ?>
                                                  </a>
                                              </td>
                                              <td class="view-message text-right">
                                                <?= "{$row['datetime']}" ?>
                                              </td>
                                          </tr>
                                  <?php endforeach; ?>
                              <?php else: ?>
                                      <center><i>Tiada</i></center>
                              <?php endif; ?>
                              </tbody>
                          </table>
                  </form>
             </div>
         </aside>
    </div>
</div>

<script>
  $(document).ready(function () {
    $('#check_all').click(function () {
      $('input').prop('checked', this.checked);
    });
  });
</script>
<?php $this->view('includes/footer')?>
