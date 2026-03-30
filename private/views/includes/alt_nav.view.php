<?php

$color = Auth::getColor();
$current_path = $_SERVER['REQUEST_URI'];

$admin_models = ['Transaksi', 'Personel', 'Mel'];
$settings_models = ['Bahagian', 'Gred', 'Cuti', 'Jawatan', 'Peranan', 'Sektor', 'Unit', 'Modul', 'Submodul'];

?>

<style>
    :root {
        --sidebar-width: 260px;
        --top-nav-height: 60px; /* Adjust ikut ketinggian top nav anda */
    }

    /* Sidebar Base */
    .l-navbar {
        position: fixed;
        top: 0;
        left: 0;
        width: var(--sidebar-width);
        height: 100vh;
        background-color: <?= $color ?>;
        transition: .5s;
        z-index: 1000; /* Sidebar kena paling atas */
    }

    /* Pastikan Top Nav tak kena tutup */
    .header {
        position: fixed;
        top: 0;
        left: var(--sidebar-width); /* Mula selepas sidebar */
        width: calc(100% - var(--sidebar-width));
        height: var(--top-nav-height);
        background-color: <?= $color ?>; /* Atau warna top nav anda */
        z-index: 900;
        transition: .5s;
        display: flex;
        align-items: center;
        padding: 0 2rem;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }

    /* Content Area (Body) */
    #body-pd {
        padding: calc(var(--top-nav-height) + 2rem) 2rem 2rem calc(var(--sidebar-width) + 2rem);
        transition: .5s;
    }

    /* Sidebar List & Links */
    .sidenav {
        height: 100%;
        overflow-y: auto;
        padding: 1rem 0;
        scrollbar-width: none;
    }
    .sidenav::-webkit-scrollbar { width: 0; }

    .nav_link {
        display: flex;
        align-items: center;
        padding: 12px 25px;
        color: rgba(255, 255, 255, 0.7);
        text-decoration: none;
        transition: .3s;
    }

    .nav_link:hover {
        background: rgba(255, 255, 255, 0.1);
        color: #fff;
    }

    .nav_link.active {
        background: #fff;
        color: <?= $color ?> !important;
        font-weight: 600;
        margin-left: 10px;
    }

    .nav_section_title {
        padding: 1.5rem 1.5rem 0.5rem;
        font-size: 0.65rem;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        color: rgba(255, 255, 255, 0.4);
        font-weight: 700;
    }

    /* Dropdown Settings */
    .settings-collapse {
        background: rgba(0, 0, 0, 0.1);
    }
    .settings-collapse .nav_link {
        padding-left: 60px;
        font-size: 0.9rem;
    }

    /* Responsive Logic */
    @media screen and (max-width: 768px) {
        .l-navbar { left: -100%; }
        .header { left: 0; width: 100%; }
        #body-pd { padding-left: 2rem; }
        .show-sidebar { left: 0; }
        .body-pd { padding-left: var(--sidebar-width) !important; }
    }
</style>

<script src="https://unpkg.com/@popperjs/core@2"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<body id="body-pd" class="body-pd">
<?php $this->view('includes/top_nav')?>

<div class="l-navbar show-sidebar" id="nav-bar">
    <nav class="sidenav">
        <div class="nav_list">

            <a href="<?= ROOT ?>/admin/home" class="nav_link <?= str_contains($current_path, '/home') ? 'active' : '' ?>">
                <i class='bx bx-home-circle nav_icon'></i>
                <span class="nav_name">Halaman Utama</span>
            </a>

            <div class="nav_section_title">Pengurusan Utama</div>
            <?php foreach ($admin_models as $model):
                $table = strtolower($model);
                $active = str_contains($current_path, '/' . $table);
            ?>
                <a href="<?= ROOT?>/admin/<?= $table ?>" class="nav_link <?= $active ? 'active' : '' ?>">
                    <i class='bx bx-folder nav_icon'></i>
                    <span class="nav_name"><?= $model ?></span>
                </a>
            <?php endforeach; ?>

            <div class="nav_section_title">Sistem</div>

            <?php
                // Check jika mana-mana sub-menu setting sedang aktif
                $is_settings_active = false;
                foreach($settings_models as $m) {
                    if(str_contains($current_path, '/' . strtolower($m))) $is_settings_active = true;
                }
            ?>

            <a class="nav_link" data-bs-toggle="collapse" href="#settingsDrop" role="button" aria-expanded="<?= $is_settings_active ? 'true' : 'false' ?>">
                <i class='bx bx-cog nav_icon'></i>
                <span class="nav_name">Tetapan Metadata</span>
                <i class='bx bx-chevron-right chevron'></i>
            </a>

            <div class="collapse <?= $is_settings_active ? 'show' : '' ?>" id="settingsDrop">
                <div class="settings-collapse">
                    <?php foreach ($settings_models as $model):
                        $table = strtolower($model);
                    ?>
                        <a href="<?= ROOT?>/admin/<?= $table ?>" class="nav_link <?= str_contains($current_path, '/' . $table) ? 'active' : '' ?>">
                            <span><?= $model ?></span>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>

        </div>
    </nav>
</div>
<script type="text/javascript">
  document.addEventListener("DOMContentLoaded", function (event) {
    const showNavbar = (toggleId, navId, bodyId) => {
        const toggle = document.getElementById(toggleId),
            nav = document.getElementById(navId),
            bodypd = document.getElementById(bodyId);

        // Validate that all variables exist
        if (toggle && nav && bodypd) {
          toggle.addEventListener('click', () => {
              nav.classList.toggle('show-sidebar');
              bodypd.classList.toggle('body-pd');

              // Properly toggle between 'bx-x' and 'bx-menu'
              if (toggle.classList.contains('bx-x')) {
                  toggle.classList.remove('bx-x');
                  toggle.classList.add('bx-menu');
              } else {
                  toggle.classList.remove('bx-menu');
                  toggle.classList.add('bx-x');
              }
          });
        }
    }

    showNavbar('header-toggle', 'nav-bar', 'body-pd');

    /*===== LINK ACTIVE =====*/
    const linkColor = document.querySelectorAll('.nav_link');

    function colorLink() {
        if (linkColor) {
            linkColor.forEach(l => l.classList.remove('active'));
            this.classList.add('active');
        }
    }

    linkColor.forEach(l => l.addEventListener('click', colorLink));
});
</script>
<?php $this->view('includes/footer')?>
