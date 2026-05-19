<?php
include '../config/koneksi.php';

$id = $_SESSION['id'];

$data = mysqli_query(
$koneksi,
"SELECT * FROM users
WHERE id='$id'"
);

$d = mysqli_fetch_array($data);
?>

<!DOCTYPE html>
<html>
<head>

<title>Hasil Seleksi</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="../assets/css/style.css">

</head>

<body>

<?php include 'navbar.php'; ?>

<div class="container py-5">

<div class="row justify-content-center">

<div class="col-md-6">

<div class="card-custom p-5 text-center">

<h2 class="mb-4">

📢 Pengumuman Hasil

</h2>

<?php if($d['hasil']=='Lulus'){ ?>

<div class="alert alert-success">

🎉 Selamat Anda LULUS!

</div>

<?php }elseif($d['hasil']=='Tidak Lulus'){ ?>

<div class="alert alert-danger">

Maaf Anda Tidak Lulus

</div>

<?php }else{ ?>

<div class="alert alert-warning">

Menunggu Pengumuman

</div>

<?php } ?>

</div>

</div>

</div>

</div>

</body>
</html>