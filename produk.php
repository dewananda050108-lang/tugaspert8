<?php
session_start();

// data produk
$produk = [
    1 => ["nama" => "Buku Tulis", "harga" => 5000],
    2 => ["nama" => "Pulpen", "harga" => 3000],
    3 => ["nama" => "Penggaris", "harga" => 4000]
];

// kalau tombol Tambah diklik (?tambah=id)
if (isset($_GET['tambah'])) {
    $id = (int) $_GET['tambah'];

    if (isset($produk[$id])) {
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }

        if (isset($_SESSION['cart'][$id])) {
            $_SESSION['cart'][$id] = $_SESSION['cart'][$id] + 1;
        } else {
            $_SESSION['cart'][$id] = 1;
        }
    }

    // balik ke halaman produk supaya tidak bertambah lagi saat refresh
    header("Location: produk.php");
    exit();
}
?>
<h1>Daftar Produk</h1>

<?php foreach ($produk as $id => $p) { ?>
    <p>
        <?php echo $p['nama']; ?> - Rp <?php echo $p['harga']; ?>
        <a href="produk.php?tambah=<?php echo $id; ?>">[Tambah ke keranjang]</a>
    </p>
<?php } ?>

<br>
<a href="cart.php">Lihat Keranjang</a>
