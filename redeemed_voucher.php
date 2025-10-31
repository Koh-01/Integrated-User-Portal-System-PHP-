<?php
session_start();
require 'mysqli_connect.php';

// Check if the user is logged in and the form was submitted
if (isset($_POST['voucher_id']) && isset($_SESSION['user_id'])) {
    $voucher_id = intval($_POST['voucher_id']);
    $user_id = intval($_SESSION['user_id']);
    
    // Update the voucher status in the database
    $query = "
        UPDATE user_vouchers
        SET status = 'USED', used_date = NOW()
        WHERE user_id = $user_id AND voucher_id = $voucher_id AND status = 'ACTIVE'
    ";
    
    if (mysqli_query($dbc, $query)) {
        // Redirect with a success message
        $message = "Voucher redeemed successfully!";
    } else {
        // Redirect with an error message
        $message = "Failed to redeem the voucher. Please try again.";
    }
} else {
    // Redirect with an error message if data is missing
    $message = "Invalid request. Please try again.";
}

echo "<script>
    alert('$message');
    window.location.href = 'rewards.php';
</script>";

exit();
?>