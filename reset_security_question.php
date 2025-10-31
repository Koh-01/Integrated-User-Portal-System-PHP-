<?php
session_start();
require('mysqli_connect.php');

if (!isset($_SESSION['reset_user_id']) || !isset($_SESSION['security_question'])) {
    header('Location: forgot_password.php');
    exit();
}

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
    $security_answer = mysqli_real_escape_string($dbc, trim($_POST['security_answer']));
    
    $query = "SELECT security_answer, email FROM users WHERE user_id = {$_SESSION['reset_user_id']}";
    $result = mysqli_query($dbc, $query);
    $user = mysqli_fetch_assoc($result);
    
    if (password_verify($security_answer, $user['security_answer'])) {
        $_SESSION['security_verified'] = true;
        $_SESSION['email'] = $user['email'];
        
        header('Location: new_password.php');
        exit();
    } else {
        $errors[] = 'Incorrect security answer.';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Security Question</title>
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
            position: relative; /* Added for absolute positioning of back arrow */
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

        /* New styles for back arrow */
        .back-arrow {
            position: absolute;
            top: 15px;
            left: 15px;
            width: 24px;
            height: 24px;
            background: none;
            border: none;
            cursor: pointer;
            padding: 0;
            display: flex;
            align-items: center;
            text-decoration: none;
        }

        .back-arrow::before {
            content: '';
            display: block;
            width: 12px;
            height: 12px;
            border-left: 2px solid #666;
            border-bottom: 2px solid #666;
            transform: rotate(45deg);
            transition: border-color 0.3s;
        }

        .back-arrow:hover::before {
            border-color: #333;
        }
    </style>
</head>
<body>
    <div class="container">
        <a href="forgot_password.php" class="back-arrow" title="Back to Forgot Password"></a>
        <h2>Verify Security Question</h2>
        <?php
        if (!empty($errors)) {
            echo '<div class="error-container">';
            foreach ($errors as $msg) {
                echo "<p>$msg</p>";
            }
            echo '</div>';
        }
        ?>
        <form action="reset_security_question.php" method="post">
            <p>
                Security Question: 
                <?php echo htmlspecialchars($security_questions[$_SESSION['security_question']]); ?>
            </p>
            <div class="form-group">
                <label>Your Answer</label>
                <input type="text" name="security_answer" required>
            </div>
            <button type="submit" class="submit-btn">Verify Answer</button>
        </form>
    </div>
</body>
</html>