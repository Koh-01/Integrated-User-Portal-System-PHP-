<?php
$page_title = 'Wishlist';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    require('mysqli_connect.php');
    
    $errors = array();
    
    if (empty($_POST['full_name'])) {
        $errors[] = 'You forgot to enter your full name.';
    } else {
        $full_name = mysqli_real_escape_string($dbc, trim($_POST['full_name']));
        
        if (strlen($full_name) < 2 || strlen($full_name) > 50) {
            $errors[] = 'Name must be between 2 and 50 characters.';
        }
    }
    
    if (empty($_POST['email'])) {
        $errors[] = 'You forgot to enter your email.';
    } else {
        $email = mysqli_real_escape_string($dbc, trim($_POST['email']));
        
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Invalid email format.';
        }
    }
    
    if (empty($_POST['address'])) {
        $errors[] = 'You forgot to enter your address.';
    } else {
        $address = mysqli_real_escape_string($dbc, trim($_POST['address']));
        
        if (strlen($address) < 10 || strlen($address) > 200) {
            $errors[] = 'Address must be between 10 and 200 characters.';
        }
    }
    
    if (empty($_POST['coverage_reason'])) {
        $errors[] = 'You must provide a reason for coverage.';
    } else {
        $coverage_reason = mysqli_real_escape_string($dbc, trim($_POST['coverage_reason']));
        
        if (strlen($coverage_reason) < 20 || strlen($coverage_reason) > 500) {
            $errors[] = 'Coverage reason must be between 20 and 500 characters.';
        }
    }
    
    if (empty($errors)) { 
        $stmt = mysqli_prepare($dbc,
            "INSERT INTO wishlists (full_name, email, address, coverage_reason, wishlist_date)
             VALUES (?, ?, ?, ?, NOW())"
            );
        
        mysqli_stmt_bind_param($stmt, "ssss",
            $full_name,
            $email,
            $address,
            $coverage_reason
            );
        
        $r = mysqli_stmt_execute($stmt);
        
        if ($r) { 
            echo '<h1>Thank you!</h1>
            <p>Your coverage wishlist request has been submitted successfully.</p><p><br /></p>';
            
            header("Location: Home.php");
            exit();
        } else { 
            echo '<h1>System Error</h1>
            <p class="error">Your request could not be submitted due to a system error. We apologize for any inconvenience.</p>';
            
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
            background-color: white;
            width: 100%;
            max-width: 800px;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            position: relative;
        }

        .close-btn {
            position: absolute;
            top: 15px;
            right: 15px;
            color: #888;
            font-size: 24px;
            cursor: pointer;
            transition: color 0.3s ease;
        }

        .close-btn:hover {
            color: #333;
        }

        .wishlist-title {
            font-family: 'Itim', cursive;
            text-align: center;
            color: #333;
            margin-bottom: -5px;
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

        .form-group input, 
        .form-group textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 16px;
            transition: border-color 0.3s ease;
        }

        .form-group input:focus, 
        .form-group textarea:focus {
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
        
        .page-description {
            text-align: center;
            color: #666;
            font-size: 13px;
            margin-bottom: 20px;
        }

        @media (max-width: 480px) {
            .page-description {
                font-size: 16px;
            }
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

        <h1 class="wishlist-title">Wish List</h1>
        <p class="page-description">
            We're sorry we haven't got to you just yet. Drop your details below and we'll get in touch when we reach you.
        </p>
                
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

        <form action="wishlist.php" method="post">
            <div class="form-group">
                <label for="full_name">Full Name</label>
                <input type="text" id="full_name" name="full_name" 
                       value="<?php echo isset($_POST['full_name']) ? htmlspecialchars($_POST['full_name']) : ''; ?>" 
                       required>
            </div>
            
            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" 
                       value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" 
                       required>
            </div>

            <div class="form-group">
                <label for="address">Coverage Address</label>
                <textarea id="address" name="address" rows="3" 
                          required><?php echo isset($_POST['address']) ? htmlspecialchars($_POST['address']) : ''; ?></textarea>
            </div>

            <div class="form-group">
                <label for="coverage_reason">Reason for Coverage Request</label>
                <textarea id="coverage_reason" name="coverage_reason" rows="5" 
                          required><?php echo isset($_POST['coverage_reason']) ? htmlspecialchars($_POST['coverage_reason']) : ''; ?></textarea>
            </div>
            
            <div class="form-group">
                <button type="submit" name="submit" class="submit-btn">Submit Wishlist</button>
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