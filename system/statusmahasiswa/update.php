<?php
include '../../config/koneksi.php';
session_start();

$id = $_GET['id'];
$status  ;

    $query = mysqli_query($conn, "UPDATE mahasiswas SET status='aktif' where id='$id'");

if ($query) {
    $_SESSION['sukses'] = "Data berhasil Aktivasi";
    header("location:../../index.php?menu=3");
}else {
    $_SESSION['gagal'] = "Data gagal Aktivasi";
    header("location:../../index.php?menu=3");
}