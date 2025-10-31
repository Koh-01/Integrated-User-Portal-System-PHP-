<?php
session_start();
require 'mysqli_connect.php';

// Check if the user is logged in
if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    
    // Fetch the user's points and last check-in date
    $q = "SELECT total_points, last_checkin_date FROM users WHERE user_id = $user_id";
    $r = @mysqli_query($dbc, $q);
    $user = $r->fetch_assoc();
    $user_points = $user['total_points'];
    $last_checkin_date = $user['last_checkin_date'];
    
    // Get today's date
    $today_date = date("Y-m-d");
    
    // Check if the user has already checked in today or if last_checkin is NULL
    if ($last_checkin_date != $today_date || $last_checkin_date == NULL) {
        // Add 5 points to the user's account
        $new_points = $user_points + 5;
        $update_q = "UPDATE users SET total_points = $new_points, last_checkin_date = '$today_date' WHERE user_id = $user_id";
        
        @mysqli_query($dbc, $update_q);
        
        // Update the user's points variable
        $user_points = $new_points;

        // Show an alert and redirect after successful check-in
        echo "<script type='text/javascript'>
                alert('Successfully earned 5 points today!');
                window.location.href = 'home.php';  // Redirect to home page
              </script>";
    }
} else {
    // Handle case where user is not logged in
    header('Location: login.php');
}
?>