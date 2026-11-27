<?php
include 'koneksi.php';
cekLogin();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Rental Mobil</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-custom px-4 py-3">
        <div class="container-fluid">
            <span class="navbar-brand fw-black fs-4 m-0" style="font-weight: 900;">RENTAL MOBIL</span>
            <div class="d-flex gap-2 mx-auto">
                <a href="index.php" class="nav-link nav-pill-custom active">Dashboard</a>
                <a href="customer.php" class="nav-link nav-pill-custom">Customer</a>
                <a href="mobil.php" class="nav-link nav-pill-custom">Mobil</a>
                <a href="rental.php" class="nav-link nav-pill-custom">Rental</a>
            </div>
            <a href="logout.php" class="text-dark text-decoration-none fw-bold">
                LogOut <i class="bi bi-box-arrow-right ms-1"></i>
            </a>
        </div>
    </nav>

    <div class="container my-5">
        <div class="bg-white rounded-4 d-flex flex-column justify-content-center align-items-center text-center shadow-sm" style="height: 430px;">
            <p class="fs-4 mb-1">Selamat Datang Kembali <strong><?= htmlspecialchars($_SESSION['username']) ?></strong></p>
            <p class="fs-4">Selamat Datang Di Rental Mobil</p>
        </div>
    </div>

</body>
</html>