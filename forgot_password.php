<?php
session_start();
require('mysqli_connect.php');

$security_questions = [
    1 => 'What was the name of your first pet?',
    2 => 'In what city were you born?',
    3 => 'What is your mother\'s maiden name?',
    4 => 'What was the name of your elementary school?',
    5 => 'What is your favorite childhood movie?',
    6 => 'What was your childhood nickname?',
    7 => 'What is the name of your favorite teacher?',
    8 => 'What was the first concert you attended?',
    9 => 'What is the model of your first car?',
    10 => 'In what country did your parents meet?'
];

$errors = [];
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (empty($_POST['email'])) {
        $errors[] = 'Please enter your email address.';
    } else {
        $email = trim($_POST['email']);
        
        $query = "SELECT user_id, question_id FROM users WHERE email = ?";
        $stmt = mysqli_prepare($dbc, $query);
        mysqli_stmt_bind_param($stmt, 's', $email);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        
        if (mysqli_num_rows($result) == 0) {
            $errors[] = 'Email not found in our system.';
        } else {
            $user = mysqli_fetch_assoc($result);
            $_SESSION['reset_user_id'] = $user['user_id'];
            $_SESSION['security_question'] = $user['question_id'];
            header('Location: reset_security_question.php');
            exit();
        }
        mysqli_stmt_close($stmt);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Forgot Password</title>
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
            max-width: 400px;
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
            margin: 0;
            font-weight: bold;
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
    </style>
</head>
<body>
    <div class="container">
        <a href="login.php" class="close-btn" title="Close"></a>
        <h2>Forgot Password</h2>
        <?php
        if (!empty($errors)) {
            echo '<div class="error-container">';
            foreach ($errors as $msg) {
                echo "<p>$msg</p>";
            }
            echo '</div>';
        }
        ?>
        <form action="forgot_password.php" method="post">
            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" required>
            </div>
            <button type="submit" class="submit-btn">Reset Password</button>
        </form>
    </div>
</body>
</html>