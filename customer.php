<?php
include 'koneksi.php';
cekLogin();

// TAMBAH CUSTOMER
if (isset($_POST['tambah'])) {
    $nama   = mysqli_real_escape_string($conn, $_POST['nama']);
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);
    $no_hp  = mysqli_real_escape_string($conn, $_POST['no_hp']);
    mysqli_query($conn, "INSERT INTO customer (nama, alamat, no_hp) VALUES ('$nama', '$alamat', '$no_hp')");
    header("Location: customer.php");
    exit;
}

// EDIT CUSTOMER
if (isset($_POST['edit'])) {
    $id     = $_POST['id_customer'];
    $nama   = mysqli_real_escape_string($conn, $_POST['nama']);
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);
    $no_hp  = mysqli_real_escape_string($conn, $_POST['no_hp']);
    mysqli_query($conn, "UPDATE customer SET nama='$nama', alamat='$alamat', no_hp='$no_hp' WHERE id_customer='$id'");
    header("Location: customer.php");
    exit;
}

// DELETE CUSTOMER
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM customer WHERE id_customer='$id'");
    header("Location: customer.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer - Rental Mobil</title>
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
                <a href="customer.php" class="nav-link nav-pill-custom active">Customer</a>
                <a href="mobil.php" class="nav-link nav-pill-custom">Mobil</a>
                <a href="rental.php" class="nav-link nav-pill-custom">Rental</a>
            </div>
            <a href="logout.php" class="text-dark text-decoration-none fw-bold">
                LogOut <i class="bi bi-box-arrow-right ms-1"></i>
            </a>
        </div>
    </nav>

    <div class="container my-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3 class="fw-bold m-0">Table Customer</h3>
            <button class="btn btn-custom px-3 py-2 rounded-3" data-bs-toggle="modal" data-bs-target="#modalTambah">
                + Tambah Customer
            </button>
        </div>

        <div class="table-card shadow-sm">
            <table class="table table-borderless align-middle">
                <thead class="border-bottom">
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Alamat</th>
                        <th>No.Hp</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    $data = mysqli_query($conn, "SELECT * FROM customer ORDER BY id_customer DESC");
                    // Konsep PHP: Struktur Perulangan
                    while ($row = mysqli_fetch_assoc($data)):
                    ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= htmlspecialchars($row['nama']) ?></td>
                        <td><?= htmlspecialchars($row['alamat']) ?></td>
                        <td><?= htmlspecialchars($row['no_hp']) ?></td>
                        <td>
                            <button class="btn btn-sm btn-custom me-1" data-bs-toggle="modal" data-bs-target="#modalEdit<?= $row['id_customer'] ?>">Edit</button>
                            <a href="customer.php?hapus=<?= $row['id_customer'] ?>" class="btn btn-sm btn-dark" onclick="return confirm('Yakin hapus data ini?')">Delete</a>
                        </td>
                    </tr>

                    <!-- POP-UP EDIT CUSTOMER -->
                    <div class="modal fade modal-custom" id="modalEdit<?= $row['id_customer'] ?>" tabindex="-1">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content p-3">
                                <div class="modal-header border-0 pb-0">
                                    <h4 class="modal-title fw-bold">Edit Customer</h4>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <form method="POST">
                                    <div class="modal-body">
                                        <input type="hidden" name="id_customer" value="<?= $row['id_customer'] ?>">
                                        <div class="mb-3">
                                            <label class="fw-bold mb-1">Nama</label>
                                            <input type="text" name="nama" class="form-control bg-white" value="<?= htmlspecialchars($row['nama']) ?>" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="fw-bold mb-1">Alamat</label>
                                            <textarea name="alamat" class="form-control bg-white" rows="2" required><?= htmlspecialchars($row['alamat']) ?></textarea>
                                        </div>
                                        <div class="mb-3">
                                            <label class="fw-bold mb-1">No.Hp</label>
                                            <input type="text" name="no_hp" class="form-control bg-white" value="<?= htmlspecialchars($row['no_hp']) ?>" required>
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

    <!-- POP-UP TAMBAH CUSTOMER -->
    <div class="modal fade modal-custom" id="modalTambah" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content p-3">
                <div class="modal-header border-0 pb-0">
                    <h4 class="modal-title fw-bold">Tambah Customer</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="fw-bold mb-1">Nama</label>
                            <input type="text" name="nama" class="form-control bg-white" required>
                        </div>
                        <div class="mb-3">
                            <label class="fw-bold mb-1">Alamat</label>
                            <textarea name="alamat" class="form-control bg-white" rows="2" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="fw-bold mb-1">No.Hp</label>
                            <input type="text" name="no_hp" class="form-control bg-white" required>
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