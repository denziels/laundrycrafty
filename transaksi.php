<?php
session_start();
if (!isset($_SESSION['user'])) header("Location: login.php");
include "koneksi.php";

if (isset($_POST['tambah'])) {
    $id_pelanggan = $_POST['id_pelanggan'];
    $tanggal = $_POST['tanggal'];
    $berat = $_POST['berat'];
    $harga = 8000; // per kg
    $total = $berat * $harga;
    mysqli_query($koneksi, "INSERT INTO transaksi (id_pelanggan,tanggal,berat,harga_per_kg,total,status) 
                            VALUES ('$id_pelanggan','$tanggal','$berat','$harga','$total','Proses')");
}

$pelanggan = mysqli_query($koneksi, "SELECT * FROM pelanggan");
$transaksi = mysqli_query($koneksi, "SELECT t.*, p.nama FROM transaksi t JOIN pelanggan p ON p.id=t.id_pelanggan");
?>
<h2>Data Transaksi Laundry</h2>
<form method="post">
  Pelanggan:
  <select name="id_pelanggan">
    <?php while($p=mysqli_fetch_assoc($pelanggan)){ ?>
      <option value="<?=$p['id']?>"><?=$p['nama']?></option>
    <?php } ?>
  </select><br>
  Tanggal: <input type="date" name="tanggal" value="<?=date('Y-m-d')?>"><br>
  Berat (kg): <input type="number" name="berat" step="0.1"><br>
  <button name="tambah">Tambah</button>
</form>
<hr>
<table border="1" cellpadding="5">
<tr><th>ID</th><th>Pelanggan</th><th>Tanggal</th><th>Berat</th><th>Total</th><th>Status</th></tr>
<?php while($t=mysqli_fetch_assoc($transaksi)){ ?>
<tr>
  <td><?=$t['id']?></td>
  <td><?=$t['nama']?></td>
  <td><?=$t['tanggal']?></td>
  <td><?=$t['berat']?> kg</td>
  <td>Rp <?=number_format($t['total'],0,',','.')?></td>
  <td><?=$t['status']?></td>
</tr>
<?php } ?>
</table>
<a href="index.php">Kembali</a>