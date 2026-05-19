<?php
include '../config/koneksi.php';

$id = $_SESSION['id'];

if(isset($_POST['bayar'])){

    mysqli_query(
        $koneksi,
        "UPDATE users
        SET pembayaran='Sudah Bayar'
        WHERE id='$id'"
    );

    echo "
    <script>
    alert('Pembayaran berhasil');
    window.location='dashboard.php';
    </script>
    ";
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Pembayaran</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="../assets/css/style.css">

</head>

<body>

<?php include 'navbar.php'; ?>

<div class="container py-5">

<div class="row justify-content-center">

<div class="col-md-6">

<div class="card-custom p-5">

<h2 class="mb-4">

💳 Pembayaran UKT

</h2>

<form method="POST">

<div class="mb-3">

<label>Metode Pembayaran</label>

<select class="form-select">

<option>Transfer Bank</option>
<option>E-Wallet</option>
<option>Virtual Account</option>

</select>

</div>

<button
type="submit"
name="bayar"
class="btn btn-custom w-100">

Bayar Sekarang

</button>

</form>

</div>

</div>

</div>

</div>

</body>
</html>