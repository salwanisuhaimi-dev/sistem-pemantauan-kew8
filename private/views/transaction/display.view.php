<?php
$this->view('includes/header');
$this->view('includes/nav');
?>
<title><?= $data['row']->personnel_name ?> - <?= $data['row']->submodule ?></title>
<style>
	input[readonly] {
		background-color: white !important;
	}
</style>
<?php
include(views_path('transaction/inc/top'));
include(views_path('transaction/inc/personnel'));

if (!Auth::sector_w()) {
		// Only include the document view if the user has the required permission
		include(views_path('transaction/' . $data['module']->link . '/document'));
}

include(views_path('transaction/inc/kew8'));

if($data['row']->status === "Belum Rekod")
{
		if (!Auth::sector_w()) {
			include(views_path('transaction/inc/record'));
		}
}

if($data['row']->status === "Selesai")
{
		if (!Auth::sector_w()) {
			 include(views_path('transaction/inc/recordview'));
		}
}

?>
<?php $this->view('includes/footer');?>
