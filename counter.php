<?php
session_start();

// kalau tombol reset ditekan, counter jadi 0
if (isset($_POST['reset'])) {
    $_SESSION['counter'] = 0;
} else {
    // kalau tidak, counter ditambah 1
    if (isset($_SESSION['counter'])) {
        $_SESSION['counter'] = $_SESSION['counter'] + 1;
    } else {
        $_SESSION['counter'] = 1;
    }
}
?>
<h1>Counter Kunjungan</h1>
<p>Anda mengunjungi halaman ini <?php echo $_SESSION['counter']; ?> kali</p>
<p>Tekan F5 untuk menambah hitungan.</p>

<form method="post">
    <button type="submit" name="reset">Reset</button>
</form>
