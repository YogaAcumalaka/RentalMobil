<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "rentalmobil_3622");

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

function cekLogin() {
    if (!isset($_SESSION['username'])) {
        header("Location: login.php");
        exit;
    }
}
?>