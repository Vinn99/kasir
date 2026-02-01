<?php
session_start();
include "../config/database.php";

if (isset($_POST['login'])) {
    $user = mysqli_real_escape_string($conn, $_POST['username']);
    $pass = $_POST['password'];

    $q = mysqli_query($conn, "SELECT * FROM admin WHERE username='$user'");
    $data = mysqli_fetch_assoc($q);

    if ($data && password_verify($pass, $data['password'])) {
        $_SESSION['admin'] = $data['username'];
        header("Location: ../index.php");
        exit;
    } else {
        $error = "Username / Password salah";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="d-flex justify-content-center align-items-center vh-100 bg-light">

<div class="card p-4 shadow" style="width:320px">
    <h5 class="text-center mb-3">Login Kasir</h5>

    <?php if (!empty($error)) { ?>
        <div class="alert alert-danger"><?= $error; ?></div>
    <?php } ?>

    <form method="POST">
        <input type="text" name="username" class="form-control mb-2" placeholder="Username" required>
        <input type="password" name="password" class="form-control mb-3" placeholder="Password" required>
        <button name="login" class="btn btn-primary w-100">Login</button>
    </form>
</div>

</body>
</html>
