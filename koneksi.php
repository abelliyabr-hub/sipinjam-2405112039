<?php
// koneksi ke database
$host = "localhost";
$user = "root";
$pass = "123";
$db   = "db_sipinjam";

$conn = mysqli_connect($host, $user, $pass, $db);
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
