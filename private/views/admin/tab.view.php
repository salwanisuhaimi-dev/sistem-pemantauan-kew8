<nav aria-label="breadcrumb">
  	<ol class="breadcrumb">
    		<li class="breadcrumb-item"><a href="<?= ROOT?>/admin">Halaman Utama</a></li>
    		<li class="breadcrumb-item"><a href="<?= ROOT?>/admin/<?= $link ?>"><?= ucfirst($link)?></a></li>    		    
  	</ol>
</nav>
	  
<table class="table table-borderless">
	  <tr>
	      <td>Table name</td>
	      <td>
	       	  <input type="text" class="form-control bg-light" value="<?= $link?>s" disabled>
	      </td>
	  </tr>
	  <tr>
	      <td>Model</td>
	      <td>
	       		<input type="text" class="form-control bg-light" value="models/<?= ucfirst($link)?>.php" disabled>
	      </td>
	  </tr>
	  <tr>
	      <td>Controller</td>
	      <td>
	       		<input type="text" class="form-control bg-light" value="controllers/<?= ucfirst($link)?>s.php" disabled>
	      </td>
	  </tr>	
</table>
	     
<br><hr>


	       
	
