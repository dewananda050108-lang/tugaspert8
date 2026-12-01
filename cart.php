<?php
session_start();

// data produk (sama seperti di produk.php)
$produk = [
    1 => ["nama" => "Buku Tulis", "harga" => 5000],
    2 => ["nama" => "Pulpen", "harga" => 3000],
    3 => ["nama" => "Penggaris", "harga" => 4000]
];

// kosongkan keranjang
if (isset($_GET['kosongkan'])) {
    unset($_SESSION['cart']);
    header("Location: cart.php");
    exit();
}

// ambil isi keranjang dari session
$cart = [];
if (isset($_SESSION['cart'])) {
    $cart = $_SESSION['cart'];
}

$total = 0;
?>
<h1>Keranjang Belanja</h1>

<?php if (count($cart) == 0) { ?>
    <p>Keranjang masih kosong.</p>
<?php } else { ?>
    <table border="1" cellpadding="5">
        <tr>
            <th>Nama</th>
            <th>Harga</th>
            <th>Jumlah</th>
            <th>Subtotal</th>
        </tr>
        <?php foreach ($cart as $id => $jumlah) { ?>
            <?php if (isset($produk[$id])) { ?>
                <?php
                $subtotal = $produk[$id]['harga'] * $jumlah;
                $total = $total + $subtotal;
                ?>
                <tr>
                    <td><?php echo $produk[$id]['nama']; ?></td>
                    <td><?php echo $produk[$id]['harga']; ?></td>
                    <td><?php echo $jumlah; ?></td>
                    <td><?php echo $subtotal; ?></td>
                </tr>
            <?php } ?>
        <?php } ?>
    </table>

    <p><b>Total harga: Rp <?php echo $total; ?></b></p>
    <a href="cart.php?kosongkan=1">Kosongkan Keranjang</a>
<?php } ?>

<br><br>
<a href="produk.php">Kembali ke daftar produk</a>
