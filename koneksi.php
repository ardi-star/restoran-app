<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "db_restaurant_db";

$comm = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("koneksi gagal");
}

?>