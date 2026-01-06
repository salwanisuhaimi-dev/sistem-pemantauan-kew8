<?php
require_once PRIVATE_PATH . 'controllers/Modules.php';
$module = new Module();
$modules = $module->getAllModules();
$color = Auth::getColor();

$current_path = $_SERVER['REQUEST_URI'];

?>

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

<div class="l-navbar show-sidebar" id="nav-bar">
    <nav class="sidenav" id="sidenav">
        <div>
            <div class="header_toggle" style="padding: 0 1.5rem 1.5rem;">
                <i class='bx bx-x' id="header-toggle" style="cursor:pointer; font-size: 1.5rem; color: #fff;"></i>
            </div>

            <div class="nav_list">
                <div class="nav_section_title">Utama</div>

                <?php if(Auth::is_admin()):?>
                <a href="<?= ROOT?>/admin/home" class="nav_link">
                    <i class="bx bx-toggle-left nav_icon"></i>
                    <span class="nav_name">Tukar ke Admin</span>
                </a>
                <?php endif; ?>

                <a href="<?= ROOT?>/home" class="nav_link <?= str_contains($current_path, '/home') ? 'active' : '' ?>">
                    <i class="bx bx-home nav_icon"></i>
                    <span class="nav_name">Halaman Utama</span>
                </a>

                <div class="nav_section_title">Modul Transaksi</div>

                <?php foreach ($modules as $module): ?>
                    <?php
                        $uri = $_SERVER['REQUEST_URI'];
                        $cleanUri = preg_split('/[?&]/', $uri)[0];
                        $pathParts = preg_split('/[\/]+/', trim($cleanUri, '/'));
                        $matchValues = [(string) $module->link, (string) $module->id];
                        $isActive = count(array_intersect($pathParts, $matchValues)) > 0;
                    ?>

                    <a href="<?=ROOT ?>/transactions/<?= $module->link ?>"
                       class="nav_link <?= $isActive ? 'active' : '' ?>"
                       <?= $module->id > 0 ? '' : 'style="display:none"'; ?>>
                        <i class="<?= $module->icon_link ?> nav_icon"></i>
                        <span class="nav_name"><?= $module->name ?></span>
                    </a>
                <?php endforeach; ?>

                <div class="nav_section_title">Analisa</div>

                <a href="<?=ROOT ?>/reporting" class="nav_link <?= Auth::sector_w() ? 'd-none' : '';?> <?= str_contains($current_path, '/reporting') ? 'active' : '' ?>">
                    <i class='bx bxs-report nav_icon'></i>
                    <span class="nav_name">Pelaporan</span>
                </a>
            </div>
        </div>
    </nav>
</div>

<script type="text/javascript">
document.addEventListener("DOMContentLoaded", function (event) {
    const showNavbar = (toggleId, navId, bodyId) =>
    {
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

    function colorLink(event) {
        linkColor.forEach(link => link.classList.remove('active'));
        this.classList.add('active');
    }

    linkColor.forEach(link => link.addEventListener('click', colorLink));

});
</script>

 <?php $this->view('includes/footer')?>
