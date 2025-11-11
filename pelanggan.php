<?php
session_start();
if (!isset($_SESSION['user'])) header("Location: login.php");
include "koneksi.php";

if (isset($_POST['tambah'])) {
    $nama = $_POST['nama'];
    $nohp = $_POST['no_hp'];
    $alamat = $_POST['alamat'];
    mysqli_query($koneksi, "INSERT INTO pelanggan (nama,no_hp,alamat) VALUES ('$nama','$nohp','$alamat')");
}
if (isset($_GET['hapus'])) {
    mysqli_query($koneksi, "DELETE FROM pelanggan WHERE id=".$_GET['hapus']);
}
$data = mysqli_query($koneksi, "SELECT * FROM pelanggan");
?>
<h2>Data Pelanggan</h2>
<form method="post">
  Nama: <input name="nama">
  No HP: <input name="no_hp">
  Alamat: <input name="alamat">
  <button name="tambah">Tambah</button>
</form>
<hr>
<table border="1" cellpadding="5">
<tr><th>ID</th><th>Nama</th><th>No HP</th><th>Alamat</th><th>Aksi</th></tr>
<?php while($d=mysqli_fetch_assoc($data)){ ?>
<tr>
  <td><?=$d['id']?></td>
  <td><?=$d['nama']?></td>
  <td><?=$d['no_hp']?></td>
  <td><?=$d['alamat']?></td>
  <td><a href="?hapus=<?=$d['id']?>" onclick="return confirm('Hapus?')">Hapus</a></td>
</tr>
<?php } ?>
</table>
<a href="index.php">Kembali</a>