<?php
session_start();
require 'mysqli_connect.php';

if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
} else {
    // Redirect to login page if the user is not logged in
    header("Location: login.php");
    exit();
}

if (isset($_POST['voucher_id'])) {
    $voucher_id = $_POST['voucher_id']; // Get the voucher ID from the POST request
} else {
    echo "<script>
        alert('No voucher selected for redemption.');
        window.location.href = 'rewards.php';
    </script>";
    exit();
}

// Fetch the voucher points required for the selected voucher
$voucher_query = "SELECT points_required FROM voucher WHERE voucher_id = $voucher_id";
$voucher_result = @mysqli_query($dbc, $voucher_query);

if ($voucher_result && mysqli_num_rows($voucher_result) > 0) {
    $voucher = $voucher_result->fetch_assoc();
    $voucher_points = $voucher['points_required'];
} else {
    echo "<script>
        alert('Invalid voucher selected.');
        window.location.href = 'rewards.php';
    </script>";
    exit();
}

// Fetch the user's points from the database
$user_query = "SELECT total_points FROM users WHERE user_id = $user_id";
$user_result = @mysqli_query($dbc, $user_query);
$user = $user_result->fetch_assoc();
$user_points = $user['total_points'];

// Check if the user has enough points to redeem the voucher
if ($user_points >= $voucher_points) {
    // Deduct points and update the database
    $new_points = $user_points - $voucher_points;
    $update_user_points_query = "UPDATE users SET total_points = $new_points WHERE user_id = $user_id";
    if (mysqli_query($dbc, $update_user_points_query)) {
        // Insert the redeemed voucher into user_vouchers table
        $insert_user_voucher_query = "INSERT INTO user_vouchers (user_id, voucher_id, redemption_date)
                                      VALUES ($user_id, $voucher_id, NOW())";
        
        if (mysqli_query($dbc, $insert_user_voucher_query)) {
            $message = "Voucher redeemed successfully! Your remaining points: $new_points";
        } else {
            // Rollback the points deduction if voucher insertion fails
            $rollback_points_query = "UPDATE users SET total_points = $user_points WHERE user_id = $user_id";
            mysqli_query($dbc, $rollback_points_query);
            $message = "Failed to save voucher. Your points were not deducted.";
        }
    } else {
        $message = "Failed to redeem voucher. Please try again later.";
    }
} else {
    // Insufficient points
    $message = "You do not have enough points to redeem this voucher.";
}

// Use JavaScript to display the alert and then redirect
echo "<script>
    alert('$message');
    window.location.href = 'rewards.php';
</script>";
?>