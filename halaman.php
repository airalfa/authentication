<?php
session_start();

if (!isset($_SESSION["login"])) {
    header("Location: login.php");
    exit;
}

echo "Halo, " . $_SESSION["username"];

?>

<a href="index.php">Halaman Admin</a>