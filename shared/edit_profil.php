<?php

include '../config/koneksi.php';

/* LOGIN */

if(!isset($_SESSION['login'])){

    header("Location:../auth/login.php");
}

$id = $_SESSION['id'];

$data = mysqli_query(
$koneksi,

"SELECT * FROM users
WHERE id='$id'"
);

$d = mysqli_fetch_array($data);

if(isset($_POST['simpan'])){

    $nama = $_POST['nama'];

    $email = $_POST['email'];

    $no_hp = $_POST['no_hp'];

    $alamat = $_POST['alamat'];

    /* FOTO */

    $foto = $d['foto'];

    if($_FILES['foto']['name']!=''){

        $foto =
        time().'_'.
        $_FILES['foto']['name'];

        move_uploaded_file(

    $_FILES['foto']['tmp_name'],

    "../gambar/".$foto
    );
    }

    mysqli_query(

    $koneksi,

    "UPDATE users SET

    nama='$nama',
    email='$email',
    no_hp='$no_hp',
    alamat='$alamat',
    foto='$foto'

    WHERE id='$id'"
    );

    $_SESSION['nama'] = $nama;

    echo "
    <script>

    alert('Profil berhasil diperbarui');

    window.location='profil.php';

    </script>
    ";
}

$foto = $d['foto'];

if($foto=='' || $foto==NULL){

    $foto = 'default.png';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Edit Profil</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>

body{

    background:#f1f5f9;

    font-family:'Poppins',sans-serif;
}

.main-content{

    margin-left:280px;

    padding:30px;
}

.edit-card{

    background:white;

    border-radius:30px;

    box-shadow:
    0 10px 30px rgba(0,0,0,0.05);
}

.form-control,
textarea{

    border-radius:15px;

    padding:12px;
}

.profile-img{

    width:130px;

    height:130px;

    border-radius:50%;

    object-fit:cover;
}

.btn-save{

    background:
    linear-gradient(
    135deg,
    #38bdf8,
    #0ea5e9
    );

    border:none;

    color:white;

    border-radius:15px;

    padding:12px 22px;

    font-weight:600;
}

</style>

</head>

<body>

<!-- SIDEBAR -->

<?php include 'sidebar.php'; ?>

<!-- MAIN -->

<div class="main-content">

<!-- NAVBAR -->

<?php include 'navbar.php'; ?>

<div class="edit-card p-5">

<div class="d-flex
justify-content-between
align-items-center
mb-4">

<div>

<h3 class="fw-bold">

✏ Edit Profil

</h3>

<p class="text-muted mb-0">

Perbarui informasi akun Anda

</p>

</div>

</div>

<form method="POST"
enctype="multipart/form-data">

<div class="text-center mb-4">

<img
src="../uploads/<?= $foto; ?>"

class="profile-img mb-3">

</div>

<div class="row">

<div class="col-md-6 mb-4">

<label class="fw-semibold">

Nama Lengkap

</label>

<input
type="text"
name="nama"

value="<?= $d['nama']; ?>"

class="form-control shadow-sm"

required>

</div>

<div class="col-md-6 mb-4">

<label class="fw-semibold">

Email

</label>

<input
type="email"
name="email"

value="<?= $d['email']; ?>"

class="form-control shadow-sm"

required>

</div>

</div>

<div class="mb-4">

<label class="fw-semibold">

No HP

</label>

<input
type="text"
name="no_hp"

value="<?= $d['no_hp']; ?>"

class="form-control shadow-sm">

</div>

<div class="mb-4">

<label class="fw-semibold">

Alamat

</label>

<textarea
name="alamat"

rows="4"

class="form-control shadow-sm"><?= $d['alamat']; ?></textarea>

</div>

<div class="mb-4">

<label class="fw-semibold">

Foto Profil

</label>

<input
type="file"
name="foto"

class="form-control shadow-sm">

</div>

<button
type="submit"
name="simpan"

class="btn btn-save">

<i class="bi bi-check-circle"></i>

Simpan Perubahan

</button>

</form>

</div>

</div>

</body>
</html>