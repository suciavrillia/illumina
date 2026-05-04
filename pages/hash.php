<?php
include 'koneksi.php';

// set data dulu
$username = 'admin';
$password = '1234';

// hash password
$hashed = password_hash($password, PASSWORD_DEFAULT);

// prepare query
$stmt = $conn->prepare("INSERT INTO user (username, password) VALUES (?, ?)");
$stmt->bind_param("ss", $username, $hashed);

// eksekusi
if($stmt->execute()){
    echo "Admin berhasil ditambahkan!<br>";
    echo "Username: admin <br>";
    echo "Password: 1234 <br>";
    echo "Hash di DB: " . $hashed;
} else {
    echo "Gagal insert: " . $stmt->error;
}
?>