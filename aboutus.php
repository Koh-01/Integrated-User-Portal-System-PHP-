<?php
session_start();
include 'session_timeout.php'; 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>End Hunger - About Us</title>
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
</head>

<body>
<!-- 	sidebar -->
    <div class="sidebar" id="sidebar">
    	<div class="logo-container">
    		<a href="Home.php"><img src="img/logo.png" alt="End Hunger Logo" class="logo"></a>
    	</div>
        <nav>
            <ul>
                <li><a href="home.php"><i class="fas fa-home"></i>Home</a></li>
                <li><a href="aboutus.php" aria-current="page"><i class="fas fa-info-circle"></i>About Us</a></li>
                <li><a href="rewards.php"><i class="fas fa-gift"></i>My Rewards</a></li>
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
    
   <div class="aboutus-header">
        <img src="img/about1.jpg" alt="End Hunger Logo">
   </div>
   
   <div class="aboutus-content">
   		<div class="image">
              <img src="img/about2.jpg" alt="Children eating together">
        </div>
        <div class="text">
            <p><b>End Hunger</b> works in countries worldwide to fight hunger, targeting communities facing high rates of food insecurity. We provide volunteer-packaged meals and other assistance, often through school feeding programs, to support nutrition, education, and health for children and families facing hunger right now.</p>
            <p>We also partner with local leaders to implement sustainable agriculture and income-generating projects that support long-term solutions to food security and empower communities to become self-reliant and thrive.</p>
            <p>Our mission is to eliminate hunger by empowering communities to take meaningful action. We envision a world where everyone has access to nutritious meals, and no one has to worry about their next meal. By connecting donors, volunteers, and businesses through our platform, we address hunger with long-term, sustainable solutions.</p>
        </div>
        
        <div class="partners">
            <h3>Our Partners</h3>
            <div class="partners-logos">
                <img src="img/partner1.jpg" alt="Pizza Hut Logo">
                <img src="img/partner2.jpg" alt="McDonald's Logo" style="height:100px;">
                <img src="img/partner3.jpg" alt="BananaBro Logo">
                <img src="img/partner4.jpg" alt="IIaoIIao Tealive Logo">
                <img src="img/partner5.jpg" alt="Zus Coffee Logo">
            </div>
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
    	function submitSuggestion(event) {
            event.preventDefault();
            
            const email = document.getElementById('email').value;
            const suggestion = document.getElementById('suggestion').value;

            // Using fetch to submit the form data
            fetch('suggestion.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `email=${encodeURIComponent(email)}&suggestion=${encodeURIComponent(suggestion)}`
            })
            .then(response => response.text())
            .then(result => {
                // Check the response and show appropriate alert
                if (result.includes('success')) {
                    alert('Thank you for your suggestion!');
                    // Reset form
                    document.getElementById('suggestionForm').reset();
                } else if (result.includes('invalid')) {
                    alert('Please enter a valid email and suggestion.');
                } else if (result.includes('dberror')) {
                    alert('Database error. Please contact support.');
                } else {
                    alert('Error submitting suggestion. Please try again.');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error submitting suggestion. Please try again.');
            });
        }
        resetInactivityTimer();
    </script>
</body>
</html>