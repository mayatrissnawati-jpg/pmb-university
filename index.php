<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>PMB Universitas</title>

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

/* =========================
   GLOBAL
========================= */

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

    overflow-x:hidden;
}

/* =========================
   NAVBAR
========================= */

.navbar{

    background:white;

    padding:18px 0;

    box-shadow:
    0 5px 20px rgba(0,0,0,0.05);

    position:sticky;

    top:0;

    z-index:999;
}

.navbar-brand{

    font-size:24px;

    color:#0f172a;
}

.nav-link{

    color:#475569;

    font-weight:500;

    margin-left:15px;

    transition:0.3s;
}

.nav-link:hover{

    color:#0ea5e9;
}

/* =========================
   BUTTON
========================= */

.btn-custom{

    background:
    linear-gradient(
    135deg,
    #38bdf8,
    #0ea5e9
    );

    border:none;

    color:white;

    border-radius:50px;

    padding:12px 28px;

    font-weight:600;

    transition:0.3s;
}

.btn-custom:hover{

    transform:translateY(-2px);

    color:white;

    box-shadow:
    0 10px 25px rgba(14,165,233,0.3);
}

/* =========================
   HERO
========================= */

.hero{

    padding:100px 0;
}

.hero-title{

    font-size:60px;

    font-weight:700;

    line-height:1.2;

    color:#0f172a;
}

.hero-title span{

    color:#0ea5e9;
}

.hero-text{

    color:#64748b;

    font-size:18px;

    line-height:1.8;
}

.hero-img{

    animation:float 3s ease-in-out infinite;
}

@keyframes float{

    0%{
        transform:translateY(0px);
    }

    50%{
        transform:translateY(-10px);
    }

    100%{
        transform:translateY(0px);
    }
}

/* =========================
   SECTION
========================= */

.section-title{

    font-size:40px;

    font-weight:700;

    color:#0f172a;
}

.section-text{

    color:#64748b;
}

/* =========================
   CARD
========================= */

.card-custom{

    background:white;

    border-radius:30px;

    padding:35px;

    border:1px solid #eef2f7;

    box-shadow:
    0 10px 35px rgba(0,0,0,0.05);

    transition:0.3s;
}

.card-custom:hover{

    transform:translateY(-6px);

    box-shadow:
    0 15px 40px rgba(0,0,0,0.08);
}

.icon-box{

    width:80px;

    height:80px;

    border-radius:25px;

    display:flex;

    align-items:center;

    justify-content:center;

    margin:auto;

    margin-bottom:25px;

    font-size:35px;

    color:white;

    background:
    linear-gradient(
    135deg,
    #38bdf8,
    #0ea5e9
    );
}

/* =========================
   ALUR
========================= */

.step-box{

    text-align:center;
}

.step-number{

    width:70px;

    height:70px;

    border-radius:50%;

    background:
    linear-gradient(
    135deg,
    #38bdf8,
    #0ea5e9
    );

    color:white;

    display:flex;

    align-items:center;

    justify-content:center;

    font-size:28px;

    font-weight:700;

    margin:auto;

    margin-bottom:20px;
}

/* =========================
   STATS
========================= */

.stats-box{

    background:white;

    border-radius:25px;

    padding:30px;

    text-align:center;

    box-shadow:
    0 10px 35px rgba(0,0,0,0.05);
}

/* =========================
   FOOTER
========================= */

footer{

    background:white;

    margin-top:100px;

    padding:40px 0;

    border-top:1px solid #e2e8f0;
}

/* =========================
   RESPONSIVE
========================= */

@media(max-width:768px){

    .hero{

        text-align:center;

        padding:70px 0;
    }

    .hero-title{

        font-size:42px;
    }

    .section-title{

        font-size:32px;
    }

    .navbar-nav{

        margin-top:20px;
    }

    .nav-link{

        margin-left:0;
    }
}

</style>

</head>

<body>

<!-- =========================
     NAVBAR
========================= -->

<nav class="navbar navbar-expand-lg">

<div class="container">

<a class="navbar-brand fw-bold"
href="#">

🎓 PMB Universitas

</a>

<button
class="navbar-toggler"
type="button"
data-bs-toggle="collapse"
data-bs-target="#menu">

<span class="navbar-toggler-icon"></span>

</button>

<div class="collapse navbar-collapse"
id="menu">

<ul class="navbar-nav ms-auto align-items-lg-center">

<li class="nav-item">

<a class="nav-link"
href="#home">

Beranda

</a>

</li>

<li class="nav-item">

<a class="nav-link"
href="#tentang">

Tentang

</a>

</li>

<li class="nav-item">

<a class="nav-link"
href="#fitur">

Fitur

</a>

</li>

<li class="nav-item">

<a class="nav-link"
href="#alur">

Alur PMB

</a>

</li>

<li class="nav-item">

<a class="nav-link"
href="#kontak">

Kontak

</a>

</li>

<li class="nav-item ms-lg-3 mt-3 mt-lg-0">

<a href="auth/login.php"
class="btn btn-custom">

Login

</a>

</li>

</ul>

</div>

</div>

</nav>

<!-- =========================
     HERO
========================= -->

<section class="hero"
id="home">

<div class="container">

<div class="row align-items-center g-5">

<div class="col-lg-6">

<h1 class="hero-title">

Wujudkan Masa Depan Bersama
<span>PMB Universitas</span>

</h1>

<p class="hero-text mt-4">

Platform digital modern untuk proses
Penerimaan Mahasiswa Baru yang cepat,
mudah, aman, dan profesional.
Daftar kuliah kini lebih praktis
langsung dari rumah.

</p>

<div class="mt-4 d-flex gap-3 flex-wrap">

<a href="auth/register.php"
class="btn btn-custom btn-lg">

Daftar Sekarang

</a>

<a href="#tentang"
class="btn btn-outline-primary btn-lg rounded-pill px-4">

Pelajari Lebih Lanjut

</a>

</div>

</div>

<div class="col-lg-6 text-center">

<img
src="https://cdn-icons-png.flaticon.com/512/3135/3135789.png"

class="img-fluid hero-img"
width="500">

</div>

</div>

</div>

</section>

<!-- =========================
     TENTANG
========================= -->

<section class="py-5"
id="tentang">

<div class="container">

<div class="text-center mb-5">

<h2 class="section-title">

Tentang PMB Universitas

</h2>

<p class="section-text mt-3">

Sistem penerimaan mahasiswa baru
berbasis digital yang modern dan efisien.

</p>

</div>

<div class="row g-4">

<div class="col-md-4">

<div class="card-custom text-center h-100">

<div class="icon-box">

<i class="bi bi-laptop"></i>

</div>

<h4 class="fw-bold">

Digital System

</h4>

<p class="text-muted">

Semua proses pendaftaran dilakukan
secara online dan real-time.

</p>

</div>

</div>

<div class="col-md-4">

<div class="card-custom text-center h-100">

<div class="icon-box">

<i class="bi bi-shield-check"></i>

</div>

<h4 class="fw-bold">

Aman & Terpercaya

</h4>

<p class="text-muted">

Data mahasiswa tersimpan aman
dengan sistem modern.

</p>

</div>

</div>

<div class="col-md-4">

<div class="card-custom text-center h-100">

<div class="icon-box">

<i class="bi bi-award"></i>

</div>

<h4 class="fw-bold">

Profesional

</h4>

<p class="text-muted">

Dirancang seperti website PMB
universitas profesional pada umumnya.

</p>

</div>

</div>

</div>

</div>

</section>

<!-- =========================
     FITUR
========================= -->

<section class="py-5"
id="fitur">

<div class="container">

<div class="text-center mb-5">

<h2 class="section-title">

Fitur Utama

</h2>

<p class="section-text">

Kemudahan proses PMB dalam satu platform.

</p>

</div>

<div class="row g-4">

<div class="col-lg-3 col-md-6">

<div class="card-custom text-center h-100">

<div class="icon-box">

<i class="bi bi-person-plus"></i>

</div>

<h5 class="fw-bold">

Registrasi Online

</h5>

</div>

</div>

<div class="col-lg-3 col-md-6">

<div class="card-custom text-center h-100">

<div class="icon-box">

<i class="bi bi-folder-upload"></i>

</div>

<h5 class="fw-bold">

Upload Berkas

</h5>

</div>

</div>

<div class="col-lg-3 col-md-6">

<div class="card-custom text-center h-100">

<div class="icon-box">

<i class="bi bi-credit-card"></i>

</div>

<h5 class="fw-bold">

Pembayaran

</h5>

</div>

</div>

<div class="col-lg-3 col-md-6">

<div class="card-custom text-center h-100">

<div class="icon-box">

<i class="bi bi-mortarboard"></i>

</div>

<h5 class="fw-bold">

Informasi OSPEK

</h5>

</div>

</div>

</div>

</div>

</section>

<!-- =========================
     ALUR PMB
========================= -->

<section class="py-5"
id="alur">

<div class="container">

<div class="text-center mb-5">

<h2 class="section-title">

Alur Pendaftaran PMB

</h2>

<p class="section-text">

Ikuti tahapan berikut untuk menjadi mahasiswa baru.

</p>

</div>

<div class="row g-4">

<div class="col-md-3">

<div class="step-box">

<div class="step-number">

1

</div>

<h5 class="fw-bold">

Registrasi

</h5>

<p class="text-muted">

Membuat akun PMB.

</p>

</div>

</div>

<div class="col-md-3">

<div class="step-box">

<div class="step-number">

2

</div>

<h5 class="fw-bold">

Upload Berkas

</h5>

<p class="text-muted">

Upload dokumen persyaratan.

</p>

</div>

</div>

<div class="col-md-3">

<div class="step-box">

<div class="step-number">

3

</div>

<h5 class="fw-bold">

Pembayaran

</h5>

<p class="text-muted">

Melakukan pembayaran administrasi.

</p>

</div>

</div>

<div class="col-md-3">

<div class="step-box">

<div class="step-number">

4

</div>

<h5 class="fw-bold">

Pengumuman

</h5>

<p class="text-muted">

Melihat hasil seleksi PMB.

</p>

</div>

</div>

</div>

</div>

</section>

<!-- =========================
     STATISTIK
========================= -->

<section class="py-5">

<div class="container">

<div class="row g-4">

<div class="col-md-4">

<div class="stats-box">

<h2 class="fw-bold text-primary">

10K+

</h2>

<p class="text-muted mb-0">

Mahasiswa Terdaftar

</p>

</div>

</div>

<div class="col-md-4">

<div class="stats-box">

<h2 class="fw-bold text-primary">

50+

</h2>

<p class="text-muted mb-0">

Program Studi

</p>

</div>

</div>

<div class="col-md-4">

<div class="stats-box">

<h2 class="fw-bold text-primary">

100%

</h2>

<p class="text-muted mb-0">

Sistem Online

</p>

</div>

</div>

</div>

</div>

</section>

<!-- =========================
     KONTAK
========================= -->

<section class="py-5"
id="kontak">

<div class="container">

<div class="card-custom">

<div class="row align-items-center">

<div class="col-lg-6">

<h2 class="fw-bold mb-3">

Hubungi Kami

</h2>

<p class="text-muted">

Silakan hubungi admin PMB untuk
informasi lebih lanjut.

</p>

</div>

<div class="col-lg-6">

<div class="mb-3">

<i class="bi bi-envelope-fill text-primary"></i>

admin@pmbuniversity.ac.id

</div>

<div class="mb-3">

<i class="bi bi-telephone-fill text-primary"></i>

0812-3456-7890

</div>

<div>

<i class="bi bi-geo-alt-fill text-primary"></i>

Jl. Pendidikan No.1 Indonesia

</div>

</div>

</div>

</div>

</div>

</section>

<!-- =========================
     FOOTER
========================= -->

<footer>

<div class="container text-center">

<h5 class="fw-bold mb-3">

🎓 PMB Universitas

</h5>

<p class="text-muted">

Website resmi penerimaan mahasiswa baru.

</p>

<p class="text-muted mb-0">

© 2026 PMB Universitas —
All Rights Reserved

</p>

</div>

</footer>

<!-- Bootstrap JS -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>