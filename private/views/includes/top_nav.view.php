<style>
    /* Shift header content when sidebar is open on desktop */
    @media screen and (min-width: 768px) {
        .header {
            padding: 0 3rem 0 calc(260px + 2rem);
        }
    }
    /* Search Bar Styling */
    .input-group {
        background: rgba(255, 255, 255, 0.15); /* Semi-transparent */
        border-radius: 8px;
        overflow: hidden;
        transition: 0.3s;
        border: 1px solid rgba(255, 255, 255, 0.2);
    }

    .input-group:focus-within {
        background: rgba(255, 255, 255, 0.25);
        box-shadow: 0 0 0 3px rgba(255,255,255,0.1);
    }

    .input-group input::placeholder {
        color: rgba(255,255,255,0.7);
    }

    .input-group input {
        background: transparent !important;
        color: #fff !important;
    }

    /* Icon Buttons */
    .header_icons_container {
        display: flex;
        align-items: center;
        gap: 1.5rem;
    }

    .btn-mail {
        background: transparent !important;
        border: none !important;
        font-size: 1.2rem;
        color: rgba(255, 255, 255, 0.8) !important;
        transition: 0.3s;
    }

    .btn-mail:hover {
        color: #fff !important;
        transform: translateY(-2px);
    }

    /* User Dropdown */
    .nav-link.dropdown-toggle {
        font-weight: 500;
        letter-spacing: 0.5px;
        opacity: 0.9;
    }

    .nav-link.dropdown-toggle:hover {
        opacity: 1;
    }

    .dropdown-menu {
        border: none;
        box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        border-radius: 12px;
        padding: 0.5rem;
    }

    .dropdown-item {
        border-radius: 6px;
        padding: 0.6rem 1rem;
        transition: 0.2s;
    }

</style>

<header class="header" id="header">
    <?php if (!Auth::is_superadmin()): ?>
    <div class="d-none d-md-block"> <form action="<?=ROOT?>/search" method="post" style="width: 350px;">
            <div class="input-group">
                <span class="btn text-white opacity-75"><i class="fa-solid fa-magnifying-glass"></i></span>
                <input type="text" class="form-control border-0 shadow-none" placeholder="Carian Pegawai..." name="find">
                <button type="submit" class="btn text-white opacity-75 border-start border-white px-3">Cari</button>
            </div>
        </form>
    </div>
    <?php endif; ?>

    <div class="header_icons_container">

        <?php if (!Auth::is_superadmin()): ?>
        <div class="header_img">
            <a href="<?=ROOT?>/mails/" class="text-decoration-none">
                <button type="button" class="btn btn-mail position-relative">
                    <i class="fa-solid fa-envelope"></i>
                    <?php if(Auth::unread_mail() > 0): ?>
                        <span class="position-absolute top-0 start-100 translate-middle p-1 bg-danger border border-2 border-white rounded-circle" style="margin-top: 5px; margin-left: -5px;">
                        </span>
                    <?php endif; ?>
                </button>
            </a>
        </div>
        <?php endif; ?>

        <div style="width: 1px; height: 25px; background: rgba(255,255,255,0.2);"></div>

        <div class="nav-item dropdown">
            <a class="nav-link dropdown-toggle text-light d-flex align-items-center" href="#" id="navbarDropdownMenuLink" data-bs-toggle="dropdown">
                <i class="fa fa-user-circle fs-4 me-2"></i>
                <span class="d-none d-sm-inline"><?= strtoupper(Auth::user())?></span>
            </a>
            <div class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdownMenuLink">
                <h6 class="dropdown-header text-uppercase small opacity-50">Akaun Saya</h6>

                <a class="dropdown-item" href="<?= ROOT ?>/Manual-KEW8-TRACK.pdf" download="Manual-KEW8-TRACK.pdf">
                    <i class="fa-regular fa-file-pdf me-2 text-danger"></i> Manual Pengguna
                </a>

                <div class="dropdown-divider"></div>

                <a class="dropdown-item" href="<?=ROOT?>/change_password/<?= Auth::getId()?>">
                    <i class='bx bx-lock-open-alt me-2 text-muted'></i> Tukar Kata Laluan
                </a>

                <a class="dropdown-item" href="<?=ROOT?>/profile/<?= Auth::getId()?>">
                    <i class="bx bx-cog me-2 text-muted"></i> Tatapan Profil
                </a>

                <div class="dropdown-divider"></div>

                <a class="dropdown-item text-danger" href="<?=ROOT?>/logout">
                    <i class='bx bx-log-out-circle me-2'></i> Log Keluar
                </a>
            </div>
        </div>
    </div>
</header>
