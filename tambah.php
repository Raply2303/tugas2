<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
<style>
    body {
        background-color: #b0e095ff;
    }
    .card {
        border-radius: 10px;
        padding: 20px;
    }
    h2 {
        text-align: center;
        margin-bottom: 20px;
        font-weight: bold;
    }
    input[type="text"], input[type="number"], select {
        width: 100%;
        padding: 10px;
        margin: 5px 0 15px 0;
        border: 1px solid #ccc;
        border-radius: 5px;
    }
    button {
        width: 100%;
    }
</style>
<body>
    <nav class="navbar navbar-expand-lg" style="background-color: #1e7f36ff;">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">Manajemen</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link" aria-current="page" href="index.php">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link active" href="tambah.php">Tambah Film</a>
        </li>
      </ul>
    </div>
  </div>
</nav>

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow-lg">
                    <div class="card-body">
                        <h2>Tambah FILM</h2>
                        <form action="create.php" method="POST">
                            <label for="judul">Judul Film</label><br>
                            <input type="text" id="judul" name="judul" placeholder="Judul Film" required><br>

                            <label for="genre">Genre</label><br>
                            <select class="form-select" aria-label="Default select example" name = "genre">
                            <option  selected>Pilih Genre</option>
                            <option  value="1">Romance</option>
                            <option  value="2">Action</option>
                            <option  value="3">Horror</option>
                            <option  value="4">Comedy</option>
                            </select>
        
        <label for="sutradara">Sutradara</label><br>
        <input type="text" id="sutradara" name="sutradara" placeholder="Sutradara" required><br>
        <label for="tahun">Tahun</label><br>
        <input type="number" id="tahun" name="tahun" placeholder="Tahun" min="1888" max="2025"><br>
        
        <button type="submit" class="btn btn-success">Tambah</button>
    </form>
    <a href="index.php"></a>
            </div>
        </div>
    </div>
</body>
</html>