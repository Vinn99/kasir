<?php
session_start();
include "config/database.php";

/* CEK LOGIN */
if (!isset($_SESSION['admin'])) {
    header("Location: auth/login.php");
    exit;
}

/* TAMBAH BARANG */
if (isset($_POST['tambah'])) {
    $nama   = $_POST['nama_barang'];
    $kat    = (int)$_POST['kategori_id'];
    $stok   = (int)$_POST['stok'];
    $harga  = (int)$_POST['harga'];

    mysqli_query($conn, "
        INSERT INTO barang (nama_barang, kategori_id, stok, harga)
        VALUES ('$nama', $kat, $stok, $harga)
    ");

    header("Location: stok.php");
    exit;
}

/* UPDATE BARANG */
if (isset($_POST['update'])) {
    $id     = (int)$_POST['id'];
    $nama   = $_POST['nama_barang'];
    $kat    = (int)$_POST['kategori_id'];
    $stok   = (int)$_POST['stok'];
    $harga  = (int)$_POST['harga'];

    mysqli_query($conn, "
        UPDATE barang 
        SET nama_barang='$nama',
            kategori_id=$kat,
            stok=$stok,
            harga=$harga
        WHERE id=$id
    ");

    header("Location: stok.php");
    exit;
}

/* HAPUS BARANG */
if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    mysqli_query($conn, "DELETE FROM barang WHERE id=$id");
    header("Location: stok.php");
    exit;
}

/* DATA */
$barang = mysqli_query($conn, "
    SELECT barang.*, kategori.nama_kategori
    FROM barang
    JOIN kategori ON barang.kategori_id = kategori.id
");

$kategori = mysqli_query($conn, "SELECT * FROM kategori");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manajemen Stok</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<!-- NAVBAR -->
<?php include "partials/navbar.php"; ?>

<div class="container mt-4">
<div class="row">

<!-- FORM -->
<div class="col-md-4">
    <h5 id="judulForm">Tambah Barang</h5>
    <form method="POST" id="formBarang">
        <input type="hidden" name="id" id="id">

        <input type="text" name="nama_barang" id="nama_barang"
               class="form-control mb-2" placeholder="Nama barang" required>

        <select name="kategori_id" id="kategori_id"
                class="form-control mb-2" required>
            <option value="">-- Pilih Kategori --</option>
            <?php while ($k = mysqli_fetch_assoc($kategori)) { ?>
                <option value="<?= $k['id']; ?>">
                    <?= $k['nama_kategori']; ?>
                </option>
            <?php } ?>
        </select>

        <input type="number" name="stok" id="stok"
               class="form-control mb-2" placeholder="Stok" required>

        <input type="number" name="harga" id="harga"
               class="form-control mb-2" placeholder="Harga" required>

        <button name="tambah" id="btnSubmit"
                class="btn btn-primary w-100">
            Simpan
        </button>
    </form>
</div>

<!-- TABEL -->
<div class="col-md-8">
    <h5>Data Barang</h5>
    <table class="table table-bordered table-sm">
        <thead class="table-dark">
        <tr>
            <th>Nama</th>
            <th>Kategori</th>
            <th>Stok</th>
            <th>Harga</th>
            <th width="130">Aksi</th>
        </tr>
        </thead>
        <tbody>
        <?php while ($b = mysqli_fetch_assoc($barang)) { ?>
        <tr>
            <td><?= $b['nama_barang']; ?></td>
            <td><?= $b['nama_kategori']; ?></td>
            <td><?= $b['stok']; ?></td>
            <td>Rp <?= number_format($b['harga']); ?></td>
            <td>
                <button class="btn btn-sm btn-warning"
                        onclick="editBarang(
                            <?= $b['id']; ?>,
                            '<?= $b['nama_barang']; ?>',
                            <?= $b['kategori_id']; ?>,
                            <?= $b['stok']; ?>,
                            <?= $b['harga']; ?>
                        )">
                    Edit
                </button>
                <a href="?hapus=<?= $b['id']; ?>"
                   class="btn btn-sm btn-danger"
                   onclick="return confirm('Hapus barang ini?')">
                    Hapus
                </a>
            </td>
        </tr>
        <?php } ?>
        </tbody>
    </table>
</div>

</div>
</div>

<script>
function editBarang(id, nama, kat, stok, harga) {
    document.getElementById("judulForm").innerText = "Edit Barang";
    document.getElementById("btnSubmit").name = "update";
    document.getElementById("btnSubmit").innerText = "Update";

    document.getElementById("id").value = id;
    document.getElementById("nama_barang").value = nama;
    document.getElementById("kategori_id").value = kat;
    document.getElementById("stok").value = stok;
    document.getElementById("harga").value = harga;
}
</script>

</body>
</html>
