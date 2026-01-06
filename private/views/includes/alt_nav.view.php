<?php

$color = Auth::getColor();
$current_path = $_SERVER['REQUEST_URI'];

 ?>

<script src="https://unpkg.com/@popperjs/core@2"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<style>
    /* Main Sidebar styling */
    .l-navbar {
        position: fixed;
        top: 0;
        left: -30%;
        width: 250px;
        height: 100vh;
        background-color: <?= $color ?>;
        padding: .5rem 0 0 0;
        transition: .5s;
        z-index: 100;
        box-shadow: 4px 0 15px rgba(0,0,0,0.15);
    }

    .header, .l-navbar {
      background-color: <?= $color ?>;
    }

    /* The "Invisible" Scrollbar Fix */
    .sidenav {
        height: calc(100% - 60px); /* Leave room for header */
        overflow-y: auto;
        padding-top: 1rem;
        scrollbar-width: none; /* Firefox */
        -ms-overflow-style: none; /* IE/Edge */
    }

    .sidenav::-webkit-scrollbar {
        width: 5px; /* Very thin */
    }

    .sidenav::-webkit-scrollbar-thumb {
        background: rgba(255, 255, 255, 0.2); /* Subtle pill shape */
        border-radius: 10px;
    }

    .sidenav:hover::-webkit-scrollbar-thumb {
        background: rgba(255, 255, 255, 0.4);
    }

    /* Navigation Links */
    .nav_link {
        display: grid;
        grid-template-columns: 20px 1fr;
        align-items: center;
        column-gap: 1.2rem;
        padding: .8rem 1.5rem;
        color: rgba(255, 255, 255, 0.7);
        text-decoration: none;
        transition: all .3s ease;
        margin: 0.2rem 1rem;
        border-radius: 8px;
    }

    .nav_link:hover {
        background-color: rgba(255, 255, 255, 0.1);
        color: #fff;
    }

    .nav_link.active {
        background-color: #fff;
        color: <?= $color ?> !important; /* Text color matches theme background */
        font-weight: 600;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }

    /* Subtitle labels for grouping */
    .nav_section_title {
        padding: 1.5rem 1.5rem .5rem;
        font-size: 0.7rem;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        color: rgba(255, 255, 255, 0.4);
        font-weight: 700;
    }

    /* Media Queries for Medium Screens */
    @media screen and (min-width: 768px) {
        .l-navbar {
            left: 0;
            width: 260px;
        }
        .body-pd {
            padding-left: calc(260px + 1rem);
        }
    }
</style>

<body id="body-pd" class="body-pd">
<?php $this->view('includes/top_nav')?>
<?php
$models = ['Department', 'File', 'Grade', 'Holiday', 'Mail', 'Module',
           'Personnel', 'Position', 'Role', 'Sector', 'Submodule',
           'Transaction', 'Unit', 'User'];

?>

<div class="l-navbar show-sidebar" id="nav-bar">
    <nav class="sidenav" id="sidenav">
        <div>
             <div class="header_toggle" style="left: 23px">
                  <i class='bx bx-x' id="header-toggle"></i>
             </div>
             <div class="nav_list">
                  <?php if (!Auth::is_superadmin()): ?>
                        <a href="<?= ROOT?>/home" class="nav_link">
                            <i class='bx bx-toggle-right nav_icon'></i>
                            <span class="nav_name mx-4 text-white">Tukar ke Dashboard </span>
                        </a>
                 <?php endif; ?>

                <a href="<?= ROOT ?>/admin/home" class="nav_link <?= str_contains($current_path, '/home') ? 'active' : '' ?>">
                     <i class='bx bx-home nav_icon'></i>
                     <span class="nav_name mx-4">Halaman Utama</span>
                </a>

                <a class="nav-link dropdown-toggle text-white mx-2 <?= str_contains($current_path, '/home') ? '' : 'active' ?>" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class='bx bx-grid-alt nav_icon'></i>
                    <span class="nav_name text-white" style="margin-left: 40px">Modul</span>
                </a>
                <ul class="dropdown-menu dropdown-menu-dark mx-5">
                      <?php foreach ($models as $modelName):
                                require_once PRIVATE_PATH . 'models/' . $modelName . '.php';
                                $model = new $modelName();
                                $label = property_exists($model, 'displayName') ? $model->displayName : $modelName;
                                $table = strtolower($modelName);
                      ?>
                          <li><a class="dropdown-item m-2 <?= str_contains($current_path, '/' . urlencode($table)) ? 'active' : '' ?>" href="<?= ROOT?>/admin/<?= urlencode($table)?>"><?= htmlspecialchars($label) ?></a></li>
                      <?php endforeach; ?>
                </ul>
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
