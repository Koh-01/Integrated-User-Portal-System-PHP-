<?php
require('mysqli_connect.php');
session_start();

if (isset($_POST['delete_wishlist']) && isset($_POST['wishlist_id'])) {
    $wishlist_id = mysqli_real_escape_string($dbc, $_POST['wishlist_id']);
    $delete_query = "DELETE FROM wishlists WHERE wishlist_id = ?";
    
    if ($stmt = mysqli_prepare($dbc, $delete_query)) {
        mysqli_stmt_bind_param($stmt, 'i', $wishlist_id);
        
        if (mysqli_stmt_execute($stmt)) {
            $delete_message = "Wishlist deleted successfully!";
        } else {
            $delete_message = "Error deleting wishlist.";
        }
        mysqli_stmt_close($stmt);
    }
}

$query = "SELECT * FROM wishlists ORDER BY wishlist_date DESC";
$result = mysqli_query($dbc, $query);

if (!$result) {
    die("Database query failed: " . mysqli_error($dbc));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>End Hunger - Admin Wishlist</title>
    <link rel="stylesheet" href="style.css">
    <link rel="icon" href="img/icon.png">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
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
            margin-bottom: -5px;
            font-size: 30px;
            padding-right: 30px; /* To prevent title overlap with close button */
        }
        .wishlist-table {
            margin: 40px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            padding: 25px;
            background-color: white;
        }
        .wishlist-table table {
            width: 100%;
            border-collapse: collapse;
        }
        .wishlist-table th,
        .wishlist-table td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }
        .wishlist-table th {
            background-color: #f2f2f2;
            font-weight: bold;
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
        .no-submissions {
            text-align: center;
            padding: 20px;
            color: #666;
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
                <li><a href="admin_wishlist.php" aria-current="page"><i class="fas fa-star"></i>User Wishlist</a></li>
                <li><a href="admin_user.php"><i class="fas fa-users"></i>Manage Users</a></li>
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
        <h1>User Wishlist</h1>
        
        <div class="wishlist-table">
            <?php if (mysqli_num_rows($result) > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>Email</th>
                            <th>Full Name</th>
                            <th>Address</th>
                            <th>Coverage Reason</th>
                            <th>Submitted At</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = mysqli_fetch_assoc($result)): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['email']); ?></td>
                                <td><?php echo htmlspecialchars($row['full_name']); ?></td>
                                <td><?php echo htmlspecialchars($row['address']); ?></td>
                                <td><?php echo htmlspecialchars($row['coverage_reason']); ?></td>
                                <td><?php echo htmlspecialchars(date('Y-m-d H:i', strtotime($row['wishlist_date']))); ?></td>
                                <td>
                                    <form method="POST" action="">
                                        <input type="hidden" name="wishlist_id" value="<?php echo $row['wishlist_id']; ?>">
                                        <button type="submit" name="delete_wishlist" class="delete-btn" 
                                                onclick="return confirm('Are you sure you want to delete this wishlist?');">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p class="no-submissions">No wishlist submissions found.</p>
            <?php endif; ?>
        </div>
    </main>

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

        // Show delete message if exists
        window.onload = function() {
            const deleteMessage = <?php echo json_encode($delete_message ?? null); ?>;
            if (deleteMessage) {
                alert(deleteMessage);
            }
            checkScreenSize();
        };

        window.addEventListener('resize', checkScreenSize);
    </script>
</body>
</html>

<?php
mysqli_free_result($result);
mysqli_close($dbc);
?>