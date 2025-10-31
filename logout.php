<?php
session_start();
require('mysqli_connect.php');
$_SESSION = array();
session_destroy();
header('Location: Home.php');
exit();
?>