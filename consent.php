<?php
// kalau klik Setuju, simpan cookie selama 1 tahun
if (isset($_POST['setuju'])) {
    setcookie("consent", "ya", time() + (365 * 24 * 60 * 60), "/");
    header("Location: consent.php");
    exit();
}
?>
<h1>Halaman Website</h1>
<p>Ini isi halaman website.</p>

<?php if (!isset($_COOKIE['consent'])) { ?>
    <div style="background:black; color:white; padding:10px">
        <p>Website ini menggunakan cookie.</p>
        <form method="post">
            <button name="setuju">Setuju</button>
        </form>
    </div>
<?php } ?>

<!-- untuk coba lagi: hapus cookie "consent" lewat F12 > Application > Cookies -->
