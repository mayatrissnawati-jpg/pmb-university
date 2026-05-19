<?php
session_start();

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
   PROSES UPLOAD
========================= */

if(isset($_POST['upload'])){

    $nik     = htmlspecialchars($_POST['nik']);
    $no_hp   = htmlspecialchars($_POST['no_hp']);
    $alamat  = htmlspecialchars($_POST['alamat']);

    /* =========================
       FOTO
    ========================= */

    $foto = $_FILES['foto']['name'];

    $tmpFoto = $_FILES['foto']['tmp_name'];

    $fotoBaru = time().'_'.$foto;

    move_uploaded_file(

    $tmpFoto,

    "../gambar/".$fotoBaru

    );

    /* =========================
       IJAZAH
    ========================= */

    $ijazah = $_FILES['ijazah']['name'];

    $tmpIjazah = $_FILES['ijazah']['tmp_name'];

    $ijazahBaru = time().'_'.$ijazah;

    move_uploaded_file(

    $tmpIjazah,

    "../uploads/".$ijazahBaru

    );

    /* =========================
       KTP
    ========================= */

    $ktp = $_FILES['ktp']['name'];

    $tmpKtp = $_FILES['ktp']['tmp_name'];

    $ktpBaru = time().'_'.$ktp;

    move_uploaded_file(

    $tmpKtp,

    "../uploads/".$ktpBaru

    );

    /* =========================
       UPDATE DATABASE
    ========================= */

    mysqli_query(

    $koneksi,

    "UPDATE users SET

    nik='$nik',
    no_hp='$no_hp',
    alamat='$alamat',
    foto='$fotoBaru',
    ijazah='$ijazahBaru',
    ktp='$ktpBaru',
    status_berkas='Menunggu'

    WHERE id='$id'"

    );

    echo "

    <script>

    alert('Berkas berhasil diupload');

    window.location='dashboard.php';

    </script>

    ";
}
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Upload Berkas PMB</title>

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

/* =========================
   BODY
========================= */

body{

    background:
    linear-gradient(
    135deg,
    #f8fbff,
    #eef6ff
    );

    min-height:100vh;
}

/* =========================
   MAIN CONTENT
========================= */

.main-content{

    margin-left:300px;

    padding:35px;
}

/* =========================
   CARD
========================= */

.upload-card{

    background:white;

    border-radius:35px;

    padding:40px;

    border:1px solid #eef2f7;

    box-shadow:
    0 15px 40px rgba(0,0,0,0.05);
}

/* =========================
   HEADER
========================= */

.page-header{

    display:flex;

    justify-content:space-between;

    align-items:center;

    flex-wrap:wrap;

    gap:15px;

    margin-bottom:35px;
}

.page-title{

    font-weight:700;

    color:#0f172a;
}

.page-subtitle{

    color:#64748b;
}

/* =========================
   FORM
========================= */

.form-label{

    font-weight:600;

    color:#334155;

    margin-bottom:10px;
}

.form-control,
textarea{

    border-radius:18px;

    padding:14px 16px;

    border:1px solid #dbe4ee;

    transition:0.3s;
}

.form-control:focus,
textarea:focus{

    border-color:#38bdf8;

    box-shadow:
    0 0 0 4px rgba(56,189,248,0.15);
}

/* =========================
   BUTTON
========================= */

.btn-upload{

    background:
    linear-gradient(
    135deg,
    #38bdf8,
    #0ea5e9
    );

    border:none;

    color:white;

    border-radius:50px;

    padding:14px 28px;

    font-weight:600;

    transition:0.3s;
}

.btn-upload:hover{

    transform:translateY(-2px);

    color:white;

    box-shadow:
    0 10px 25px rgba(14,165,233,0.3);
}

.btn-dashboard{

    border-radius:50px;

    padding:12px 24px;

    font-weight:600;
}

/* =========================
   FILE BOX
========================= */

.file-box{

    background:#f8fafc;

    border:2px dashed #cbd5e1;

    border-radius:22px;

    padding:25px;

    transition:0.3s;
}

.file-box:hover{

    border-color:#38bdf8;

    background:#f0f9ff;
}

/* =========================
   ICON
========================= */

.file-icon{

    width:60px;

    height:60px;

    border-radius:20px;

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

    margin-bottom:15px;
}

/* =========================
   RESPONSIVE
========================= */

@media(max-width:991px){

    .main-content{

        margin-left:0;

        padding:20px;
    }

    .upload-card{

        padding:25px;
    }
}

@media(max-width:576px){

    .main-content{

        padding:15px;
    }

    .upload-card{

        border-radius:25px;

        padding:20px;
    }

    .page-title{

        font-size:24px;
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

<!-- CARD -->

<div class="upload-card">

<!-- HEADER -->

<div class="page-header">

<div>

<h2 class="page-title">

📂 Upload Berkas PMB

</h2>

<p class="page-subtitle mb-0">

Lengkapi data diri dan upload dokumen persyaratan PMB

</p>

</div>

<a href="dashboard.php"
class="btn btn-outline-primary btn-dashboard">

<i class="bi bi-grid-fill"></i>

Dashboard

</a>

</div>

<!-- FORM -->

<form method="POST"
enctype="multipart/form-data">

<!-- DATA DIRI -->

<div class="row">

<div class="col-md-6 mb-4">

<label class="form-label">

NIK

</label>

<input
type="text"
name="nik"

class="form-control"

placeholder="Masukkan NIK"

required>

</div>

<div class="col-md-6 mb-4">

<label class="form-label">

No HP

</label>

<input
type="text"
name="no_hp"

class="form-control"

placeholder="Masukkan nomor HP"

required>

</div>

</div>

<!-- ALAMAT -->

<div class="mb-4">

<label class="form-label">

Alamat Lengkap

</label>

<textarea
name="alamat"

class="form-control"

rows="4"

placeholder="Masukkan alamat lengkap"

required></textarea>

</div>

<!-- FOTO -->

<div class="file-box mb-4">

<div class="file-icon">

<i class="bi bi-person-fill"></i>

</div>

<label class="form-label">

Upload Foto Profil

</label>

<input
type="file"
name="foto"

class="form-control"

required>

<small class="text-muted">

Format: JPG, PNG, JPEG

</small>

</div>

<!-- IJAZAH -->

<div class="file-box mb-4">

<div class="file-icon">

<i class="bi bi-file-earmark-text-fill"></i>

</div>

<label class="form-label">

Upload Ijazah

</label>

<input
type="file"
name="ijazah"

class="form-control"

required>

<small class="text-muted">

Upload scan ijazah terbaru

</small>

</div>

<!-- KTP -->

<div class="file-box mb-4">

<div class="file-icon">

<i class="bi bi-card-image"></i>

</div>

<label class="form-label">

Upload KTP

</label>

<input
type="file"
name="ktp"

class="form-control"

required>

<small class="text-muted">

Upload scan KTP asli

</small>

</div>

<!-- BUTTON -->

<div class="mt-4">

<button
type="submit"
name="upload"

class="btn btn-upload">

<i class="bi bi-cloud-upload-fill"></i>

Upload Berkas

</button>

</div>

</form>

</div>

</div>

</body>
</html>