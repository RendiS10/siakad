<?php
include '../../config/koneksi.php';
session_start();


$nama = $_POST['nama'];
$nim = $_POST['nim'];
$gender = $_POST['gender'];
$prodi = $_POST['prodi'];
$jurusan = $_POST['jurusan'];
$semester = $_POST['semester'];
$status = $_POST['status'];
$total = $_POST['total_pembayaran'];







if($nama == "" && $nim == "" &&  $jurusan == "" && $semester == "" && $bayar == "")
{
    $_SESSION['fail'] = "Data tidak boleh kosong";
    header("location:../../index.php?menu=5");
}
else
{
   $sql = mysqli_query($conn,"INSERT INTO mahasiswas VALUES('','$nama','$nim','$prodi','$jurusan','$semester','$gender','$status','$total')");
    mysqli_query($conn, $sql);
    $_SESSION['sukses'] = "Data berhasil disimpan";
    header("location:../../index.php?menu=2");
}    





