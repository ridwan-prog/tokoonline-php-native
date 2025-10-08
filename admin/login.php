<?php 
session_start();
// Koneksi ke database
$koneksi = new mysqli("localhost", "root", "", "tokoribj");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            font-family: 'Open Sans', sans-serif;
            background-color: #f8f9fa;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .login-card {
            width: 100%;
            max-width: 400px;
            background: white;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            padding: 2rem;
        }
        .login-card h2 {
            font-family: 'Algerian', sans-serif;
            font-weight: bold;
            color: #343a40;
            text-align: center;
            margin-bottom: 1rem;
        }
        .login-card .btn-primary {
            background-color: #4caf50;
            border: none;
        }
        .login-card .btn-primary:hover {
            background-color: #45a049;
        }
    </style>
</head>
<body>
    <div class="login-card">
        <h2>Tokopedia Metro</h2>
        <p class="text-center text-muted">Login Admin</p>
        <form method="post">
            <div class="mb-3">
                <label for="username" class="form-label">Username</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fa fa-user"></i></span>
                    <input type="text" class="form-control" id="username" name="user" placeholder="Masukkan username" required>
                </div>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fa fa-lock"></i></span>
                    <input type="password" class="form-control" id="password" name="password" placeholder="Masukkan password" required>
                </div>
            </div>
            <div class="d-grid">
                <button type="submit" class="btn btn-primary" name="login">Masuk</button>
            </div>
        </form>
        <?php 
        if (isset($_POST['login'])) {
            $ambil = $koneksi->query("SELECT * FROM admin WHERE username='$_POST[user]' AND password='$_POST[password]'");
            $yangcocok = $ambil->num_rows;
            if ($yangcocok == 1) {
                $_SESSION['admin'] = $ambil->fetch_assoc();
                echo "<div class='alert alert-success mt-3'>Login berhasil! Mengalihkan...</div>";
                echo "<meta http-equiv='refresh' content='2;url=index.php'>";
            } else {
                echo "<div class='alert alert-danger mt-3'>Login gagal! Username atau password salah.</div>";
            }
        }
        ?>
    </div>
    <!-- Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>