<?php
include '../config/koneksi.php';

if(isset($_GET['terima'])){

    $id = $_GET['terima'];

    mysqli_query(
    $koneksi,

    "UPDATE users
    SET status_berkas='Diterima'
    WHERE id='$id'"
    );

    header("Location:seleksi.php");
}

if(isset($_GET['tolak'])){

    $id = $_GET['tolak'];

    mysqli_query(
    $koneksi,

    "UPDATE users
    SET status_berkas='Ditolak'
    WHERE id='$id'"
    );

    header("Location:seleksi.php");
}

$data =
mysqli_query(
$koneksi,
"SELECT * FROM users
WHERE role='mahasiswa'"
);
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Seleksi Berkas</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<link rel="stylesheet"
href="../assets/css/style.css">

</head>

<body>

<?php include 'navbar.php'; ?>

<div class="container py-5">

<div class="d-flex
justify-content-between
align-items-center
mb-4">

<div>

<h2 class="fw-bold">

📂 Seleksi Berkas

</h2>

<p class="text-muted">

Verifikasi dokumen mahasiswa

</p>

</div>

<a href="dashboard.php"
class="btn btn-outline-primary rounded-pill">

<i class="bi bi-arrow-left"></i>
Dashboard

</a>

</div>

<div class="card border-0 shadow-lg rounded-4">

<div class="card-body p-4">

<div class="table-responsive">

<table class="table align-middle table-hover">

<thead class="table-light">

<tr>

<th>Nama</th>
<th>Email</th>
<th>Jurusan</th>
<th>Status</th>
<th class="text-center">
Aksi
</th>

</tr>

</thead>

<tbody>

<?php while($d=mysqli_fetch_array($data)){ ?>

<tr>

<td class="fw-semibold">

<?= $d['nama']; ?>

</td>

<td>

<?= $d['email']; ?>

</td>

<td>

<?= $d['jurusan']; ?>

</td>

<td>

<?php if(
$d['status_berkas']
=='Diterima'
){ ?>

<span class="badge
bg-success rounded-pill">

Diterima

</span>

<?php }elseif(
$d['status_berkas']
=='Ditolak'
){ ?>

<span class="badge
bg-danger rounded-pill">

Ditolak

</span>

<?php }else{ ?>

<span class="badge
bg-warning text-dark rounded-pill">

Menunggu

</span>

<?php } ?>

</td>

<td class="text-center">

<a href="?terima=<?= $d['id']; ?>"
class="btn btn-success btn-sm rounded-pill">

<i class="bi bi-check-circle"></i>

Terima

</a>

<a href="?tolak=<?= $d['id']; ?>"
class="btn btn-danger btn-sm rounded-pill">

<i class="bi bi-x-circle"></i>

Tolak

</a>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

</div>

</div>

</body>
</html>