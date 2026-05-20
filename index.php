<?php

include 'koneksi.php';
include 'logic.php';


?>
 <h1>Selamat Datang, ! di kelas </h1>
<p>saya kelas </p>
<p>Nilai: </p>
<a href="staff.php">Staff</a>
<form method="post">
    <label for="kelas">Kelas:</label>
    <input type="text" name="kelas" placeholder="masukan kelas anda..">
    <label for="kelas">Nama:</label>
    <input type="text" name="name" placeholder="masukan nama anda..">
    <label for="kelas">Nilai:</label>
    <input type="text" name="nilai" placeholder="masukan nilai anda..">
    <label for="asrama">Asrama:</label>
    <input type="text" name="asrama" placeholder="masukan asrama anda..">
    <button type="submit">Send</button>
</form>
<?php

?>
<table border="1" cellpadding="10" cellspacing="1">
 <thead>
    <tr>
        <th>#</th>
        <th>nama</th>
        <th>kelas</th>
        <th>nilai</th>
        <th>asrama</th>
        <th>Delete & Edit</th>
    </tr>
 </thead>


 <tbody>
    <?php 

    $tampil = 'SELECT * FROM siswa';

  $data = mysqli_query($koneksi, $tampil);
  $no = 1;
    while($row = mysqli_fetch_assoc($data)){
        
    
   ?> 
    <tr>
        <td><?php echo $no++ ?></td>
        <td><?php echo $row['Nama'] ?></td>
        <td><?php echo$row['Kelas'] ?></td>
        <td><?php echo $row['Nilai'] ?></td>
        <td><?php echo $row['asrama'] ?></td>
        <td>
            <a href="get.php?ID=<?php echo $row['ID']?>">Hapus</a>
            <a href="editsiswa.php?ID=<?php echo $row['ID']?>">Edit</a>
        </td>
        
    </tr>
    <?php
    }
    ?>
 </tbody>
</table>

