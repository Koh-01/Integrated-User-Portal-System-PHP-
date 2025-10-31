<?php
session_start();
require_once 'mysqli_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $full_name = mysqli_real_escape_string($dbc, $_POST['full_name']);
    $email = mysqli_real_escape_string($dbc, $_POST['email']);
    $phone_number = mysqli_real_escape_string($dbc, $_POST['phone_number']);
    $donation_amount = floatval($_POST['donation_amount']);
    $activity_id = intval($_POST['activity_id']);
    $donation_information = mysqli_real_escape_string($dbc, $_POST['donation_information']);
    
    $activity_check = mysqli_prepare($dbc, "SELECT activity_id FROM activities WHERE activity_id = ? AND is_active = TRUE");
    mysqli_stmt_bind_param($activity_check, "i", $activity_id);
    mysqli_stmt_execute($activity_check);
    mysqli_stmt_store_result($activity_check);
    
    if (mysqli_stmt_num_rows($activity_check) == 0) {
        echo "<script>alert('Invalid activity selected.'); window.location.href='Home.php';</script>";
        exit();
    }
    
    $transaction_screenshot = '';
    if (isset($_FILES['transaction_screenshot']) && $_FILES['transaction_screenshot']['error'] == 0) {
        $upload_dir = 'uploads/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }
        
        $file_name = uniqid() . '_' . basename($_FILES['transaction_screenshot']['name']);
        $upload_path = $upload_dir . $file_name;
        
        if (move_uploaded_file($_FILES['transaction_screenshot']['tmp_name'], $upload_path)) {
            $transaction_screenshot = $upload_path;
        } else {
            echo "<script>alert('Failed to upload screenshot.'); window.location.href='Home.php';</script>";
            exit();
        }
    }
    
    $sql = "INSERT INTO donations (
        full_name,
        email,
        phone_number,
        donation_amount,
        activity_id,
        donation_information,
        transaction_screenshot
    ) VALUES (?, ?, ?, ?, ?, ?, ?)";
    
    $stmt = mysqli_prepare($dbc, $sql);
    mysqli_stmt_bind_param($stmt, "ssssdss",
        $full_name,
        $email,
        $phone_number,
        $donation_amount,
        $activity_id,
        $donation_information,
        $transaction_screenshot
        );
    
    if (mysqli_stmt_execute($stmt)) {
        echo "<script>alert('Thank you for your donation! We are currently verifying your transaction and will send a confirmation to your email shortly. We appreciate your patience and support as we work together to end hunger!'); window.location.href='Home.php';</script>";
    } else {
        echo "<script>alert('Error: " . mysqli_error($dbc) . "'); window.location.href='Home.php';</script>";
    }
    
    mysqli_stmt_close($stmt);
    exit();
}
?>