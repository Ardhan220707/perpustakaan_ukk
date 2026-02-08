<nav class="navbar fixed-bottom navbar-light bg-white border-top shadow-lg py-2">
    <div class="container d-flex justify-content-around text-center">

        <a href="index.php?f=user&m=dashboard"
            class="nav-link p-0 <?= ($_GET['m'] == 'dashboard') ? 'text-primary' : 'text-secondary' ?>">
            <i class="bi bi-house-door fs-4 d-block mb-0"></i>
            <span class="fw-medium" style="font-size: 0.7rem;">Beranda</span>
        </a>

        <a href="index.php?f=user&m=katalog"
            class="nav-link p-0 <?= ($_GET['m'] == 'katalog' || $_GET['m'] == 'buku_detail') ? 'text-primary' : 'text-secondary' ?>">
            <i class="bi bi-grid fs-4 d-block mb-0"></i>
            <span class="fw-medium" style="font-size: 0.7rem;">Katalog</span>
        </a>

        <a href="index.php?f=user&m=pinjaman"
            class="nav-link p-0 <?= ($_GET['m'] == 'pinjaman' || $_GET['m'] == 'pinjaman_detail') ? 'text-primary' : 'text-secondary' ?>">
            <i class="bi bi-book fs-4 d-block mb-0"></i>
            <span class="fw-medium" style="font-size: 0.7rem;">Pinjaman</span>
        </a>

        <a href="index.php?f=user&m=profil"
            class="nav-link p-0 <?= ($_GET['m'] == 'profil' || $_GET['m'] == 'edit_profil') ? 'text-primary' : 'text-secondary' ?>">
            <i class="bi bi-person fs-4 d-block mb-0"></i>
            <span class="fw-medium" style="font-size: 0.7rem;">Profil</span>
        </a>

    </div>
</nav>
