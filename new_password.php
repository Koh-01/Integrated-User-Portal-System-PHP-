<?php
session_start();
require('mysqli_connect.php');

function debugLog($message) {
    error_log("[Password Reset Debug] " . $message);
}

if (!isset($_SESSION['security_verified']) || !$_SESSION['security_verified'] || !isset($_SESSION['email'])) {
    debugLog("Session verification failed or missing email");
    $_SESSION['error_message'] = "Your password reset session has expired. Please start over.";
    header('Location: forgot_password.php');
    exit();
}

$errors = [];
$email = $_SESSION['email'];

$verify_email = $dbc->prepare("SELECT email FROM users WHERE email = ?");
if (!$verify_email) {
    debugLog("Failed to prepare email verification query: " . $dbc->error);
    die("Database error occurred");
}

$verify_email->bind_param("s", $email);
$verify_email->execute();
$verify_email->store_result();

if ($verify_email->num_rows === 0) {
    debugLog("Email not found in database: " . $email);
    $_SESSION['error_message'] = "Invalid email address.";
    header('Location: forgot_password.php');
    exit();
}
$verify_email->close();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    debugLog("Processing password reset form submission");
    
    if (empty($_POST['pass1']) || empty($_POST['pass2'])) {
        $errors[] = 'Please enter both passwords.';
    } elseif ($_POST['pass1'] !== $_POST['pass2']) {
        $errors[] = 'Passwords do not match.';
    } else {
        $password = trim($_POST['pass1']);
        
        $complexity_errors = [];
        if (strlen($password) < 8) {
            $complexity_errors[] = 'Password must be at least 8 characters long.';
        }
        if (!preg_match('/[A-Z]/', $password)) {
            $complexity_errors[] = 'Password must contain at least one uppercase letter.';
        }
        if (!preg_match('/[0-9]/', $password)) {
            $complexity_errors[] = 'Password must contain at least one number.';
        }
        if (!preg_match('/[!@#$%^&*(),.?":{}|<>_]/', $password)) {
            $complexity_errors[] = 'Password must contain at least one special character.';
        }
        
        $errors = array_merge($errors, $complexity_errors);
        
        if (empty($errors)) {
            debugLog("Password validation passed, attempting update");
            
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            
            $update_stmt = $dbc->prepare("UPDATE users SET pass = ? WHERE email = ?");
            if (!$update_stmt) {
                debugLog("Failed to prepare update statement: " . $dbc->error);
                $errors[] = 'Database error occurred. Please try again later.';
            } else {
                $update_stmt->bind_param("ss", $hashed_password, $email);
                
                if ($update_stmt->execute()) {
                    if ($update_stmt->affected_rows > 0) {
                        debugLog("Password successfully updated for email: " . $email);
                        
                        // Store success message in session before redirecting
                        $_SESSION['password_reset_success'] = true;
                        
                        $update_stmt->close();
                        // Redirect with JavaScript to allow for alert
                        echo "<script>
                            alert('Your password has been successfully reset. Please log in with your new password.');
                            window.location.href = 'login.php';
                        </script>";
                        exit();
                    } else {
                        debugLog("No rows affected during update for email: " . $email);
                        $errors[] = 'Failed to update password. Please try again.';
                    }
                } else {
                    debugLog("Update execution failed: " . $update_stmt->error);
                    $errors[] = 'Failed to update password: ' . $update_stmt->error;
                }
                $update_stmt->close();
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password</title>
    <style>

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }
    
        .container {
            background-color: #ffffff;
            width: 100%;
            max-width: 500px;
            padding: 40px 20px;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            text-align: left;
            position: relative; 
        }
    
        h2 {
             text-align: center;
             color: #333;
             margin-bottom: 25px;
             font-size: 24px;
        }
    
        p {
            font-size: 1em;
            color: #555;
            margin-bottom: 15px;
            line-height: 1.6;
        }
    
        .form-group {
            margin-bottom: 20px;
            text-align: left;
        }
    
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-size: 0.9em;
            color: #333;
            font-weight: bold; 
        }
    
        .form-group input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 1em;
            box-sizing: border-box;
        }
    
        .submit-btn {
            width: 100%;
            padding: 12px;
            background-color: #DBAA3C;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 1em;
            transition: background-color 0.3s;
        }
    
        .submit-btn:hover {
            background-color: #555;
            transform: scale(1.05);
        }
    
        .error-container {
            margin-bottom: 20px;
            padding: 10px;
            background-color: #ffe6e6;
            border: 1px solid #ffcccc;
            border-radius: 4px;
        }
    
        .error-container p {
            color: #d9534f;
            font-size: 0.9em;
            margin: 5px 0;
            font-weight: bold;
        }
        
        .password-strength {
            margin-top: 10px;
            font-size: 0.8em;
            color: #666;
        }
        
        .password-status-bar {
            display: flex;
            justify-content: space-between;
            margin-top: 20px;
        }
        
        .status-bar-part {
            flex: 1;
            height: 8px;
            margin: 0 2px;
            background-color: red;
            border-radius: 4px;
            position: relative;
            transition: background-color 0.3s;
        }
        
        .status-bar-part[data-text]:before {
            content: attr(data-text);
            position: absolute;
            top: -20px;
            left: 50%;
            transform: translateX(-50%);
            font-size: 12px;
            color: #666;
            white-space: nowrap;
        }
        
         .close-btn {
            position: absolute;
            top: 15px;
            right: 15px;
            width: 24px;
            height: 24px;
            background: none;
            border: none;
            cursor: pointer;
            padding: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
        }

        .close-btn::before,
        .close-btn::after {
            content: '';
            position: absolute;
            width: 16px;
            height: 2px;
            background-color: #666;
            transition: background-color 0.3s;
        }

        .close-btn::before {
            transform: rotate(45deg);
        }

        .close-btn::after {
            transform: rotate(-45deg);
        }

        .close-btn:hover::before,
        .close-btn:hover::after {
            background-color: #333;
        }

        @media (max-width: 600px) {
            .container {
                margin: 20px;
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <a href="login.php" class="close-btn" title="Close"></a>
        <h2>Reset Password</h2>
        <?php
        if (!empty($errors)) {
            echo '<div class="error-container">';
            foreach ($errors as $msg) {
                echo "<p>" . htmlspecialchars($msg) . "</p>";
            }
            echo '</div>';
        }
        ?>
        <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post">
            <div class="form-group">
                <label for="pass1">New Password</label>
                <input type="password" id="pass1" name="pass1" required>
                <div class="password-status-bar">
                    <div id="status-uppercase" class="status-bar-part" data-text="Uppercase"></div>
                    <div id="status-number" class="status-bar-part" data-text="Number"></div>
                    <div id="status-symbol" class="status-bar-part" data-text="Symbol"></div>
                </div>
                <small>Password must include at least one uppercase letter, one symbol, and one number.</small>
            </div>
            <div class="form-group">
                <label for="pass2">Confirm New Password</label>
                <input type="password" id="pass2" name="pass2" required>
            </div>
            <button type="submit" class="submit-btn">Reset Password</button>
        </form>
    </div>

    <script>
    const passwordInput = document.getElementById('pass1');
    const confirmInput = document.getElementById('pass2');
    const statusUppercase = document.getElementById('status-uppercase');
    const statusNumber = document.getElementById('status-number');
    const statusSymbol = document.getElementById('status-symbol');

    function updatePasswordStrength() {
        const password = passwordInput.value;
        
        // Update uppercase indicator
        statusUppercase.style.backgroundColor = /[A-Z]/.test(password) ? 'green' : 'red';
        
        // Update number indicator
        statusNumber.style.backgroundColor = /[0-9]/.test(password) ? 'green' : 'red';
        
        // Update symbol indicator
        statusSymbol.style.backgroundColor = /[!@#$%^&*(),.?":{}|<>_]/.test(password) ? 'green' : 'red';
    }

    passwordInput.addEventListener('input', updatePasswordStrength);

    // Add confirmation match indicator
    confirmInput.addEventListener('input', function() {
        if (passwordInput.value === confirmInput.value) {
            confirmInput.style.borderColor = 'green';
        } else {
            confirmInput.style.borderColor = 'red';
        }
    });
    </script>
</body>
</html>