<?php
include '../config/koneksi.php';

$total =
mysqli_num_rows(
mysqli_query(
$koneksi,
"SELECT * FROM users
WHERE role='mahasiswa'"
));

$lulus =
mysqli_num_rows(
mysqli_query(
$koneksi,
"SELECT * FROM users
WHERE hasil='Lulus'"
));

$bayar =
mysqli_num_rows(
mysqli_query(
$koneksi,
"SELECT * FROM users
WHERE pembayaran='Sudah Bayar'"
));

$admin = $_SESSION['nama'];
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Dashboard Admin</title>

<!-- Bootstrap -->

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<!-- Bootstrap Icon -->

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<!-- CSS -->

<link rel="stylesheet"
href="../assets/css/style.css">

<style>

/* BODY */

body{
    background:#f1f5f9;
    font-family:'Poppins',sans-serif;
}

/* SIDEBAR */

.sidebar{

    width:260px;
    min-height:100vh;

    background:white;

    box-shadow:
    0 0 30px rgba(0,0,0,0.05);

    padding:25px;

    position:fixed;
}

.sidebar h3{
    color:#0f172a;
    font-weight:700;
}

.sidebar a{

    display:flex;
    align-items:center;
    gap:12px;

    text-decoration:none;

    color:#475569;

    padding:14px 16px;

    border-radius:14px;

    margin-bottom:10px;

    transition:0.3s;
}

.sidebar a:hover{

    background:#e0f2fe;

    color:#0ea5e9;
}

/* MAIN */

.main-content{

    margin-left:280px;
    padding:30px;
}

/* TOPBAR */

.topbar{

    background:white;

    padding:20px 30px;

    border-radius:20px;

    display:flex;
    justify-content:space-between;
    align-items:center;

    box-shadow:
    0 5px 20px rgba(0,0,0,0.05);

    margin-bottom:30px;
}

/* PROFILE */

.profile-box{

    display:flex;
    align-items:center;
    gap:15px;
}

.profile-img{

    width:50px;
    height:50px;

    border-radius:50%;

    object-fit:cover;
}

/* CARD */

.stat-card{

    background:white;

    border-radius:25px;

    padding:30px;

    box-shadow:
    0 10px 30px rgba(0,0,0,0.05);

    transition:0.3s;
}

.stat-card:hover{
    transform:translateY(-5px);
}

.icon-box{

    width:65px;
    height:65px;

    border-radius:20px;

    display:flex;
    align-items:center;
    justify-content:center;

    font-size:28px;

    color:white;

    margin-bottom:20px;
}

.bg1{
    background:#38bdf8;
}

.bg2{
    background:#22c55e;
}

.bg3{
    background:#f59e0b;
}

/* TEXT */

.title{
    color:#0f172a;
    font-weight:700;
}

.subtitle{
    color:#64748b;
}

</style>

</head>

<body>

<!-- SIDEBAR -->

<div class="sidebar">

<h3 class="mb-4">
🎓 PMB Admin
</h3>

<a href="dashboard.php">

<i class="bi bi-grid-fill"></i>
Dashboard

</a>

<a href="seleksi.php">

<i class="bi bi-folder-check"></i>
Seleksi Berkas

</a>

<a href="pengumuman.php">

<i class="bi bi-megaphone-fill"></i>
Pengumuman

</a>

<a href="pembayaran.php">

<i class="bi bi-credit-card-fill"></i>
Pembayaran

</a>

<a href="ospek.php">

<i class="bi bi-mortarboard-fill"></i>
OSPEK

</a>

<hr>

<a href="../shared/profil.php">

Profil

</a>

</a>

<a href="../auth/logout.php"
class="text-danger">

<i class="bi bi-box-arrow-right"></i>
Logout

</a>

</div>

<!-- MAIN -->

<div class="main-content">

<!-- TOPBAR -->

<div class="topbar">

<div>

<h3 class="title">
Dashboard Admin
</h3>

<p class="subtitle mb-0">

Selamat datang kembali,
<?= $admin; ?>

</p>

</div>

<div class="profile-box">

<img
src="https://i.pravatar.cc/150?img=12"
class="profile-img">

<div>

<h6 class="mb-0 fw-bold">
<?= $admin; ?>
</h6>

<small class="text-muted">
Administrator
</small>

</div>

</div>

</div>

<!-- STATISTIK -->

<div class="row g-4">

<!-- TOTAL -->

<div class="col-md-4">

<div class="stat-card">

<div class="icon-box bg1">

<i class="bi bi-people-fill"></i>

</div>

<h5 class="text-muted">
Total Mahasiswa
</h5>

<h1 class="fw-bold">

<?= $total; ?>

</h1>

</div>

</div>

<!-- LULUS -->

<div class="col-md-4">

<div class="stat-card">

<div class="icon-box bg2">

<i class="bi bi-patch-check-fill"></i>

</div>

<h5 class="text-muted">
Mahasiswa Lulus
</h5>

<h1 class="fw-bold">

<?= $lulus; ?>

</h1>

</div>

</div>

<!-- PEMBAYARAN -->

<div class="col-md-4">

<div class="stat-card">

<div class="icon-box bg3">

<i class="bi bi-wallet2"></i>

</div>

<h5 class="text-muted">
Sudah Pembayaran
</h5>

<h1 class="fw-bold">

<?= $bayar; ?>

</h1>

</div>

</div>

</div>

<!-- TABEL -->

<div class="card border-0 shadow-sm rounded-4 mt-5">

<div class="card-body">

<h5 class="fw-bold mb-4">

📋 Aktivitas Sistem PMB

</h5>

<table class="table align-middle">

<thead class="table-light">

<tr>

<th>Aktivitas</th>
<th>Status</th>
<th>Tanggal</th>

</tr>

</thead>

<tbody>

<tr>

<td>Pendaftaran Mahasiswa Baru</td>

<td>
<span class="badge bg-success">
Aktif
</span>
</td>

<td>19 Mei 2026</td>

</tr>

<tr>

<td>Seleksi Berkas</td>

<td>
<span class="badge bg-primary">
Berjalan
</span>
</td>

<td>20 Mei 2026</td>

</tr>

<tr>

<td>Pengumuman Hasil</td>

<td>
<span class="badge bg-warning text-dark">
Menunggu
</span>
</td>

<td>25 Mei 2026</td>

</tr>

</tbody>

</table>

</div>

</div>

</div>

</body>
</html>