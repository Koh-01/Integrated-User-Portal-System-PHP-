<?php
session_start();
require 'mysqli_connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_user'])) {
    $registration_id = intval($_POST['delete_user']);
    
    try {
        // Start transaction to ensure both operations succeed or fail together
        $dbc->begin_transaction();
        
        // First get the slot_id before deleting the registration
        $stmt = $dbc->prepare("SELECT slot_id FROM volunteer_registrations WHERE registration_id = ?");
        $stmt->bind_param("i", $registration_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $registration = $result->fetch_assoc();
        
        if ($registration) {
            // Delete the registration
            $stmt = $dbc->prepare("DELETE FROM volunteer_registrations WHERE registration_id = ?");
            $stmt->bind_param("i", $registration_id);
            $stmt->execute();
            
            // Update the current_volunteer count (decrement by 1)
            $stmt = $dbc->prepare("UPDATE time_slots SET current_volunteers = current_volunteers - 1 WHERE slot_id = ?");
            $stmt->bind_param("i", $registration['slot_id']);
            $stmt->execute();
            
            $dbc->commit();
            $_SESSION['success_message'] = "User successfully deleted and volunteer count updated.";
        }
    } catch (Exception $e) {
        $dbc->rollback();
        $_SESSION['error_message'] = "Error deleting user: " . $e->getMessage();
    }
    
    header('Location: ' . $_SERVER['PHP_SELF']);
    exit();
}

// Get filter parameters
$search = isset($_GET['search']) ? $_GET['search'] : '';

// Build query for registered users
$query = "
    SELECT
        vr.registration_id,
        u.name AS user_name,
        a.title AS activity_title,
        ts.start_time
    FROM volunteer_registrations vr
    JOIN time_slots ts ON vr.slot_id = ts.slot_id
    JOIN volunteer_activities a ON ts.activity_id = a.activity_id
    JOIN users u ON vr.user_id = u.user_id
    WHERE 1=1
";

$params = [];
$types = "";

// Apply filters
if ($search) {
    $query .= " AND (u.name LIKE ? OR a.title LIKE ? OR ts.start_time LIKE ?)";
    $search_param = "%$search%";
    $params[] = $search_param;
    $params[] = $search_param;
    $params[] = $search_param;
    $types .= "sss";
}


$query .= " ORDER BY ts.start_time ASC";

// Prepare and execute query
$stmt = $dbc->prepare($query);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$users = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Registered Users</title>
    <link rel="stylesheet" href="style.css">
    <link rel="icon" href="img/icon.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f9f9f9;
            margin: 0;
            padding: 20px;
        }
        .message {
            margin-bottom: 20px;
            padding: 10px;
            border-radius: 4px;
        }
        .success {
            background-color: #d4edda;
            color: #155724;
        }
        .error {
            background-color: #f8d7da;
            color: #721c24;
        }
        .filters {
            margin-bottom: 20px;
        }
        .filters input, .filters button {
            padding: 8px;
            margin-right: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        .filters button[type="submit"] {
            background-color: #007bff;
            display: inline-block;
            padding: 8px 12px;
            color: white;
            text-decoration: none;
            border-radius: 4px;
        }
        .filters button[type="submit"]:hover {
            background-color: #0056b3;
        }
        .filters a {
            display: inline-block;
            padding: 8px 12px;
            background-color: #6c757d;
            color: white;
            text-decoration: none;
            border-radius: 4px;
        }
        .filters a:hover {
            background-color: #5a6268;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        table th, table td {
            padding: 10px;
            border: 1px solid #ddd;
        }
        table th {
            background-color: #f5f5f5;
        }
        .delete-btn {
            background-color: #dc3545;
            color: #fff;
            border: none;
            padding: 5px 10px;
            border-radius: 4px;
            cursor: pointer;
        }
        .delete-btn:hover {
            background-color: #c82333;
        }
        h1 {
            font-family: 'Itim', cursive;
            text-align: left;
            color: #333;
            margin-bottom: 10px;
            font-size: 30px;
            padding-right: 30px; 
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
                <li><a href="admin_user.php"><i class="fas fa-users"></i>Manage Users</a></li>
                <li><a href="admin_activities.php" aria-current="page"><i class="fas fa-hands-helping"></i>Volunteer Manage</a></li>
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
    <div>
        <h1>Volunteer Manage</h1>

        <?php if (isset($_SESSION['success_message'])): ?>
            <div class="message success"><?php echo $_SESSION['success_message']; unset($_SESSION['success_message']); ?></div>
        <?php endif; ?>

        <?php if (isset($_SESSION['error_message'])): ?>
            <div class="message error"><?php echo $_SESSION['error_message']; unset($_SESSION['error_message']); ?></div>
        <?php endif; ?>

        <div class="filters">
            <form method="GET" action="">
                <input type="text" name="search" placeholder="Search users or activities..." value="<?php echo htmlspecialchars($search); ?>">
                <button type="submit">Filter</button>
                <a href="<?php echo $_SERVER['PHP_SELF']; ?>">Clear Filters</a>
            </form>
        </div>

        <table>
            <thead>
                <tr>
                    <th>User Name</th>
                    <th>Activity Title</th>
                    <th>Start Time</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($user = $users->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($user['user_name']); ?></td>
                        <td><?php echo htmlspecialchars($user['activity_title']); ?></td>
                        <td><?php echo htmlspecialchars($user['start_time']); ?></td>
                        <td>
                            <form method="POST" onsubmit="return confirm('Are you sure you want to delete this user?');">
                                <input type="hidden" name="delete_user" value="<?php echo $user['registration_id']; ?>">
                                <button type="submit" class="delete-btn">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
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