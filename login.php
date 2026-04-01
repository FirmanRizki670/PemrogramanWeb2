<?php
session_start();

// Definisikan username dan password yang valid dalam array
$valid_users = [
    'admin' => '1234'
];

// Cek apakah sudah ada 3 kali percobaan gagal
if (isset($_SESSION['attempts']) && $_SESSION['attempts'] >= 5) {
    if (isset($_SESSION['last_attempt']) && time() - $_SESSION['last_attempt'] < 60) {
        echo "Anda telah mencapai batas percobaan login. Coba lagi setelah beberapa menit.";
        exit;
    } else {
        $_SESSION['attempts'] = 0; // Reset after 1 minutes
    }
}

if (isset($_POST['username']) && isset($_POST['password'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Cek apakah username ada dalam array valid_users dan apakah password sesuai
    if (isset($valid_users[$username]) && $valid_users[$username] === $password) {
        // Jika login berhasil, reset percobaan login
        $_SESSION['attempts'] = 0;
        echo "Login berhasil! Selamat datang, $username.";
        // Arahkan ke halaman lain jika perlu
        // header("Location: dashboard.php");
        // exit();
    } else {
        // Jika login gagal, increment percobaan login
        if (!isset($_SESSION['attempts'])) {
            $_SESSION['attempts'] = 1;
        } else {
            $_SESSION['attempts']++;
        }
        $_SESSION['last_attempt'] = time();
        echo "Login gagal! Percobaan ke-" . $_SESSION['attempts'];

        if ($_SESSION['attempts'] >= 5) {
            echo "<br> Anda telah mencapai batas percobaan login.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
</head>
<body>

<h2>Login</h2>

<form action="login.php" method="POST">
    <label for="username">Username:</label><br>
    <input type="text" id="username" name="username" required><br><br>
    
    <label for="password">Password:</label><br>
    <input type="password" id="password" name="password" required><br><br>

    <input type="submit" value="Login">
</form>

</body>
</html>
