<?php
include '../config/koneksi.php';

$error = "";

if(isset($_POST['register'])){

    $nama = htmlspecialchars(
    $_POST['nama']);

    $email = htmlspecialchars(
    $_POST['email']);

    $password = password_hash(
        $_POST['password'],
        PASSWORD_DEFAULT
    );

    $jurusan = $_POST['jurusan'];

    $cek = mysqli_query(
        $koneksi,

        "SELECT * FROM users
        WHERE email='$email'"
    );

    if(mysqli_num_rows($cek)>0){

        $error = "Email sudah digunakan!";

    }else{

        mysqli_query(
        $koneksi,

        "INSERT INTO users(

        nama,
        email,
        password,
        jurusan,
        role,
        status_berkas,
        hasil,
        pembayaran,
        ospek,
        foto

        )

        VALUES(

        '$nama',
        '$email',
        '$password',
        '$jurusan',
        'mahasiswa',
        'Menunggu',
        'Belum Ada',
        'Belum Bayar',
        'Belum',
        'default.png'

        )"
        );

        echo "
        <script>
        alert('Registrasi berhasil');
        window.location='login.php';
        </script>
        ";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Register PMB</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<style>

body{

    background:
    linear-gradient(
    135deg,
    #dbeafe,
    #f0f9ff
    );

    min-height:100vh;

    display:flex;
    align-items:center;

    font-family:'Poppins',sans-serif;
}

.register-card{

    background:white;

    border-radius:30px;

    padding:50px;

    box-shadow:
    0 15px 40px rgba(0,0,0,0.08);
}

.form-control,
.form-select{

    border-radius:15px;

    padding:12px;
}

.btn-register{

    background:
    linear-gradient(
    135deg,
    #38bdf8,
    #0ea5e9
    );

    border:none;

    border-radius:15px;

    padding:12px;

    color:white;

    font-weight:600;
}

</style>

</head>

<body>

<div class="container">

<div class="row justify-content-center">

<div class="col-md-6">

<div class="register-card">

<h2 class="fw-bold mb-4 text-center">

📝 Register PMB

</h2>

<?php if($error!=""){ ?>

<div class="alert alert-danger">

<?= $error; ?>

</div>

<?php } ?>

<form method="POST">

<div class="mb-3">

<label class="fw-semibold">

Nama Lengkap

</label>

<input
type="text"
name="nama"

class="form-control shadow-sm"

required>

</div>

<div class="mb-3">

<label class="fw-semibold">

Email

</label>

<input
type="email"
name="email"

class="form-control shadow-sm"

required>

</div>

<div class="mb-3">

<label class="fw-semibold">

Password

</label>

<input
type="password"
name="password"

class="form-control shadow-sm"

required>

</div>

<div class="mb-4">

<label class="fw-semibold">

Jurusan

</label>

<select
name="jurusan"

class="form-select shadow-sm">

<option>
Teknik Informatika
</option>

<option>
Sistem Informasi
</option>

<option>
Manajemen
</option>

<option>
Akuntansi
</option>

</select>

</div>

<button
type="submit"
name="register"

class="btn btn-register w-100">

Daftar Sekarang

</button>

</form>

</div>

</div>

</div>

</div>

</body>
</html>