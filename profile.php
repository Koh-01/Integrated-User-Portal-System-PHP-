<?php
session_start();
include 'session_timeout.php';
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require('mysqli_connect.php');

$user_id = $_SESSION['user_id'];
$query = "SELECT name, email, phone, birthdate, address, profile_picture FROM users WHERE user_id = ?";
$stmt = mysqli_prepare($dbc, $query);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);

// Handle profile picture upload
$upload_errors = [];
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['profile_picture'])) {
    $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
    $max_size = 5 * 1024 * 1024; // 5MB
    
    // Check file type
    if (!in_array($_FILES['profile_picture']['type'], $allowed_types)) {
        $upload_errors[] = "Invalid file type. Please upload a JPEG, PNG, or GIF image.";
    }
    
    // Check file size
    if ($_FILES['profile_picture']['size'] > $max_size) {
        $upload_errors[] = "File is too large. Maximum file size is 5MB.";
    }
    
    if (empty($upload_errors)) {
        // Create upload directory if it doesn't exist
        $upload_dir = 'uploads/profile_pictures/';
        if (!file_exists($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }
        
        // Generate unique filename
        $file_extension = pathinfo($_FILES['profile_picture']['name'], PATHINFO_EXTENSION);
        $new_filename = $user_id . '_profile_picture.' . $file_extension;
        $upload_path = $upload_dir . $new_filename;
        
        // Move uploaded file
        if (move_uploaded_file($_FILES['profile_picture']['tmp_name'], $upload_path)) {
            // Update database with new profile picture path
            $update_picture_query = "UPDATE users SET profile_picture = ? WHERE user_id = ?";
            $update_stmt = mysqli_prepare($dbc, $update_picture_query);
            mysqli_stmt_bind_param($update_stmt, "si", $upload_path, $user_id);
            mysqli_stmt_execute($update_stmt);
            
            // Update user array
            $user['profile_picture'] = $upload_path;
        } else {
            $upload_errors[] = "Failed to upload profile picture.";
        }
    }
}

// Handle profile update
$update_errors = [];
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_profile'])) {
    // Name update
    if (!empty($_POST['name'])) {
        $new_name = mysqli_real_escape_string($dbc, trim($_POST['name']));
        if (strlen($new_name) >= 2 && strlen($new_name) <= 50) {
            $update_name_query = "UPDATE users SET name = ? WHERE user_id = ?";
            $update_stmt = mysqli_prepare($dbc, $update_name_query);
            mysqli_stmt_bind_param($update_stmt, "si", $new_name, $user_id);
            mysqli_stmt_execute($update_stmt);
            $user['name'] = $new_name;
        } else {
            $update_errors[] = "Name must be between 2 and 50 characters.";
        }
    }
    
    // Phone number update
    if (isset($_POST['phone'])) {
        $new_phone = !empty($_POST['phone']) ? mysqli_real_escape_string($dbc, trim($_POST['phone'])) : null;
        if ($new_phone === null || preg_match('/^(\+60|0)[1-9]\d{7,9}$/', $new_phone)) {
            $update_phone_query = "UPDATE users SET phone = ? WHERE user_id = ?";
            $update_stmt = mysqli_prepare($dbc, $update_phone_query);
            mysqli_stmt_bind_param($update_stmt, "si", $new_phone, $user_id);
            mysqli_stmt_execute($update_stmt);
            $user['phone'] = $new_phone;
        } else {
            $update_errors[] = "Invalid phone number format. Use Malaysian format like +60123456789 or 0123456789.";
        }
    }
    
    // Birthdate update
    if (isset($_POST['birthdate'])) {
        $new_birthdate = !empty($_POST['birthdate']) ? mysqli_real_escape_string($dbc, trim($_POST['birthdate'])) : null;
        $update_birthdate_query = "UPDATE users SET birthdate = ? WHERE user_id = ?";
        $update_stmt = mysqli_prepare($dbc, $update_birthdate_query);
        mysqli_stmt_bind_param($update_stmt, "si", $new_birthdate, $user_id);
        mysqli_stmt_execute($update_stmt);
        $user['birthdate'] = $new_birthdate;
    }
    
    // Address update
    if (isset($_POST['address'])) {
        $new_address = !empty($_POST['address']) ? mysqli_real_escape_string($dbc, trim($_POST['address'])) : null;
        $update_address_query = "UPDATE users SET address = ? WHERE user_id = ?";
        $update_stmt = mysqli_prepare($dbc, $update_address_query);
        mysqli_stmt_bind_param($update_stmt, "si", $new_address, $user_id);
        mysqli_stmt_execute($update_stmt);
        $user['address'] = $new_address;
    }}
    
    // Password change
    if (!empty($_POST['current_password']) || !empty($_POST['new_password']) || !empty($_POST['confirm_password'])) {
        // Verify current password
        $verify_password_query = "SELECT pass FROM users WHERE user_id = ?";
        $verify_stmt = mysqli_prepare($dbc, $verify_password_query);
        mysqli_stmt_bind_param($verify_stmt, "i", $user_id);
        mysqli_stmt_execute($verify_stmt);
        $result = mysqli_stmt_get_result($verify_stmt);
        $row = mysqli_fetch_assoc($result);
        
        if (password_verify($_POST['current_password'], $row['pass'])) {
            // Validate new password
            if ($_POST['new_password'] === $_POST['confirm_password']) {
                if (strlen($_POST['new_password']) >= 8 &&
                    preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[!@#$%^&*,.?\":{}|<>_])[A-Za-z\d!@#$%^&*,.?\":{}|<>_]{8,}$/", $_POST['new_password'])) {
                        $new_hashed_password = password_hash($_POST['new_password'], PASSWORD_DEFAULT);
                        $update_password_query = "UPDATE users SET pass = ? WHERE user_id = ?";
                        $update_stmt = mysqli_prepare($dbc, $update_password_query);
                        mysqli_stmt_bind_param($update_stmt, "si", $new_hashed_password, $user_id);
                        mysqli_stmt_execute($update_stmt);
                    } else {
                        $update_errors[] = "New password must be at least 8 characters long and include uppercase, lowercase, number, and special character.";
                    }
            } else {
                $update_errors[] = "New passwords do not match.";
            }
        } else {
            $update_errors[] = "Current password is incorrect.";
        }
    }
    
    mysqli_close($dbc);
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>End Hunger - My Profile</title>
    <link rel="stylesheet" href="style.css">
    <link rel="icon" href="img/icon.png">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script>
        <?php if (isset($_SESSION['user_id'])): ?>
            let inactivityTimer;
        
            function resetInactivityTimer() {
                clearTimeout(inactivityTimer);
                inactivityTimer = setTimeout(function() {
                    // Make an AJAX call to check if session is still valid
                    fetch('check_session.php')
                        .then(response => response.json())
                        .then(data => {
                            if (data.isLoggedIn) {
                                alert("Your session is about to timeout due to inactivity.");
                                window.location.href = "logout.php";
                            }
                        })
                        .catch(error => {
                            console.error('Error checking session:', error);
                        });
                }, <?php echo $timeout * 1000; ?>);
            }
        
            // Initialize timer when page loads
            window.addEventListener('load', resetInactivityTimer);
        
            // Reset timer on user activity
            document.addEventListener('mousemove', resetInactivityTimer);
            document.addEventListener('keypress', resetInactivityTimer);
            document.addEventListener('click', resetInactivityTimer);
            document.addEventListener('scroll', resetInactivityTimer);
        <?php endif; ?>
        </script>
    <style>
        .profile-picture-container {
            display: flex;
            align-items: center;
            justify-content: left;
            margin-bottom: 20px;
            gap: 20px;
        }
        .profile-picture {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid #DBAA3C;
            transition: transform 0.3s ease;
        }
        .profile-picture:hover {
            transform: scale(1.05);
        }
        .profile-picture-upload {
            display: none;
        }
        .profile-picture-label {
            cursor: pointer;
            display: block;
            text-align: center;
            margin-top: 10px;
            color: #DBAA3C;
            position: relative;
            transition: color 0.3s ease;
        }
        .profile-picture-label::before {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 0;
            height: 2px;
            background-color: #DBAA3C;
            transition: width 0.3s ease;
        }
        .profile-picture-label:hover {
            color: #9C7A2D;
        }
        .profile-picture-label:hover::before {
            width: 100%;
        }
        .username-display {
            font-family: 'Itim', cursive;
            color: #DBAA3C;
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 30px;
        }
        
        .profile-container {
            max-width: 850px;
            margin: 20px auto;
            padding: 20px;
            background-color: #faf3e4;
            border-radius: 30px;
            font-family: 'Itim', cursive;
            color: #DBAA3C;
            margin-bottom: -5px;
            font-size: 18px;
        }
        
        h1 {
            font-family: 'Itim', cursive;
            text-align: center;
            color: #DBAA3C;
            margin-bottom: -5px;
            font-size: 25px;
            padding-right: 30px;
        }
      
        .profile-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        .edit-btn {
            background-color: #DBAA3C;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 10px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }
        .edit-btn:hover {
            background-color: #555;
        }
        .profile-info {
            margin-bottom: 15px;
        }
        .edit-form input, .edit-form select {
            width: 100%;
            padding: 10px;
            margin-bottom: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        .error-message {
            color: red;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>
    <!-- Sidebar from Home.php -->
    <div class="sidebar" id="sidebar">
        <div class="logo-container">
            <a href="Home.php"><img src="img/logo.png" alt="End Hunger Logo" class="logo"></a>
        </div>
        <nav>
            <ul>
                <li><a href="home.php"><i class="fas fa-home"></i>Home</a></li>
                <li><a href="aboutus.php"><i class="fas fa-info-circle"></i>About Us</a></li>
                <li><a href="rewards.php"><i class="fas fa-gift"></i>My Rewards</a></li>
                <li><a href="profile.php" aria-current="page"><i class="fas fa-user"></i>My Profile</a></li>
            </ul>
        </nav>
        <nav>
            <ul>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <li><a href="logout.php"><i class="fas fa-sign-in-alt"></i>Logout</a></li>
                <?php else: ?>
                    <li><a href="login.php"><i class="fas fa-sign-in-alt"></i>Login / Sign Up</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </div>

    <button class="toggle-btn" onclick="toggleSidebar()" aria-label="Toggle navigation menu"></button>

    <main class="content" id="content">
    	<div class="profile-picture-container">
            <form id="profilePictureForm" method="post" enctype="multipart/form-data">
                <img src="<?php 
                    echo !empty($user['profile_picture']) && file_exists($user['profile_picture']) 
                        ? htmlspecialchars($user['profile_picture']) 
                        : 'img/icon2.png'; 
                ?>" alt="Profile Picture" class="profile-picture" id="profilePicture">
                <input type="file" name="profile_picture" id="profilePictureUpload" class="profile-picture-upload" accept="image/jpeg,image/png,image/gif">
                <label for="profilePictureUpload" class="profile-picture-label">
                    Change Profile Picture
                </label>
            </form>
            <div class="username-display">
                <?php echo htmlspecialchars($user['name']); ?>
            </div>
        </div>
 
            <div class="profile-header">
                <h1>Personal Info</h1>
                <button id="editToggle" class="edit-btn">Edit Profile</button>
            </div>
       <div class="profile-container">
            <?php 
            if (!empty($upload_errors)) {
                echo '<div class="error-message">';
                foreach ($upload_errors as $error) {
                    echo "<p>$error</p>";
                }
                echo '</div>';
            }
            
            if (!empty($update_errors)) {
                echo '<div class="error-message">';
                foreach ($update_errors as $error) {
                    echo "<p>$error</p>";
                }
                echo '</div>';
            }
            ?>

            <div id="profileView">
                <div class="profile-info">
                    <strong>Name:&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</strong> <?php echo htmlspecialchars($user['name'] ?? 'Not set'); ?>
                </div>
                <div class="profile-info">
                    <strong>Email:&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; </strong> <?php echo htmlspecialchars($user['email']); ?>
                </div>
                <div class="profile-info">
                    <strong>Phone:&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; </strong> <?php echo $user['phone'] ? htmlspecialchars($user['phone']) : 'Not set'; ?>
                </div>
                <div class="profile-info">
                    <strong>Date of Birth:&nbsp;&nbsp;&nbsp;&nbsp; </strong> <?php echo htmlspecialchars($user['birthdate'] ?? 'Not set'); ?>
                </div>
                <div class="profile-info">
                    <strong>Address:&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</strong> <?php echo $user['address'] ? htmlspecialchars($user['address']) : 'Not set'; ?>
                </div>
            </div>

            <form id="profileEdit" class="edit-form" style="display:none;" method="post" action="profile.php">
                <input type="text" name="name" placeholder="Name" value="<?php echo htmlspecialchars($user['name'] ?? ''); ?>">
                <input type="text" name="phone" placeholder="Phone Number (leave empty to remove)" value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>">
                <input type="date" name="birthdate" value="<?php echo htmlspecialchars($user['birthdate'] ?? ''); ?>">
                <input type="text" name="address" placeholder="Address (leave empty to remove)" value="<?php echo htmlspecialchars($user['address'] ?? ''); ?>">
                
                <h3>Change Password (Optional)</h3>
                <input type="password" name="current_password" placeholder="Current Password">
                <input type="password" name="new_password" placeholder="New Password">
                <input type="password" name="confirm_password" placeholder="Confirm New Password">
                
                <button type="submit" name="update_profile" class="edit-btn">Save Changes</button>
            </form>
        </div>

        <!-- back to top button -->
        <button onclick="topFunction()" id="topBtn" title="Go to top">↑</button>
    </main>

    <!-- Footer from Home.php -->
    <footer class="footer" id="footer">
        <div class="footer-container">
            <div class="footer-section">
                <h3>Contact Us</h3>
                <address>
                    <p>+60174770060</p>
                    <p>5, Jalan Universiti,<br>
                       Bandar Sunway,<br>
                       47500 Petaling Jaya,<br>
                       Selangor.</p>
                </address>
            </div>
            
            <div class="footer-section operating-hours">
                <h3>Operating Hours</h3>
                <p>Monday to Friday: &nbsp;9:00 AM - 7:00 PM</p>
                <p>Saturday: &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;9:00 AM - 12:00 PM</p>
                <p>Sunday: &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Closed</p>
                <br>
                <a href="tel:+60174770060">
                	<i class="fas fa-phone footer-icon"></i>
                </a>
                <a href="https://www.instagram.com/letsendhungertogether?utm_source=ig_web_button_share_sheet&igsh=ZDNlZDc0MzIxNw==">
                	<i class="fab fa-instagram footer-icon"></i>
                </a>
                <a href="mailto:endhunger@gmail.com">
                	<i class="fas fa-envelope footer-icon"></i>
                </a>
            </div>
            
            <div class="footer-section">
                <h3>Suggestion Form</h3>
                <form id="suggestionForm" class="suggestion-form" onsubmit="submitSuggestion(event)">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" placeholder="Enter your email" required aria-label="Enter your email">
                    
                    <label for="suggestion">Suggestion</label>
                    <textarea id="suggestion" name="suggestion" placeholder="Your Suggestion" required aria-label="Your Suggestion" rows="4"></textarea>
                    
                    <button type="submit">Submit</button>
                </form>
            </div>
        </div>
        <div style="text-align: center; margin-top: 3px; color: grey; font-size: 13px; margin-bottom: -32px;">
            Copyright &copy; 2024 End Hunger
        </div>
    </footer>

    <script>
        // Reuse scripts from Home.php for sidebar and other functionality
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const content = document.getElementById('content');
            const footer = document.getElementById('footer');
            
            sidebar.classList.toggle('active');
            content.classList.toggle('full-width');
            footer.classList.toggle('full-width');
        }

        function checkScreenSize() {
            const sidebar = document.getElementById('sidebar');
            const content = document.getElementById('content');
            const footer = document.getElementById('footer');
            const isSmallScreen = window.innerWidth <= 768;

            if (!isSmallScreen) {
                sidebar.classList.add('active');
                content.classList.remove('full-width');
                footer.classList.remove('full-width');
            } else {
                sidebar.classList.remove('active');
                content.classList.add('full-width');
                footer.classList.add('full-width');
            }
        }

        window.addEventListener('load', checkScreenSize);
        window.addEventListener('resize', checkScreenSize);
        
        document.getElementById('editToggle').addEventListener('click', function() {
            const profileView = document.getElementById('profileView');
            const profileEdit = document.getElementById('profileEdit');
            
            if (profileView.style.display !== 'none') {
                profileView.style.display = 'none';
                profileEdit.style.display = 'block';
                this.textContent = 'Cancel Edit';
            } else {
                profileView.style.display = 'block';
                profileEdit.style.display = 'none';
                this.textContent = 'Edit Profile';
            }
        });
        
         document.getElementById('profilePictureUpload').addEventListener('change', function(event) {
            const file = event.target.files[0];
            const reader = new FileReader();

            reader.onload = function(e) {
                document.getElementById('profilePicture').src = e.target.result;
                document.getElementById('profilePictureForm').submit();
            }

            reader.readAsDataURL(file);
        });

	</script>
</body>
</html>