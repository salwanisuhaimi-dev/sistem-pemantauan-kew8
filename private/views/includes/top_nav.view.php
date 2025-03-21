    <!-- Header Section -->
    <header class="header" id="header">
        <?php if (!Auth::is_superadmin()): ?>
        <div>
            <form action="<?=ROOT?>/search" method="post">
                <div class="input-group">
                    <span class="btn bg-light-subtle"><i class="fa-solid fa-magnifying-glass"></i></span>
                    <input type="text" class="form-control border border-0" placeholder="Kad Pengenalan" name="mykad">
                    <input type="submit" class="btn btn-secondary" value="Cari">
                </div>
            </form>
        </div>

        <div class="header_img">
            <a href="<?=ROOT?>/mails/">
                <button type="button" class="btn btn-secondary position-relative">
                    <i class="fa fa-bell"></i>
                    <?php if(Auth::unread_mail() > 0): ?>
                        <span class="position-absolute top-0 start-100 translate-middle p-2 bg-danger border border-light rounded-circle">
                        </span>
                    <?php endif; ?>
                </button>
            </a>
        </div>

        <?php endif; ?>

        <div class="nav-item dropdown">
            <a class="nav-link dropdown-toggle text-light" style="text-transform: uppercase" href="#" id="navbarDropdownMenuLink" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="fa fa-user-circle text-white m-2"></i>
            <?= Auth::user()?></a>
            <div class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdownMenuLink">
                <a class="dropdown-item" href="<?=ROOT?>/change_password/<?= Auth::getId()?>">
                  <i class='bx bx-lock-open-alt mx-1'></i>
                  Tukar Kata Laluan
                </a>
                <div class="dropdown-divider"></div>
                <a class="dropdown-item" href="<?=ROOT?>/profile/<?= Auth::getId()?>">
                  <i class="bx bx-cog mx-1"></i>
                  Tatapan Profil
                </a>
                <div class="dropdown-divider"></div>
                <a class="dropdown-item" href="<?=ROOT?>/logout">
                  <i class='bx bx-log-out-circle mx-1'></i>
                  Log Keluar
                </a>
            </div>
        </div>
    </header>
