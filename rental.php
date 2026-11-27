<?php
include 'koneksi.php';
cekLogin();

// TAMBAH RENTAL
if (isset($_POST['tambah'])) {
    $id_customer   = $_POST['id_customer'];
    $id_mobil      = $_POST['id_mobil'];
    $tanggal_awal  = $_POST['tanggal_awal'];
    $tanggal_akhir = $_POST['tanggal_akhir'];

    mysqli_query($conn, "INSERT INTO rental (id_customer, id_mobil, tanggal_awal, tanggal_akhir) VALUES ('$id_customer', '$id_mobil', '$tanggal_awal', '$tanggal_akhir')");
    header("Location: rental.php");
    exit;
}

// EDIT RENTAL -> Sinkronkan status mobil lama & baru
if (isset($_POST['edit'])) {
    $id_rental      = $_POST['id_rental'];
    $id_customer    = $_POST['id_customer'];
    $id_mobil_baru  = $_POST['id_mobil'];
    $id_mobil_lama  = $_POST['id_mobil_lama'];
    $tanggal_awal   = $_POST['tanggal_awal'];
    $tanggal_akhir  = $_POST['tanggal_akhir'];

    mysqli_query($conn, "UPDATE rental SET id_customer='$id_customer', id_mobil='$id_mobil_baru', tanggal_awal='$tanggal_awal', tanggal_akhir='$tanggal_akhir' WHERE id_rental='$id_rental'");

    if ($id_mobil_lama != $id_mobil_baru) {
        // Kembalikan status mobil lama hanya jika tidak sedang perawatan
        mysqli_query($conn, "UPDATE mobil SET status='Tersedia' WHERE id_mobil='$id_mobil_lama' AND services='Tidak'");
        mysqli_query($conn, "UPDATE mobil SET status='Disewa' WHERE id_mobil='$id_mobil_baru'");
    }

    header("Location: rental.php");
    exit;
}

// DELETE RENTAL -> Kembalikan status mobil menjadi 'Tersedia' jika tidak sedang perawatan
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $data_rental = mysqli_fetch_assoc(mysqli_query($conn, "SELECT id_mobil FROM rental WHERE id_rental='$id'"));
    
    if ($data_rental) {
        $id_mobil = $data_rental['id_mobil'];
        mysqli_query($conn, "UPDATE mobil SET status='Tersedia' WHERE id_mobil='$id_mobil' AND services='Tidak'");
    }

    mysqli_query($conn, "DELETE FROM rental WHERE id_rental='$id'");
    header("Location: rental.php");
    exit;
}

// DELETE RENTAL
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM rental WHERE id_rental='$id'");
    header("Location: rental.php");
    exit;
}

// Ambil list customer & mobil untuk dropdown form
$list_customer = mysqli_query($conn, "SELECT * FROM customer");
$customers = mysqli_fetch_all($list_customer, MYSQLI_ASSOC);

$list_mobil = mysqli_query($conn, "SELECT * FROM mobil");
$mobils = mysqli_fetch_all($list_mobil, MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rental - Rental Mobil</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-custom px-4 py-3">
        <div class="container-fluid">
            <span class="navbar-brand fs-4 m-0" style="font-weight: 900;">RENTAL MOBIL</span>
            <div class="d-flex gap-2 mx-auto">
                <a href="index.php" class="nav-link nav-pill-custom">Dashboard</a>
                <a href="customer.php" class="nav-link nav-pill-custom">Customer</a>
                <a href="mobil.php" class="nav-link nav-pill-custom">Mobil</a>
                <a href="rental.php" class="nav-link nav-pill-custom active">Rental</a>
            </div>
            <a href="logout.php" class="text-dark text-decoration-none fw-bold">
                LogOut <i class="bi bi-box-arrow-right ms-1"></i>
            </a>
        </div>
    </nav>

    <div class="container my-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3 class="fw-bold m-0">Table Rental</h3>
            <button class="btn btn-custom px-3 py-2 rounded-3" data-bs-toggle="modal" data-bs-target="#modalTambah">
                + Tambah Rental
            </button>
        </div>

        <div class="table-card shadow-sm">
            <table class="table table-borderless align-middle">
                <thead class="border-bottom">
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Merk</th>
                        <th>Tipe</th>
                        <th>Tanggal Awal</th>
                        <th>Tanggal Akhir</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    $query_join = "SELECT rental.*, customer.nama, mobil.merk, mobil.tipe 
                                   FROM rental 
                                   INNER JOIN customer ON rental.id_customer = customer.id_customer 
                                   INNER JOIN mobil ON rental.id_mobil = mobil.id_mobil 
                                   ORDER BY rental.id_rental DESC";
                    $data = mysqli_query($conn, $query_join);
                    while ($row = mysqli_fetch_assoc($data)):
                    ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= htmlspecialchars($row['nama']) ?></td>
                        <td><?= htmlspecialchars($row['merk']) ?></td>
                        <td><?= htmlspecialchars($row['tipe']) ?></td>
                        <td><?= $row['tanggal_awal'] ?></td>
                        <td><?= $row['tanggal_akhir'] ?></td>
                        <td>
                            <button class="btn btn-sm btn-custom me-1" data-bs-toggle="modal" data-bs-target="#modalEdit<?= $row['id_rental'] ?>">Edit</button>
                            <a href="rental.php?hapus=<?= $row['id_rental'] ?>" class="btn btn-sm btn-dark" onclick="return confirm('Yakin hapus transaksi rental ini?')">Delete</a>
                        </td>
                    </tr>

                    <!-- POP-UP EDIT RENTAL -->
                    <div class="modal fade modal-custom" id="modalEdit<?= $row['id_rental'] ?>" tabindex="-1">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content p-3">
                                <div class="modal-header border-0 pb-0">
                                    <h4 class="modal-title fw-bold">Edit Rental</h4>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <form method="POST">
                                    <div class="modal-body">
                                        <input type="hidden" name="id_rental" value="<?= $row['id_rental'] ?>">
                                        <div class="mb-3">
                                            <label class="fw-bold mb-1">Nama Customer</label>
                                            <select name="id_customer" class="form-select bg-white" required>
                                                <?php foreach ($customers as $c): ?>
                                                    <option value="<?= $c['id_customer'] ?>" <?= ($c['id_customer'] == $row['id_customer']) ? 'selected' : '' ?>>
                                                        <?= htmlspecialchars($c['nama']) ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                        <div class="mb-3">
                                            <label class="fw-bold mb-1">Pilih Mobil (Merk & Tipe)</label>
                                            <select name="id_mobil" class="form-select bg-white" required>
                                                <?php foreach ($mobils as $m): ?>
                                                    <option value="<?= $m['id_mobil'] ?>" <?= ($m['id_mobil'] == $row['id_mobil']) ? 'selected' : '' ?>>
                                                        <?= htmlspecialchars($m['merk'] . " - " . $m['tipe'] . " (" . $m['plat'] . ")") ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                        <div class="row">
                                            <div class="col-6">
                                                <label class="fw-bold mb-1">Tanggal Mulai</label>
                                                <input type="date" name="tanggal_awal" class="form-control bg-white" value="<?= $row['tanggal_awal'] ?>" required>
                                            </div>
                                            <div class="col-6">
                                                <label class="fw-bold mb-1">Tanggal Akhir</label>
                                                <input type="date" name="tanggal_akhir" class="form-control bg-white" value="<?= $row['tanggal_akhir'] ?>" required>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer border-0 pt-0">
                                        <button type="submit" name="edit" class="btn btn-custom px-4">Simpan</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- POP-UP TAMBAH RENTAL -->
    <div class="modal fade modal-custom" id="modalTambah" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content p-3">
                <div class="modal-header border-0 pb-0">
                    <h4 class="modal-title fw-bold">Tambah Rental</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="fw-bold mb-1">Nama Customer</label>
                            <select name="id_customer" class="form-select bg-white" required>
                                <option value="">-- Pilih Customer --</option>
                                <?php foreach ($customers as $c): ?>
                                    <option value="<?= $c['id_customer'] ?>"><?= htmlspecialchars($c['nama']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="fw-bold mb-1">Pilih Mobil (Merk & Tipe)</label>
                            <select name="id_mobil" class="form-select bg-white" required>
                                <option value="">-- Pilih Mobil --</option>
                                <?php foreach ($mobils as $m): ?>
                                    <option value="<?= $m['id_mobil'] ?>">
                                        <?= htmlspecialchars($m['merk'] . " - " . $m['tipe'] . " (" . $m['plat'] . ")") ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="row">
                            <div class="col-6">
                                <label class="fw-bold mb-1">Tanggal Mulai</label>
                                <input type="date" name="tanggal_awal" class="form-control bg-white" required>
                            </div>
                            <div class="col-6">
                                <label class="fw-bold mb-1">Tanggal Akhir</label>
                                <input type="date" name="tanggal_akhir" class="form-control bg-white" required>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-0 pt-0">
                        <button type="submit" name="tambah" class="btn btn-custom px-4">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>