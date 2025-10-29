<?php
include 'connection.php';

$id = $_POST['id'];
$judul = $_POST['judul'];
$genre = $_POST['genre'];
$sutradara = $_POST['sutradara'];
$tahun = $_POST['tahun_rilis'];

$sql = "UPDATE film SET judul='$judul', genre='$genre', tahun='$tahun', sutradara='$sutradara' WHERE id=$id";

if ($connection->query($sql) === TRUE) {
    echo "Data film berhasil diupdate";
    echo "<br><a href='index.php'>Menu Utama</a>";
} else {
    echo "Error: " . $connection->error;
}

$connection->close();
?>