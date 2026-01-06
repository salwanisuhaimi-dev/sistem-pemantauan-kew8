<?php $this->view('includes/header')?>
<?php $this->view('includes/nav')?>
<title>Tatapan Profil</title>
<div class="container-fluid p-4 shadow mx-auto" style="margin-top: 100px; max-width: 600px">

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

    <!-- Container for Profile Card and Color Options -->
    <div class="container mt-4">
        <div class="row">
            <!-- Profile Card -->
            <div class="col-12 col-md-6">
                <div class="card profile-card">
                    <div class="card-body text-center">
                        <h3 class="card-title">MyProfile</h3>
                        <p class="card-text">Warna sebelum:</p>
                        <div class="color-preview p-4" style="background-color: <?= $data->color?>">
                        </div>
                        <small>** Warna akan bertukar pada sesi log masuk seterusnya.</small>
                    </div>
                </div>
            </div>

            <!-- Form to change colors -->
            <div class="col-12 col-md-6">
              <form method="post">
                  <div class="form-group">
                      <label for="color">Pilih Warna untuk tukar:</label>
                      <input type="color" class="form-control my-2" id="color" name="color" value="<?php echo $color; ?>">
                  </div>
                  <a href="<?= ROOT ?>/home" class="btn btn-danger btn-block my-2">Kembali</a>
                  <input type="submit" class="btn btn-primary btn-block my-2" value="Simpan">
              </form>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.3/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

    <script>
        // JavaScript to update live preview without page refresh
            document.getElementById('color').addEventListener('input', function() {
            document.querySelector('#header').style.backgroundColor = this.value;
            document.querySelector('#nav-bar').style.backgroundColor = this.value;
        });
    </script>
<?php $this->view('includes/footer')?>
