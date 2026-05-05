<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Illumina Store</title>
<link rel="stylesheet" href="../style.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
</head>
<body>

<header class="navbar">
  <div class="logo">Illumina</div>

  <nav class="nav-menu">
    <a href="index.php" class="active">Home</a>
    <a href="produk.php">Produk</a>
  </nav>

  <div class="nav-right">
    <a href="cart.php" class="cart-icon">
      🛒 <span id="cartCount">0</span>
    </a>
    <a href="login.php" class="login-btn">Login</a>
  </div>
</header>

<section class="hero">
  <div>
    <h1>Make Your Space<br>More Aesthetic</h1>
    <p>Temukan dekorasi rumah minimal & elegan yang bikin ruangan kamu naik level.</p>

    <div class="hero-btn">
      <a href="produk.php"><button>Shop Now</button></a>
      <a href="produk.php"><button class="btn-secondary">Explore</button></a>
    </div>

    <div class="hero-info">
      <div><strong>100+</strong><br>Produk</div>
      <div><strong>500+</strong><br>Customer</div>
      <div><strong>4.9★</strong><br>Rating</div>
    </div>
  </div>

  <div>
    <img src="../images/home_furniture.jpg">
  </div>
</section>

<section class="kategori-section">
  <h2 class="section-title">Kategori</h2>

  <div class="kategori-grid">
    <a href="produk.php" class="kategori-card">
      <div class="kategori-icon">🪴</div>
      <h3>Decor</h3>
      <p>Vas & aesthetic items</p>
    </a>

    <a href="produk.php" class="kategori-card">
      <div class="kategori-icon">💡</div>
      <h3>Lamp</h3>
      <p>Ambient lighting</p>
    </a>

    <a href="produk.php" class="kategori-card">
      <div class="kategori-icon">🗂️</div>
      <h3>Storage</h3>
      <p>Rak minimal</p>
    </a>

    <a href="produk.php" class="kategori-card">
      <div class="kategori-icon">🖼️</div>
      <h3>Wall Decor</h3>
      <p>Hiasan dinding</p>
    </a>
  </div>
</section>

<!-- PRODUK -->
<section class="produk">
  <h2 class="section-title">Popular Items</h2>

  <div class="produk-container">

    <?php
    $data = mysqli_query($conn, "SELECT * FROM produk LIMIT 3");

    while($p = mysqli_fetch_array($data)){
    ?>

    <div class="card">
      <img src="../images/<?php echo $p['img']; ?>">
      <h3><?php echo $p['nama']; ?></h3>
      <p>Rp <?php echo number_format($p['harga']); ?></p>

      <a href="produk.php">
        <button>Beli Sekarang</button>
      </a>
    </div>

    <?php } ?>

  </div>
</section>

<section class="trust-section">
  <div class="trust-container">
    <div class="trust-card">
      <span class="icon">✨</span>
      <h3>Premium Quality</h3>
      <p>Produk terbaik & terpilih</p>
    </div>

    <div class="trust-card">
      <span class="icon">🚚</span>
      <h3>Fast Delivery</h3>
      <p>Pengiriman cepat</p>
    </div>

    <div class="trust-card">
      <span class="icon">💳</span>
      <h3>Easy Payment</h3>
      <p>Pembayaran fleksibel</p>
    </div>
  </div>
</section>

<section>
  <div class="about">
    <h2>About Illumina</h2>
    <p>
      Illumina hadir untuk kamu yang suka dekorasi rumah dengan vibe modern,
      clean, dan estetik.
    </p>
  </div>
</section>

<footer class="footer">
  <div>
    <h3>Illumina</h3>
    <p>Aesthetic Living Store</p>
  </div>
  <div>
    <p>© 2026 Illumina Store</p>
  </div>
</footer>

<button id="backToTop">↑</button>

<script src="../script.js"></script>

<script>
const btn = document.getElementById("backToTop");

window.onscroll = () => {
  btn.style.display = window.scrollY > 200 ? "block" : "none";
};

btn.onclick = () => {
  window.scrollTo({ top: 0, behavior: "smooth" });
};
</script>

</body>
</html>