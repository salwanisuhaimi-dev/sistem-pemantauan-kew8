<title>Peti Mel</title>
<?php $this->view('includes/nav')?>

<style type="text/css">
  a {
    text-decoration: none;
    color: #000;
  }
</style>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<link rel="stylesheet" type="text/css" href="<?=ASSETS?>/mailbox.css">

<div class="container" style="max-width: 1750px;">
    <div class="mail-box">
        <aside class="lg-side">
            <div class="inbox-head" style="margin-top:100px">
                <h3>Peti Mel</h3>
            </div>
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
                               <i class=" fa fa-refresh"></i>
                            </a>
                        </div>
                        <div class="btn-group hidden-phone">
                            <input type="submit" name="delete" class="btn btn-danger" value="Padam">
                        </div>
                        <?php $pager->mail() ?>
                   </div>
                           <table class="table table-inbox table-hover">
                              <tbody>
                              <?php if(!empty($mails)):?>
                                  <?php foreach ($mails as $row):?>
                                      <tr>
                                              <td class="inbox-small-cells">
                                                  <input type="checkbox" class="mail-checkbox" value="" name="checkbox[]">
                                              </td>
                                              <td class="view-message dont-show">
                                                <?= $row['user_name'] ?>
                                              </td>
                                              <td class="view-message">
                                                  <a href="<?= ROOT ?>/mails/content/">
                                                      <?= "{$row['module_name']}: {$row['file_no']} {$row['personnel_name']} - {$row['post']}" ?>
                                                  </a>
                                              </td>
                                              <td class="view-message text-right">
                                                  <a href="<?= ROOT ?>/mails/content/>">
                                                  </a>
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
