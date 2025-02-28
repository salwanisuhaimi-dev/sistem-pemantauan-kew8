<style>
    .nav_list a {
        text-decoration: none;
    }
</style>

<body id="body-pd">
<?php $this->view('includes/top_nav')?>

<div class="l-navbar" id="nav-bar">
    <nav class="sidenav">
        <div>
             <div class="header_toggle" style="left: 23px">
                  <i class='bx bx-menu nav_icon' id="header-toggle"></i>
             </div>

            <?php if (!Auth::is_superadmin()): ?>
            
                <!-- Navigation Links -->
                <div class="nav_list">
                    <a href="<?= ROOT?>/home" class="nav_link">
                        <i class='bx bx-toggle-right nav_icon'></i>
                            <span class="nav_name">Tukar ke Dashboard </span>
                    </a>
                </div>
            
            <?php endif; ?>

            <div class="nav_list">              
                <a href="<?= ROOT ?>/admin/home" class="nav_link">
                     <i class='bx bx-home nav_icon'></i>
                        <span class="nav_name">Halaman Utama</span>
                </a>
            </div>
            <div class="nav_list">              
                <a href="<?= ROOT ?>/admin/department" class="nav_link">
                     <i class='bx bx-grid-alt nav_icon'></i>
                        <span class="nav_name">Bahagian</span>
                </a>
            </div>
            <div class="nav_list">              
                <a href="<?= ROOT ?>/admin/file" class="nav_link">
                     <i class='bx bx-grid-alt nav_icon'></i>
                        <span class="nav_name">Kew. 8</span>
                </a>
            </div>
            <div class="nav_list">              
                <a href="<?= ROOT ?>/admin/grade" class="nav_link">
                     <i class='bx bx-grid-alt nav_icon'></i>
                        <span class="nav_name">Gred</span>
                </a>
            </div>
            <div class="nav_list">              
                <a href="<?= ROOT ?>/admin/holiday" class="nav_link">
                     <i class='bx bx-grid-alt nav_icon'></i>
                        <span class="nav_name">Kalendar Cuti</span>
                </a>
            </div>
            <div class="nav_list">              
                <a href="<?= ROOT ?>/admin/mail" class="nav_link">
                     <i class='bx bx-grid-alt nav_icon'></i>
                        <span class="nav_name">Mel</span>
                </a>
            </div>
            <div class="nav_list">              
                <a href="<?= ROOT ?>/admin/module" class="nav_link">
                     <i class='bx bx-grid-alt nav_icon'></i>
                        <span class="nav_name">Modul</span>
                </a>
            </div>
            <div class="nav_list">              
                <a href="<?= ROOT ?>/admin/personnel" class="nav_link">
                     <i class='bx bx-grid-alt nav_icon'></i>
                        <span class="nav_name">Pegawai</span>
                </a>
            </div>
            <div class="nav_list">              
                <a href="<?= ROOT ?>/admin/position" class="nav_link">
                     <i class='bx bx-grid-alt nav_icon'></i>
                        <span class="nav_name">Jawatan</span>
                </a>
            </div>
            <div class="nav_list">              
                <a href="<?= ROOT ?>/admin/role" class="nav_link">
                     <i class='bx bx-grid-alt nav_icon'></i>
                        <span class="nav_name">Peranan</span>
                </a>
            </div>
            <div class="nav_list">              
                <a href="<?= ROOT ?>/admin/sector" class="nav_link">
                     <i class='bx bx-grid-alt nav_icon'></i>
                        <span class="nav_name">Sektor</span>
                </a>
            </div>
            <div class="nav_list">              
                <a href="<?= ROOT ?>/admin/submodule" class="nav_link">
                     <i class='bx bx-grid-alt nav_icon'></i>
                        <span class="nav_name">Sub Modul</span>
                </a>
            </div>
            <div class="nav_list">              
                <a href="<?= ROOT ?>/admin/transaction" class="nav_link">
                     <i class='bx bx-grid-alt nav_icon'></i>
                        <span class="nav_name">Transaksi</span>
                </a>
            </div>
            <div class="nav_list">              
                <a href="<?= ROOT ?>/admin/unit" class="nav_link">
                     <i class='bx bx-grid-alt nav_icon'></i>
                        <span class="nav_name">Unit</span>
                </a>
            </div>
            <div class="nav_list">              
                <a href="<?= ROOT ?>/admin/user" class="nav_link">
                     <i class='bx bx-grid-alt nav_icon'></i>
                        <span class="nav_name">Pengguna</span>
                </a>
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
                // show/hide navbar
                nav.classList.toggle('show-sidebar');
                // change icon
                toggle.classList.toggle('bx-x');
                // add/remove padding to body
                bodypd.classList.toggle('body-pd');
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