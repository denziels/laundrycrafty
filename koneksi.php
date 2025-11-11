<?php
$koneksi = mysqli_connect("localhost", "root", "root", "laundrycrafty");
if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>