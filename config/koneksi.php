<?php

$koneksi = mysqli_connect(
    "localhost",
    "root",
    "",
    "pmb-university"
);

if(!$koneksi){
    die("Koneksi database gagal");
}

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

?>