<?php $this->view('includes/header')?>
<?php $this->view('includes/nav')?>

<div class="container-fluid p-4 shadow mx-auto" style="margin-top: 100px; max-width: 600px">

	<nav aria-label="breadcrumb">
  		<ol class="breadcrumb">
    		<li class="breadcrumb-item"><a href="<?= ROOT?>/home">Halaman Utama</a></li>
    		<li class="breadcrumb-item"><a href="">Tukar Kata Laluan</a></li>
    		    
  		</ol>
	</nav>


	                        <form method="post">
	                        	<center><h4>Tukar Kata Laluan</h4></center><br>
                                <?php if(count($errors) > 0):?>
                                <div class="alert alert-warning alert-dismissible fade show p-1" role="alert">
                                    <strong>Errors:</strong>
                                        <?php foreach($errors as $error):?>
                                            <br><?=$error?>
                                        <?php endforeach;?>
                                        <span  type="button" class="close" data-bs-dismiss="alert" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </span>
                                </div>
                            	<?php endif;?>

                                <?php if(count($messages) > 0):?>
                                <div class="alert alert-primary alert-dismissible fade show p-1" role="alert">
                                    <strong>Mesej:</strong>
                                        <?php foreach($messages as $message):?>
                                            <br><?=$message?>
                                        <?php endforeach;?>
                                        <span  type="button" class="close" data-bs-dismiss="alert" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </span>
                                </div>
                            	<?php endif;?>
                                <div class="input-group mb-3">
                                    <input type="password" class="form-control" placeholder="Masukkan Kata Laluan Baru" value="" name="password1" id="password1" autofocus>
                                    <span class="input-group-text"  onclick="seePassword1()"><i class="fa fa-eye"></i></span>
                                   
                                </div>
                                

                                <div class="input-group mb-3">
                                    <input type="password" class="form-control" placeholder="Sahkan Kata Laluan Baru" value="" name="password2" id="password2">
                                  	<span class="input-group-text"  onclick="seePassword2()"><i class="fa fa-eye"></i></span>
                                </div>
                                <div class="row">
                                    <div class="d-grid gap-2">      
                                        <button class="btn btn-primary">Simpan</button>
                                    </div>
                                </div>
                                <br>
                        </form>
</div>

<script>
function seePassword1() {
  var x = document.getElementById("password1");
  if (x.type === "password") {
    x.type = "text";
  } else {
    x.type = "password";
  }
}

function seePassword2() {
  var x = document.getElementById("password2");
  if (x.type === "password") {
    x.type = "text";
  } else {
    x.type = "password";
  }
}
</script>

<?php $this->view('includes/footer')?>