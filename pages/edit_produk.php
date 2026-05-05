<?php 
include 'koneksi.php';
include 'check_session.php';

// VALIDASI ID
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id <= 0) {
    echo "<script>alert('ID tidak valid'); window.location='admin.php';</script>";
    exit;
}

// PREPARED STATEMENT (AMAN)
$stmt = $conn->prepare("SELECT * FROM produk WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$p = $result->fetch_assoc();

// CEK DATA
if (!$p) {
    echo "<script>alert('Produk tidak ditemukan'); window.location='admin.php';</script>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Edit Produk</title>
  <link rel="stylesheet" href="../style.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
</head>
<body>

<div class="edit-container">
  <h2>Edit Produk</h2>

  <form action="proses_edit.php" method="POST">
    
    <input type="hidden" name="id" value="<?php echo $p['id']; ?>">

    <label>Nama Produk</label>
    <input type="text" name="nama" 
           value="<?php echo htmlspecialchars($p['nama']); ?>" required>

    <label>Harga</label>
    <input type="number" name="harga" 
           value="<?php echo $p['harga']; ?>" required>

    <label>Kategori</label>
    <input type="text" name="kategori" 
           value="<?php echo htmlspecialchars($p['kategori']); ?>" required>

    <label>Gambar (nama file)</label>
    <input type="text" name="img" 
           value="<?php echo htmlspecialchars($p['img']); ?>" required>

    <br><br>
    <img src="../images/<?php echo htmlspecialchars($p['img']); ?>" 
         class="preview-img"
         style="max-width:150px;"
         onerror="this.src='../images/default.png'">

    <br><br>
    <button type="submit">Simpan Perubahan</button>

  </form>
</div>

</body>
</html>