<?php
session_start();

$pesan = "";

if (isset($_GET['expired'])) {
    $pesan = "Sesi Anda berakhir";
}
if (isset($_GET['fp'])) {
    $pesan = "User-Agent berubah, Anda di-logout paksa";
}

if (isset($_POST['login'])) {
    if ($_POST['username'] == "admin" && $_POST['password'] == "123") {
        $_SESSION['login'] = true;
        $_SESSION['last'] = time();                       // waktu terakhir aktif
        $_SESSION['fp'] = md5($_SERVER['HTTP_USER_AGENT']); // hash User-Agent
        header("Location: dashboard.php");
        exit();
    } else {
        $pesan = "Login gagal";
    }
}
?>
<h1>Login</h1>

<?php if ($pesan != "") { ?>
    <p style="color:red"><?php echo $pesan; ?></p>
<?php } ?>

<form method="post">
    <input type="text" name="username" placeholder="Username"><br>
    <input type="password" name="password" placeholder="Password"><br>
    <button name="login">Login</button>
</form>
