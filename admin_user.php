<?php
session_start();

require('mysqli_connect.php');

// Handle user deletion
if (isset($_GET['delete_id'])) {
    $user_id = mysqli_real_escape_string($dbc, $_GET['delete_id']);
    
    $delete_stmt = mysqli_prepare($dbc, "DELETE FROM users WHERE user_id = ?");
    mysqli_stmt_bind_param($delete_stmt, "i", $user_id);
    $delete_result = mysqli_stmt_execute($delete_stmt);
    
    if ($delete_result) {
        $delete_message = "User successfully deleted.";
    } else {
        $delete_message = "Error deleting user.";
    }
    
    mysqli_stmt_close($delete_stmt);
}

// Handle user update
if (isset($_POST['update_user'])) {
    $update_id = mysqli_real_escape_string($dbc, $_POST['user_id']);
    $name = mysqli_real_escape_string($dbc, $_POST['name']);
    $email = mysqli_real_escape_string($dbc, $_POST['email']);
    $phone = mysqli_real_escape_string($dbc, $_POST['phone']);
    $birthdate = mysqli_real_escape_string($dbc, $_POST['birthdate']);
    $address = mysqli_real_escape_string($dbc, $_POST['address']);
    $points = mysqli_real_escape_string($dbc, $_POST['points']);
    
    $update_query = "UPDATE users SET
                    name = ?,
                    email = ?,
                    phone = ?,
                    birthdate = ?,
                    address = ?,
                    total_points = ?
                    WHERE user_id = ?";
    
    $update_stmt = mysqli_prepare($dbc, $update_query);
    mysqli_stmt_bind_param($update_stmt, "sssssii", $name, $email, $phone, $birthdate, $address, $points, $update_id);
    $update_result = mysqli_stmt_execute($update_stmt);
    
    if ($update_result) {
        $update_message = "User information updated successfully.";
    } else {
        $update_message = "Error updating user information.";
    }
    
    mysqli_stmt_close($update_stmt);
}

// Fetch users with points and voucher count
$query = "SELECT u.user_id, u.name, u.email, u.phone, u.birthdate, u.address,
          u.registration_date, u.total_points,
          COUNT(DISTINCT uv.voucher_id) as voucher_count
          FROM users u
          LEFT JOIN user_vouchers uv ON u.user_id = uv.user_id AND uv.status = 'ACTIVE'
          GROUP BY u.user_id";
$result = mysqli_query($dbc, $query);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>End Hunger - Manage Users</title>
    <link rel="stylesheet" href="style.css">
    <link rel="icon" href="img/icon.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Itim&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }
        
        h1 {
            font-family: 'Itim', cursive;
            text-align: left;
            color: #333;
            margin-bottom: 15px;
            font-size: 30px;
            padding-right: 30px;
        }

        .container {
            background-color: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            margin: 40px;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 1000px;
        }

        table, th, td {
            border: 1px solid #ddd;
            text-align: left;
        }

        th, td {
            padding: 12px;
            font-size: 14px;
        }

        th {
            background-color: #f2f2f2;
            font-weight: bold;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        tr:hover {
            background-color: #f5f5f5;
        }

        .delete-btn {
            background-color: #ff4444;
            color: white;
            padding: 6px 12px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }
        .delete-btn:hover {
            background-color: #cc0000;
        }

        .empty-field {
            color: #999;
            font-style: italic;
        }
        
        .edit-btn {
            background-color: #4CAF50;
            color: white;
            padding: 6px 12px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            margin-right: 5px;
        }
        
        .edit-btn:hover {
            background-color: #45a049;
        }
        
        .modal {
            display: none;
            position: fixed;
            z-index: 1;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
        }
        
        .modal-content {
            background-color: #fefefe;
            margin: 15% auto;
            padding: 20px;
            border: 1px solid #888;
            width: 80%;
            max-width: 500px;
            border-radius: 8px;
        }
        
        .close {
            color: #aaa;
            float: right;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
        }
        
        .close:hover {
            color: black;
        }
        
        .form-group {
            margin-bottom: 15px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 5px;
        }
        
        .form-group input {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        
        .submit-btn {
            background-color: #4CAF50;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        
        .submit-btn:hover {
            background-color: #45a049;
        }
        
        .points-badge {
            background-color: #ffd700;
            padding: 4px 8px;
            border-radius: 12px;
            font-weight: bold;
        }
        
        .voucher-badge {
            padding: 4px 8px;
            border-radius: 12px;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="logo-container">
            <img src="img/logo.png" alt="End Hunger Logo" class="logo">
        </div>
        <nav>
            <ul>
                <li><a href="admin_donation.php"><i class="fas fa-dollar-sign"></i>Donation Manage</a></li>
                <li><a href="admin_suggestion.php"><i class="fas fa-lightbulb"></i>User Suggestion</a></li>
                <li><a href="admin_wishlists.php"><i class="fas fa-star"></i>User Wishlist</a></li>
                <li><a href="admin_user.php" aria-current="page"><i class="fas fa-users"></i>Manage Users</a></li>
                <li><a href="admin_activities.php"><i class="fas fa-hands-helping"></i>Volunteer Manage</a></li>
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
        
    <!-- Content -->
    <main class="content" id="content">
        <h1>Manage Users</h1>
        
        <?php if (isset($update_message)): ?>
            <div class="alert"><?php echo $update_message; ?></div>
        <?php endif; ?>

        <div class="container">
            <?php
            if (mysqli_num_rows($result) > 0) {
                echo "<table>";
                echo "<tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Date of Birth</th>
                        <th>Address</th>
                        <th>Points</th>
                        <th>Active Vouchers</th>
                        <th>Registration Date</th>
                        <th>Actions</th>
                      </tr>";

                        while ($user = mysqli_fetch_assoc($result)) {
                            $user_id = $user['user_id'];
                            $name = htmlspecialchars($user['name']);
                            $email = htmlspecialchars($user['email']);
                            $phone = !empty($user['phone']) ? htmlspecialchars($user['phone']) : '';
                            $birthdate = !empty($user['birthdate']) ? htmlspecialchars($user['birthdate']) : '';
                            $address = !empty($user['address']) ? htmlspecialchars($user['address']) : '';
                            $points = $user['total_points'];
                            $voucher_count = $user['voucher_count'];
                            $registration_date = htmlspecialchars($user['registration_date']);
                            
                            // Display values
                            $display_phone = !empty($phone) ? $phone : '<span class="empty-field">Not set</span>';
                            $display_birthdate = !empty($birthdate) ? $birthdate : '<span class="empty-field">Not set</span>';
                            $display_address = !empty($address) ? $address : '<span class="empty-field">Not set</span>';
                            
                            echo "<tr>
                    <td>$user_id</td>
                    <td>$name</td>
                    <td>$email</td>
                    <td>$display_phone</td>
                    <td>$display_birthdate</td>
                    <td>$display_address</td>
                    <td><span class='points-badge'>$points pts</span></td>
                    <td><span class='voucher-badge'>$voucher_count</span></td>
                    <td>$registration_date</td>
                    <td>
                        <button class='edit-btn' onclick='openEditModal(
                            \"$user_id\",
                            \"" . addslashes($name) . "\",
                            \"" . addslashes($email) . "\",
                            \"" . addslashes($phone) . "\",
                            \"" . addslashes($birthdate) . "\",
                            \"" . addslashes($address) . "\",
                            \"$points\"
                        )'>Edit</button>
                        <form method='GET' action='' style='display: inline;'>
                            <input type='hidden' name='delete_id' value='$user_id'>
                            <button type='submit' class='delete-btn'
                                onclick='return confirm(\"Are you sure you want to delete this user?\");'>Delete</button>
                        </form>
                    </td>
                  </tr>";
            }
                echo "</table>";
            } else {
                echo "<p>No users found.</p>";
            }

            mysqli_free_result($result);
            mysqli_close($dbc);
            ?>
        </div>
    </main>
        <!-- Edit User Modal -->
    <div id="editModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeEditModal()">&times;</span>
            <h2>Edit User Information</h2>
            <form method="POST" action="">
                <input type="hidden" id="edit_user_id" name="user_id">
                
                <div class="form-group">
                    <label for="edit_name">Name:</label>
                    <input type="text" id="edit_name" name="name" required>
                </div>
                
                <div class="form-group">
                    <label for="edit_email">Email:</label>
                    <input type="email" id="edit_email" name="email" required>
                </div>
                
                <div class="form-group">
                    <label for="edit_phone">Phone:</label>
                    <input type="text" id="edit_phone" name="phone">
                </div>
                
                <div class="form-group">
                    <label for="edit_birthdate">Date of Birth:</label>
                    <input type="date" id="edit_birthdate" name="birthdate">
                </div>
                
                <div class="form-group">
                    <label for="edit_address">Address:</label>
                    <input type="text" id="edit_address" name="address">
                </div>
                
                <div class="form-group">
                    <label for="edit_points">Points:</label>
                    <input type="number" id="edit_points" name="points" required>
                </div>
                
                <button type="submit" name="update_user" class="submit-btn">Update User</button>
            </form>
        </div>
    </div>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const content = document.getElementById('content');
            
            sidebar.classList.toggle('active');
            content.classList.toggle('full-width');
        }
        
        function checkScreenSize() {
            const sidebar = document.getElementById('sidebar');
            const content = document.getElementById('content');
            const isSmallScreen = window.innerWidth <= 768;

            if (!isSmallScreen) {
                sidebar.classList.add('active');
                content.classList.remove('full-width');
            } else {
                sidebar.classList.remove('active');
                content.classList.add('full-width');
            }
        }

        window.onload = function() {
            const deleteMessage = <?php echo json_encode($delete_message ?? null); ?>;
            if (deleteMessage) {
                alert(deleteMessage);
            }
            checkScreenSize();
        };

        window.addEventListener('resize', checkScreenSize);
        
        function openEditModal(userId, name, email, phone, birthdate, address, points) {
            const modal = document.getElementById('editModal');
            
            // Set values in the form
            document.getElementById('edit_user_id').value = userId;
            document.getElementById('edit_name').value = name;
            document.getElementById('edit_email').value = email;
            document.getElementById('edit_phone').value = phone || '';
            document.getElementById('edit_birthdate').value = birthdate || '';
            document.getElementById('edit_address').value = address || '';
            document.getElementById('edit_points').value = points;
            
            modal.style.display = 'block';
        }
        
        function closeEditModal() {
            document.getElementById('editModal').style.display = 'none';
        }
        
        window.onclick = function(event) {
            if (event.target == document.getElementById('editModal')) {
                closeEditModal();
            }
        }

    </script>
</body>
</html>