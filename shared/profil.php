<?php
include '../config/koneksi.php';

/* =========================
   CEK LOGIN
========================= */

if(!isset($_SESSION['login'])){

    header("Location:../auth/login.php");
    exit;
}

/* =========================
   AMBIL DATA USER
========================= */

$id = $_SESSION['id'];

$data = mysqli_query(

$koneksi,

"SELECT * FROM users
WHERE id='$id'"

);

$d = mysqli_fetch_array($data);

/* =========================
   FOTO PROFILE
========================= */

$foto = trim($d['foto']);

if(

    empty($foto) ||

    !file_exists("../gambar/".$foto)

){

    $foto = 'default.png';
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Profil User</title>

<!-- Bootstrap -->

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<!-- Bootstrap Icons -->

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<!-- Google Font -->

<link rel="preconnect"
href="https://fonts.googleapis.com">

<link rel="preconnect"
href="https://fonts.gstatic.com"
crossorigin>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
rel="stylesheet">

<style>

*{

    font-family:'Poppins',sans-serif;
}

body{

    background:
    linear-gradient(
    135deg,
    #f8fbff,
    #eef6ff
    );

    min-height:100vh;
}

/* CARD */

.profile-card{

    background:white;

    border-radius:35px;

    overflow:hidden;

    box-shadow:
    0 15px 40px rgba(15,23,42,0.08);
}

/* HEADER */

.profile-header{

    background:
    linear-gradient(
    135deg,
    #38bdf8,
    #0ea5e9
    );

    padding:60px 40px;

    text-align:center;

    position:relative;

    overflow:hidden;
}

.profile-header::before{

    content:'';

    position:absolute;

    width:250px;
    height:250px;

    background:
    rgba(255,255,255,0.15);

    border-radius:50%;

    top:-80px;
    right:-60px;
}

.profile-header::after{

    content:'';

    position:absolute;

    width:180px;
    height:180px;

    background:
    rgba(255,255,255,0.1);

    border-radius:50%;

    bottom:-60px;
    left:-50px;
}

/* FOTO */

.profile-img{

    width:150px;
    height:150px;

    border-radius:50%;

    object-fit:cover;

    border:6px solid white;

    box-shadow:
    0 8px 25px rgba(0,0,0,0.2);

    position:relative;

    z-index:2;
}

/* INFO */

.info-box{

    background:#f8fafc;

    border-radius:22px;

    padding:22px;

    transition:0.3s;

    border:1px solid #e2e8f0;

    height:100%;
}

.info-box:hover{

    transform:translateY(-4px);

    box-shadow:
    0 10px 25px rgba(0,0,0,0.05);
}

.info-box h6{

    color:#64748b;

    font-size:14px;

    margin-bottom:8px;
}

.info-box p{

    margin:0;

    font-size:16px;

    font-weight:600;

    color:#0f172a;
}

/* BUTTON */

.btn-custom{

    background:
    linear-gradient(
    135deg,
    #38bdf8,
    #0ea5e9
    );

    border:none;

    color:white;

    border-radius:30px;

    padding:12px 26px;

    font-weight:600;

    transition:0.3s;
}

.btn-custom:hover{

    transform:translateY(-2px);

    color:white;

    box-shadow:
    0 8px 20px rgba(14,165,233,0.3);
}

/* BADGE */

.role-badge{

    background:
    rgba(255,255,255,0.2);

    padding:8px 18px;

    border-radius:30px;

    display:inline-block;

    margin-top:15px;

    color:white;

    font-weight:500;

    position:relative;

    z-index:2;
}

/* ALERT */

.alert{

    border:none;

    border-radius:18px;

    padding:18px;
}

</style>

</head>

<body>

<div class="container py-5">

<div class="row justify-content-center">

<div class="col-lg-9">

<div class="profile-card">

<!-- =========================
     HEADER
========================= -->

<div class="profile-header">

<img
src="../gambar/<?= $foto; ?>"
class="profile-img mb-4">

<h2 class="fw-bold text-white mb-2">

<?= $d['nama']; ?>

</h2>

<p class="text-white mb-0">

<?= $d['email']; ?>

</p>

<div class="role-badge">

<?= ucfirst($d['role']); ?>

</div>

</div>

<!-- =========================
     BODY
========================= -->

<div class="p-5">

<!-- TITLE -->

<div class="d-flex
justify-content-between
align-items-center
flex-wrap
gap-3
mb-5">

<div>

<h3 class="fw-bold mb-1">

📋 Biodata User

</h3>

<p class="text-muted mb-0">

Informasi lengkap akun pengguna PMB

</p>

</div>

<a href="edit_profil.php"
class="btn btn-custom">

<i class="bi bi-pencil-square"></i>

Edit Profil

</a>

</div>

<!-- =========================
     DATA
========================= -->

<div class="row g-4">

<!-- ROLE -->

<div class="col-md-6">

<div class="info-box">

<h6>Role</h6>

<p>

<?= ucfirst($d['role']); ?>

</p>

</div>

</div>

<!-- JURUSAN -->

<div class="col-md-6">

<div class="info-box">

<h6>Jurusan</h6>

<p>

<?= $d['jurusan']; ?>

</p>

</div>

</div>

<!-- NIK -->

<div class="col-md-6">

<div class="info-box">

<h6>NIK</h6>

<p>

<?= $d['nik']; ?>

</p>

</div>

</div>

<!-- NO HP -->

<div class="col-md-6">

<div class="info-box">

<h6>No HP</h6>

<p>

<?= $d['no_hp']; ?>

</p>

</div>

</div>

<!-- STATUS BERKAS -->

<div class="col-md-6">

<div class="info-box">

<h6>Status Berkas</h6>

<p>

<?= $d['status_berkas']; ?>

</p>

</div>

</div>

<!-- HASIL -->

<div class="col-md-6">

<div class="info-box">

<h6>Hasil Seleksi</h6>

<p>

<?= $d['hasil']; ?>

</p>

</div>

</div>

<!-- PEMBAYARAN -->

<div class="col-md-6">

<div class="info-box">

<h6>Status Pembayaran</h6>

<p>

<?= $d['pembayaran']; ?>

</p>

</div>

</div>

<!-- OSPEK -->

<div class="col-md-6">

<div class="info-box">

<h6>Status OSPEK</h6>

<p>

<?= $d['ospek']; ?>

</p>

</div>

</div>

<!-- ALAMAT -->

<div class="col-12">

<div class="info-box">

<h6>Alamat</h6>

<p>

<?= $d['alamat']; ?>

</p>

</div>

</div>

</div>

<!-- =========================
     ALERT ROLE
========================= -->

<?php if($d['role']=='admin'){ ?>

<div class="alert alert-primary mt-5">

<i class="bi bi-shield-check"></i>

Anda login sebagai <b>Admin PMB</b>

</div>

<?php }else{ ?>

<div class="alert alert-success mt-5">

<i class="bi bi-mortarboard-fill"></i>

Anda login sebagai <b>Mahasiswa</b>

</div>

<?php } ?>

<!-- =========================
     BUTTON
========================= -->

<div class="mt-4 d-flex flex-wrap gap-3">

<?php if($d['role']=='admin'){ ?>

<a href="../admin/dashboard.php"
class="btn btn-outline-secondary rounded-pill px-4 py-2">

<i class="bi bi-arrow-left"></i>

Kembali ke Dashboard

</a>

<?php }else{ ?>

<a href="../mahasiswa/dashboard.php"
class="btn btn-outline-secondary rounded-pill px-4 py-2">

<i class="bi bi-arrow-left"></i>

Kembali ke Dashboard

</a>

<?php } ?>

<a href="../auth/logout.php"
class="btn btn-danger rounded-pill px-4 py-2">

<i class="bi bi-box-arrow-right"></i>

Logout

</a>

</div>

</div>

</div>

</div>

</div>

</div>

</body>
</html>