<?php
include 'koneksi.php';
include 'logic.php';

// $ambil = $_GET['ambilurl'];
// echo $ambil;

$id = $_GET['ID'];


$hapusdata = "DELETE FROM `siswa` WHERE ID = $id";

$checkhapus = mysqli_query($koneksi,$hapusdata);

if($checkhapus){
    echo "Berhasil hapus Data Dengan Id = $id";
    header("Location: index.php");
}
?>



