<?php 
include 'koneksi.php';
session_start();

if(isset($_POST['login'])){
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    // ambil user
    $stmt = $conn->prepare("SELECT * FROM user WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows > 0){
        $user = $result->fetch_assoc();

        // cek password hash
        if(password_verify($password, $user['password'])){
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];

            echo "<script>alert('Login berhasil!'); window.location='admin.php';</script>";
        } else {
            echo "<script>alert('Password salah!');</script>";
        }
    } else {
        echo "<script>alert('Username tidak ditemukan!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Login - Illumina</title>
  <link rel="stylesheet" href="../style.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
</head>
<body>
<header class="navbar">
  <div class="logo">Illumina</div>
  <nav class="nav-menu">
    <a href="index.php">Home</a>
    <a href="produk.php">Produk</a>
  </nav>
</header>
<section class="auth-section">
  <div class="auth-box">
    <h2>Login</h2>
    <p>Masuk ke akun kamu</p>
    <form method="POST">
      <input type="text" name="username" placeholder="Username" required>
      <input type="password" name="password" placeholder="Password" required>
      <button type="submit" name="login" class="btn-primary">Login</button>
    </form>
    <p class="auth-link">Belum punya akun? <a href="register.php">Daftar</a></p>
  </div>
</section>
</body>
</html>