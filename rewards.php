<?php
session_start();
require 'mysqli_connect.php';
include 'session_timeout.php';

if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
} else {
    // Redirect to login page if the user is not logged in
    header("Location: login.php");
    exit();
}

// Fetch the user's points from the database
$q = "SELECT total_points FROM users WHERE user_id = $user_id";
$r = @mysqli_query ($dbc, $q);
$user = $r->fetch_assoc();
$user_points = $user['total_points'];

// Fetch redeemed vouchers
$redeemed_vouchers_query = "
    SELECT v.*, uv.expiry_date, uv.status, uv.used_date
    FROM voucher v
    JOIN user_vouchers uv ON v.voucher_id = uv.voucher_id
    WHERE uv.user_id = $user_id
    ORDER BY uv.status = 'ACTIVE' DESC, uv.used_date ASC
";

$r = @mysqli_query($dbc, $redeemed_vouchers_query);

// Fetch the vouchers
$redeemed_vouchers = [];
while ($voucher = mysqli_fetch_assoc($r)) {
    $redeemed_vouchers[] = $voucher;
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>End Hunger - My Rewards</title>
    <link rel="stylesheet" href="style.css">
    <link rel="icon" href="img/icon.png">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>

<!-- body -->
<body>
<!-- 	sidebar -->
    <div class="sidebar" id="sidebar">
    	<div class="logo-container">
    		<a href="home.php"><img src="img/logo.png" alt="End Hunger Logo" class="logo"></a>
    	</div>
        <nav>
            <ul>
                <li><a href="home.php"><i class="fas fa-home"></i>Home</a></li>
                <li><a href="aboutus.php"><i class="fas fa-info-circle"></i>About Us</a></li>
                <li><a href="rewards.php" aria-current="page"><i class="fas fa-gift"></i>My Rewards</a></li>
                <li><a href="profile.php"><i class="fas fa-user"></i>My Profile</a></li>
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
    
		<div class="info-container">
            <!-- Rewards Centre Info -->
        	<div class="info" style="margin-left:40%;">
            	<h3 class="row">Rewards Centre</h3>
            	<p>
            		<i class="fas fa-coins" style="font-size:30px; padding-right:10px;"></i>
    				<?php echo $user_points; ?> points
            	</p>
        	</div>
        </div>
    
    	<div class="tabs">
            <div class="tab active" onclick="showRewards('redeem')">Redeem Rewards</div>
            <div class="tab" onclick="showRewards('my-rewards')">My Rewards</div>
        </div>

        <div id="redeem" class="rewards active">
            <a href="voucher_mcd.php">
            <div class="reward">
            	<div class="reward-box">
                	<img src="img/mcd_voucher.jpg" alt="McDonald's Voucher">
                </div>
                <p>
                	<span class="points-needed">50 </span>
                	<span>Points</span>
                </p>
            </div>
            </a>
            
			<a href="voucher_bananabro.php">
            <div class="reward">
            	<div class="reward-box">
                	<img src="img/bananabro_voucher.jpg" alt="Banana Bro Voucher">
                </div>
                <p>
                	<span class="points-needed">150 </span>
                	<span>Points</span>
                </p>
            </div>
            </a>
            
            <a href="voucher_tealive.php">
            <div class="reward">
                <div class="reward-box">
                	<img src="img/tealive_voucher.jpg" alt="Tealive Voucher">
                </div>
                <p>
                	<span class="points-needed">200 </span>
                	<span>Points</span>
                </p>
            </div>
            </a>
            
            <a href="voucher_pizzahut.php">
            <div class="reward">
                <div class="reward-box">
                	<img src="img/pizzahut_voucher.jpg" alt="Pizza Hut Voucher">
                </div>
                <p>
                	<span class="points-needed">200 </span>
                	<span>Points</span>
                </p>
            </div>
            </a>
        </div>

    	<div id="my-rewards" class="my-rewards">
        <?php foreach ($redeemed_vouchers as $voucher): ?>
			<div class="my-reward" id="<?php echo $voucher['voucher_id']; ?>">
    			<div class="my-reward-box">
        			<img src="<?php echo htmlspecialchars($voucher['image_path']); ?>" alt="<?php echo htmlspecialchars($voucher['voucher_name']); ?>">
    			</div>
    			<div class="reward-details">
        			<?php if ($voucher['status'] == 'ACTIVE'): ?>
            			<span class="status active">Active</span>
            			<form method="POST" action="redeemed_voucher.php">
                			<input type="hidden" name="voucher_id" value="<?php echo $voucher['voucher_id']; ?>">
                			<input type="hidden" name="action" value="redeem_voucher">
                			<button type="submit" class="redeem-btn">Redeem</button>
            			</form>
            			<p class="expiry-date">Expires on <?php echo date('d M Y', strtotime($voucher['expiration_date'])); ?></p>
        			<?php else: ?>
            			<span class="status used">Used</span>
            			<p class="expiry-date">Redeemed on <?php echo date('d M Y', strtotime($voucher['used_date'])); ?></p>
        			<?php endif; ?>
    			</div>
    			<div class="quantity">
        			<span>x1</span>
    			</div>
			</div>
		<?php endforeach; ?>
		</div>

    
    <!-- back to top button -->
	<button onclick="topFunction()" id="topBtn" title="Go to top">↑</button>
    </main>
    
    
<!--     footer -->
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
                <form class="suggestion-form">
                	<label for"email">Email</label>
                    <input type="email" placeholder="Enter your email" required aria-label="Enter your email">
                    <label for"suggestion">Suggestion</label>
                    <textarea placeholder="Your Suggestion" required aria-label="Your Suggestion" rows="4"></textarea>
                    <button type="submit">Submit</button>
                </form>
            </div>
        </div>
        <div style="text-align: center; margin-top: 3px; color: grey; font-size: 13px; margin-bottom: -32px;">
        	Copyright &copy; 2024 End Hunger
    </div>
    </footer>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const content = document.getElementById('content');
            const footer = document.getElementById('footer');
            
            sidebar.classList.toggle('active');
            content.classList.toggle('full-width');
            footer.classList.toggle('full-width');
        }
        
        function setActiveLink() {
    		const links = document.querySelectorAll(".sidebar nav ul li a");
    		links.forEach(link => link.removeAttribute("aria-current"));

    		const currentPath = window.location.pathname; 
    		links.forEach(link => {
        		if (link.getAttribute("href") === currentPath) {
            		link.setAttribute("aria-current", "page");
        		}
    		});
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
        
        document.addEventListener("DOMContentLoaded", function() {
    		let button = document.getElementById("topBtn");

    		window.onscroll = function() {
        		scrollFunction(button);
    		};

    		function scrollFunction(button) {
        		if (document.body.scrollTop > 20 || document.documentElement.scrollTop > 20) {
            		button.style.display = "block";
        		} else {
            		button.style.display = "none";
        		}
    		}
    		
    		button.addEventListener('click', function() {
        		document.body.scrollTop = 0; // For Safari
        		document.documentElement.scrollTop = 0; // For Chrome, Firefox, IE and Opera
			});
    	});
    	
    	function showRewards(tabId) {
            document.querySelectorAll('.tab').forEach(tab => tab.classList.remove('active'));
            document.querySelectorAll('.rewards, .my-rewards').forEach(section => section.classList.remove('active'));            

            document.querySelector(`.tab[onclick="showRewards('${tabId}')"]`).classList.add('active');
            document.getElementById(tabId).classList.add('active');
        }
        
    </script>
</body>
</html>