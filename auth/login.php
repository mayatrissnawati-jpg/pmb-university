<?php
session_start();

include '../config/koneksi.php';

$error = "";

if(isset($_POST['login'])){

    $email = mysqli_real_escape_string(
        $koneksi,
        $_POST['email']
    );

    $password = $_POST['password'];

    $data = mysqli_query(
        $koneksi,

        "SELECT * FROM users
        WHERE email='$email'"
    );

    $d = mysqli_fetch_array($data);

    if($d){

        if(password_verify(
            $password,
            $d['password']
        )){

            $_SESSION['login'] = true;
            $_SESSION['id'] = $d['id'];
            $_SESSION['nama'] = $d['nama'];
            $_SESSION['role'] = $d['role'];

            if($d['role']=='admin'){

                header(
                "Location:../admin/dashboard.php"
                );

            }else{

                header(
                "Location:../mahasiswa/dashboard.php"
                );
            }

        }else{

            $error = "Password salah!";
        }

    }else{

        $error = "Email tidak ditemukan!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Login PMB</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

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

.login-card{

    background:white;

    border-radius:30px;

    box-shadow:
    0 15px 40px rgba(0,0,0,0.08);

    overflow:hidden;
}

.left-side{

    background:
    linear-gradient(
    135deg,
    #38bdf8,
    #0ea5e9
    );

    color:white;

    padding:60px;
}

.form-control{

    border-radius:15px;

    padding:12px;
}

.btn-login{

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

.btn-login:hover{

    color:white;
}

</style>

</head>

<body>

<div class="container">

<div class="row justify-content-center">

<div class="col-lg-10">

<div class="login-card">

<div class="row g-0">

<!-- LEFT -->

<div class="col-md-6 left-side d-none d-md-flex
flex-column
justify-content-center">

<h1 class="fw-bold mb-4">

🎓 PMB UNIVERSITY

</h1>

<p>

Sistem Penerimaan Mahasiswa Baru
modern, professional, dan mudah digunakan.

</p>

</div>

<!-- RIGHT -->

<div class="col-md-6 p-5">

<h2 class="fw-bold mb-4">

🔐 Login

</h2>

<?php if($error!=""){ ?>

<div class="alert alert-danger">

<?= $error; ?>

</div>

<?php } ?>

<form method="POST">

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

<div class="mb-4">

<label class="fw-semibold">

Password

</label>

<div class="input-group">

<input
type="password"
name="password"

id="password"

class="form-control shadow-sm"

required>

<button
type="button"

class="btn btn-outline-secondary"

onclick="showPassword()">

<i class="bi bi-eye"></i>

</button>

</div>

</div>

<button
type="submit"
name="login"

class="btn btn-login w-100">

Login

</button>

</form>

<p class="mt-4 text-center">

Belum punya akun?

<a href="register.php">

Daftar Sekarang

</a>

</p>

</div>

</div>

</div>

</div>

</div>

</div>

<script>

function showPassword(){

var x =
document.getElementById("password");

if(x.type==="password"){

x.type="text";

}else{

x.type="password";
}

}

</script>

</body>
</html>