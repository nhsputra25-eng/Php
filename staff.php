<h1>Welcome to Stuff Page</h1>

<?php
include 'koneksi.php';
include 'logicstaff.php';

?>
<br>
<a href="index.php">Kembali</a>
<form method="post">
    <label for="name">Nama:</label>
    <input type="text" name="name" placeholder="masukan Nama anda..">
    <label for="jabatan">Jabatan:</label>
    <input type="text" name="jabatan" placeholder="masukan Jabatan anda..">
    <label for="alamat">alamat:</label>
    <input type="text" name="alamat" placeholder="masukan Alamat anda..">
    <button type="submit">Send</button>
</form>

<table border="1" cellpadding="10" cellspacing="1">
 <thead>
    <tr>
        <th>#</th>
        <th>nama</th>
        <th>jabatan</th>
        <th>alamat</th>
        <th>Delete</th>
        <th>Edit</th>
    </tr>
 </thead>


 <tbody>
    <?php 

    $tampil1 = 'SELECT * FROM stuff';

  $data1 = mysqli_query($koneksi, $tampil1);
  $no = 1;
    while($row = mysqli_fetch_assoc($data1)){
        
    
   ?> 
    <tr>
        <td><?php echo $no++ ?></td>
        <td><?php echo $row['nama'] ?></td>
        <td><?php echo $row['jabatan'] ?></td>
        <td><?php echo $row['alamat'] ?></td>
        <td><a href="hapustuff.php?id=<?php echo $row['id']?>">Hapus</a></td>
        <td><a href="editstaff.php?id=<?php echo $row['id']?>">Edit</a></td>
    </tr>
    <?php
    }
    ?>
 </tbody>
</table>

