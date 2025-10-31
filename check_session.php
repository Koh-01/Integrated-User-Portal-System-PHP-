<?php
session_start();
require('mysqli_connect.php');
header('Content-Type: application/json');

$response = array(
    'isLoggedIn' => isset($_SESSION['user_id'])
);

echo json_encode($response);
?>