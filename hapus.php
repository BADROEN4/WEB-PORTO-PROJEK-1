<?php
include 'koneksi.php';

$nama = $_GET['nama'];
$sqlDelete = "DELETE FROM tamu WHERE nama='$nama'";
mysqli_query($conn, $sqlDelete);
header("location: kunjungan1.php");
?>