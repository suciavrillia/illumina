<?php
session_start();
if(!isset($_SESSION['user_id'])){
    echo "<script>alert('Harap login dulu!'); window.location='login.php';</script>";
    exit;
}
?>