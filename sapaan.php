<?php
// simpan nama ke cookie
if (isset($_POST['simpan'])) {
    setcookie("nama", $_POST['nama'], time() + (30 * 24 * 60 * 60), "/");
    header("Location: sapaan.php");
    exit();
}
?>
<h1>Sapaan Pengunjung</h1>

<?php if (isset($_COOKIE['nama'])) { ?>
    <p>Selamat datang kembali, <?php echo htmlspecialchars($_COOKIE['nama']); ?></p>
<?php } else { ?>
    <form method="post">
        <input type="text" name="nama" placeholder="Nama kamu">
        <button name="simpan">Simpan</button>
    </form>
<?php } ?>

<!-- untuk coba lagi: hapus cookie "nama" lewat F12 > Application > Cookies -->
