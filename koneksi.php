<?php
$koneksi = mysqli_connect("localhost", "root", "", "First_db");

if($koneksi) {
    echo "koneksi berhasil";
} else {
    echo "koneksi gagal";
}

?>