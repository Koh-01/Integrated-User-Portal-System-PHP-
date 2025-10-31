<?php
date_default_timezone_set('Asia/Kuala_Lumpur');

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASSWORD', '');
define('DB_NAME', 'eh_db');

try {
    $dbc = mysqli_connect(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME);

    if (!$dbc) {
        throw new Exception('Could not connect to MySQL: ' . mysqli_connect_error());
    }

    if (!mysqli_set_charset($dbc, 'utf8mb4')) {
        throw new Exception('Error setting charset: ' . mysqli_error($dbc));
    }

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $email = filter_var($_POST['email'], FILTER_VALIDATE_EMAIL);
        $suggestion = trim($_POST['suggestion']);

        $suggestion_date = date('Y-m-d H:i:s');

        if ($email && !empty($suggestion)) {
            $stmt = mysqli_prepare($dbc, "INSERT INTO suggestions (email, suggestion, suggestion_date) VALUES (?, ?, ?)");
            
            mysqli_stmt_bind_param($stmt, "sss", $email, $suggestion, $suggestion_date);
            
            if (mysqli_stmt_execute($stmt)) {
                header("Location: Home.php?msg=success");
                exit();
            } else {
                header("Location: Home.php?msg=error");
                exit();
            }

            mysqli_stmt_close($stmt);
        } else {
            header("Location: Home.php?msg=invalid");
            exit();
        }
    }

} catch (Exception $e) {
    error_log($e->getMessage());
    
    header("Location: Home.php?msg=dberror");
    exit();
}
?>
