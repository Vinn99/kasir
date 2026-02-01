<?php
session_start();
include "coba_database.php";
if(!isset($_SESSION['admin'])) header("Location: coba_login.php");

$h = mysqli_query($conn, "
    SELECT 
        p.id_penjualan,
        pel.nama_pelanggan,
        pd.id_detail,
        b.nama_barang,
        pd.jumlah,
        pd.harga,
        pd.subtotal,
        p.total_harga,
        p.waktu
    FROM penjualan p
    JOIN pelanggan pel ON p.id_pelanggan = pel.id_pelanggan
    JOIN penjualan_detail pd ON p.id_penjualan = pd.id_penjualan
    JOIN barang b ON pd.id_barang = b.id
    ORDER BY p.waktu DESC, p.id_penjualan, pd.id_detail
");


include "coba_navbar.php";
?>

<h2>History Penjualan</h2>

<table border="1" cellpadding="5">
<tr>
    <th>ID Penjualan</th>
    <th>Pelanggan</th>
    <th>Produk</th>
    <th>Harga</th>
    <th>Qty</th>
    <th>Subtotal</th>
    <th>Total</th>
    <th>Waktu</th>
</tr>

<?php
$last_id = 0; // untuk ngecek transaksi baru
while($r = mysqli_fetch_assoc($h)):
    // kalau transaksi baru, tampilkan total & waktu
    $showTotal = ($last_id != $r['id_penjualan']);
?>
<tr>
    <td><?= $r['id_penjualan'] ?></td>
    <td><?= $r['nama_pelanggan'] ?></td>
    <td><?= $r['nama_barang'] ?></td>
    <td>Rp<?= number_format($r['harga']) ?></td>
    <td><?= $r['jumlah'] ?></td>
    <td>Rp<?= number_format($r['subtotal']) ?></td>
    <td>
        <?= $showTotal ? 'Rp'.number_format($r['total_harga']) : '' ?>
    </td>
    <td>
        <?= $showTotal ? $r['waktu'] : '' ?>
    </td>
</tr>
<?php 
$last_id = $r['id_penjualan'];
endwhile;
?>
</table>


