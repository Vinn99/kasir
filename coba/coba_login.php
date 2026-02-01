<?php
session_start();
include 'coba_database.php';

if(isset($_POST['username'])){
  $u=$_POST['username'];
  $p=$_POST['password'];

  $d=mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM admin WHERE username='$u'"));
  
  if($d && password_verify($p,$d['password'])){
    $_SESSION['admin']=$u;
    header('Location: coba_index.php'); exit;
  }
}
?>
<link href='..\assets\bootstrap-5.3.8-dist\css\bootstrap.min.css' rel='stylesheet'>
<body class='d-flex justify-content-center align-items-center vh-100'>
<div class='card p-4 shadow' style='320px'>
  <form method='POST'>
    <h4>Login Admin</h4>
    <input name='username' placeholder='Username'>
    <input type='password' name='password' placeholder='Password'>
    <button name='login' class='btn btn-dark'>Login</button>
  </form>
</div>
</body>