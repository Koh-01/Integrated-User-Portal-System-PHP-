<?php
session_start();
require 'mysqli_connect.php';

$activities_query = "SELECT activity_id, activity_name FROM activities WHERE is_active = TRUE";
$activities_result = mysqli_query($dbc, $activities_query);

if (!$activities_result) {
    die("Database query failed: " . mysqli_error($dbc));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Donation Page</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            background-color: #f5f5f5;
            color: #333;
        }

        .container {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 1rem;
            position: relative;
        }
        
        .close-btn {
            position: absolute;
            top: 15px;
            right: 40px;
            color: #888;
            font-size: 24px;
            cursor: pointer;
            transition: color 0.3s ease;
        }

        .close-btn:hover {
            color: #333;
        }

        .alert {
            padding: 1rem;
            margin-bottom: 1rem;
            border-radius: 4px;
        }

        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .alert-danger {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .main-container {
            display: flex;
            gap: 2rem;
            justify-content: space-between;
            max-width: 1200px;
            margin: 0 auto;
        }

        .qr-container {
            flex: 1;
            padding: 2rem;
            position: sticky;
            top: 2rem;
            height: fit-content;
            max-width: 50%;
        }

        .qr-section {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 1rem;
        }

        .qr-section img {
            border-radius: 20px;
            max-width: 100%;
            height: auto;
        }

        .donation-container {
            flex: 1;
            background-color: white;
            padding: 2rem;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            max-width: 50%;
        }

        .donation-form {
            flex: 2;
        }

        h2 {
            color: #2c3e50;
            margin-bottom: 0.5rem;
            text-align: left;
        }

        .form-label {
            display: block;
            margin-bottom: 0.2rem;
            font-weight: bold;
            color: #495057;
        }

        .form-control, .form-select {
            width: 100%;
            padding: 0.75rem;
            margin-bottom: 0.5rem;
            border: 1px solid #ced4da;
            border-radius: 4px;
            font-size: 1rem;
        }

        textarea.form-control {
            resize: vertical;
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

            @media (max-width: 992px) {
            .main-container {
                flex-direction: column;
            }

            .qr-container,
            .donation-container {
                max-width: 100%;
                width: 100%;
                margin: 0 auto;
            }

            .qr-container {
                position: relative;
                top: 0;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <a href="Home.php" class="close-btn" title="Close">
            <i class="fas fa-times"></i>
        </a>
        <?php if (isset($_SESSION['success']) || isset($_SESSION['error'])): ?>
            <div class="alert <?= isset($_SESSION['success']) ? 'alert-success' : 'alert-danger' ?>">
                <?= isset($_SESSION['success']) ? $_SESSION['success'] : $_SESSION['error'] ?>
                <?php unset($_SESSION['success'], $_SESSION['error']); ?>
            </div>
        <?php endif; ?>

        <div class="main-container">
            <div class="qr-container">
                <div class="qr-section">
                    <img src="img/eh_qr.jpg" alt="DuitNow QR Code">
                </div>
            </div>
            <div class="donation-container">
                <div class="donation-form">
                <h2>Donation Information</h2>
                <form action="process_donation.php" method="POST" enctype="multipart/form-data">
                    <div>
                        <label for="full_name" class="form-label">Full Name</label>
                        <input type="text" class="form-control" id="full_name" name="full_name" required>
                    </div>
                    <div>
                        <label for="email" class="form-label">Email Address</label>
                        <input type="email" class="form-control" id="email" name="email" required>
                    </div>
                    <div>
                        <label for="phone_number" class="form-label">Phone Number</label>
                        <input type="tel" class="form-control" id="phone_number" name="phone_number" required>
                    </div>
                    <div>
                        <label for="donation_amount" class="form-label">Donation Amount (RM)</label>
                        <input type="number" class="form-control" id="donation_amount" name="donation_amount" min="1" step="0.01" required>
                    </div>
                    <div>
                        <label for="activity_id" class="form-label">Donation Activity</label>
                        <select class="form-select" id="activity_id" name="activity_id" required>
                            <option value="">Select Activity</option>
                            <?php while ($activity = mysqli_fetch_assoc($activities_result)): ?>
                                <option value="<?= htmlspecialchars($activity['activity_id']) ?>">
                                    <?= htmlspecialchars($activity['activity_name']) ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div>
                        <label for="donation_information" class="form-label">Additional Information</label>
                        <textarea class="form-control" id="donation_information" name="donation_information" rows="3"></textarea>
                    </div>
                    <div>
                        <label for="transaction_screenshot" class="form-label">Transaction Screenshot</label>
                        <input type="file" class="form-control" id="transaction_screenshot" name="transaction_screenshot" accept="image/*" required>
                    </div>
                    <button type="submit" name="submit" class="submit-btn">Submit Donation</button>
                </form>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>