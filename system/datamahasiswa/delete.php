<?php
    include '../../config/koneksi.php';
    session_start();
    $id = $_GET['id'];

    $query = mysqli_query($conn, "DELETE FROM mahasiswas where id='$id'");
   
    if ($query) {
        $_SESSION['suksess'] = "Data berhasil dihapus";
        header("location:../../index.php?menu=2");
    }else {
        $_SESSION['gagall'] = "Data gagal hapus";
        header("location:../../index.php?menu=2");
    }