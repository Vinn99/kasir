<?php
session_start(); include "coba_database.php";
if(!isset($_SESSION['admin'])) header("Location: auth/login.php");
$_SESSION['cart']=$_SESSION['cart']??[];

/* ADD */
if(isset($_GET['add'])){
 $i=(int)$_GET['add'];
 $b=mysqli_fetch_assoc(mysqli_query($conn,"SELECT stok FROM barang WHERE id=$i"));
 if($b){$q=$_SESSION['cart'][$i]??0; if($q<$b['stok']) $_SESSION['cart'][$i]=$q+1;}
 header("Location: coba_transaksi.php");
}

/* UPDATE */
if(isset($_POST['update_qty'])){
 $i=(int)$_POST['id']; $q=(int)$_POST['qty'];
 $b=mysqli_fetch_assoc(mysqli_query($conn,"SELECT stok FROM barang WHERE id=$i"));
 if($b){
  if($q<=0) unset($_SESSION['cart'][$i]);
  elseif($q>$b['stok']) $_SESSION['cart'][$i]=$b['stok'];
  else $_SESSION['cart'][$i]=$q;
 }
 header("Location: coba_transaksi.php");
}

/* BAYAR */
$k=$e=null;
if(isset($_POST['proses_bayar'])){
 $pl=(int)$_POST['id_pelanggan']; $u=(int)$_POST['bayar']; $t=0;
 foreach($_SESSION['cart'] as $i=>$q){
  $b=mysqli_fetch_assoc(mysqli_query($conn,"SELECT harga,stok FROM barang WHERE id=$i"));
  if($q>$b['stok']){$e="Stok tidak cukup"; break;}
  $t+=$b['harga']*$q;
 }
 if(!$e){
  if($u<$t) $e="Uang kurang";
  else{
   mysqli_query($conn,"INSERT INTO penjualan VALUES(NULL,$pl,$t,NOW())");
   $pid=mysqli_insert_id($conn);
   foreach($_SESSION['cart'] as $i=>$q){
    $b=mysqli_fetch_assoc(mysqli_query($conn,"SELECT harga FROM barang WHERE id=$i"));
    $h=$b['harga']; $s=$h*$q;
    mysqli_query($conn,"INSERT INTO penjualan_detail VALUES(NULL,$pid,$i,$q,$h,$s)");
    mysqli_query($conn,"UPDATE barang SET stok=stok-$q WHERE id=$i");
   }
   $k=$u-$t; unset($_SESSION['cart']);
  }
 }
}

/* DATA */
$s=mysqli_real_escape_string($conn,$_GET['search']??'');
$barang=mysqli_query($conn,"SELECT barang.*,kategori.nama_kategori FROM barang JOIN kategori ON barang.kategori_id=kategori.id WHERE barang.nama_barang LIKE '%$s%' OR kategori.nama_kategori LIKE '%$s%'");

include "coba_navbar.php";
?>

<h3>Transaksi</h3>

<form>
<input name="search" value="<?= $s ?>" placeholder="Cari">
</form>

<table border="1">
<tr><th>Barang</th><th>Kat</th><th>Stok</th><th>Harga</th><th></th></tr>
<?php while($b=mysqli_fetch_assoc($barang)): ?>
<tr>
<td><?= $b['nama_barang'] ?></td>
<td><?= $b['nama_kategori'] ?></td>
<td><?= $b['stok'] ?></td>
<td><?= $b['harga'] ?></td>
<td><a href="?add=<?= $b['id'] ?>">+</a></td>
</tr>
<?php endwhile; ?>
</table>

<table border="1">
<tr><th>Barang</th><th>Qty</th><th>Sub</th></tr>
<?php $tv=0; foreach($_SESSION['cart'] as $i=>$q):
 $b=mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM barang WHERE id=$i"));
 $sub=$b['harga']*$q; $tv+=$sub; ?>
<tr>
<td><?= $b['nama_barang'] ?></td>
<td>
<form method="POST">
<input type="hidden" name="id" value="<?= $i ?>">
<input name="qty" value="<?= $q ?>" type="number">
<button name="update_qty">✓</button>
</form>
</td>
<td><?= $sub ?></td>
</tr>
<?php endforeach; ?>
<tr><th colspan="2">Total</th><th><?= $tv ?></th></tr>
</table>

<form method="POST">
<select name="id_pelanggan" required>
<option value="">Pilih</option>
<?php $p=mysqli_query($conn,"SELECT * FROM pelanggan");
while($r=mysqli_fetch_assoc($p))
 echo "<option value='{$r['id_pelanggan']}'>{$r['nama_pelanggan']}</option>"; ?>
</select>
<input name="bayar" type="number" placeholder="Bayar" required>
<button name="proses_bayar" <?= empty($_SESSION['cart'])?'disabled':'' ?>>Bayar</button>
</form>

<?= $e?"<p>$e</p>":"" ?>
<?= $k!==null?"<p>Kembalian: $k</p>":"" ?>
