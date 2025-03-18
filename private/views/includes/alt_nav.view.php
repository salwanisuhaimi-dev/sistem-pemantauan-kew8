<?php $color = Auth::getColor();
 ?>
<style>
    .nav_list a {
        text-decoration: none;
    }
    .header, .l-navbar {
      background-color: <?= $color ?>;
    }
</style>

<body id="body-pd">
<?php $this->view('includes/top_nav')?>
<?php
$tables = ['department', 'file', 'grade', 'holiday', 'mail', 'module',
               'personnel', 'position', 'role', 'sector', 'submodule',
               'transaction', 'unit', 'user'];

?>

<div class="l-navbar" id="nav-bar">
    <nav class="sidenav" id="sidenav">
        <div>
             <div class="header_toggle" style="left: 23px">
                  <i class='bx bx-menu nav_icon' id="header-toggle"></i>
             </div>

            <?php if (!Auth::is_superadmin()): ?>

                <!-- Navigation Links -->
                <div class="nav_list">
                    <a href="<?= ROOT?>/home" class="nav_link">
                        <i class='bx bx-toggle-right nav_icon'></i>
                            <span class="nav_name mx-2">Tukar ke Dashboard </span>
                    </a>
                </div>

            <?php endif; ?>

            <div class="nav_list">
                <a href="<?= ROOT ?>/admin/home" class="nav_link">
                     <i class='bx bx-home nav_icon'></i>
                        <span class="nav_name mx-2">Halaman Utama</span>
                </a>
            </div>
  <?php foreach ($tables as $table): ?>
      <div class="nav_list">
          <a href="<?= ROOT ?>/admin/<?= $table ?>" class="nav_link">
              <i class='bx bx-grid-alt nav_icon'></i>
              <span class="nav_name mx-2"><?= ucfirst($table) ?></span>
          </a>
      </div>
   <?php endforeach; ?>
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
