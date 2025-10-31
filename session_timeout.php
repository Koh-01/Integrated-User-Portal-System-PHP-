<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Only run timeout checks if user is actually logged in
if (isset($_SESSION['user_id'])) {
    $timeout = 300; 
    
    if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > $timeout)) {
        session_unset();
        
        session_destroy();
        
        header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
        header("Pragma: no-cache");
        
        echo "<script>
            alert('Your session has timed out due to inactivity.');
            window.location.href='login.php';
        </script>";
        exit;
    }
    
    $_SESSION['last_activity'] = time();
}
?>