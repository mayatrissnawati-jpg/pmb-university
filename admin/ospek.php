<?php
include '../config/koneksi.php';

$id = $_SESSION['id'];

$data = mysqli_query(
    $koneksi,
    "SELECT * FROM users
    WHERE id='$id'"
);

$d = mysqli_fetch_array($data);

if(isset($_GET['selesai'])){

    mysqli_query(
        $koneksi,

        "UPDATE users
        SET ospek='Sudah'
        WHERE id='$id'"
    );

    echo "
    <script>
    alert('OSPEK berhasil dikonfirmasi');
    window.location='ospek.php';
    </script>
    ";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>OSPEK Mahasiswa</title>

<!-- Bootstrap -->

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<!-- Bootstrap Icons -->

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

/* CARD */

.ospek-card{

    background:white;

    border-radius:30px;

    overflow:hidden;

    box-shadow:
    0 10px 30px rgba(0,0,0,0.05);
}

/* HEADER */

.ospek-header{

    background:
    linear-gradient(
        135deg,
        #38bdf8,
        #0ea5e9
    );

    padding:50px;

    text-align:center;

    color:white;
}

/* ICON */

.ospek-icon{

    width:100px;
    height:100px;

    background:white;

    border-radius:50%;

    display:flex;
    align-items:center;
    justify-content:center;

    margin:auto;

    margin-bottom:20px;

    font-size:45px;

    color:#0ea5e9;
}

/* INFO BOX */

.info-box{

    background:#f8fafc;

    border-radius:20px;

    padding:20px;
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

    padding:12px 24px;

    border-radius:15px;

    font-weight:600;
}

.btn-custom:hover{

    color:white;

    transform:scale(1.02);
}

/* STATUS */

.status-success{

    background:#dcfce7;

    color:#166534;

    padding:12px 20px;

    border-radius:15px;

    font-weight:600;
}

.status-warning{

    background:#fef3c7;

    color:#92400e;

    padding:12px 20px;

    border-radius:15px;

    font-weight:600;
}

</style>

</head>

<body>

<!-- NAVBAR -->

<?php include 'navbar.php'; ?>

<div class="container py-5">

<div class="row justify-content-center">

<div class="col-lg-9">

<div class="ospek-card">

<!-- HEADER -->

<div class="ospek-header">

<div class="ospek-icon">

<i class="bi bi-mortarboard-fill"></i>

</div>

<h1 class="fw-bold">

Informasi OSPEK

</h1>

<p class="mb-0">

Orientasi Studi dan Pengenalan Kampus

</p>

</div>

<!-- BODY -->

<div class="p-5">

<div class="d-flex
justify-content-between
align-items-center
mb-4">

<div>

<h3 class="fw-bold">

🎓 Detail Kegiatan

</h3>

<p class="text-muted">

Informasi lengkap kegiatan mahasiswa baru

</p>

</div>

<a href="dashboard.php"
class="btn btn-outline-primary rounded-pill">

<i class="bi bi-arrow-left"></i>

Kembali Dashboard

</a>

</div>

<?php if($d['pembayaran']=='Sudah Bayar'){ ?>

<!-- STATUS -->

<?php if($d['ospek']=='Sudah'){ ?>

<div class="status-success mb-4">

<i class="bi bi-check-circle-fill"></i>

Anda sudah mengikuti kegiatan OSPEK

</div>

<?php }else{ ?>

<div class="status-warning mb-4">

<i class="bi bi-exclamation-circle-fill"></i>

Anda terdaftar sebagai peserta OSPEK

</div>

<?php } ?>

<!-- INFO -->

<div class="row g-4">

<div class="col-md-6">

<div class="info-box h-100">

<h5 class="fw-bold mb-3">

📅 Jadwal

</h5>

<p class="mb-2">

20 Agustus 2026

</p>

<p class="text-muted mb-0">

08.00 WIB - Selesai

</p>

</div>

</div>

<div class="col-md-6">

<div class="info-box h-100">

<h5 class="fw-bold mb-3">

📍 Lokasi

</h5>

<p class="mb-2">

Aula Utama Universitas

</p>

<p class="text-muted mb-0">

Gedung Rektorat Lt. 1

</p>

</div>

</div>

<div class="col-md-6">

<div class="info-box h-100">

<h5 class="fw-bold mb-3">

👔 Dresscode

</h5>

<p class="mb-2">

Kemeja Putih

</p>

<p class="text-muted mb-0">

Celana Hitam & Sepatu Formal

</p>

</div>

</div>

<div class="col-md-6">

<div class="info-box h-100">

<h5 class="fw-bold mb-3">

📋 Perlengkapan

</h5>

<ul class="text-muted mb-0">

<li>Alat Tulis</li>
<li>ID Card</li>
<li>Botol Minum</li>
<li>Notebook</li>

</ul>

</div>

</div>

</div>

<!-- BUTTON -->

<?php if($d['ospek']=='Belum'){ ?>

<div class="mt-5">

<a href="?selesai=true"
class="btn btn-custom">

<i class="bi bi-check2-circle"></i>

Konfirmasi Kehadiran

</a>

</div>

<?php } ?>

<?php }else{ ?>

<!-- BELUM BAYAR -->

<div class="alert alert-warning
border-0
rounded-4
p-4">

<h5 class="fw-bold">

⚠️ Pembayaran Belum Selesai

</h5>

<p class="mb-0">

Silakan lakukan pembayaran daftar ulang
agar dapat mengikuti kegiatan OSPEK.

</p>

</div>

<div class="mt-4">

<a href="pembayaran.php"
class="btn btn-custom">

<i class="bi bi-credit-card-fill"></i>

Bayar Sekarang

</a>

</div>

<?php } ?>

</div>

</div>

</div>

</div>

</div>

</body>
</html>