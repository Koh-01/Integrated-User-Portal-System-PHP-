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
        		<li><a href="login.php"><i class="fas fa-sign-in-alt"></i>Login / Sign Up</a></li>
        	</ul>
        </nav>
    </div>

    <button class="toggle-btn" onclick="toggleSidebar()" aria-label="Toggle navigation menu"></button>
        
    <!-- Content -->
    <main class="content" id="content">
    
    	<div class="tabs">
            <div class="tab active" onclick="showRewards('voucher')">Voucher</div>
        </div>

        <div id="voucher" class="rewards active">  
            <div class="reward">          
             	<a href="rewards.php">
          			<i class="	fa fa-arrow-left"></i>
       		 	</a><br><br>	
                <div class="voucher-box">
                	<img src="img/tealive_voucher.jpg" alt="Tealive Voucher">
                </div>
                <h2>FREE ANY 1 BEVERAGE (200 POINTS)</h2>
                <p>
                    <span>Redeem with</span>
                	<span class="points-needed"> 200 </span>
                	<span>Points</span>
                </p>
    			<form action="redeem_voucher.php" method="POST">
        			<input type="hidden" name="voucher_id" value="3"> 
        			<button type="submit" class="redeemBtn">Redeem</button>
    			</form>            
    		</div>
        </div>
    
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
                <a href="#">
                	<i class="fas fa-phone footer-icon"></i>
                </a>
                <a href="#">
                	<i class="fab fa-instagram footer-icon"></i>
                </a>
                <a href="#">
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