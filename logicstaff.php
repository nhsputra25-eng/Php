<?php
include 'koneksi.php';

$name = "-";
$jabatan = "-";
$alamat = "-";



if(isset($_POST['name'],$_POST['jabatan'],$_POST['alamat'])) {
    $name = $_POST['name'];
    $jabatan = $_POST['jabatan'];
    $alamat = $_POST['alamat'];
  $tambahdata2 = "INSERT INTO stuff (nama, jabatan, alamat) VALUES ('$name','$jabatan','$alamat')";

 mysqli_query($koneksi, $tambahdata2);
 echo "Berhasil Menambahkan Data";

}

?>