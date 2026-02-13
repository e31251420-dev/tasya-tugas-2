<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Absensi</title>

    
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">

    
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap4.min.css">
</head>
<body class="bg-light">

<?php include 'navbar.php'; ?>
<nav aria-label="breadcrumb" class="mt-3">
  <ol class="breadcrumb">
    <li class="breadcrumb-item">
         <a href="Home.php">Home</a>
    </li>
    <li class="breadcrumb-item">
      <a href="form.php"> Form </a>
    </li>
    <li class="breadcrumb-item active text-primary font-weight-bold">
      Tabel
    </li>
  </ol>
</nav>
<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header text-center bg-info text-white">
            <h3>Data Absensi Pegawai</h3>
        </div>
        <div class="card-body">

            <table id="example" class="table table-striped table-bordered text-center">
                <thead class="bg-light">
                    <tr>
                        <th>Nama</th>
                        <th>NIP</th>
                        <th>Jobdesk</th>
                        <th>Ruangan</th>
                        <th>Kehadiran</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Supri</td>
                        <td>125001</td>
                        <td>Vaksinator</td>
                        <td>3.11</td>
                        <td>Hadir</td>
                    </tr>
                    <tr>
                        <td>Yudhi</td>
                        <td>312514</td>
                        <td>Griding</td>
                        <td>2.12</td>
                        <td>Hadir</td>
                    </tr>
                    <tr>
                        <td>Jovan</td>
                        <td>220103</td>
                        <td>Vaksinator</td>
                        <td>3.11</td>
                        <td>Sakit</td>
                    </tr>
                    <tr>
                        <td>Dani</td>
                        <td>220104</td>
                        <td>Griding</td>
                        <td>2.12</td>
                        <td>Hadirr</td>
                    </tr>
                    <tr>
                        <td>Edo</td>
                        <td>220105</td>
                        <td>Vaksinator</td>
                        <td>3.11</td>
                        <td>Hadir</td>
                    </tr>
                    <tr>
                        <td>Fino</td>
                        <td>220106</td>
                        <td>Vaksinator</td>
                        <td>2.12</td>
                        <td>Izin</td>
                    </tr>
                    <tr>
                        <td>Gilang Ramadhan</td>
                        <td>220107</td>
                        <td>Griding</td>
                        <td>3.11</td>
                        <td>Hadir</td>
                    </tr>
                </tbody>
            </table>

        </div>
    </div>
</div>


<script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>


<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.bundle.min.js"></script>


<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap4.min.js"></script>

<script>
$(document).ready(function() {
    $('#example').DataTable({
        "pageLength": 3,
        "lengthChange": false
    });
});
</script>

</body>
</html>