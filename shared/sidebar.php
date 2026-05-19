<?php

$role = $_SESSION['role'];

?>

<style>

.sidebar{

    width:280px;

    min-height:100vh;

    background:white;

    position:fixed;

    top:0;
    left:0;

    padding:30px 22px;

    box-shadow:
    0 0 35px rgba(0,0,0,0.05);

    z-index:1000;

    overflow-y:auto;
}

/* LOGO */

.sidebar-logo{

    text-align:center;

    margin-bottom:35px;
}

.sidebar-logo h3{

    font-weight:800;

    color:#0f172a;

    margin-bottom:8px;
}

.sidebar-logo p{

    color:#64748b;

    font-size:14px;

    margin:0;
}

/* MENU */

.sidebar a{

    display:flex;

    align-items:center;

    gap:14px;

    text-decoration:none;

    color:#475569;

    padding:15px 18px;

    border-radius:18px;

    margin-bottom:10px;

    font-weight:500;

    transition:0.3s;
}

.sidebar a i{

    font-size:18px;
}

.sidebar a:hover{

    background:#e0f2fe;

    color:#0ea5e9;

    transform:translateX(4px);
}

/* ACTIVE */

.sidebar .active{

    background:
    linear-gradient(
    135deg,
    #38bdf8,
    #0ea5e9
    );

    color:white;

    box-shadow:
    0 8px 20px rgba(14,165,233,0.25);
}

/* DIVIDER */

.sidebar hr{

    margin:25px 0;

    border-color:#e2e8f0;
}

/* LOGOUT */

.logout-btn{

    color:#ef4444 !important;
}

.logout-btn:hover{

    background:#fee2e2 !important;

    color:#dc2626 !important;
}

/* MOBILE */

@media(max-width:991px){

    .sidebar{

        width:100%;

        min-height:auto;

        position:relative;
    }
}

</style>

<div class="sidebar">

<!-- LOGO -->

<div class="sidebar-logo">

<h3>

🎓 PMB System

</h3>

<p>

Penerimaan Mahasiswa Baru

</p>

</div>

<!-- =========================
     MENU ADMIN
========================= -->

<?php if($role=='admin'){ ?>

<a href="../admin/dashboard.php">

<i class="bi bi-grid-fill"></i>

Dashboard

</a>

<a href="../admin/seleksi.php">

<i class="bi bi-folder-check"></i>

Seleksi Berkas

</a>

<a href="../admin/pengumuman.php">

<i class="bi bi-megaphone-fill"></i>

Pengumuman

</a>

<a href="../admin/pembayaran.php">

<i class="bi bi-credit-card-fill"></i>

Pembayaran

</a>

<a href="../admin/ospek.php">

<i class="bi bi-mortarboard-fill"></i>

OSPEK

</a>

<?php }else{ ?>

<!-- =========================
     MENU MAHASISWA
========================= -->

<a href="../mahasiswa/dashboard.php">

<i class="bi bi-grid-fill"></i>

Dashboard

</a>

<a href="../mahasiswa/upload_berkas.php">

<i class="bi bi-folder-upload"></i>

Upload Berkas

</a>

<a href="../mahasiswa/hasil.php">

<i class="bi bi-megaphone-fill"></i>

Pengumuman

</a>

<a href="../mahasiswa/daftar_ulang.php">

<i class="bi bi-journal-check"></i>

Daftar Ulang

</a>

<a href="../mahasiswa/pembayaran.php">

<i class="bi bi-credit-card-fill"></i>

Pembayaran

</a>

<a href="../mahasiswa/ospek.php">

<i class="bi bi-mortarboard-fill"></i>

OSPEK

</a>

<?php } ?>

<hr>

<!-- =========================
     SHARED MENU
========================= -->

<a href="../shared/profil.php">

<i class="bi bi-person-circle"></i>

Profil Saya

</a>

<a href="../shared/edit_profil.php">

<i class="bi bi-pencil-square"></i>

Edit Profil

</a>

<a href="../auth/logout.php"
class="logout-btn">

<i class="bi bi-box-arrow-right"></i>

Logout

</a>

</div>