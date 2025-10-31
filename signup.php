<?php
$page_title = 'Sign Up';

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

// Check for form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    require('mysqli_connect.php');
    
    $errors = array();
    
    // Validate name
    if (empty($_POST['name'])) {
        $errors[] = 'You forgot to enter your name.';
    } else {
        $name = mysqli_real_escape_string($dbc, trim($_POST['name']));
        
        if (strlen($name) < 2 || strlen($name) > 50) {
            $errors[] = 'Name must be between 2 and 50 characters.';
        }
    }
    
    // Validate email
    if (empty($_POST['email'])) {
        $errors[] = 'You forgot to enter your email.';
    } else {
        $email = mysqli_real_escape_string($dbc, trim($_POST['email']));
        
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Invalid email format.';
        }
        
        $check_email_stmt = mysqli_prepare($dbc, "SELECT email FROM users WHERE email = ?");
        mysqli_stmt_bind_param($check_email_stmt, "s", $email);
        mysqli_stmt_execute($check_email_stmt);
        mysqli_stmt_store_result($check_email_stmt);
        if (mysqli_stmt_num_rows($check_email_stmt) > 0) {
            $errors[] = 'This email is already registered.';
        }
        mysqli_stmt_close($check_email_stmt);
    }
    
    // Validate security question
    if (empty($_POST['security_question'])) {
        $errors[] = 'You must select a security question.';
    } else {
        $selected_question_id = mysqli_real_escape_string($dbc, trim($_POST['security_question']));
        
        if (!isset($security_questions[$selected_question_id])) {
            $errors[] = 'Invalid security question selected.';
        }
    }
    
    // Validate security answer
    if (empty($_POST['security_answer'])) {
        $errors[] = 'You must provide an answer to the security question.';
    } else {
        $security_answer = password_hash(
            mysqli_real_escape_string($dbc, trim($_POST['security_answer'])),
            PASSWORD_DEFAULT
            );
    }
    
    // Password validation and processing
    if (!empty($_POST['pass1'])) {
        // Password length check
        if (strlen($_POST['pass1']) < 8) {
            $errors[] = 'Password must be at least 8 characters long.';
        }
        
        if (!preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[!@#$%^&(),.?\":{}|<>_])[A-Za-z\d!@#$%^&(),.?\":{}|<>_]{8,}$/", $_POST['pass1'])) {
            $errors[] = 'Password must include at least one uppercase letter, one lowercase letter, one number, and one special character (including an underscore).';
        }
        
        // Check password match
        if ($_POST['pass1'] != $_POST['pass2']) {
            $errors[] = 'Your password did not match the confirmed password.';
        } else {
            // Hash the password
            $hashed_password = password_hash($_POST['pass1'], PASSWORD_DEFAULT);
        }
    } else {
        $errors[] = 'You forgot to enter your password.';
    }
    
    if (empty($errors)) { // If everything's OK.
        $stmt = mysqli_prepare($dbc,
            "INSERT INTO users (name, email, question_id, security_answer, pass, registration_date)
             VALUES (?, ?, ?, ?, ?, NOW())"
            );
        
        mysqli_stmt_bind_param($stmt, "sssss",
            $name,
            $email,
            $selected_question_id,
            $security_answer,
            $hashed_password
            );
        
        $r = mysqli_stmt_execute($stmt);
        
        if ($r) {
            echo '<script>
                alert("Register Successfully! Please proceed to login");
                window.location.href = "login.php";
            </script>';
            exit();
        } else {
            echo '<h1>System Error</h1>
            <p class="error">You could not be registered due to a system error. We apologize for any inconvenience.</p>';
            
            echo '<p>' . mysqli_error($dbc) . '<br /><br />Query: ' . $stmt . '</p>';
        }
        
        mysqli_stmt_close($stmt);
        mysqli_close($dbc);
        
        exit();
    }
    
    mysqli_close($dbc);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo $page_title; ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Itim&display=swap" rel="stylesheet">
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
            position: relative; 
            background-color: white;
            width: 100%;
            max-width: 800px;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        
         .close-btn {
           position: absolute;
            top: 10px; /* Adjust as needed to align within the container */
            right: 25px; /* Adjust as needed to align within the container */
            color: #888;
            font-size: 24px;
            cursor: pointer;
            transition: color 0.3s ease;
        }

        .close-btn:hover {
            color: #333;
        }

        .register-title {
            font-family: 'Itim', cursive;
            text-align: center;
            color: #333;
            margin-bottom: 10px;
            font-size: 30px;
            padding-right: 30px; /* To prevent title overlap with close button */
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
        
        a.login-link {
            color: grey;
            text-decoration: none;
            transition: color 0.3s ease, text-decoration 0.3s ease;
        }

        a.login-link:hover {
            color: #0056b3;
            text-decoration: underline;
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

        .form-group select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 16px;
            transition: border-color 0.3s ease;
        }

        @media (max-width: 480px) {
            .container {
                width: 100%;
                padding: 20px;
            }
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
        }
        
        .status-bar-part[data-text]:before {
            content: attr(data-text);
            position: absolute;
            top: -20px;
            left: 50%;
            transform: translateX(-50%);
            font-size: 12px;
            color: #666;
        } 
    </style>
</head>
<body>
    <div class="container">
    
    	<a href="Home.php" class="close-btn" title="Close">
            <i class="fas fa-times"></i>
        </a>
        
        <h1 class="register-title">Register</h1>
        
        <?php
        // Display errors if any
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

        <form action="signup.php" method="post">
            <div class="form-group">
                <label for="name">Name</label>
                <input type="text" id="name" name="name" size="15" maxlength="20" 
                       value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>" 
                       >
            </div>
            
            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" size="20" maxlength="40" 
                       value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" 
                       >
            </div>

			<div class="form-group">
    			<label for="security_question">Select a Security Question</label>
				<select id="security_question" name="security_question">
    				<option value="">Choose a Security Question</option>
    				<?php
                    foreach ($security_questions as $id => $question) {
                        $selected = (isset($_POST['security_question']) && $_POST['security_question'] == $id) ? 'selected' : '';
                        echo "<option value=\"$id\">" . htmlspecialchars($question) . "</option>";
                    }
                    ?>
				</select>
			</div>

			<div class="form-group">
    			<label for="security_answer">Your Security Answer</label>
    			<input type="text" id="security_answer" name="security_answer" 
           			placeholder="Enter your answer" 
           			value="<?php echo isset($_POST['security_answer']) ? htmlspecialchars($_POST['security_answer']) : ''; ?>" 
           			>
			</div>
            
            <div class="form-group">
                <label for="pass1">Password</label>
                <input type="password" id="pass1" name="pass1" size="10" maxlength="40" 
                       value="<?php echo isset($_POST['pass1']) ? htmlspecialchars($_POST['pass1']) : ''; ?>" 
                       >
                <div class="password-status-bar">
                        <div id="status-uppercase" class="status-bar-part" data-text="Uppercase"></div>
                        <div id="status-symbol" class="status-bar-part" data-text="Symbol"></div>
                        <div id="status-number" class="status-bar-part" data-text="Number"></div>
                    </div>
                    <small>Password must include at least one uppercase letter, one symbol, and one number.</small>
                </div>
            
            <div class="form-group">
                <label for="pass2">Confirm Password</label>
                <input type="password" id="pass2" name="pass2" size="10" maxlength="20" 
                       value="<?php echo isset($_POST['pass2']) ? htmlspecialchars($_POST['pass2']) : ''; ?>" 
                       >
            </div>
            
            <div class="form-group">
                <button type="submit" name="submit" class="submit-btn">Register</button>
            </div>
            <div class="login-link">
    			<a href="login.php" class="login-link">Have an account? Login Here</a>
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
    <script>
    const passwordInput = document.getElementById('pass1');
    const statusUppercase = document.getElementById('status-uppercase');
    const statusSymbol = document.getElementById('status-symbol');
    const statusNumber = document.getElementById('status-number');

    passwordInput.addEventListener('input', function() {
        const password = passwordInput.value;

        // Check for uppercase letter
        if (/[A-Z]/.test(password)) {
            statusUppercase.style.backgroundColor = 'green';
        } else {
            statusUppercase.style.backgroundColor = 'red';
        }

        // Check for symbol
        if (/[!@#$%^&*(),.?":{}|<>_]/.test(password)) {
            statusSymbol.style.backgroundColor = 'green';
        } else {
            statusSymbol.style.backgroundColor = 'red';
        }

        // Check for number
        if (/\d/.test(password)) {
            statusNumber.style.backgroundColor = 'green';
        } else {
            statusNumber.style.backgroundColor = 'red';
        }
    });
</script>
</body>
</html>