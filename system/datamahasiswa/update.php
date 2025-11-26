<?php
include '../../config/koneksi.php';
session_start();
$id = $_POST['id'];
$nama = $_POST['nama'];
$nim = $_POST['nim'];
$gender = $_POST['gender'];
$prodi = $_POST['prodi'];
$jurusan = $_POST['jurusan'];
$semester = $_POST['semester'];

    $query = mysqli_query($conn, "UPDATE mahasiswas SET nama='$nama', nim='$nim', prodi='$prodi', jurusan='$jurusan',gender='$gender' where id='$id'");

    if ($query) {
        $_SESSION['suksesss'] = "Data berhasil diubah";
        header("location:../../index.php?menu=2");
    }else {
        $_SESSION['gagalll'] = "Data gagal di ubah";
        header("location:../../index.php?menu=2");
    }