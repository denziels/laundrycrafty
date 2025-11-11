<?php
session_start();
if (!isset($_SESSION['user'])) header("Location: login.php");
include "koneksi.php";

$dari = $_GET['dari'] ?? date('Y-m-01');
$sampai = $_GET['sampai'] ?? date('Y-m-d');

$q = mysqli_query($koneksi, "SELECT t.*, p.nama FROM transaksi t JOIN pelanggan p ON p.id=t.id_pelanggan 
WHERE tanggal BETWEEN '$dari' AND '$sampai'");
$total = 0;
?>
<h2>Laporan Pendapatan</h2>
<form>
  Dari: <input type="date" name="dari" value="<?=$dari?>">
  Sampai: <input type="date" name="sampai" value="<?=$sampai?>">
  <button type="submit">Tampilkan</button>
</form>
<hr>
<table border="1" cellpadding="5">
<tr><th>Tanggal</th><th>Pelanggan</th><th>Berat</th><th>Total</th></tr>
<?php while($r=mysqli_fetch_assoc($q)){ $total+=$r['total']; ?>
<tr>
  <td><?=$r['tanggal']?></td>
  <td><?=$r['nama']?></td>
  <td><?=$r['berat']?> kg</td>
  <td>Rp <?=number_format($r['total'],0,',','.')?></td>
</tr>
<?php } ?>
</table>
<h3>Total Pendapatan: Rp <?=number_format($total,0,',','.')?></h3>
<a href="index.php">Kembali</a>