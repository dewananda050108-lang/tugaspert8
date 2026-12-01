<?php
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
    <h1>Halaman Lain</h1>
    <p>Warna halaman ini mengikuti tema di cookie.</p>
    <a href="tema.php" style="color:<?php echo $teks; ?>">Kembali</a>
</body>
