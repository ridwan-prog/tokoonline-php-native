<?php
session_start();
include 'koneksi.php';

// Periksa apakah user sudah login
if (!isset($_SESSION['pelanggan'])) {
    echo "<script>alert('Anda harus login terlebih dahulu!');</script>";
    echo "<script>location='login.php';</script>";
    exit();
}

$user_id = $_SESSION['pelanggan']['id_pelanggan'];

// Menangani form kirim pesan
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['pesan'])) {
    $pesan = htmlspecialchars($_POST['pesan']);
    $koneksi->query("INSERT INTO chat (user_id, pesan) VALUES ('$user_id', '$pesan')");
    echo "<script>location='chat_user.php';</script>";
    exit();
}

// Ambil pesan antara user dan admin
$chat = $koneksi->query("SELECT * FROM chat WHERE user_id = '$user_id' ORDER BY waktu_kirim ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chat dengan Admin</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .chat-container {
            max-width: 600px;
            margin: 50px auto;
            background: #ffffff;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        .chat-header {
            background-color: #007bff;
            color: #ffffff;
            padding: 15px;
            text-align: center;
            border-top-left-radius: 8px;
            border-top-right-radius: 8px;
            font-size: 20px;
            font-weight: bold;
        }
        .chat-box {
            height: 400px;
            overflow-y: auto;
            padding: 15px;
            border-bottom: 1px solid #ddd;
        }
        .chat-bubble-user {
            text-align: right;
            margin-bottom: 10px;
        }
        .chat-bubble-user span {
            background-color: #007bff;
            color: #ffffff;
            padding: 5px 10px;
            border-radius: 15px;
            display: inline-block;
            max-width: 80%;
            word-wrap: break-word;
        }
        .chat-bubble-admin {
            text-align: left;
            margin-bottom: 10px;
        }
        .chat-bubble-admin span {
            background-color: #28a745;
            color: #ffffff;
            padding: 5px 10px;
            border-radius: 15px;
            display: inline-block;
            max-width: 80%;
            word-wrap: break-word;
        }
        .chat-footer {
            padding: 15px;
        }
        .chat-footer textarea {
            resize: none;
            height: 60px;
            border-radius: 8px;
            border: 1px solid #ced4da;
        }
        .chat-footer button {
            background-color: #007bff;
            color: #ffffff;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }
        .chat-footer button:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
    <div class="chat-container">
        <div class="chat-header">Chat dengan Admin</div>
        <div class="chat-box">
            <?php while ($row = $chat->fetch_assoc()) { ?>
                <?php if ($row['admin_id'] == null) { ?>
                    <!-- Pesan dari user -->
                    <div class="chat-bubble-user">
                        <span><?php echo $row['pesan']; ?></span>
                    </div>
                <?php } else { ?>
                    <!-- Pesan dari admin -->
                    <div class="chat-bubble-admin">
                        <span><?php echo $row['pesan']; ?></span>
                    </div>
                <?php } ?>
            <?php } ?>
        </div>
        <div class="chat-footer">
            <form method="POST">
                <div class="form-group">
                    <textarea name="pesan" class="form-control" placeholder="Tulis pesan..." required></textarea>
                </div>
                <button type="submit" class="btn btn-primary btn-block">Kirim</button>
            </form>
        </div>
    </div>
</body>
</html>