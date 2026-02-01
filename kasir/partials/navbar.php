<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="index.php">Web Kasir</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link <?= basename($_SERVER['PHP_SELF'])=='index.php'?'active':'' ?>" 
                       href="index.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= basename($_SERVER['PHP_SELF'])=='transaksi.php'?'active':'' ?>" 
                       href="transaksi.php">Transaksi</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= basename($_SERVER['PHP_SELF'])=='pelanggan.php'?'active':'' ?>" 
                       href="pelanggan.php">Pelanggan</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= basename($_SERVER['PHP_SELF'])=='histori.php'?'active':'' ?>" 
                       href="histori.php">History</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= basename($_SERVER['PHP_SELF'])=='stok.php'?'active':'' ?>" 
                       href="stok.php">Stok</a>
                </li>
            </ul>

            <span class="navbar-text text-white me-3">
                Admin: <?= $_SESSION['admin']; ?>
            </span>
            <a href="auth/logout.php" class="btn btn-sm btn-outline-light">
                Logout
            </a>
        </div>
    </div>
</nav>
