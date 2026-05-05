<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Checkout - Illumina</title>
  <link rel="stylesheet" href="../style.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
</head>

<body>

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

<section class="checkout-page">

  <!-- FORM -->
  <div class="checkout-left">
    <div class="checkout-header">
      <h2>Data Pembeli</h2>
      <a href="cart.php" class="back-link">← Kembali ke Keranjang</a>
    </div>

    <form onsubmit="return bayar()" class="form">
      <input type="text" placeholder="Nama Lengkap" required>
      <input type="text" placeholder="Alamat Lengkap" required>

      <select>
        <option>Transfer Bank</option>
        <option>COD</option>
      </select>

      <button type="button" onclick="bayar()">
  Bayar Sekarang
</button>
    </form>
  </div>

  <!-- RINGKASAN -->
  <div class="checkout-right">
    <h3>Ringkasan Pesanan</h3>

    <div id="checkoutList"></div>

    <h3 id="totalCheckout"></h3>
  </div>

</section>

<!-- BACK TO TOP -->
<button id="backToTop">↑</button>

<script src="../script.js"></script>

<script>// ceklogin nonaktif </script>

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