<?php
session_start();

$page_title = 'Login';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    require('mysqli_connect.php');
    
    $errors = array();
    
    if (empty($_POST['email'])) {
        $errors[] = 'You forgot to enter your email.';
    } else {
        $e = mysqli_real_escape_string($dbc, trim($_POST['email']));
        
        if (!filter_var($e, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Invalid email format.';
        }
    }
    
    if (empty($_POST['pass'])) {
        $errors[] = 'You forgot to enter your password.';
    } else {
        $p = mysqli_real_escape_string($dbc, trim($_POST['pass']));
    }
    
    if (empty($errors)) {
        
        if ($e === 'Admin@eh.com' && $p === 'Admin777@') {
            $_SESSION['user_id'] = 'admin';
            $_SESSION['name'] = 'Administrator';
            $_SESSION['is_admin'] = true;
            
            header('Location: admin_donation.php');
            exit();
        }
        
        $q = "SELECT user_id, name, pass FROM users WHERE email='$e'";
        $r = @mysqli_query($dbc, $q);
        
        if (mysqli_num_rows($r) == 1) {
            $row = mysqli_fetch_array($r, MYSQLI_ASSOC);
            
            if (password_verify($p, $row['pass'])) {
                $_SESSION['user_id'] = $row['user_id'];
                $_SESSION['name'] = $row['name'];
                $_SESSION['is_admin'] = false;
                
                header('Location: Home.php');
                exit();
            } else {
                $errors[] = 'The email address and password entered do not match.';
            }
        } else {
            $errors[] = 'The email address and password entered do not match.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo $page_title; ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, 'Open Sans', 'Helvetica Neue', sans-serif;
            background-color: #f4f4f4;
            line-height: 1.6;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            position: absolute;
            background-color: white;
            width: 100%;
            max-width: 800px;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        
        .close-btn {
            position: absolute;
            top: 10px;
            right: 25px;
            color: #888;
            font-size: 24px;
            cursor: pointer;
            transition: color 0.3s ease;
        }

        .close-btn:hover {
            color: #333;
        }

        .login-title {
            font-family: 'Itim', cursive;
            text-align: center;
            color: #333;
            margin-bottom: 10px;
            font-size: 30px;
            padding-right: 30px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            color: #666;
        }

        .form-group input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 16px;
            transition: border-color 0.3s ease;
        }

        .form-group input:focus {
            outline: none;
            border-color: #007bff;
            box-shadow: 0 0 0 2px rgba(0, 123, 255, 0.25);
        }

        .submit-btn {
            width: 100%;
            padding: 12px;
            background-color: #DBAA3C;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .submit-btn:hover {
            background-color: #555;
            transform: scale(1.05);
        }

        .error-container {
            background-color: #f8d7da;
            color: #721c24;
            padding: 15px;
            border-radius: 4px;
            margin-bottom: 20px;
        }

        .error-container h2 {
            margin-bottom: 10px;
            font-size: 18px;
        }

        .error-container ul {
            list-style-type: disc;
            padding-left: 20px;
        }

        .error-container li {
            margin-bottom: 5px;
        }

        .signup-link {
            text-align: center;
            margin-top: 15px;
        }

        .signup-link a {
            color: grey;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .signup-link a:hover {
            color: #0056b3;
            text-decoration: underline;
        }

        .forgot-password-link {
            text-align: left;
            margin-top: -5px;
            margin-bottom: 15px;
            font-size: 0.9em;
        }

        .forgot-password-link a {
            color: grey;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .forgot-password-link a:hover {
            color: #0056b3;
            text-decoration: underline;
        }

        @media (max-width: 480px) {
            .container {
                width: 100%;
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
    
    	<a href="Home.php" class="close-btn" title="Close">
            <i class="fas fa-times"></i>
        </a>
        
        <h1 class="login-title">Log In</h1>
        
        <?php
        if (!empty($errors)) {
            echo '<div class="error-container">';
            echo '<h2>Error!</h2>';
            echo '<p>The following error(s) occurred:</p>';
            echo '<ul>';
            foreach ($errors as $msg) {
                echo "<li>$msg</li>";
            }
            echo '</ul>';
            echo '<p>Please try again.</p>';
            echo '</div>';
        }
        ?>

        <form action="login.php" method="post">
            <div class="form-group">
                <label for="email">Email</label>
                <input id="email" name="email" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" >
            </div>
            
            <div class="form-group">
                <label for="pass">Password</label>
                <input id="pass" name="pass" type="password">
            </div>
            
            <div class="forgot-password-link">
                <a href="forgot_password.php">Forgot Password?</a>
            </div>
            
            <div class="form-group">
                <button type="submit" name="submit" class="submit-btn">Login</button>
            </div>
            
            <div class="signup-link">
                <a href="signup.php">Don't have an account? Sign Up</a>
            </div>
        </form>
        <div style="
            text-align: center; 
            color: grey; 
            font-size: 13px; 
            position: fixed; 
            bottom: 0; 
            left: 0; 
            width: 100%; 
            padding: 10px; 
            z-index: 1000;
        ">
            Copyright &copy; 2024 End Hunger
        </div>
    </div>
</body>
</html>