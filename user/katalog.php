<?php 
require_once 'layout/header.php'; 
require_once 'layout/navbar-user.php'; 

// Logic Add to Cart
$swal_script = "";
if (isset($_POST['add_to_cart'])) {
    if (!isset($_SESSION['keranjang'])) {
        $_SESSION['keranjang'] = [];
    }
    $id_buku = $_POST['id_buku'];

    // Validation: Check if book already exists in cart
    if (isset($_SESSION['keranjang'][$id_buku])) {
        $swal_script = "
        <script>
            $(function() {
                showError('Buku ini sudah ada di keranjang. Anda tidak boleh meminjam judul yang sama lebih dari satu!');
            });
        </script>";
    } else {
        // Add to cart with qty 1
        $_SESSION['keranjang'][$id_buku] = 1;
        
        $swal_script = "
        <script>
            $(function() {
                showSuccess('Buku ditambahkan ke keranjang!');
            });
        </script>";
    }
}

// Pagination settings
$limit = 6;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// Search filter
$q = isset($_GET['q']) ? $_GET['q'] : '';
$where = "";
if ($q) {
    $where = " AND (judul LIKE '%$q%' OR penulis LIKE '%$q%' OR kategori LIKE '%$q%')";
}

// Get total for pagination
$total_query = "SELECT COUNT(*) as total FROM buku 
                JOIN kategori ON buku.id_kategori = kategori.id_kategori 
                WHERE 1=1 $where";
$total_data = getOne($total_query);
$total_rows = $total_data['total'];
$total_pages = ceil($total_rows / $limit);

// Fetch books for current page
$buku = getAll("SELECT * FROM buku 
                JOIN kategori ON buku.id_kategori = kategori.id_kategori 
                WHERE 1=1 $where
                ORDER BY id_buku DESC
                LIMIT $limit OFFSET $offset");

// Fetch categories for filter
$all_categories = getAll("SELECT * FROM kategori ORDER BY kategori ASC");
?>



<div class="container-fluid py-3 mb-5" style="max-width: 1000px;">
    
    <div class="sticky-top bg-light pt-2 pb-3" style="top: 0; z-index: 1020; margin-left: -12px; margin-right: -12px; padding-left: 12px; padding-right: 12px;">
        <h5 class="fw-bold mb-3 text-dark">Telusuri Buku</h5>
        
        <form action="" method="GET" id="search-form"> 
            <div class="input-group shadow-sm rounded-pill border overflow-hidden bg-white">
                <span class="input-group-text bg-white border-0 ps-3"><i class="bi bi-search text-muted"></i></span>
                <input type="text" name="q" id="search-input" value="<?= htmlspecialchars($q) ?>" class="form-control border-0 ps-1 py-2" placeholder="Cari judul, penulis, atau kategori..." autocomplete="off">
            </div>
        </form>

        <div class="d-flex overflow-auto mt-3 pb-1 no-scrollbar category-container" style="gap: 8px;">
            <a href="index.php?f=user&m=katalog" class="btn <?= empty($q) ? 'btn-primary' : 'btn-outline-secondary bg-white' ?> btn-sm rounded-pill px-3 categ-btn">Semua</a>
            <?php foreach($all_categories as $cat): ?>
                <a href="index.php?f=user&m=katalog&q=<?= urlencode($cat['kategori']) ?>" 
                   class="btn <?= ($q == $cat['kategori']) ? 'btn-primary' : 'btn-outline-secondary bg-white' ?> btn-sm rounded-pill px-3 categ-btn">
                   <?= htmlspecialchars($cat['kategori']) ?>
                </a>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="row g-3 mt-1" id="book-container">
        
        <?php if (empty($buku)): ?>
            <div class="col-12 text-center py-5">
                <img src="assets/img/empty.svg" alt="Kosong" style="width: 150px; opacity: 0.5;">
                <p class="text-muted mt-3">Buku tidak ditemukan.</p>
            </div>
        <?php else: ?>

            <?php foreach ($buku as $data): ?>
            <div class="col-12 col-md-6">
                <div class="card border border-light shadow-sm rounded-4 p-2 h-100 hover-card bg-white position-relative">
                    <a href="index.php?f=user&m=buku_detail&id=<?= $data['id_buku'] ?>" class="stretched-link"></a>
                    <div class="row g-0 align-items-center h-100">
                        <div class="col-4 col-sm-3">
                            <div style="position: relative; padding-top: 150%; width: 100%;">
                                <img src="uploads/<?= $data['gambar'] ?>" 
                                     class="rounded-3 shadow-sm position-absolute top-0 start-0 w-100 h-100" 
                                     alt="cover" 
                                     style="object-fit: cover;">
                            </div>
                        </div>

                        <div class="col-8 col-sm-9 ps-3">
                            <div class="h-100 d-flex flex-column justify-content-between py-1">
                                <div>
                                    <span class="badge bg-light text-primary border border-primary border-opacity-10 mb-2" style="font-size: 0.6rem; letter-spacing: 0.5px;">
                                        <?= strtoupper($data['kategori']); ?>
                                    </span>
                                    
                                    <h6 class="fw-bold text-dark text-truncate-2 mb-1" style="font-size: 0.95rem; line-height: 1.3;">
                                        <?= $data['judul'] ?>
                                    </h6>
                                    
                                    <p class="text-muted small mb-2" style="font-size: 0.75rem;">
                                        <i class="bi bi-pen me-1"></i><?= $data['penulis'] ?>
                                    </p>
                                </div>

                                <div class="d-flex justify-content-between align-items-end mt-2">
                                    <div class="text-muted small" style="font-size: 0.7rem;">
                                        Stok: <span class="fw-bold text-dark"><?= $data['stok'] ?></span>
                                    </div>
                                    
                                    <div class="position-relative" style="z-index: 2;">
                                        <?php if($data['stok'] > 0): ?>
                                            <form method="POST" class="d-inline">
                                                <input type="hidden" name="id_buku" value="<?= $data['id_buku'] ?>">
                                                <button type="submit" name="add_to_cart" class="btn btn-primary btn-sm rounded-pill px-3 py-1" style="font-size: 0.75rem;">
                                                    <i class="bi bi-cart-plus "></i>Pinjam
                                                </button>
                                            </form>
                                        <?php else: ?>
                                            <button class="btn btn-secondary btn-sm rounded-pill px-3 py-1 disabled" style="font-size: 0.75rem;">
                                                Habis
                                            </button>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>

        <?php endif; ?>
    </div>

    <!-- Pagination -->
    <?php if ($total_pages > 1): ?>
    <nav class="mt-5 mb-4" id="pagination-container">
        <ul class="pagination justify-content-center">
            <li class="page-item <?= ($page <= 1) ? 'disabled' : '' ?>">
                <a class="page-link rounded-circle mx-1 border-0 shadow-sm page-btn" href="index.php?f=user&m=katalog&q=<?= urlencode($q) ?>&page=<?= $page - 1 ?>">
                    <i class="bi bi-chevron-left"></i>
                </a>
            </li>
            
            <?php for($i = 1; $i <= $total_pages; $i++): ?>
                <li class="page-item <?= ($page == $i) ? 'active' : '' ?>">
                    <a class="page-link rounded-circle mx-1 border-0 shadow-sm page-btn" href="index.php?f=user&m=katalog&q=<?= urlencode($q) ?>&page=<?= $i ?>">
                        <?= $i ?>
                    </a>
                </li>
            <?php endfor; ?>

            <li class="page-item <?= ($page >= $total_pages) ? 'disabled' : '' ?>">
                <a class="page-link rounded-circle mx-1 border-0 shadow-sm page-btn" href="index.php?f=user&m=katalog&q=<?= urlencode($q) ?>&page=<?= $page + 1 ?>">
                    <i class="bi bi-chevron-right"></i>
                </a>
            </li>
        </ul>
    </nav>
    <?php endif; ?>
    
    <div style="height: 80px;"></div>

    <!-- Floating Cart Button -->
    <?php if(!empty($_SESSION['keranjang'])): ?>
        <a href="index.php?f=user&m=keranjang" class="btn btn-success position-fixed bottom-0 end-0 m-4 rounded-circle shadow-lg d-flex align-items-center justify-content-center" style="z-index: 1050; width: 60px; height: 60px;">
            <i class="bi bi-cart-fill fs-4 text-white"></i>
            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger border border-light">
                <?= array_sum($_SESSION['keranjang']) ?>
            </span>
        </a>
    <?php endif; ?>

</div>

<?php 
require_once 'layout/footer.php';
echo $swal_script;
?>

<script>
$(function() {
    const searchInput = $('#search-input');
    const bookContainer = $('#book-container');
    const searchForm = $('#search-form');
    let searchTimeout = null;

    function performSearch(url) {
        bookContainer.css('opacity', '0.5');

        fetch(url)
            .then(response => response.text())
            .then(html => {
                const parser = new DOMParser();
                const doc = parser.parseFromString(html, 'text/html');
                
                // Update Book List
                const newContent = doc.querySelector('#book-container').innerHTML;
                bookContainer.html(newContent);
                
                // Update Categories
                const newCategories = doc.querySelector('.category-container').innerHTML;
                $('.category-container').html(newCategories);
                
                // Update Pagination
                const paginationContainer = $('#pagination-container');
                const newPagination = doc.querySelector('#pagination-container');
                if (newPagination) {
                    if (paginationContainer.length) {
                        paginationContainer.replaceWith(newPagination.outerHTML);
                    } else {
                        bookContainer.after(newPagination.outerHTML);
                    }
                } else if (paginationContainer.length) {
                    paginationContainer.remove();
                }

                bookContainer.css('opacity', '1');
                window.history.pushState({}, '', url);
                
                bindEvents();
            })
            .catch(err => {
                console.error('Error fetching data:', err);
                bookContainer.css('opacity', '1');
            });
    }

    function bindEvents() {
        // Category and Pagination buttons
        $('.categ-btn, .page-btn').off('click').on('click', function(e) {
            e.preventDefault();
            const url = $(this).attr('href');
            if (url && url !== '#') {
                const urlParams = new URLSearchParams(url.split('?')[1]);
                if ($(this).hasClass('categ-btn')) {
                    searchInput.val(urlParams.get('q') || '');
                }
                performSearch(url);
            }
        });
    }

    searchInput.on('input', function() {
        const query = $(this).val();
        const url = `index.php?f=user&m=katalog&q=${encodeURIComponent(query)}&page=1`;

        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => {
            performSearch(url);
        }, 300);
    });

    searchForm.on('submit', function(e) {
        e.preventDefault();
        const query = searchInput.val();
        const url = `index.php?f=user&m=katalog&q=${encodeURIComponent(query)}&page=1`;
        performSearch(url);
    });

    bindEvents();
});
</script>