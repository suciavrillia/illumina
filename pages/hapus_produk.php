<?php include 'koneksi.php'; ?>

<?php
$id = intval($_GET['id']); // atau filter
mysqli_query($conn, "DELETE FROM produk WHERE id=$id");

echo "<script>alert('Berhasil dihapus!'); window.location='admin.php';</script>";
?>