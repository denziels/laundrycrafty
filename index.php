<?php
session_start();
if (!isset($_SESSION['user'])) header("Location: login.php");
include "koneksi.php";

$pelanggan = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM pelanggan"));
$transaksi = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM transaksi"));
$total = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT SUM(total) AS total FROM transaksi"))['total'];
?>
<h2>Dashboard LaundryCrafty</h2>
<p>Selamat datang, <b><?=$_SESSION['user']?></b></p>
<a href="pelanggan.php">Kelola Pelanggan</a> | 
<a href="transaksi.php">Kelola Transaksi</a> | 
<a href="laporan.php">Laporan</a> | 
<a href="logout.php">Logout</a>
<hr>
<ul>
  <li>Total Pelanggan: <?=$pelanggan?></li>
  <li>Total Transaksi: <?=$transaksi?></li>
  <li>Total Pendapatan: Rp <?=number_format($total,0,',','.')?></li>
</ul>