<?php
include "config/database.php";

$id = (int)$_GET['id'];

$trx = mysqli_query($conn, "
    SELECT penjualan.*, pelanggan.nama_pelanggan, pelanggan.no_hp
    FROM penjualan
    JOIN pelanggan ON penjualan.id_pelanggan = pelanggan.id_pelanggan
    WHERE id_penjualan = $id
");
$h = mysqli_fetch_assoc($trx);

$detail = mysqli_query($conn, "
    SELECT penjualan_detail.*, barang.nama_barang
    FROM penjualan_detail
    JOIN barang ON penjualan_detail.id_barang = barang.id
    WHERE id_penjualan = $id
");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Struk #<?= $id; ?></title>
    <style>
        body { font-family: monospace; }
        .struk { width: 300px; margin: auto; }
        h3 { text-align:center; }
        table { width:100%; }
        hr { border-top:1px dashed; }
        @media print {
            button { display:none; }
        }
    </style>
</head>
<body>

<div class="struk">
<h3>WEB KASIR</h3>
<p>
ID: <?= $h['id_penjualan']; ?><br>
Pelanggan: <?= $h['nama_pelanggan']; ?><br>
HP: <?= $h['no_hp']; ?><br>
Waktu: <?= $h['waktu']; ?>
</p>

<hr>

<table>
<?php
$total = 0;
while ($d = mysqli_fetch_assoc($detail)) {
    $total += $d['subtotal'];
?>
<tr>
    <td><?= $d['nama_barang']; ?></td>
    <td align="right"><?= $d['jumlah']; ?> x</td>
</tr>
<tr>
    <td></td>
    <td align="right">Rp <?= number_format($d['subtotal']); ?></td>
</tr>
<?php } ?>
</table>

<hr>
<p align="right">
TOTAL: Rp <?= number_format($total); ?>
</p>

<hr>
<p align="center">Terima kasih</p>

<button onclick="window.print()">Cetak / Save PDF</button>
</div>

</body>
</html>
