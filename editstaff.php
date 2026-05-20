<?php
include 'koneksi.php';
include 'logicstaff.php';

echo "halaman edit staff";

$uniquenumber = $_GET['id'];

$dataquery = "SELECT * FROM stuff WHERE id = $uniquenumber";

$datanew = mysqli_query($koneksi, $dataquery);
$checkdata = mysqli_fetch_assoc($datanew);


?>

<form action="" method="post">
    <input type="text" name="nama" id="" value="<?php echo $checkdata['nama'] ?>">
    <input type="text" name="jabatan" id="" value="<?php echo $checkdata['jabatan'] ?>">
    <input type="text" name="alamat" id="" value="<?php echo $checkdata['alamat'] ?>">
    <button type="submit" name="tombol">Submit</button>
</form>

<?php
if (isset($_POST['tombol'])) {
    $nama = $_POST['nama'];
    $jabatan = $_POST['jabatan'];
    $alamat = $_POST['alamat'];
    $query = "UPDATE stuff SET nama = '$nama', jabatan = '$jabatan', alamat = '$alamat' WHERE id = $uniquenumber";
    mysqli_query($koneksi, $query);
    header("Location: staff.php");
}