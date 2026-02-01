<?php
session_start();
include "coba_database.php";
if(!isset($_SESSION['admin'])) header("Location: auth/login.php");

/* SEARCH */
$s = mysqli_real_escape_string($conn, $_GET['search'] ?? '');
$q = mysqli_query($conn,"
  SELECT * FROM pelanggan 
  WHERE nama_pelanggan LIKE '%$s%' 
     OR no_hp LIKE '%$s%'
");

include "coba_navbar.php";
?>

<h3>Data Pelanggan</h3>

<form method="GET">
  <input name="search" placeholder="Cari nama / no hp" value="<?= $s ?>">
  <button>Cari</button>
</form>

<br>

<table border="1" cellpadding="5">
<tr>
  <th>ID</th>
  <th>Nama</th>
  <th>No HP</th>
</tr>

<?php while($r = mysqli_fetch_assoc($q)): ?>
<tr>
  <td><?= $r['id_pelanggan'] ?></td>
  <td><?= $r['nama_pelanggan'] ?></td>
  <td><?= $r['no_hp'] ?></td>
</tr>
<?php endwhile; ?>

</table>
