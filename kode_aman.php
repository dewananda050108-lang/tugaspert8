<?php
// cookie session dibuat HttpOnly (tidak bisa dibaca JavaScript)
session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
session_start();

// data user (normalnya dari database). Password disimpan dalam bentuk hash
$user_db = "admin";
$pass_db = password_hash("Admin123", PASSWORD_DEFAULT);
$role_db = "admin";

// pakai isset supaya tidak error kalau form belum dikirim
if (isset($_POST['user']) && isset($_POST['pass'])) {
    if ($_POST['user'] === $user_db && password_verify($_POST['pass'], $pass_db)) {
        session_regenerate_id(true);    // ganti session ID setelah login
        $_SESSION['login'] = true;
        $_SESSION['role'] = $role_db;   // role disimpan di session, bukan cookie
        echo "Login berhasil<br>";
    } else {
        echo "Login gagal<br>";
    }
}

// htmlspecialchars supaya script tidak dijalankan
$nama = $_GET['nama'] ?? "";
echo "Halo " . htmlspecialchars($nama, ENT_QUOTES, 'UTF-8');
?>

<form method="post">
    <input type="text" name="user" placeholder="Username"><br>
    <input type="password" name="pass" placeholder="Password"><br>
    <button>Login</button>
</form>
<!-- akun uji coba: admin / Admin123 -->
