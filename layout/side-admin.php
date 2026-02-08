<!-- Mobile Top Bar -->
<div class="top-bar-mobile d-md-none">
    <div class="d-flex align-items-center">
        <i class="bi bi-book-half me-2 text-primary fs-4"></i>
        <span class="fw-bold h6 mb-0">Perpus<span class="text-white-50">Admin</span></span>
    </div>
    <button class="btn btn-link text-white p-0 fs-3" id="sidebarToggle">
        <i class="bi bi-list"></i>
    </button>
</div>

<!-- Sidebar Overlay -->
<div class="sidebar-overlay" id="sidebarOverlay"></div>

<div class="col-md-3 col-lg-2 sidebar border-end" id="sidebarMenu">
    <div class="position-sticky pt-4" style="top: 0; height: 100vh; overflow-y: auto;">

        <div class="px-4 mb-4 text-white d-none d-md-block">
            <h5 class="fw-bold mb-1" style="font-family: 'Outfit', sans-serif; letter-spacing: 0.5px;">
                <i class="bi bi-book-half me-2 text-primary"></i> Perpus<span class="text-white-50">Admin</span>
            </h5>
            <small class="text-white-50" style="font-size: 0.75rem; letter-spacing: 1px;">MANAGEMENT PANEL</small>
        </div>

        <ul class="nav flex-column px-2">
            <!-- Section: Dashboard -->
            <li class="nav-item mb-1 text-white-50 px-3 mt-2">
                <small class="fw-bold text-uppercase" style="letter-spacing: 1.5px; font-size: 0.65rem; opacity: 0.7;">Main Menu</small>
            </li>
            <li class="nav-item mb-2">
                <a class="nav-link <?= (strpos($_GET['m'], 'dashboard') !== false) ? 'active' : '' ?>"
                    href="index.php?f=admin&m=dashboard/index">
                    <i class="bi bi-grid-1x2-fill me-3"></i> Dashboard
                </a>
            </li>

            <!-- Section: Master Data -->
            <li class="nav-item mb-1 text-white-50 px-3 mt-3">
                <small class="fw-bold text-uppercase" style="letter-spacing: 1.5px; font-size: 0.65rem; opacity: 0.7;">Data Master</small>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= (strpos($_GET['m'], 'buku') !== false) ? 'active' : '' ?>"
                    href="index.php?f=admin&m=buku/select">
                    <i class="bi bi-journal-text me-3"></i> Kelola Buku
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link <?= (strpos($_GET['m'], 'kategori') !== false) ? 'active' : '' ?>"
                    href="index.php?f=admin&m=kategori/select">
                    <i class="bi bi-tags-fill me-3"></i> Kelola Kategori
                </a>
            </li>

            <li class="nav-item mb-2">
                <a class="nav-link <?= (strpos($_GET['m'], 'anggota') !== false) ? 'active' : '' ?>"
                    href="index.php?f=admin&m=anggota/select">
                    <i class="bi bi-people-fill me-3"></i> Kelola Anggota
                </a>
            </li>

            <!-- Section: Transaksi -->
            <li class="nav-item mb-1 text-white-50 px-3 mt-3">
                <small class="fw-bold text-uppercase" style="letter-spacing: 1.5px; font-size: 0.65rem; opacity: 0.7;">Transaksi</small>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= (strpos($_GET['m'], 'transaksi') !== false) ? 'active' : '' ?>"
                    href="index.php?f=admin&m=transaksi/select">
                    <i class="bi bi-arrow-left-right me-3"></i> Peminjaman
                </a>
            </li>
            
            <li class="nav-item">
                <a class="nav-link <?= (strpos($_GET['m'], 'denda') !== false) ? 'active' : '' ?>"
                    href="index.php?f=admin&m=denda/select">
                    <i class="bi bi-wallet2 me-3"></i> Kelola Denda
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link <?= (strpos($_GET['m'], 'laporan') !== false) ? 'active' : '' ?>"
                    href="index.php?f=admin&m=laporan/select">
                    <i class="bi bi-file-earmark-bar-graph-fill me-3"></i> Laporan
                </a>
            </li>
        </ul>

        <div class="mt-auto pt-4 px-3 pb-4">
            <div class="p-4 rounded-4 text-center shadow-sm" style="background: rgba(255, 255, 255, 0.05); border: 1px solid rgba(255, 255, 255, 0.1); backdrop-filter: blur(10px);">
                <p class="small mb-3 fw-medium text-white opacity-75">Sesi Admin</p>
                <a class="btn btn-sm w-100 rounded-pill text-white fw-bold py-2" href="javascript:void(0)"
                    style="background: rgba(220, 53, 69, 0.2); border: 1px solid rgba(220, 53, 69, 0.4); transition: 0.3s;"
                    onmouseover="this.style.background='rgba(220, 53, 69, 0.8)'; this.style.borderColor='rgba(220, 53, 69, 1)'" 
                    onmouseout="this.style.background='rgba(220, 53, 69, 0.2)'; this.style.borderColor='rgba(220, 53, 69, 0.4)'"
                    onclick="confirmLogout()">
                    <i class="bi bi-power me-2"></i> Logout
                </a>
            </div>
        </div>

    </div>
</div>

<script>
    document.getElementById('sidebarToggle')?.addEventListener('click', function() {
        document.getElementById('sidebarMenu').classList.toggle('show');
        document.getElementById('sidebarOverlay').classList.toggle('show');
    });

    document.getElementById('sidebarOverlay')?.addEventListener('click', function() {
        document.getElementById('sidebarMenu').classList.remove('show');
        this.classList.remove('show');
    });

    function confirmLogout() {
        showConfirm('Anda harus login kembali untuk mengakses perpustakaan.', function () {
            window.location.href = 'auth/logout.php';
        });
    }
</script>
