<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Form Absensi</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
</head>
<body class="bg-light">

<?php include 'navbar.php'; ?>
<nav aria-label="breadcrumb" class="mt-3">
  <ol class="breadcrumb">
    <li class="breadcrumb-item">
         <a href="Home.php">Home</a>
    </li>
    <li class="breadcrumb-item active text-primary font-weight-bold">
      Form
    </li>
  </ol>
</nav>
<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-info text-white text-center">
            <h3>Form Absensi</h3>
        </div>
        <div class="card-body">

            <form action="table.php" method="POST">

                <div class="form-group">
                    <label>Nama</label>
                    <input type="text" name="nama" class="form-control" required>
                </div>

                <div class="form-group">
                    <label>NIP</label>
                    <input type="text" name="nip" class="form-control" required>
                </div>

                <div class="form-group">
                    <label>Jobdesk</label>
                    <input type="text" name="jobdesk" class="form-control" required>
                </div>

                <div class="form-group">
                    <label>Ruang</label><br>
                    <input type="radio" name="Ruang" value="2.12" required> 2.12
                    <input type="radio" name="Ruang" value="3.14"> 3.11
                </div>

                <div class="form-group">
                    <label>Status Kehadiran</label><br>
                    <input type="radio" name="absen" value="Hadir" required> Hadir
                    <input type="radio" name="absen" value="Izin"> Izin
                    <input type="radio" name="absen" value="Sakit"> Sakit
                </div>

                <button type="submit" class="btn btn-primary">Kirim</button>

            </form>

        </div>
    </div>
</div>

<!-- Script Bootstrap -->
<script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.bundle.min.js"></script>

</body>
</html>