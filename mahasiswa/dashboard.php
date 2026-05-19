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
<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1">

<title>Dashboard Mahasiswa</title>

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

/* ===================================
   BODY
=================================== */

body{

    background:
    linear-gradient(
    135deg,
    #f8fbff,
    #eef6ff
    );

    min-height:100vh;

    overflow-x:hidden;
}

/* ===================================
   MAIN CONTENT
=================================== */

.main-content{

    margin-left:300px;

    padding:35px;
}

/* ===================================
   TITLE
=================================== */

.title{

    font-weight:700;

    color:#0f172a;
}

.subtitle{

    color:#64748b;
}

/* ===================================
   DASHBOARD CARD
=================================== */

.dashboard-card{

    background:white;

    border-radius:28px;

    padding:30px;

    border:1px solid #eef2f7;

    box-shadow:
    0 10px 35px rgba(0,0,0,0.05);

    transition:0.3s;

    height:100%;
}

.dashboard-card:hover{

    transform:translateY(-5px);

    box-shadow:
    0 15px 40px rgba(0,0,0,0.08);
}

/* ===================================
   ICON
=================================== */

.icon-box{

    width:70px;
    height:70px;

    border-radius:22px;

    display:flex;

    align-items:center;

    justify-content:center;

    color:white;

    font-size:30px;

    margin-bottom:20px;
}

/* ===================================
   COLORS
=================================== */

.bg1{

    background:
    linear-gradient(
    135deg,
    #38bdf8,
    #0ea5e9
    );
}

.bg2{

    background:
    linear-gradient(
    135deg,
    #22c55e,
    #16a34a
    );
}

.bg3{

    background:
    linear-gradient(
    135deg,
    #f59e0b,
    #d97706
    );
}

.bg4{

    background:
    linear-gradient(
    135deg,
    #a855f7,
    #7e22ce
    );
}

/* ===================================
   INFO CARD
=================================== */

.info-card{

    background:white;

    border-radius:28px;

    padding:35px;

    margin-top:35px;

    border:1px solid #eef2f7;

    box-shadow:
    0 10px 35px rgba(0,0,0,0.05);
}

/* ===================================
   BADGE
=================================== */

.status-badge{

    background:
    linear-gradient(
    135deg,
    #22c55e,
    #16a34a
    );

    color:white;

    padding:10px 18px;

    border-radius:30px;

    font-size:14px;

    font-weight:600;
}

/* ===================================
   QUICK LINK
=================================== */

.quick-link{

    text-decoration:none;
}

/* ===================================
   RESPONSIVE TABLET
=================================== */

@media(max-width:991px){

    .main-content{

        margin-left:0;

        padding:20px;
    }

    .title{

        font-size:28px;
    }

    .dashboard-card{

        padding:25px;
    }

    .info-card{

        padding:25px;
    }
}

/* ===================================
   RESPONSIVE MOBILE
=================================== */

@media(max-width:576px){

    .main-content{

        padding:15px;
    }

    .title{

        font-size:24px;
    }

    .subtitle{

        font-size:14px;
    }

    .dashboard-card{

        border-radius:22px;

        padding:22px;
    }

    .icon-box{

        width:60px;
        height:60px;

        border-radius:18px;

        font-size:24px;
    }

    .info-card{

        border-radius:22px;

        padding:22px;
    }

    .status-badge{

        width:100%;

        text-align:center;
    }
}

</style>

</head>

<body>

<!-- SIDEBAR -->

<?php include '../shared/sidebar.php'; ?>

<!-- MAIN CONTENT -->

<div class="main-content">

<!-- NAVBAR -->

<?php include '../shared/navbar.php'; ?>

<!-- HEADER -->

<div class="mb-4">

<h2 class="title">

Dashboard Mahasiswa

</h2>

<p class="subtitle">

Selamat datang kembali,
<b><?= $d['nama']; ?></b>

</p>

</div>

<!-- STATUS CARD -->

<div class="row g-4">

<!-- BERKAS -->

<div class="col-lg-3 col-md-6">

<div class="dashboard-card">

<div class="icon-box bg1">

<i class="bi bi-folder-check"></i>

</div>

<p class="text-muted mb-2">

Status Berkas

</p>

<h4 class="fw-bold">

<?= $d['status_berkas']; ?>

</h4>

<small class="text-success">

Dokumen sedang diverifikasi

</small>

</div>

</div>

<!-- HASIL -->

<div class="col-lg-3 col-md-6">

<div class="dashboard-card">

<div class="icon-box bg2">

<i class="bi bi-patch-check-fill"></i>

</div>

<p class="text-muted mb-2">

Hasil Seleksi

</p>

<h4 class="fw-bold">

<?= $d['hasil']; ?>

</h4>

<small class="text-success">

Pantau hasil seleksi terbaru

</small>

</div>

</div>

<!-- PEMBAYARAN -->

<div class="col-lg-3 col-md-6">

<div class="dashboard-card">

<div class="icon-box bg3">

<i class="bi bi-credit-card-fill"></i>

</div>

<p class="text-muted mb-2">

Pembayaran

</p>

<h4 class="fw-bold">

<?= $d['pembayaran']; ?>

</h4>

<small class="text-warning">

Segera lakukan pembayaran

</small>

</div>

</div>

<!-- OSPEK -->

<div class="col-lg-3 col-md-6">

<div class="dashboard-card">

<div class="icon-box bg4">

<i class="bi bi-mortarboard-fill"></i>

</div>

<p class="text-muted mb-2">

Status OSPEK

</p>

<h4 class="fw-bold">

<?= $d['ospek']; ?>

</h4>

<small class="text-primary">

Informasi kegiatan mahasiswa baru

</small>

</div>

</div>

</div>

<!-- INFORMASI -->

<div class="info-card">

<div class="d-flex
justify-content-between
align-items-center
flex-wrap
gap-3
mb-4">

<div>

<h4 class="fw-bold">

📋 Informasi PMB

</h4>

<p class="text-muted mb-0">

Informasi terbaru penerimaan mahasiswa baru

</p>

</div>

<span class="status-badge">

Aktif

</span>

</div>

<div class="row g-4">

<div class="col-lg-4 col-md-6">

<div class="dashboard-card">

<h5 class="fw-bold mb-3">

📂 Seleksi Berkas

</h5>

<p class="text-muted mb-0">

Pastikan seluruh dokumen
pendaftaran telah lengkap
dan sesuai ketentuan.

</p>

</div>

</div>

<div class="col-lg-4 col-md-6">

<div class="dashboard-card">

<h5 class="fw-bold mb-3">

💳 Pembayaran

</h5>

<p class="text-muted mb-0">

Lakukan pembayaran daftar ulang
setelah dinyatakan lulus seleksi.

</p>

</div>

</div>

<div class="col-lg-4 col-md-6">

<div class="dashboard-card">

<h5 class="fw-bold mb-3">

🎓 OSPEK

</h5>

<p class="text-muted mb-0">

Ikuti kegiatan orientasi mahasiswa
baru sesuai jadwal kampus.

</p>

</div>

</div>

</div>

</div>

<!-- QUICK ACTION -->

<div class="info-card">

<h4 class="fw-bold mb-4">

⚡ Quick Action

</h4>

<div class="row g-4">

<div class="col-lg-4 col-md-6">

<a href="upload_berkas.php"
class="quick-link">

<div class="dashboard-card text-center">

<div class="icon-box bg1 mx-auto">

<i class="bi bi-folder-upload"></i>

</div>

<h5 class="fw-bold">

Upload Berkas

</h5>

<p class="text-muted mb-0">

Upload dokumen persyaratan PMB

</p>

</div>

</a>

</div>

<div class="col-lg-4 col-md-6">

<a href="pembayaran.php"
class="quick-link">

<div class="dashboard-card text-center">

<div class="icon-box bg3 mx-auto">

<i class="bi bi-credit-card"></i>

</div>

<h5 class="fw-bold">

Pembayaran

</h5>

<p class="text-muted mb-0">

Lakukan pembayaran daftar ulang

</p>

</div>

</a>

</div>

<div class="col-lg-4 col-md-6">

<a href="../shared/profil.php"
class="quick-link">

<div class="dashboard-card text-center">

<div class="icon-box bg4 mx-auto">

<i class="bi bi-person-circle"></i>

</div>

<h5 class="fw-bold">

Profil Saya

</h5>

<p class="text-muted mb-0">

Kelola data profil akun

</p>

</div>

</a>

</div>

</div>

</div>

</div>

</body>
</html>