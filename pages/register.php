<?php 
include 'koneksi.php';

if(isset($_POST['register'])){
    $username = trim($_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // cek username
    $stmt = $conn->prepare("SELECT * FROM user WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if(mysqli_num_rows($result) > 0){
        echo "<script>alert('Username sudah dipakai!');</script>";
    } else {
        // insert user
        $stmt = $conn->prepare("INSERT INTO user (username, password) VALUES (?, ?)");
        $stmt->bind_param("ss", $username, $password);

        if($stmt->execute()){
            echo "<script>alert('Register berhasil!'); window.location='login.php';</script>";
        } else {
            echo "<script>alert('Gagal register!');</script>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Register - Illumina</title>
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
    <h2>Register</h2>
    <p>Buat akun baru</p>

    <form method="POST">
      <input type="text" name="username" placeholder="Username" required>
      <input type="password" name="password" placeholder="Password" required>

      <button type="submit" name="register" class="btn-primary">
        Register
      </button>
    </form>

    <p class="auth-link">
      Sudah punya akun?
      <a href="login.php">Login</a>
    </p>
  </div>
</section>

</body>
</html>