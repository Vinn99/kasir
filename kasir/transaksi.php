<?php
session_start();
include "config/database.php";

/* CEK LOGIN */
if (!isset($_SESSION['admin'])) {
    header("Location: auth/login.php");
    exit;
}

/* INIT CART */
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

/* TAMBAH BARANG */
if (isset($_GET['add'])) {
    $id = (int)$_GET['add'];

    $q = mysqli_query($conn, "SELECT stok FROM barang WHERE id=$id");
    $b = mysqli_fetch_assoc($q);

    if ($b) {
        $stok = $b['stok'];
        $qty_sekarang = $_SESSION['cart'][$id] ?? 0;

        if ($qty_sekarang < $stok) {
            $_SESSION['cart'][$id] = $qty_sekarang + 1;
        }
    }
    header("Location: transaksi.php");
    exit;
}

/* UPDATE QTY */
if (isset($_POST['update_qty'])) {
    $id  = (int)$_POST['id'];
    $qty = (int)$_POST['qty'];

    $q = mysqli_query($conn, "SELECT stok FROM barang WHERE id=$id");
    $b = mysqli_fetch_assoc($q);

    if ($b) {
        $stok = $b['stok'];

        if ($qty <= 0) {
            unset($_SESSION['cart'][$id]);
        } elseif ($qty > $stok) {
            $_SESSION['cart'][$id] = $stok;
        } else {
            $_SESSION['cart'][$id] = $qty;
        }
    }
    header("Location: transaksi.php");
    exit;
}

/* PROSES BAYAR */
$kembalian = null;
$error_bayar = null;

if (isset($_POST['proses_bayar'])) {

    $id_pelanggan = (int)$_POST['id_pelanggan'];
    $uang_bayar   = (int)$_POST['bayar'];
    $total = 0;

    foreach ($_SESSION['cart'] as $id => $qty) {
        $q = mysqli_query($conn, "SELECT harga, stok FROM barang WHERE id=$id");
        $b = mysqli_fetch_assoc($q);

        if ($qty > $b['stok']) {
            $error_bayar = "Stok tidak cukup";
            break;
        }
        $total += $b['harga'] * $qty;
    }

    if (!$error_bayar) {
        if ($uang_bayar < $total) {
            $error_bayar = "Uang bayar kurang";
        } else {

            mysqli_query($conn, "
                INSERT INTO penjualan (id_pelanggan, total_harga, waktu)
                VALUES ($id_pelanggan, $total, NOW())
            ");
            $id_penjualan = mysqli_insert_id($conn);

            foreach ($_SESSION['cart'] as $id => $qty) {
                $q = mysqli_query($conn, "SELECT harga FROM barang WHERE id=$id");
                $b = mysqli_fetch_assoc($q);
                $harga = $b['harga'];
                $sub   = $harga * $qty;

                mysqli_query($conn, "
                    INSERT INTO penjualan_detail
                    (id_penjualan, id_barang, jumlah, harga, subtotal)
                    VALUES ($id_penjualan, $id, $qty, $harga, $sub)
                ");

                mysqli_query($conn, "
                    UPDATE barang 
                    SET stok = stok - $qty 
                    WHERE id = $id
                ");
            }

            $kembalian = $uang_bayar - $total;
            unset($_SESSION['cart']);
        }
    }
}

/* SEARCH */
$search = $_GET['search'] ?? '';
$search_safe = mysqli_real_escape_string($conn, $search);

$barang = mysqli_query($conn, "
    SELECT barang.*, kategori.nama_kategori
    FROM barang
    JOIN kategori ON barang.kategori_id = kategori.id
    WHERE barang.nama_barang LIKE '%$search_safe%'
       OR kategori.nama_kategori LIKE '%$search_safe%'
");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Transaksi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<!-- NAVBAR -->
<?php include "partials/navbar.php"; ?>

<div class="container mt-3">
<div class="row">

<!-- BARANG -->
<div class="col-md-7">
    <h5>Daftar Barang</h5>

    <form method="GET" class="mb-2">
        <input type="text" name="search" class="form-control"
               placeholder="Cari barang / kategori..."
               value="<?= htmlspecialchars($search); ?>">
    </form>

    <table class="table table-bordered table-sm">
        <thead class="table-dark">
        <tr>
            <th>Nama</th>
            <th>Kategori</th>
            <th>Stok</th>
            <th>Harga</th>
            <th></th>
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
                <a href="?add=<?= $b['id']; ?>" class="btn btn-sm btn-success">Tambah</a>
            </td>
        </tr>
        <?php } ?>
        </tbody>
    </table>
</div>

<!-- TRANSAKSI -->
<div class="col-md-5">
    <h5>Transaksi</h5>

    <table class="table table-bordered table-sm">
        <thead class="table-secondary">
        <tr>
            <th>Barang</th>
            <th width="120">Qty</th>
            <th>Subtotal</th>
        </tr>
        </thead>
        <tbody>
        <?php
        $total_view = 0;
        if (!empty($_SESSION['cart'])) {
            foreach ($_SESSION['cart'] as $id => $qty) {
                $q = mysqli_query($conn, "SELECT * FROM barang WHERE id=$id");
                $item = mysqli_fetch_assoc($q);
                $sub = $item['harga'] * $qty;
                $total_view += $sub;
        ?>
        <tr>
            <td><?= $item['nama_barang']; ?></td>
            <td>
                <form method="POST" class="d-flex">
                    <input type="hidden" name="id" value="<?= $id; ?>">
                    <input type="number" name="qty" min="0"
                           value="<?= $qty; ?>"
                           class="form-control form-control-sm">
                    <button name="update_qty"
                            class="btn btn-sm btn-secondary ms-1">✓</button>
                </form>
            </td>
            <td>Rp <?= number_format($sub); ?></td>
        </tr>
        <?php
            }
        } else {
            echo "<tr><td colspan='3' class='text-center'>Belum ada transaksi</td></tr>";
        }
        ?>
        </tbody>
        <tfoot>
        <tr>
            <th colspan="2">Total</th>
            <th>Rp <?= number_format($total_view); ?></th>
        </tr>
        </tfoot>
    </table>

    <form method="POST">
        <select name="id_pelanggan" class="form-control mb-2" required>
            <option value="">-- Pilih Pelanggan --</option>
            <?php
            $plg = mysqli_query($conn, "SELECT * FROM pelanggan");
            while ($p = mysqli_fetch_assoc($plg)) {
                echo "<option value='{$p['id_pelanggan']}'>
                        {$p['nama_pelanggan']} - {$p['no_hp']}
                      </option>";
            }
            ?>
        </select>

        <input type="number" name="bayar" class="form-control mb-2"
               placeholder="Uang Bayar" required>

        <button name="proses_bayar"
                class="btn btn-primary w-100"
                <?= empty($_SESSION['cart']) ? 'disabled' : ''; ?>>
            Bayar
        </button>
    </form>

    <?php if ($error_bayar): ?>
        <div class="alert alert-danger mt-2"><?= $error_bayar; ?></div>
    <?php endif; ?>

    <?php if ($kembalian !== null): ?>
        <div class="alert alert-success mt-2">
            Kembalian: Rp <?= number_format($kembalian); ?>
        </div>
    <?php endif; ?>
</div>
</div>
</div>
</body>
</html>
