<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Produk - Illumina Store</title>
  <link rel="stylesheet" href="../style.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
</head>
<body>

<header class="navbar">
  <div class="logo">Illumina</div>
  <nav class="nav-menu">
    <a href="index.php">Home</a>
    <a href="produk.php" class="active">Produk</a>
  </nav>
  <div class="nav-right">
    <!-- Form pencarian menggunakan GET -->
    <form method="GET" action="produk.php" id="searchForm">
      <input type="text" name="search" placeholder="Cari produk..." class="search" 
             value="<?php echo htmlspecialchars($_GET['search'] ?? ''); ?>">
    </form>

    <a href="cart.php" class="cart-icon">
      🛒 <span id="cartCount">0</span>
    </a>
    <a href="login.php" class="login-btn">Login</a>
  </div>
</header>

<section class="produk">
  <div class="produk-header">
    <h2>Semua Produk</h2>
    <p>Temukan dekorasi estetik favorit kamu</p>

    <div class="produk-tools">
      <!-- Form filter & sort -->
      <form method="GET" action="produk.php" id="filterForm">
        <select name="kategori" id="filterKategori">
          <option value="">Semua Kategori</option>
          <option value="decor" <?php echo ($_GET['kategori'] ?? '') == 'decor' ? 'selected' : ''; ?>>Decor</option>
          <option value="lamp" <?php echo ($_GET['kategori'] ?? '') == 'lamp' ? 'selected' : ''; ?>>Lamp</option>
          <option value="storage" <?php echo ($_GET['kategori'] ?? '') == 'storage' ? 'selected' : ''; ?>>Storage</option>
          <option value="wall" <?php echo ($_GET['kategori'] ?? '') == 'wall' ? 'selected' : ''; ?>>Wall</option>
        </select>

        <select name="sort" id="sortHarga">
          <option value="">Urutkan</option>
          <option value="low" <?php echo ($_GET['sort'] ?? '') == 'low' ? 'selected' : ''; ?>>Harga Termurah</option>
          <option value="high" <?php echo ($_GET['sort'] ?? '') == 'high' ? 'selected' : ''; ?>>Harga Termahal</option>
        </select>
  
        <input type="hidden" name="search" value="<?php echo htmlspecialchars($_GET['search'] ?? ''); ?>">
      </form>
    </div>
  </div>

  <div class="kategori-bar">
    <a href="produk.php?<?php echo http_build_query(array_merge($_GET, ['kategori'=>'', 'page'=>1])); ?>" 
       class="<?php echo empty($_GET['kategori']) ? 'active' : ''; ?>">All</a>
    <a href="produk.php?<?php echo http_build_query(array_merge($_GET, ['kategori'=>'decor', 'page'=>1])); ?>" 
       class="<?php echo ($_GET['kategori'] ?? '') == 'decor' ? 'active' : ''; ?>">Decor</a>
    <a href="produk.php?<?php echo http_build_query(array_merge($_GET, ['kategori'=>'lamp', 'page'=>1])); ?>" 
       class="<?php echo ($_GET['kategori'] ?? '') == 'lamp' ? 'active' : ''; ?>">Lamp</a>
    <a href="produk.php?<?php echo http_build_query(array_merge($_GET, ['kategori'=>'storage', 'page'=>1])); ?>" 
       class="<?php echo ($_GET['kategori'] ?? '') == 'storage' ? 'active' : ''; ?>">Storage</a>
    <a href="produk.php?<?php echo http_build_query(array_merge($_GET, ['kategori'=>'wall', 'page'=>1])); ?>" 
       class="<?php echo ($_GET['kategori'] ?? '') == 'wall' ? 'active' : ''; ?>">Wall</a>
  </div>

  <div class="produk-container" id="produkList">
    <?php
    $search = isset($_GET['search']) ? trim($_GET['search']) : '';
    $kategori = isset($_GET['kategori']) ? trim($_GET['kategori']) : '';
    $sort = isset($_GET['sort']) ? trim($_GET['sort']) : '';

    $sql = "SELECT * FROM produk WHERE 1=1";
    $params = [];
    $types = "";

    if (!empty($search)) {
        $sql .= " AND nama LIKE ?";
        $params[] = "%$search%";
        $types .= "s";
    }
    if (!empty($kategori)) {
        $sql .= " AND kategori = ?";
        $params[] = $kategori;
        $types .= "s";
    }

    // Sorting
    if ($sort == 'low') {
        $sql .= " ORDER BY harga ASC";
    } elseif ($sort == 'high') {
        $sql .= " ORDER BY harga DESC";
    }

    $stmt = mysqli_prepare($conn, $sql);
    if (!empty($params)) {
        mysqli_stmt_bind_param($stmt, $types, ...$params);
    }
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) > 0):
        while ($p = mysqli_fetch_assoc($result)):
    ?>
      <div class="card">
        <span class="badge"><?php echo htmlspecialchars($p['kategori']); ?></span>
        <img src="../images/<?php echo htmlspecialchars($p['img']); ?>" alt="<?php echo htmlspecialchars($p['nama']); ?>">
        <h3><?php echo htmlspecialchars($p['nama']); ?></h3>
        <p>Rp <?php echo number_format($p['harga']); ?></p>
        <a href="detail.php?id=<?php echo $p['id']; ?>">
          <button>Lihat Detail</button>
        </a>
      </div>
    <?php 
        endwhile;
    else:
    ?>
      <div id="emptyState" class="empty-state">
        <p>Produk tidak ditemukan 😢</p>
      </div>
    <?php endif; ?>
  </div>
</section>

<button id="backToTop">↑</button>

<script>
  document.getElementById('filterKategori').addEventListener('change', function() {
    document.getElementById('filterForm').submit();
  });
  document.getElementById('sortHarga').addEventListener('change', function() {
    document.getElementById('filterForm').submit();
  });

  const searchInput = document.querySelector('input[name="search"]');
  if (searchInput) {
    searchInput.addEventListener('keypress', function(e) {
      if (e.key === 'Enter') {
        e.preventDefault();
        document.getElementById('filterForm').submit();
      }
    });
  }

  function updateCartCount() {
    let cart = JSON.parse(localStorage.getItem('cart')) || [];
    const totalItems = cart.reduce((sum, item) => sum + (item.quantity || 1), 0);
    document.getElementById('cartCount').innerText = totalItems;
  }
  updateCartCount();

  const backBtn = document.getElementById('backToTop');
  window.addEventListener('scroll', () => {
    backBtn.style.display = window.scrollY > 300 ? 'block' : 'none';
  });
  backBtn.addEventListener('click', () => {
    window.scrollTo({ top: 0, behavior: 'smooth' });
  });
</script>

</body>
</html>