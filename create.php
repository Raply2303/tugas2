<?php
include 'connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul = $_POST['judul'];
    $genre = $_POST['genre'];
    $sutradara = $_POST['sutradara'];
    $tahun = $_POST['tahun'];

    if ($tahun < 1888 || $tahun > 2025) {
        echo "Tahun film harus antara 1888 dan 2025.";
        exit;
    }


    $stmt = $connection->prepare("INSERT INTO film (judul, genre, sutradara, tahun) VALUES (?, ?, ?, ?)");

    if ($stmt) {

        $stmt->bind_param("ssss", $judul, $genre, $sutradara, $tahun);

        if ($stmt->execute()) {
            header("Location: index.php");
        } else {
            echo "Data gagal ditambahkan: " . $stmt->error;
        }

        $stmt->close();
    } else {
        echo "Gagal mempersiapkan statement: " . $connection->error;
    }
} else {
    header("Location: formtambah.php");
    exit;
}
