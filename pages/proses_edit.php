<?php
include 'koneksi.php';
$stmt = $conn->prepare("UPDATE produk SET nama=?, harga=?, kategori=?, img=? WHERE id=?");
$stmt->bind_param("sissi", $_POST['nama'], $_POST['harga'], $_POST['kategori'], $_POST['img'], $_POST['id']);
$stmt->execute();
echo "<script>alert('Update berhasil!'); window.location='admin.php';</script>";
?>