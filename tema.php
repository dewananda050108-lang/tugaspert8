<?php
// simpan tema ke cookie selama 30 hari
if (isset($_POST['simpan'])) {
    setcookie("tema", $_POST['tema'], time() + (30 * 24 * 60 * 60), "/");
    header("Location: tema.php");
    exit();
}

// hapus cookie (reset)
if (isset($_POST['reset'])) {
    setcookie("tema", "", time() - 3600, "/");
    header("Location: tema.php");
    exit();
}

// baca cookie, kalau belum ada pakai terang
$tema = "terang";
if (isset($_COOKIE['tema'])) {
    $tema = $_COOKIE['tema'];
}

if ($tema == "gelap") {
    $latar = "black";
    $teks = "white";
} else {
    $latar = "white";
    $teks = "black";
}
?>
<body style="background-color:<?php echo $latar; ?>; color:<?php echo $teks; ?>">
    <h1>Pilih Tema</h1>
    <p>Tema sekarang: <?php echo $tema; ?></p>

    <form method="post">
        <select name="tema">
            <option value="terang">Terang</option>
            <option value="gelap">Gelap</option>
        </select>
        <button name="simpan">Simpan</button>
        <button name="reset">Reset</button>
    </form>

    <a href="halaman_lain.php" style="color:<?php echo $teks; ?>">Ke halaman lain</a>
</body>
