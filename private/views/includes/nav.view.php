<?php $this->view('includes/header');

require_once PRIVATE_PATH . 'controllers/Modules.php';
$module = new Module();
$modules = $module->getAllModules();
?>

<style>
    .nav_list a {
        text-decoration: none;
    }
</style>

<body id="body-pd">
<?php $this->view('includes/top_nav')?>

<!-- Sidebar Section -->
<div class="l-navbar" id="nav-bar">
    <nav class="sidenav">
        <div>
            <div class="header_toggle" style="left: 23px">
                  <i class='bx bx-menu' id="header-toggle"></i>
             </div>

            <!-- Navigation Links -->
            <div class="nav_list">
                <?php if(Auth::is_admin()):?>
                <a href="<?= ROOT?>/admin/home" class="nav_link">
                    <i class="bx bx-toggle-left nav_icon"></i>
                    <span class="nav_name">Tukar ke Admin</span>
                </a>
                <?php endif; ?>
                <a href="<?= ROOT?>/home" class="nav_link">
                    <i class="bx bx-home nav_icon"></i>
                    <span class="nav_name">Halaman Utama</span>
                </a>

                <?php foreach ($modules as $module): ?>
                    <a href="/transactions/<?= $module->link ?>" class="nav_link"
                       <?= $module->id > 0 ? '' : 'style="display:none"'; ?>>
                        <i class="<?= $module->icon_link ?>"></i>
                        <span class="nav_name"><?= $module->name ?></span>
                    </a>
                <?php endforeach; ?>

                <a href="<?= ROOT?>/home" class="nav_link">
                    <i class="bx bx-home nav_icon"></i>
                    <span class="nav_name">Halaman Utama</span>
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
