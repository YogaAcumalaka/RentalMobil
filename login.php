<?php
include 'koneksi.php';

if (isset($_SESSION['username'])) {
    header("Location: index.php");
    exit;
}

$error = "";
if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    $query = mysqli_query($conn, "SELECT * FROM users WHERE username='$username' AND password='$password'");
    if (mysqli_num_rows($query) > 0) {
        $_SESSION['username'] = $username;
        header("Location: index.php");
        exit;
    } else {
        $error = "Username atau password salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Rental Mobil</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body class="bg-login d-flex align-items-center justify-content-center p-3">

    <div class="login-box p-4 p-md-5 shadow">
        <h1 class="text-center fw-bold mb-4">Login</h1>

        <?php if ($error != ""): ?>
            <div class="alert alert-danger py-2 text-center"><?= $error ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="input-group mb-3">
                <input type="text" name="username" class="form-control border-end-0 py-2" placeholder="Username" required>
                <span class="input-group-text bg-white border-start-0"><i class="bi bi-person-fill"></i></span>
            </div>

            <div class="input-group mb-4">
                <input type="password" name="password" id="passInput" class="form-control border-end-0 py-2" placeholder="Password" required>
                <span class="input-group-text bg-white border-start-0" style="cursor:pointer;" onclick="togglePass()">
                    <i class="bi bi-eye-slash-fill" id="eyeIcon"></i>
                </span>
            </div>

            <button type="submit" name="login" class="btn btn-custom w-100 py-2 fs-5 rounded-3">Login</button>
        </form>
    </div>

    <script>
        function togglePass() {
            const input = document.getElementById("passInput");
            const icon = document.getElementById("eyeIcon");
            if (input.type === "password") {
                input.type = "text";
                icon.classList.replace("bi-eye-slash-fill", "bi-eye-fill");
            } else {
                input.type = "password";
                icon.classList.replace("bi-eye-fill", "bi-eye-slash-fill");
            }
        }
    </script>
</body>
</html>