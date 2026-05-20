<?php


include 'koneksi.php';

$nama = "-";
$kelas = "-";
$nilai = "ga ada";
$asrama = "-";






if(isset($_POST['name'],$_POST['kelas'],$_POST['nilai'])) {
    $nama = $_POST['name'];
    $kelas = $_POST['kelas'];
    $nilai = $_POST['nilai'];
    $asrama = $_POST['asrama'];
    if ($nilai >= 85) {
    echo "<p>Anda lulus!</p>";
    } else {
    echo "<p>Anda tidak lulus!</p>";
    }
  $tambahdata = "INSERT INTO siswa (Nama, Kelas, Nilai, asrama) VALUES ('$nama','$kelas','$nilai','$asrama' )";


 mysqli_query($koneksi, $tambahdata);
 echo "Berhasil Menambahkan Data";

}

?>