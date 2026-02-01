<?php
session_start();
include "coba_database.php";
if(!isset($_SESSION['admin'])) header("Location: coba_login.php");

$total_pelanggan = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) t FROM pelanggan"))['t'];
$total_transaksi = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) t FROM penjualan"))['t'];
$total_subtotal = mysqli_fetch_assoc(mysqli_query($conn,"SELECT SUM(total_harga) t FROM penjualan"))['t'];
$total_stok = mysqli_fetch_assoc(mysqli_query($conn,"SELECT SUM(stok) t FROM barang"))['t'];

include "coba_navbar.php";
?>
<h2>Dashboard</h2>
<p>Total Transaksi: <?= $total_transaksi ?></p>
<p>Total Pelanggan: <?= $total_pelanggan ?></p>
<p>Total Pendapatan: Rp<?= number_format($total_subtotal) ?></p>
<p>Total Stok Barang: <?= $total_stok ?></p>

