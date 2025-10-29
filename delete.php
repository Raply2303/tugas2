<?php
include 'connection.php';

$id = $_GET['id'];
echo($id);

$sql = "DELETE FROM film WHERE id = $id";

if ($connection->query($sql) === TRUE) {
    echo "<script>alert('Apakah anda yakin iingin menghapus film ini?'); window.location.href='index.php';</script>";
} else {
    echo "Error: " . $connection->error;
    echo "<br><a href='index.php'></a>";
}

$connection->close();
?>