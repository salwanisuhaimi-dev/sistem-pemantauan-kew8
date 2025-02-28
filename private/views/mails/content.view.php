<?php $this->view('includes/header')?>
<?php $this->view('includes/nav')?>

<link rel="stylesheet" type="text/css" href="<?=ASSETS?>/mailbox.css">

<main style="margin-top: 100px;">
	<div class="container" style="max-width: 1750px;">
		<div class="mail-box">
			<div class="inbox-body">
				<div class="mail-option">
					<div class="btn-group">
                		<a data-original-title="Back" data-placement="top" data-toggle="dropdown" href="<?= ROOT?>/mails" class="btn mini tooltips">
                    		<i class=" fa fa-arrow-left"></i>
                 		</a>
            		</div>
            		<div class="btn-group">
                		<a data-original-title="Refresh" data-placement="top" data-toggle="dropdown" href="<?= ROOT?>/mails/content/<?= $row->id?>" class="btn mini tooltips">
                    		<i class=" fa fa-refresh"></i>
                 		</a>
            		</div>
            		<div class="btn-group hidden-phone">
            			<a data-original-title="Refresh" data-placement="top" data-toggle="dropdown" href="<?= ROOT?>/mails/delete/<?= $row->id?>" class="btn mini tooltips">
                    		<span>Padam</span>
                 		</a>
                 		
            		</div>
                </div>
                <div class="card">
                	<div class="card-header">
                		<i class="fa fa-user-circle"></i><b class="p-2"><?= ucwords($row->user->name)?></b>
                		<h6 class="card-subtitle mb-2 mx-3 text-body-secondary p-2"><?= $row->user->email?></h6>
                	</div>
                	<div class="card-body">
                		<span><?= $row->kew8->transaction->module->name ?>:</span> 
                		<span><?= $row->kew8->transaction->submodule?></span><br>
                		<span><?= $row->kew8->transaction->personnel->file_no ?></span>
                		<span><?= ucwords($row->kew8->transaction->personnel->name) ?></span>  
                		<br><br>
                		<span><?= $row->post?></span>
                		<a href="<?= ROOT ?>/transactions/display/<?= $row->kew8->transaction->id ?>/<?= $row->kew8->transaction->module->link ?>"><i class="fa-solid fa-arrow-up-right-from-square"></i></a>
                	</div>
                	<div class="card-footer">
                		<small><?= substr($row->datetime, 8, 2) ?>&nbsp;<?php echo date("M", strtotime($row->datetime)); ?></small>
                	</div>
                </div>           
            </div>
    	</div>
	</div>
</main>

<?php $this->view('includes/footer')?>