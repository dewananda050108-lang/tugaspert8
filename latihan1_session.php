<?php
// Latihan 1: Konsep Session
session_start();

// siapkan keranjang kalau belum ada
if (!isset($_SESSION['keranjang'])) {
    $_SESSION['keranjang'] = [];
}

// tambah barang ke keranjang
if (isset($_POST['tambah'])) {
    $_SESSION['keranjang'][] = $_POST['barang'];
}

// login sederhana
if (isset($_POST['login'])) {
    $_SESSION['username'] = $_POST['username'];
}

// logout: hapus session
if (isset($_POST['logout'])) {
    session_destroy();
    header("Location: latihan1_session.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Latihan 1: Konsep Session</title>
</head>
<body>
    <h1>Latihan 1: Konsep Session</h1>

    <!-- DASAR -->
    <h2>Dasar: Cookie Session</h2>
    <p>Buka F12 > Application > Cookies, lalu cocokkan dengan data di bawah.</p>
    <p>Nama cookie : <?php echo session_name(); ?></p>
    <p>Nilai (Session ID) : <?php echo session_id(); ?></p>
    <p>Expires : Session (hilang saat browser ditutup)</p>

    <!-- MENENGAH -->
    <h2>Menengah: Klasifikasi Data</h2>
    <table border="1" cellpadding="5">
        <tr>
            <th>Data</th>
            <th>Penyimpanan</th>
            <th>Alasan</th>
        </tr>
        <tr>
            <td>Tema gelap</td>
            <td>Cookie</td>
            <td>Cuma preferensi, harus tetap ada walau browser ditutup</td>
        </tr>
        <tr>
            <td>Isi keranjang</td>
            <td>Session</td>
            <td>Sifatnya sementara selama user belanja</td>
        </tr>
        <tr>
            <td>Password</td>
            <td>Database</td>
            <td>Harus aman, disimpan dalam bentuk hash</td>
        </tr>
        <tr>
            <td>Jumlah kunjungan</td>
            <td>Database</td>
            <td>Datanya harus permanen</td>
        </tr>
        <tr>
            <td>Role user</td>
            <td>Session</td>
            <td>Diambil dari database saat login, jangan di cookie karena bisa diubah user</td>
        </tr>
    </table>

    <!-- TANTANGAN -->
    <h2>Tantangan: Keranjang Tamu</h2>
    <p>
        Keranjang tamu disimpan di session. Session ID disimpan di cookie yang
        tidak punya tanggal expired, jadi saat browser ditutup cookie hilang dan
        server menganggap kita pengunjung baru, sehingga keranjang hilang.
        Setelah login, keranjang disimpan di database berdasarkan akun user,
        jadi tetap ada walaupun browser ditutup.
    </p>

    <h3>Coba Sendiri</h3>
    <?php if (isset($_SESSION['username'])) { ?>
        <p>Halo, <?php echo $_SESSION['username']; ?>!</p>
        <form method="post">
            <button type="submit" name="logout">Logout</button>
        </form>
    <?php } else { ?>
        <form method="post">
            <input type="text" name="username" placeholder="Username">
            <button type="submit" name="login">Login</button>
        </form>
    <?php } ?>

    <br>
    <form method="post">
        <input type="text" name="barang" placeholder="Nama barang">
        <button type="submit" name="tambah">Tambah ke keranjang</button>
    </form>

    <h3>Isi Keranjang:</h3>
    <ul>
        <?php foreach ($_SESSION['keranjang'] as $item) { ?>
            <li><?php echo $item; ?></li>
        <?php } ?>
    </ul>
</body>
</html>
