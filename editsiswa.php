<?php

include 'koneksi.php';

$nomor_unik = $_GET['ID'];




$query = "SELECT * FROM siswa WHERE ID = $nomor_unik";
$data = mysqli_query($koneksi, $query);

$take = mysqli_fetch_assoc($data);
// echo $take['Nama']


?>


<form action="" method="post">
    <input type="text" name="nama" id="" value="<?php echo $take['Nama'] ?>">
    <input type="text" name="kelas" id="" value="<?php echo $take['Kelas'] ?>">
    <input type="text" name="nilai" id="" value="<?php echo $take['Nilai'] ?>">
    <input type="text" name="asrama" id="" value="<?php echo $take['asrama'] ?>">
    <button type="submit" name="tombol">Submit</button>
</form>

<?php 
if (isset($_POST['tombol']))
    {
        echo "tombol sudah di klik";

        $nama  = $_POST['nama'];
        $kelas = $_POST['kelas'];
        $nilai = $_POST['nilai'];
        $asrama = $_POST['asrama'];
        $query1 = "UPDATE siswa SET Nama = '$nama',Kelas = '$kelas',Nilai='$nilai',asrama='$asrama' WHERE ID='$nomor_unik'";
        mysqli_query($koneksi, $query1);

        header("Location:index.php");
    }


?>