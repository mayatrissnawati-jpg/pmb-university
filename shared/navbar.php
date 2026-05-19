<?php

include '../config/koneksi.php';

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
   FOTO PROFILE
========================= */

$foto = trim($d['foto']);

if(

    empty($foto) ||

    !file_exists("../gambar/".$foto)

){

    $foto = 'default.png';
}

?>

<style>

.topbar{

    background:white;

    padding:20px 30px;

    border-radius:25px;

    display:flex;

    justify-content:space-between;

    align-items:center;

    box-shadow:
    0 5px 25px rgba(0,0,0,0.05);

    margin-bottom:30px;

    flex-wrap:wrap;

    gap:20px;
}

/* LEFT */

.topbar-title h4{

    font-weight:700;

    color:#0f172a;

    margin-bottom:4px;
}

.topbar-title p{

    color:#64748b;

    margin:0;
}

/* PROFILE */

.profile-mini{

    display:flex;

    align-items:center;

    gap:14px;

    background:#f8fafc;

    padding:10px 16px;

    border-radius:18px;

    transition:0.3s;
}

.profile-mini:hover{

    transform:translateY(-2px);

    box-shadow:
    0 8px 20px rgba(0,0,0,0.05);
}

.profile-mini img{

    width:55px;

    height:55px;

    border-radius:50%;

    object-fit:cover;

    border:3px solid #e0f2fe;
}

.profile-mini h6{

    margin:0;

    font-weight:700;

    color:#0f172a;
}

.profile-mini small{

    color:#64748b;
}

/* MOBILE */

@media(max-width:768px){

    .topbar{

        padding:20px;
    }

    .topbar-title{

        width:100%;
    }

    .profile-mini{

        width:100%;
    }
}

</style>

<div class="topbar">

<!-- LEFT -->

<div class="topbar-title">

<h4>

🎓 Sistem PMB University

</h4>

<p>

Selamat datang,
<b><?= $d['nama']; ?></b>

</p>

</div>

<!-- RIGHT -->

<div class="profile-mini">

<img
src="../gambar/<?= $foto; ?>">

<div>

<h6>

<?= $d['nama']; ?>

</h6>

<small>

<?= ucfirst($d['role']); ?>

</small>

</div>

</div>

</div>