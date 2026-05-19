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

<title>OSPEK</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="../assets/css/style.css">

</head>

<body>

<?php include 'navbar.php'; ?>

<div class="container py-5">

<div class="card-custom p-5 text-center">

<h2 class="mb-4">

🎓 Informasi OSPEK

</h2>

<?php if($d['pembayaran']=='Sudah Bayar'){ ?>

<div class="alert alert-success">

Anda resmi menjadi peserta OSPEK.

</div>

<p>
Tanggal:
<b>20 Agustus 2026</b>
</p>

<p>
Lokasi:
<b>Aula Universitas</b>
</p>

<?php }else{ ?>

<div class="alert alert-warning">

Anda belum menyelesaikan pembayaran.

</div>

<?php } ?>

</div>

</div>

</body>
</html>