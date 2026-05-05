
<?php 
include 'koneksi.php';
include 'check_session.php'; 
?>
<!DOCTYPE html>

<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard</title>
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
  </nav>

<div class="nav-right">
    <a href="cart.php" class="cart-icon">🛒 <span id="cartCount">0</span></a>
    <a href="log-out.php" class="login-btn">Logout</a> <!-- Ganti login.php jadi log-out.php -->
</div>
</header>

<!-- DASHBOARD -->
<div class="admin-container">

  <h2>Dashboard Admin</h2>
  <p>Halo, <?php echo htmlspecialchars($_SESSION['username']); ?>! 
     <a href="log-out.php">Logout</a>
  </p>

  <!-- FORM TAMBAH -->
  <form action="tambah_produk.php" method="POST" class="admin-form">
    <input type="text" name="nama" placeholder="Nama Produk" required>
    <input type="number" name="harga" placeholder="Harga" required>
    <input type="text" name="kategori" placeholder="Kategori" required>
    <input type="text" name="img" placeholder="Nama file gambar (contoh: vas.jpg)" required>

    <button type="submit">Tambah</button>
  </form>

  <!-- LIST PRODUK -->
  <div class="admin-list">

    <?php
    $data = mysqli_query($conn, "SELECT * FROM produk");

    while($p = mysqli_fetch_array($data)){
    ?>

    <div class="cart-item">
      <img src="../images/<?php echo $p['img']; ?>">

      <div class="cart-info">
        <h4><?php echo $p['nama']; ?></h4>
        <p>Rp <?php echo number_format($p['harga']); ?></p>
        <small><?php echo $p['kategori']; ?></small>
      </div>

      <div class="admin-action">
        <a href="edit_produk.php?id=<?php echo $p['id']; ?>" class="btn-edit">Edit</a>

        <a href="hapus_produk.php?id=<?php echo $p['id']; ?>" 
           class="btn-delete"
           onclick="return confirm('Yakin hapus?')">
           Hapus
        </a>
      </div>
    </div>

    <?php } ?>

  </div>

</div>

</body>
</html>