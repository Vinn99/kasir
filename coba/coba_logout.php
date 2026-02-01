<?php
session_start();
session_destroy();
header('location: coba_login.php');
?>