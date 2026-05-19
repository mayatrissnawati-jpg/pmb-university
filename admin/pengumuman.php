<?php
include '../config/koneksi.php';

if(isset($_GET['lulus'])){

    $id = $_GET['lulus'];

    mysqli_query(
        $koneksi,
        "UPDATE users
        SET hasil='Lulus'
        WHERE id='$id'"
    );

    header("Location:pengumuman.php");
}

if(isset($_GET['gagal'])){

    $id = $_GET['gagal'];

    mysqli_query(
        $koneksi,
        "UPDATE users
        SET hasil='Tidak Lulus'
        WHERE id='$id'"
    );

    header("Location:pengumuman.php");
}

$data = mysqli_query(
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

<title>Pengumuman</title>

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

📢 Pengumuman Hasil

</h2>

<p class="text-muted">

Kelola hasil seleksi mahasiswa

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

<?= $d['jurusan']; ?>

</td>

<td>

<?php if(
$d['hasil']=='Lulus'
){ ?>

<span class="badge
bg-success rounded-pill">

Lulus

</span>

<?php }elseif(
$d['hasil']=='Tidak Lulus'
){ ?>

<span class="badge
bg-danger rounded-pill">

Tidak Lulus

</span>

<?php }else{ ?>

<span class="badge
bg-warning text-dark rounded-pill">

Belum Ada

</span>

<?php } ?>

</td>

<td class="text-center">

<a href="?lulus=<?= $d['id']; ?>"
class="btn btn-success btn-sm rounded-pill">

<i class="bi bi-check-lg"></i>

Lulus

</a>

<a href="?gagal=<?= $d['id']; ?>"
class="btn btn-danger btn-sm rounded-pill">

<i class="bi bi-x-lg"></i>

Tidak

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