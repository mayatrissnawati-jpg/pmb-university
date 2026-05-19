<?php
session_start();

include '../config/koneksi.php';

$id = $_SESSION['id'];

$data = mysqli_query(
$koneksi,
"SELECT * FROM users
WHERE id='$id'"
);

$d = mysqli_fetch_array($data);

if(isset($_POST['daftar'])){

    mysqli_query(
    $koneksi,

    "UPDATE users SET
    daftar_ulang='Sudah'
    WHERE id='$id'"
    );

    echo "
    <script>
    alert('Daftar ulang berhasil');
    window.location='dashboard.php';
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

<title>Daftar Ulang</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<style>

body{

    background:#f1f5f9;
    font-family:'Poppins',sans-serif;
}

.card-daftar{

    background:white;

    border-radius:30px;

    box-shadow:
    0 10px 30px rgba(0,0,0,0.05);
}

.btn-daftar{

    background:
    linear-gradient(
    135deg,
    #38bdf8,
    #0ea5e9
    );

    border:none;

    color:white;

    border-radius:15px;

    padding:12px 20px;

    font-weight:600;
}

</style>

</head>

<body>

<?php include 'navbar.php'; ?>

<div class="container py-5">

<div class="row justify-content-center">

<div class="col-lg-7">

<div class="card-daftar p-5">

<h2 class="fw-bold mb-4">

📝 Daftar Ulang

</h2>

<?php if($d['hasil']=='Lulus'){ ?>

<div class="alert alert-success rounded-4">

Selamat, Anda dinyatakan lulus.

Silakan lakukan daftar ulang.

</div>

<form method="POST">

<button
type="submit"
name="daftar"

class="btn btn-daftar">

Daftar Ulang Sekarang

</button>

</form>

<?php }else{ ?>

<div class="alert alert-warning rounded-4">

Anda belum dapat melakukan daftar ulang.

</div>

<?php } ?>

</div>

</div>

</div>

</div>

</body>
</html>