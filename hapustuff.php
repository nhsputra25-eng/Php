<?php
include 'koneksi.php';
include 'logic.php';

// $ambil = $_GET['ambilurl'];
// echo $ambil;

$id1 = $_GET['id'];


$hapusdata1 = "DELETE FROM `stuff` WHERE id = $id1";

$checkhapus = mysqli_query($koneksi,$hapusdata1);

if($checkhapus){
    echo "Berhasil hapus Data Dengan Id = $id1";
    header("Location: staff.php");
}
?>



