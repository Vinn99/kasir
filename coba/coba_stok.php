<?php
session_start();
include "coba_database.php";
if(!isset($_SESSION['admin'])) header("Location: auth/login.php");

/* DATA ONLY */
$b = mysqli_query($conn,"
  SELECT barang.*, kategori.nama_kategori 
  FROM barang 
  JOIN kategori ON barang.kategori_id = kategori.id
");

include "coba_navbar.php";
?>

<h3>Data Stok Barang</h3>

<table border="1" cellpadding="5">
<tr>
  <th>ID</th>
  <th>Nama Barang</th>
  <th>Kategori</th>
  <th>Stok</th>
  <th>Harga</th>
</tr>

<?php while($r = mysqli_fetch_assoc($b)): ?>
<tr>
  <td><?= $r['id'] ?></td>
  <td><?= $r['nama_barang'] ?></td>
  <td><?= $r['nama_kategori'] ?></td>
  <td><?= $r['stok'] ?></td>
  <td>Rp<?= number_format($r['harga']) ?></td>
</tr>
<?php endwhile; ?>
</table>
