<?php
require 'mysqli_connect.php';
session_start();

$results_per_page = 10;
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$offset = ($page - 1) * $results_per_page;

$search_query = isset($_GET['search']) ? mysqli_real_escape_string($dbc, $_GET['search']) : '';
$activity_filter = isset($_GET['activity']) ? intval($_GET['activity']) : 0;
$sort_by = isset($_GET['sort']) ? mysqli_real_escape_string($dbc, $_GET['sort']) : 'donation_date';
$sort_order = isset($_GET['order']) && in_array($_GET['order'], ['ASC', 'DESC']) ? $_GET['order'] : 'DESC';

$query = "SELECT d.*, a.activity_name
          FROM donations d
          JOIN activities a ON d.activity_id = a.activity_id
          WHERE 1=1";

if (!empty($search_query)) {
    $query .= " AND (d.full_name LIKE '%$search_query%'
                     OR d.email LIKE '%$search_query%'
                     OR d.phone_number LIKE '%$search_query%'
                     OR d.donation_information LIKE '%$search_query%')";
}

if ($activity_filter > 0) {
    $query .= " AND d.activity_id = $activity_filter";
}

$query .= " ORDER BY $sort_by $sort_order";

$count_query = "SELECT COUNT(*) AS total
                FROM donations d
                JOIN activities a ON d.activity_id = a.activity_id
                WHERE 1=1";

// Add the same WHERE conditions as in your main query
if (!empty($search_query)) {
    $count_query .= " AND (d.full_name LIKE '%$search_query%'
                     OR d.email LIKE '%$search_query%'
                     OR d.phone_number LIKE '%$search_query%'
                     OR d.donation_information LIKE '%$search_query%')";
}

if ($activity_filter > 0) {
    $count_query .= " AND d.activity_id = $activity_filter";
}

$count_result = mysqli_query($dbc, $count_query);
if (!$count_result) {
    die("Count query error: " . mysqli_error($dbc));
}
$total_rows = mysqli_fetch_assoc($count_result)['total'];
$total_pages = ceil($total_rows / $results_per_page);

$query .= " LIMIT $results_per_page OFFSET $offset";

$result = mysqli_query($dbc, $query);

$activities_query = "SELECT activity_id, activity_name FROM activities WHERE is_active = TRUE";
$activities_result = mysqli_query($dbc, $activities_query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>End Hunger - Donation Manage</title>
    <link rel="stylesheet" href="style.css">
    <link rel="icon" href="img/icon.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <style>
        h1 {
            font-family: 'Itim', cursive;
            text-align: left;
            color: #333;
            margin-bottom: 10px;
            font-size: 30px;
            padding-right: 30px; 
        }
        .screenshot-thumbnail {
            max-width: 100px;
            max-height: 100px;
            cursor: pointer;
        }
        .screenshot-modal img {
            max-width: 100%;
            max-height: 80vh;
        }
        .donation-info {
            max-width: 200px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .donation-info:hover {
            white-space: normal;
            overflow: visible;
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
                <li><a href="admin_donation.php" aria-current="page"><i class="fas fa-dollar-sign"></i>Donation Manage</a></li>
                <li><a href="admin_suggestion.php"><i class="fas fa-lightbulb"></i>User Suggestion</a></li>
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
        <h1><b>Donation Management</b></h1>

        <form method="GET" class="mb-4">
            <div class="row">
                <div class="col-md-3">
                    <input type="text" name="search" class="form-control" placeholder="Search by name, email, phone, or information" value="<?php echo htmlspecialchars($search_query); ?>">
                </div>
                <div class="col-md-2">
                    <select name="activity" class="form-select">
                        <option value="0">All Activities</option>
                        <?php 
                        mysqli_data_seek($activities_result, 0); 
                        while ($activity = mysqli_fetch_assoc($activities_result)) {
                            $selected = ($activity_filter == $activity['activity_id']) ? 'selected' : '';
                            echo "<option value='{$activity['activity_id']}' $selected>" . 
                                 htmlspecialchars($activity['activity_name']) . "</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="sort" class="form-select">
                        <option value="donation_date" <?php echo ($sort_by == 'donation_date') ? 'selected' : ''; ?>>Date</option>
                        <option value="donation_amount" <?php echo ($sort_by == 'donation_amount') ? 'selected' : ''; ?>>Amount</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="order" class="form-select">
                        <option value="DESC" <?php echo ($sort_order == 'DESC') ? 'selected' : ''; ?>>Descending</option>
                        <option value="ASC" <?php echo ($sort_order == 'ASC') ? 'selected' : ''; ?>>Ascending</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary">Filter</button>
                    <a href="admin_donation.php" class="btn btn-secondary">Reset</a>
                </div>
            </div>
        </form>

        <!-- Donations Table -->
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>MYR</th>
                        <th>Activity</th>
                        <th>Information</th>
                        <th>Date</th>
                        <th>Screenshot</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo "<tr>";
                        echo "<td>" . htmlspecialchars($row['full_name']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['email']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['phone_number']) . "</td>";
                        echo "<td>" . number_format($row['donation_amount'], 2) . "</td>";
                        echo "<td>" . htmlspecialchars($row['activity_name']) . "</td>";
                        echo "<td class='donation-info' title='" . htmlspecialchars($row['donation_information']) . "'>" . 
                             htmlspecialchars($row['donation_information']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['donation_date']) . "</td>";
                        echo "<td>";
                        if (!empty($row['transaction_screenshot'])) {
                            echo "<img src='" . htmlspecialchars($row['transaction_screenshot']) . 
                                 "' class='screenshot-thumbnail' data-bs-toggle='modal' " .
                                 "data-bs-target='#screenshotModal' " .
                                 "data-screenshot='" . htmlspecialchars($row['transaction_screenshot']) . "'>";
                        } else {
                            echo "No Screenshot";
                        }
                        echo "</td>";
                        echo "</tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>

        <nav>
            <ul class="pagination">
                <?php
                for ($i = 1; $i <= $total_pages; $i++) {
                    $active = ($i == $page) ? 'active' : '';
                    echo "<li class='page-item $active'>";
                    echo "<a class='page-link' href='?page=$i";
                    if (!empty($search_query)) echo "&search=" . urlencode($search_query);
                    if ($activity_filter > 0) echo "&activity=$activity_filter";
                    if (!empty($sort_by)) echo "&sort=$sort_by";
                    if (!empty($sort_order)) echo "&order=$sort_order";
                    echo "'>$i</a></li>";
                }
                ?>
            </ul>
        </nav>
    </main>

    <!-- Screenshot Modal -->
    <div class="modal fade" id="screenshotModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Transaction Screenshot</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body screenshot-modal text-center">
                    <img src="" id="screenshotImage" alt="Transaction Screenshot">
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const screenshotModal = document.getElementById('screenshotModal');
        const screenshotImage = document.getElementById('screenshotImage');
        
        screenshotModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            const screenshot = button.getAttribute('data-screenshot');
            screenshotImage.src = screenshot;
        });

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

        window.addEventListener('load', checkScreenSize);
        window.addEventListener('resize', checkScreenSize);
    </script>
</body>
</html>
<?php
mysqli_close($dbc);
?>