<?php
include '../../config/koneksi.php';
session_start();

$id = $_POST['id'];
$sisabayar = $_POST['sisabayar'];
$bayar = $_POST['bayar'];


    $query = mysqli_query($conn, "UPDATE mahasiswas SET total_pembayaran=total_pembayaran+$bayar where id='$id'");

    if ($query) {
        $_SESSION['sukses'] = "Data berhasil disimpan";
        header("location:../../index.php?menu=4");
    }else {
        $_SESSION['gagal'] = "Data gagal disimpan";
        header("location:../../index.php?menu=4");
    }