<?php
include 'koneksi.php';
cekLogin();

// TAMBAH MOBIL
if (isset($_POST['tambah'])) {
    $merk     = mysqli_real_escape_string($conn, $_POST['merk']);
    $tipe     = mysqli_real_escape_string($conn, $_POST['tipe']);
    $plat     = mysqli_real_escape_string($conn, $_POST['plat']);
    $services = $_POST['services'];

    // Jika Sedang Perawatan, status otomatis Disewa; jika Tidak, status Tersedia
    $status = ($services == 'Sedang Perawatan') ? 'Disewa' : 'Tersedia';

    $ekstensi_diperbolehkan = ['png', 'jpg', 'jpeg', 'webp'];
    $nama_file = $_FILES['foto']['name'];
    $x = explode('.', $nama_file);
    $ekstensi = strtolower(end($x));
    $file_tmp = $_FILES['foto']['tmp_name'];
    $nama_baru = time() . '_' . $nama_file;

    if (in_array($ekstensi, $ekstensi_diperbolehkan)) {
        move_uploaded_file($file_tmp, 'uploads/' . $nama_baru);
        mysqli_query($conn, "INSERT INTO mobil (merk, tipe, plat, services, status, foto) VALUES ('$merk', '$tipe', '$plat', '$services', '$status', '$nama_baru')");
    }
    header("Location: mobil.php");
    exit;
}

// EDIT MOBIL
if (isset($_POST['edit'])) {
    $id       = $_POST['id_mobil'];
    $merk     = mysqli_real_escape_string($conn, $_POST['merk']);
    $tipe     = mysqli_real_escape_string($conn, $_POST['tipe']);
    $plat     = mysqli_real_escape_string($conn, $_POST['plat']);
    $services = $_POST['services'];

    // Cek apakah mobil sedang dipakai di transaksi rental
    $cek_rental = mysqli_num_rows(mysqli_query($conn, "SELECT id_rental FROM rental WHERE id_mobil='$id'"));
    if ($services == 'Sedang Perawatan' || $cek_rental > 0) {
        $status = 'Disewa';
    } else {
        $status = 'Tersedia';
    }

    if ($_FILES['foto']['name'] != "") {
        $nama_baru = time() . '_' . $_FILES['foto']['name'];
        move_uploaded_file($_FILES['foto']['tmp_name'], 'uploads/' . $nama_baru);
        mysqli_query($conn, "UPDATE mobil SET merk='$merk', tipe='$tipe', plat='$plat', services='$services', status='$status', foto='$nama_baru' WHERE id_mobil='$id'");
    } else {
        mysqli_query($conn, "UPDATE mobil SET merk='$merk', tipe='$tipe', plat='$plat', services='$services', status='$status' WHERE id_mobil='$id'");
    }
    header("Location: mobil.php");
    exit;
}

// DELETE MOBIL
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $cek = mysqli_fetch_assoc(mysqli_query($conn, "SELECT foto FROM mobil WHERE id_mobil='$id'"));
    if ($cek && file_exists('uploads/' . $cek['foto'])) {
        unlink('uploads/' . $cek['foto']);
    }
    mysqli_query($conn, "DELETE FROM mobil WHERE id_mobil='$id'");
    header("Location: mobil.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mobil - Rental Mobil</title>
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
                <a href="mobil.php" class="nav-link nav-pill-custom active">Mobil</a>
                <a href="rental.php" class="nav-link nav-pill-custom">Rental</a>
            </div>
            <a href="logout.php" class="text-dark text-decoration-none fw-bold">
                LogOut <i class="bi bi-box-arrow-right ms-1"></i>
            </a>
        </div>
    </nav>

    <div class="container my-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3 class="fw-bold m-0">Table Mobil</h3>
            <button class="btn btn-custom px-3 py-2 rounded-3" data-bs-toggle="modal" data-bs-target="#modalTambah">
                + Tambah Mobil
            </button>
        </div>

        <div class="table-card shadow-sm">
            <table class="table table-borderless align-middle">
                <thead class="border-bottom">
                    <tr>
                        <th>No</th>
                        <th>Merk</th>
                        <th>Tipe</th>
                        <th>Plat</th>
                        <th>Services</th>
                        <th>Status</th>
                        <th>Foto</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    $data = mysqli_query($conn, "SELECT * FROM mobil ORDER BY id_mobil DESC");
                    while ($row = mysqli_fetch_assoc($data)):
                    ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= htmlspecialchars($row['merk']) ?></td>
                        <td><?= htmlspecialchars($row['tipe']) ?></td>
                        <td><?= htmlspecialchars($row['plat']) ?></td>
                        <td>
                            <?php if ($row['services'] == 'Sedang Perawatan'): ?>
                                <span class="badge bg-warning text-dark">Sedang Perawatan</span>
                            <?php else: ?>
                                <span class="badge bg-secondary">Tidak</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($row['status'] == 'Tersedia'): ?>
                                <span class="badge bg-success">Tersedia</span>
                            <?php else: ?>
                                <span class="badge bg-danger">Disewa</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <img src="uploads/<?= htmlspecialchars($row['foto']) ?>" alt="Foto Mobil" class="rounded object-fit-cover" style="width: 75px; height: 50px;">
                        </td>
                        <td>
                            <button class="btn btn-sm btn-custom me-1" data-bs-toggle="modal" data-bs-target="#modalEdit<?= $row['id_mobil'] ?>">Edit</button>
                            <a href="mobil.php?hapus=<?= $row['id_mobil'] ?>" class="btn btn-sm btn-dark" onclick="return confirm('Yakin hapus mobil ini?')">Delete</a>
                        </td>
                    </tr>

                    <!-- POP-UP EDIT MOBIL -->
                    <div class="modal fade modal-custom" id="modalEdit<?= $row['id_mobil'] ?>" tabindex="-1">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content p-3">
                                <div class="modal-header border-0 pb-0">
                                    <h4 class="modal-title fw-bold">Edit Mobil</h4>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <form method="POST" enctype="multipart/form-data">
                                    <div class="modal-body">
                                        <input type="hidden" name="id_mobil" value="<?= $row['id_mobil'] ?>">
                                        <div class="mb-2">
                                            <label class="fw-bold mb-1">Merk</label>
                                            <input type="text" name="merk" class="form-control bg-white" value="<?= htmlspecialchars($row['merk']) ?>" required>
                                        </div>
                                        <div class="mb-2">
                                            <label class="fw-bold mb-1">Tipe</label>
                                            <input type="text" name="tipe" class="form-control bg-white" value="<?= htmlspecialchars($row['tipe']) ?>" required>
                                        </div>
                                        <div class="mb-2">
                                            <label class="fw-bold mb-1">Plat</label>
                                            <input type="text" name="plat" class="form-control bg-white" value="<?= htmlspecialchars($row['plat']) ?>" required>
                                        </div>
                                        <div class="mb-2">
                                            <label class="fw-bold d-block mb-1">Services (Perawatan)</label>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" name="services" value="Tidak" <?= ($row['services'] == 'Tidak') ? 'checked' : '' ?>>
                                                <label class="form-check-label">Tidak</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" name="services" value="Sedang Perawatan" <?= ($row['services'] == 'Sedang Perawatan') ? 'checked' : '' ?>>
                                                <label class="form-check-label">Sedang Perawatan</label>
                                            </div>
                                        </div>
                                        <div class="mb-2">
                                            <label class="fw-bold mb-1">Ganti Foto (Opsional)</label>
                                            <input type="file" name="foto" class="form-control bg-white" accept="image/*">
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

    <!-- POP-UP TAMBAH MOBIL -->
    <div class="modal fade modal-custom" id="modalTambah" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content p-3">
                <div class="modal-header border-0 pb-0">
                    <h4 class="modal-title fw-bold">Tambah Mobil</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" enctype="multipart/form-data">
                    <div class="modal-body">
                        <div class="mb-2">
                            <label class="fw-bold mb-1">Merk</label>
                            <input type="text" name="merk" class="form-control bg-white" required>
                        </div>
                        <div class="mb-2">
                            <label class="fw-bold mb-1">Tipe</label>
                            <input type="text" name="tipe" class="form-control bg-white" required>
                        </div>
                        <div class="mb-2">
                            <label class="fw-bold mb-1">Plat</label>
                            <input type="text" name="plat" class="form-control bg-white" required>
                        </div>
                        <div class="mb-2">
                            <label class="fw-bold d-block mb-1">Services (Perawatan)</label>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="services" value="Tidak" checked>
                                <label class="form-check-label">Tidak</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="services" value="Sedang Perawatan">
                                <label class="form-check-label">Sedang Perawatan</label>
                            </div>
                        </div>
                        <div class="mb-2">
                            <label class="fw-bold mb-1">Foto Mobil</label>
                            <input type="file" name="foto" class="form-control bg-white" accept="image/*" required>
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