<?php 
include 'koneksi.php';
include 'check_session.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Keranjang - Illumina</title>
  <link rel="stylesheet" href="../style.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
</head>

<body>

<!-- NAVBAR -->
<header class="navbar">
  <div class="logo">Illumina</div>

  <nav class="nav-menu">
    <a href="index.php">Home</a>
    <a href="produk.php">Produk</a>
    <a href="cart.php" class="active">Cart</a>
  </nav>

  <div class="nav-right">
    <a href="cart.php" class="cart-icon">
      🛒 <span id="cartCount">0</span>
    </a>
    <a href="login.php" class="login-btn">Login</a>
  </div>
</header>

<!-- CART -->
<section class="cart-page">

  <!-- HEADER -->
  <div class="cart-header">
    <h2>Keranjang Kamu</h2>
    <a href="produk.php" class="back-link">← Belanja Lagi</a>
  </div>

  <!-- WRAPPER -->
  <div class="cart-wrapper">

    <!-- LIST CART (DIISI JS) -->
    <div id="cartList" class="cart-list"></div>

    <!-- SUMMARY -->
    <div class="cart-summary">
      <h3>Total Belanja</h3>
      <h2 id="totalHarga">Rp 0</h2>

      <a href="checkout.php" class="checkout-btn">
        Checkout
      </a>
    </div>

  </div>

</section>

<!-- BACK TO TOP -->
<button id="backToTop">↑</button>

<!-- SCRIPT -->
<script src="../script.js"></script>

<script>
const btn = document.getElementById("backToTop");

window.addEventListener("scroll", () => {
  btn.style.display = window.scrollY > 200 ? "block" : "none";
});

btn.addEventListener("click", () => {
  window.scrollTo({ top: 0, behavior: "smooth" });
});
</script>

</body>
</html>