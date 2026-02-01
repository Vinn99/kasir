<?php
session_start();
include "config/database.php";

if (!isset($_SESSION['admin'])) {
    header("Location: auth/login.php");
    exit;
}

$history = mysqli_query($conn, "
    SELECT penjualan.*, pelanggan.nama_pelanggan
    FROM penjualan
    JOIN pelanggan ON penjualan.id_pelanggan = pelanggan.id_pelanggan
    ORDER BY waktu DESC
");
?>
<!DOCTYPE html>
<html>
<head>
    <title>History</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<!-- NAVBAR -->
<?php include "partials/navbar.php"; ?>

<div class="container mt-4">
<h4>History Transaksi</h4>

<table class="table table-bordered">
<thead class="table-dark">
<tr>
    <th>ID</th>
    <th>Pelanggan</th>
    <th>Total</th>
    <th>Waktu</th>
    <th>Detail</th>
</tr>
</thead>
<tbody>
<?php while ($h = mysqli_fetch_assoc($history)) { ?>
<tr>
    <td><?= $h['id_penjualan']; ?></td>
    <td><?= $h['nama_pelanggan']; ?></td>
    <td>Rp <?= number_format($h['total_harga']); ?></td>
    <td><?= $h['waktu']; ?></td>
    <td>
        <button class="btn btn-sm btn-primary"
                data-bs-toggle="modal"
                data-bs-target="#detail<?= $h['id_penjualan']; ?>">
            Lihat
        </button>
    </td>
</tr>
<?php } ?>
</tbody>
</table>
</div>

<!-- SEMUA MODAL DI LUAR TABLE -->
<?php
mysqli_data_seek($history, 0);
while ($h = mysqli_fetch_assoc($history)) {
$detail = mysqli_query($conn, "
    SELECT penjualan_detail.*, barang.nama_barang
    FROM penjualan_detail
    JOIN barang ON penjualan_detail.id_barang = barang.id
    WHERE id_penjualan = {$h['id_penjualan']}
");
$total = 0;
?>
<div class="modal fade" id="detail<?= $h['id_penjualan']; ?>">
<div class="modal-dialog modal-lg">
<div class="modal-content">
<div class="modal-header">
    <h5>Detail Transaksi #<?= $h['id_penjualan']; ?></h5>
    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
</div>
<div class="modal-body">

<p><b>Pelanggan:</b> <?= $h['nama_pelanggan']; ?></p>
<p><b>Waktu:</b> <?= $h['waktu']; ?></p>

<table class="table table-bordered">
<thead class="table-secondary">
<tr>
    <th>Barang</th>
    <th>Qty</th>
    <th>Harga</th>
    <th>Subtotal</th>
</tr>
</thead>
<tbody>
<?php while ($d = mysqli_fetch_assoc($detail)) { 
    $total += $d['subtotal'];
?>
<tr>
    <td><?= $d['nama_barang']; ?></td>
    <td><?= $d['jumlah']; ?></td>
    <td>Rp <?= number_format($d['harga']); ?></td>
    <td>Rp <?= number_format($d['subtotal']); ?></td>
</tr>
<?php } ?>
</tbody>
<tfoot>
<tr>
    <th colspan="3">Total</th>
    <th>Rp <?= number_format($total); ?></th>
</tr>
</tfoot>
</table>

</div>
<div class="modal-footer">
    <a href="cetak_struk.php?id=<?= $h['id_penjualan']; ?>" 
   target="_blank"
   class="btn btn-success">
   Download Struk
</a>
    <button class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
</div>
</div>
</div>
</div>
<?php } ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
