<?php
$connection = mysqli_connect("localhost", "root", "", "ganteng");

if (!$connection) {
    echo "Koneksi database gagal : " . mysqli_connect_error();
}
?>
