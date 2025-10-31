<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// Check if activity ID is provided
if (!isset($_GET['activity']) || !is_numeric($_GET['activity'])) {
    header('Location: home.php');
    exit();
}

require 'mysqli_connect.php';

// Get activity ID from URL
$activity_id = intval($_GET['activity']);

// Verify activity exists and check registration count
$stmt = $dbc->prepare("
    SELECT a.*,
           (SELECT COUNT(*)
            FROM volunteer_registrations vr
            JOIN time_slots ts ON vr.slot_id = ts.slot_id
            WHERE ts.activity_id = a.activity_id) as total_registered
    FROM volunteer_activities a
    WHERE a.activity_id = ?
");
$stmt->bind_param("i", $activity_id);
$stmt->execute();
$activity = $stmt->get_result()->fetch_assoc();

if (!$activity) {
    $_SESSION['error_message'] = "Activity not found.";
    header('Location: home.php');
    exit();
}

// Check if all time slots are full
$slots_check = $dbc->prepare("
    SELECT COUNT(*) as available_slots
    FROM time_slots
    WHERE activity_id = ?
    AND current_volunteers < max_volunteers
");
$slots_check->bind_param("i", $activity_id);
$slots_check->execute();
$slots_result = $slots_check->get_result()->fetch_assoc();

if ($slots_result['available_slots'] == 0) {
    echo "<script>
        alert('Sorry, all time slots for this activity are full.');
        window.location.href = 'home.php';
    </script>";
    exit();
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $slot_id = $_POST['time_slot'];
    $user_id = $_SESSION['user_id'];
    
    // Check if user already registered
    $check = $dbc->prepare("SELECT * FROM volunteer_registrations WHERE user_id = ? AND activity_id = ?");
    $check->bind_param("ii", $user_id, $activity_id);
    $check->execute();
    
    if ($check->get_result()->num_rows > 0) {
        $message = "You have already registered for this activity!";
    } else {
        // Register the user
        $stmt = $dbc->prepare("INSERT INTO volunteer_registrations (user_id, activity_id, slot_id) VALUES (?, ?, ?)");
        $stmt->bind_param("iii", $user_id, $activity_id, $slot_id);
        
        if ($stmt->execute()) {
            // Update current_volunteers count
            $update = $dbc->prepare("UPDATE time_slots SET current_volunteers = current_volunteers + 1 WHERE slot_id = ?");
            $update->bind_param("i", $slot_id);
            $update->execute();
            
            // Award 10 points to the user
            $points_update = $dbc->prepare("UPDATE users SET total_points = total_points + 10 WHERE user_id = ?");
            $points_update->bind_param("i", $user_id);
            $points_update->execute();
            
            echo "<script>
                alert('Registration successful! You have earned 10 points.');
                window.location.href = 'home.php';
            </script>";
            exit();
        } else {
            $message = "Error registering. Please try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Volunteer Registration - <?php echo htmlspecialchars($activity['title']); ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Itim&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, 'Open Sans', 'Helvetica Neue', sans-serif;
            line-height: 1.6;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            width: 100%;
            max-width: 800px;
            padding: 20px;
            border-radius: 8px;
            position: relative;
        }
        
        .close-btn {
            position: absolute;
            top: 25px;
            right: 38px;
            color: #888;
            font-size: 24px;
            cursor: pointer;
            transition: color 0.3s ease;
        }

        .close-btn:hover {
            color: #333;
        }
        
        .volunteer-form {
            max-width: 600px;
            width: 100%;
            padding: 20px;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            box-sizing: border-box;
        }
        
        h2 {
            font-family: 'Itim', cursive;
            text-align: left;
            color: #333;
            margin-bottom: -5px;
            font-size: 28px;
            padding-right: 30px;
        }
        
        .time-slots {
            margin: 20px 0;
        }
        
        .slot-option {
            margin: 10px 0;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        
        .error-message {
            color: red;
            margin: 10px 0;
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

    </style>
</head>
<body>
    <main>
        <div class="container">
            <a href="Home.php" class="close-btn" title="Close">
                <i class="fas fa-times"></i>
            </a>
            <div class="volunteer-form">
                <h2><?php echo htmlspecialchars($activity['title']); ?></h2>
                <p><?php echo htmlspecialchars($activity['description']); ?></p>
                
                <?php if (isset($message)): ?>
                    <p class="error-message"><?php echo $message; ?></p>
                <?php endif; ?>
                
                <form method="POST" action="">
                    <div class="time-slots">
                        <h3>Available Time Slots</h3>
                        <?php
                        $slots = $dbc->prepare("SELECT * FROM time_slots WHERE activity_id = ? AND current_volunteers < max_volunteers");
                        $slots->bind_param("i", $activity_id);
                        $slots->execute();
                        $result = $slots->get_result();
                        
                        while ($slot = $result->fetch_assoc()):
                            $available = $slot['max_volunteers'] - $slot['current_volunteers'];
                        ?>
                            <div class="slot-option">
                                <input type="radio" name="time_slot" id="slot_<?php echo $slot['slot_id']; ?>" 
                                       value="<?php echo $slot['slot_id']; ?>" required>
                                <label for="slot_<?php echo $slot['slot_id']; ?>">
                                    <?php echo date('g:i A', strtotime($slot['start_time'])); ?> - 
                                    <?php echo date('g:i A', strtotime($slot['end_time'])); ?>
                                    (<?php echo $available; ?> spots available)
                                </label>
                            </div>
                        <?php endwhile; ?>
                    </div>
                    
                    <button type="submit" class="submit-btn">Register for Activity</button>
                </form>
            </div>
        </div>
    </main>
</body>
</html>