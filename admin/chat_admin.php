<?php
session_start();
$koneksi = new mysqli("localhost", "root", "", "tokoribj");

// Periksa apakah admin sudah login
if (!isset($_SESSION['admin'])) {
    echo "<script>alert('Anda harus login sebagai admin!');</script>";
    echo "<script>location='login.php';</script>";
    exit();
}

// Ambil daftar user yang pernah mengirim pesan
$users = $koneksi->query("SELECT DISTINCT user_id, pelanggan.nama_pelanggan 
                          FROM chat 
                          JOIN pelanggan ON chat.user_id = pelanggan.id_pelanggan");

// Menangani form balas pesan
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['pesan'], $_POST['user_id'])) {
    $pesan = htmlspecialchars($_POST['pesan']);
    $user_id = $_POST['user_id'];
    $admin_id = $_SESSION['admin']['id_admin'];
    $koneksi->query("INSERT INTO chat (user_id, admin_id, pesan) VALUES ('$user_id', '$admin_id', '$pesan')");
    echo "<script>alert('Pesan berhasil dikirim ke user!');</script>";
    echo "<script>location='chat_admin.php';</script>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chat Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .chat-box {
            height: 400px;
            overflow-y: auto;
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        .chat-bubble {
            display: inline-block;
            padding: 10px 15px;
            border-radius: 20px;
            max-width: 75%;
        }
        .chat-bubble.user {
            background-color: #e9ecef;
            color: #212529;
            text-align: left;
        }
        .chat-bubble.admin {
            background-color: #0d6efd;
            color: white;
            text-align: right;
        }
    </style>
</head>
<body>
    <div class="container my-5">
        <h1 class="text-center mb-4">Chat Admin</h1>
        <div class="row">
            <!-- Sidebar User List -->
            <div class="col-md-4">
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Daftar User</h5>
                    </div>
                    <ul class="list-group list-group-flush">
                        <?php while ($row = $users->fetch_assoc()) { ?>
                            <li class="list-group-item">
                                <a href="chat_admin.php?user_id=<?php echo $row['user_id']; ?>" class="text-decoration-none">
                                    <?php echo $row['nama_pelanggan']; ?>
                                </a>
                            </li>
                        <?php } ?>
                    </ul>
                </div>
            </div>

            <!-- Chat Area -->
            <div class="col-md-8">
                <?php if (isset($_GET['user_id'])) {
                    $user_id = $_GET['user_id'];
                    $chat = $koneksi->query("SELECT * FROM chat WHERE user_id = '$user_id' ORDER BY waktu_kirim ASC");
                ?>
                    <div class="card shadow-sm">
                        <div class="card-header bg-success text-white">
                            <h5 class="mb-0">Pesan</h5>
                        </div>
                        <div class="card-body">
                            <div class="chat-box">
                                <?php while ($row = $chat->fetch_assoc()) { ?>
                                    <?php if ($row['admin_id'] == null) { ?>
                                        <!-- Pesan dari user -->
                                        <div class="mb-3">
                                            <div class="chat-bubble user">
                                                <small>User:</small><br>
                                                <?php echo $row['pesan']; ?>
                                            </div>
                                        </div>
                                    <?php } else { ?>
                                        <!-- Pesan dari admin -->
                                        <div class="text-end mb-3">
                                            <div class="chat-bubble admin">
                                                <small>Admin:</small><br>
                                                <?php echo $row['pesan']; ?>
                                            </div>
                                        </div>
                                    <?php } ?>
                                <?php } ?>
                            </div>
                        </div>
                        <div class="card-footer">
                            <form method="POST" class="d-flex">
                                <input type="hidden" name="user_id" value="<?php echo $user_id; ?>">
                                <textarea name="pesan" class="form-control me-2" placeholder="Tulis pesan..." required></textarea>
                                <button type="submit" class="btn btn-primary">Kirim</button>
                            </form>
                        </div>
                    </div>
                <?php } else { ?>
                    <div class="alert alert-info" role="alert">
                        Pilih user dari daftar untuk memulai percakapan.
                    </div>
                <?php } ?>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>