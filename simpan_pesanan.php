<?php

include 'koneksi.php';

$data = json_decode(file_get_contents("php://input"), true);

$nama  = $data['nama'];
$total = $data['total'];
$cart  = $data['cart'];

mysqli_query($conn,"
    INSERT INTO pelanggan
    VALUES(
        NULL,
        '$nama',
        '$total',
        NOW()
    )
");

$pelanggan_id = mysqli_insert_id($conn);

foreach($cart as $item){

    $menu  = $item['nama'];
    $harga = $item['harga'];

    mysqli_query($conn,"
        INSERT INTO pesanan
        VALUES(
            NULL,
            '$pelanggan_id',
            '$menu',
            '$harga'
        )
    ");
}

echo "Pembayaran berhasil";

?>