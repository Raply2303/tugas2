<?php
include 'connection.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Utama</title>
</head>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
<body>
    <nav class="navbar navbar-expand-lg" style="background-color: #1e7f36ff;">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">Manajemen Film</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="#">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="tambah.php">Tambah Film</a>
        </li>
      </ul>
    </div>
  </div>
</nav>

  <div class="container mt-5">
    <div class="col-md-6">
  <h2>Selamat Datang di Manajemen Film</h2>
  <h6>Ini adalah daftar film Anda</h6>
  <table class="table table-light table-bordered mt-4">
    <thead class="table-success">
      <tr>
        <th>No</th>
        <th>Judul Film</th>
        <th>Genre</th>
        <th>Tahun Rilis</th>
        <th>Sutradara</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $no = 1;
      $query = mysqli_query($connection, "select * from film");
      while ($data = mysqli_fetch_array($query)) {
      ?>
      <tr>
        <td><?= $no++; ?></td>
        <td><?= $data['judul']; ?></td>
        <td><?= $data['genre']; ?></td>
        <td><?= $data['tahun']; ?></td>
        <td><?= $data['sutradara']; ?></td>
        <td>
          <a href="edit.php?id=<?= $data['id']; ?>" class='btn btn-primary btn-sm'>Edit</a>
          <a href="delete.php?id=<?= $data['id']; ?>" class='btn btn-danger btn-sm'>Delete</a>
      </td>
      </tr>
      <?php
      }
      ?>
    </tbody>
  </table>
  </div>
</div>
</div>
</body>
</html>