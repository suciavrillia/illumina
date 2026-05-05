<?php 
include 'koneksi.php';
session_start();

// CEK LOGIN
if(!isset($_SESSION['user_id'])){
  echo "<script>alert('Login dulu ya!'); window.location='login.php';</script>";
  exit;
}

// CEK ID
if(!isset($_GET['id'])){
  echo "<script>alert('Produk tidak ditemukan'); window.location='produk.php';</script>";
  exit;
}

$id = intval($_GET['id']);
$data = mysqli_query($conn, "SELECT * FROM produk WHERE id=$id");
$p = mysqli_fetch_array($data);

// CEK DATA
if(!$p){
  echo "<script>alert('Produk tidak ditemukan'); window.location='produk.php';</script>";
  exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Detail Produk - Illumina</title>
  <link rel="stylesheet" href="../style.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
</head>

<body>

<!-- NAVBAR -->
<header class="navbar">
  <div class="logo">Illumina</div>

  <nav class="nav-menu">
    <a href="index.php">Home</a>
    <a href="produk.php" class="active">Produk</a>
  </nav>

  <div class="nav-right">
    <a href="cart.php" class="cart-icon">
      🛒 <span id="cartCount">0</span>
    </a>
    <a href="login.php" class="login-btn">Login</a>
  </div>
</header>

<!-- DETAIL -->
<section class="detail-page">

  <!-- KIRI -->
  <div class="detail-left">
    <img src="../images/<?php echo $p['img']; ?>">
  </div>

  <!-- KANAN -->
  <div class="detail-right">
    <h2><?php echo $p['nama']; ?></h2>
    <p class="price">Rp <?php echo number_format($p['harga']); ?></p>

    <p class="desc">
      Produk dekorasi estetik dengan desain minimalis dan kualitas premium.
      Cocok untuk mempercantik ruangan kamu biar lebih clean & modern.
    </p>

    <!-- QTY -->
    <div class="qty">
      <button onclick="kurangQty()">-</button>
      <span id="qty">1</span>
      <button onclick="tambahQty()">+</button>
    </div>

    <!-- BUTTON -->
    <button 
  class="btn-primary"
  onclick="tambahKeCart(this)"
  data-id="<?php echo $p['id']; ?>"
  data-nama="<?php echo $p['nama']; ?>"
  data-harga="<?php echo $p['harga']; ?>"
  data-img="../images/<?php echo $p['img']; ?>"
>
  + Tambah ke Keranjang
</button>

    <!-- BACK -->
    <a href="produk.php" class="back-link">← Kembali ke Produk</a>
  </div>

</section>

<button id="backToTop">↑</button>

<!-- JS -->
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