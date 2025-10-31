<?php
require('mysqli_connect.php');
session_start();

if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $delete_id = (int)$_GET['delete'];
    
    $delete_query = "DELETE FROM suggestions WHERE suggestion_id = ?";
    $stmt = mysqli_prepare($dbc, $delete_query);
    
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "i", $delete_id);
        mysqli_stmt_execute($stmt);
        
        if (mysqli_stmt_affected_rows($stmt) > 0) {
            $delete_message = "Suggestion successfully deleted.";
        } else {
            $delete_message = "No suggestion found or deletion failed.";
        }
        
        mysqli_stmt_close($stmt);
    } else {
        $delete_message = "Error preparing deletion statement.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>End Hunger - Admin Suggestions</title>
    <link rel="stylesheet" href="style.css">
    <link rel="icon" href="img/icon.png">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        h1 {
            font-family: 'Itim', cursive;
            text-align: left;
            color: #333;
            margin-bottom: -5px;
            font-size: 30px;
            padding-right: 30px;
        }

        .suggestions-table {
            margin: 40px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            padding: 25px;
        }
        .suggestions-table table {
            width: 100%;
            border-collapse: collapse;
        }
        .suggestions-table th,
        .suggestions-table td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }
        .suggestions-table th {
            font-weight: bold;
            background-color: #f2f2f2;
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
        .no-suggestions {
            text-align: center;
            padding: 20px;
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
                <li><a href="admin_suggestion.php" aria-current="page"><i class="fas fa-lightbulb"></i>User Suggestion</a></li>
                <li><a href="admin_wishlists.php"><i class="fas fa-star"></i>User Wishlist</a></li>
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
        <h1>User Suggestions</h1>
        
        <div class="suggestions-table">
            <?php
            $query = "SELECT suggestion_id, email, suggestion, suggestion_date FROM suggestions ORDER BY suggestion_date DESC";
            $result = mysqli_query($dbc, $query);

            if (mysqli_num_rows($result) > 0) {
                echo "<table>";
                echo "<tr>";
                echo "<th>Email</th>";
                echo "<th>Suggestion</th>";
                echo "<th>Submit Date</th>";
                echo "<th>Actions</th>";
                echo "</tr>";

                while($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($row["email"]) . "</td>";
                    echo "<td>" . htmlspecialchars($row["suggestion"]) . "</td>";
                    echo "<td>" . htmlspecialchars($row["suggestion_date"]) . "</td>";
                    echo "<td>
                            <form method='GET' action=''>
                                <input type='hidden' name='delete' value='" . $row["suggestion_id"] . "'>
                                <button type='submit' class='delete-btn' 
                                    onclick='return confirm(\"Are you sure you want to delete this suggestion?\");'>Delete</button>
                            </form>
                          </td>";
                    echo "</tr>";
                }
                echo "</table>";
            } else {
                echo "<p class='no-suggestions'>No suggestions found.</p>";
            }

            mysqli_free_result($result);

            mysqli_close($dbc);
            ?>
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