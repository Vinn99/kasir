<?php
session_start();
include "config/database.php";

if (!isset($_SESSION['admin'])) {
    header("Location: auth/login.php");
    exit;
}

/* CREATE */
if (isset($_POST['tambah'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $hp   = mysqli_real_escape_string($conn, $_POST['hp']);
    mysqli_query($conn, "INSERT INTO pelanggan (nama_pelanggan,no_hp) VALUES ('$nama','$hp')");
    header("Location: pelanggan.php"); exit;
}

/* UPDATE */
if (isset($_POST['update'])) {
    $id   = (int)$_POST['id'];
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $hp   = mysqli_real_escape_string($conn, $_POST['hp']);
    mysqli_query($conn, "
        UPDATE pelanggan 
        SET nama_pelanggan='$nama', no_hp='$hp'
        WHERE id_pelanggan=$id
    ");
    header("Location: pelanggan.php"); exit;
}

/* DELETE */
if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    mysqli_query($conn, "DELETE FROM pelanggan WHERE id_pelanggan=$id");
    header("Location: pelanggan.php"); exit;
}

/* SEARCH */
$search = $_GET['search'] ?? '';
$safe = mysqli_real_escape_string($conn, $search);
$pelanggan = mysqli_query($conn, "
    SELECT * FROM pelanggan 
    WHERE nama_pelanggan LIKE '%$safe%'
       OR no_hp LIKE '%$safe%'
");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Pelanggan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<!-- NAVBAR -->
<?php include "partials/navbar.php"; ?>

<div class="container mt-4">
<h4>Data Pelanggan</h4>

<!-- FORM TAMBAH -->
<div class="card mb-3">
<div class="card-body">
<form method="POST" class="row g-2">
    <div class="col-md-5">
        <input name="nama" class="form-control" placeholder="Nama pelanggan" required>
    </div>
    <div class="col-md-4">
        <input name="hp" class="form-control" placeholder="No HP" required>
    </div>
    <div class="col-md-3">
        <button name="tambah" class="btn btn-primary w-100">Tambah</button>
    </div>
</form>
</div>
</div>

<!-- SEARCH -->
<form class="mb-2">
    <input name="search" class="form-control" placeholder="Cari..."
           value="<?= htmlspecialchars($search); ?>">
</form>

<table class="table table-bordered table-striped">
<thead class="table-dark">
<tr>
    <th>ID</th>
    <th>Nama</th>
    <th>No HP</th>
    <th width="160">Aksi</th>
</tr>
</thead>
<tbody>
<?php while ($p = mysqli_fetch_assoc($pelanggan)) { ?>
<tr>
    <td><?= $p['id_pelanggan']; ?></td>
    <td><?= $p['nama_pelanggan']; ?></td>
    <td><?= $p['no_hp']; ?></td>
    <td>
        <button class="btn btn-sm btn-warning"
                data-bs-toggle="modal"
                data-bs-target="#edit<?= $p['id_pelanggan']; ?>">
            Edit
        </button>

        <a href="?hapus=<?= $p['id_pelanggan']; ?>"
           onclick="return confirm('Yakin hapus?')"
           class="btn btn-sm btn-danger">
           Hapus
        </a>
    </td>
</tr>

<!-- MODAL EDIT -->
<div class="modal fade" id="edit<?= $p['id_pelanggan']; ?>">
<div class="modal-dialog">
<div class="modal-content">
<form method="POST">
<div class="modal-header">
    <h5>Edit Pelanggan</h5>
    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
</div>
<div class="modal-body">
    <input type="hidden" name="id" value="<?= $p['id_pelanggan']; ?>">
    <div class="mb-2">
        <label>Nama</label>
        <input name="nama" value="<?= $p['nama_pelanggan']; ?>" class="form-control">
    </div>
    <div class="mb-2">
        <label>No HP</label>
        <input name="hp" value="<?= $p['no_hp']; ?>" class="form-control">
    </div>
</div>
<div class="modal-footer">
    <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
    <button name="update" class="btn btn-primary">Simpan</button>
</div>
</form>
</div>
</div>
</div>
<?php } ?>
</tbody>
</table>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
