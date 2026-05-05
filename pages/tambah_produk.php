<?php include 'koneksi.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $_POST['nama'];
    $harga = $_POST['harga'];
    $kategori = $_POST['kategori'];
    $img = $_POST['img'];
    // Gunakan prepared statement (keamanan)
    $stmt = $conn->prepare("INSERT INTO produk (nama, harga, kategori, img) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("siss", $nama, $harga, $kategori, $img);
    $stmt->execute();
    header("Location: admin.php");
    exit;
}

?>
<link rel="stylesheet" href="../style.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
<div class="edit-container">
  <h2>Tambah Produk</h2>
  <form method="POST">
    <label>Nama Produk</label>
    <input type="text" name="nama" required>
    <label>Harga</label>
    <input type="number" name="harga" required>
    <label>Kategori</label>
    <input type="text" name="kategori" required>
    <label>Gambar</label>
    <input type="text" name="img" placeholder="contoh: vas.jpg" required>
    <button type="submit">Simpan</button>
  </form>
</div>