<?php
session_start();
require 'mysqli_connect.php';
include 'session_timeout.php';

// Check if the user is logged in
if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    
    // Fetch the user's points from the database
    $q = "SELECT total_points, last_checkin_date FROM users WHERE user_id = $user_id";
    $r = @mysqli_query($dbc, $q);
    $user = $r->fetch_assoc();
    $user_points = $user['total_points'];
    $last_checkin_date = $user['last_checkin_date'];
    
    // Get today's date
    $today_date = date("Y-m-d");
    
    // Fetch the user's registered volunteer activities
    $q = "SELECT
            va.title,
            va.location,
            va.event_date,
            ts.start_time
        FROM
            volunteer_registrations vr
        INNER JOIN
            volunteer_activities va ON vr.activity_id = va.activity_id
        INNER JOIN
            time_slots ts ON vr.slot_id = ts.slot_id
        WHERE
            vr.user_id = $user_id
        ORDER BY
            va.event_date ASC
        LIMIT 1";
    $r = @mysqli_query($dbc, $q);
    
    $activity_available = false;
    if ($r && mysqli_num_rows($r) > 0) {
        // Fetch activity details
        $row = $r->fetch_assoc();
        $activity_name = $row['title'];
        $activity_date = date("d/m/y", strtotime($row['event_date'])); // Format date
        $activity_time = $row['start_time'];
        $location = $row['location'];
        $activity_available = true;
    }
} else {
    $user_points = null;
    $activity_available = false;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>End Hunger - Home</title>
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

<!-- body -->
<body>
<!-- 	sidebar -->
    <div class="sidebar" id="sidebar">
    	<div class="logo-container">
    		<a href="Home.php"><img src="img/logo.png" alt="End Hunger Logo" class="logo"></a>
    	</div>
        <nav>
            <ul>
                <li><a href="home.php" aria-current="page"><i class="fas fa-home"></i>Home</a></li>
                <li><a href="aboutus.php"><i class="fas fa-info-circle"></i>About Us</a></li>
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
    
    <button class="donate-btn" onclick="location.href='donation.php'">Donate</button>
    
    <main class="content" id="content">
		<div class="location-selector">
    		<select id="location" name="location">
        		<option value="selangor">Selangor, Malaysia</option>
        		<option value="add more">Add More...</option>
    		</select>
		</div>
		
		<div class="info-container">
            <!-- Rewards Centre Info -->
        	<div class="info">
                <h3 class="row">Rewards Centre</h3>
                <p>
                    <i class="fas fa-coins" style="font-size:30px; padding-right:10px;"></i>
                    <?php if ($user_points !== null): ?>
                        <?php echo $user_points; ?> points
                    <?php else: ?>
                        <span>Please log in to view your points.</span>
                    <?php endif; ?>
                </p>
            </div>

        	<div class="info">
            <h3 class="row">Reminder</h3>
            <p>
                <?php if ($activity_available): ?>
                    <i class="fas fa-calendar-alt" style="font-size:30px; padding-right:10px;"></i>
                    <span><?php echo $activity_date . " " . $activity_time; ?></span>
                    <br>
                    <span><?php echo $activity_name . " at " . $location; ?></span>
                <?php else: ?>
                    <i class="fas fa-calendar-alt" style="font-size:30px; padding-right:10px;"></i>
                    <span>No activities registered yet.</span>
                <?php endif; ?>
            </p>
        	</div>
    	</div>
    	
    	<div class="info-container">
    		<div class="info">
    			<h3 class="row">Daily Check-In</h3>
    			 <?php
                 // Check if the user is logged in
                 if (isset($_SESSION['user_id'])) {
                    // User is logged in, check if they have checked in today
                     if ($last_checkin_date !== $today_date){ ?>
                		<form action="checkin.php" method="POST">
                    		<label for="checkin">Check-in today and Earn 5 points!</label>
                    		<button class="checkinBtn" type="submit">Check In</button>
                		</form>
            		<?php } else { ?>
                		<span>You have already checked in today!</span>
            		<?php }
                 } else { ?>
            		<span>Please log in to check in and earn points.</span>
        		<?php } ?>
			</div>
		</div>
		
        <!-- Activity Section -->
    	<div class="activity-container">
            <!-- Volunteer Activity -->
        	<h2>Volunteers</h2>
        	<div class="grid">
            	<div class="activity" onclick="showPopup('volunteerSunway')">
                	<img src="img/volunteer-sunway.jpg" alt="Volunteers at Sunway Pyramid">
                	<p>15 Volunteers Needed for End Hunger Programme at Sunway Pyramid</p>
            	</div>
            	<div class="activity" onclick="showPopup('volunteerEdumetro')">
                	<img src="img/volunteer-edumetro.jpg" alt="Volunteers at Edumetro">
                	<p>30 Volunteers Needed for End Hunger Programme at Edumetro</p>
            	</div>
        	</div>

            <!-- Donation Activity -->
			<h2>Donations</h2>
			<button class="moreBtn" id="moreButton" onclick="showMore()">More ></button>
        	<div class="grid">
            	<div class="activity" onclick="showPopup('puduDonation')">
                	<img src="img/pudu-donation.jpg" alt="Donation for Pudu's children">
                	<p>Feed to Donate</p>
            	</div>
            	<div class="activity" onclick="showPopup('lunchboxDonation')">
                	<img src="img/lunchbox-donation.jpg" alt="RM5 Lunch Box Donation">
                	<p>RM5 Lunch Box Donation</p>
            	</div>
            	<div class="activity" onclick="showPopup('mealDonation')">
                	<img src="img/yearly-meal.jpg" alt="Yearly Meal Donation">
                	<p>Raise RM 10000 to Provide a Year's Worth of Meals for a Child or Young Person</p>
            	</div>
            	<div class="activity" onclick="showPopup('endhungerDonation')">
                	<img src="img/end-hunger-program.jpg" alt="General End Hunger Donations">
                	<p>End Hunger Programme Donation</p>
            	</div>
        	</div>
        	
            <!-- Extra Activities -->
        	<div class="grid" id="extraActivities" style="display: none;">
        		<div class="activity" onclick="showPopup('openDonation')">
            		<img src="img/open-donation.jpg" alt="Open Donation">
            		<p>Open Donation Drive</p>
        		</div>
    		</div>
    	</div>
    	
    	<!-- Pop-up Box -->
		<div id="popupBox" class="popup">
    		<div class="popup-content">
        		<span class="close" onclick="closePopup()">&times;</span>
        		<div class="popup-layout">
        			<img id="popupImage" src="" alt="" class="popup-image">
        			<div class="popup-text">
                		<h3 id="popupTitle"></h3>
                		<p id="popupDetails"></p>
						<button id="popupButton" class="popup-button">Donate</button>
            		</div>
        		</div>
    		</div>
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
    <?php if (isset($_SESSION['error_message'])): ?>
    <div class="alert alert-error">
        <?php 
        echo htmlspecialchars($_SESSION['error_message']); 
        unset($_SESSION['error_message']);
        ?>
    </div>
	<?php endif; ?>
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
    	
    	function showMore() {
   	 		var extraActivities = document.getElementById("extraActivities");
    		var moreButton = document.getElementById("moreButton");

    		if (extraActivities.style.display === "none") {
        		extraActivities.style.display = "grid";
        		moreButton.textContent = "Less <";
    		} else {
        		extraActivities.style.display = "none";
        		moreButton.textContent = "More >";
    		}
		}
		
		const activities = {
    		volunteerSunway: {
        		title: "15 Volunteers Needed for End Hunger Programme at Sunway Pyramid",
        		details: "We are looking for 15 volunteers to support the End Hunger programme at Sunway Pyramid. The event will take place on 12th January 2025 at 8:00 AM. Your help will be crucial in distributing meals and resources to those in need. Join us at Sunway Pyramid and make a meaningful impact in the fight against hunger!",
        		image: "img/volunteer-sunway.jpg",
        		buttonLabel: "Join",
        		buttonLink: "volunteer.php",
        		activityId: 1
    		},
    		
    		volunteerEdumetro: {
        		title: "30 Volunteers Needed for End Hunger Programme at Edumetro",
        		details: "We are seeking 30 volunteers to assist with the End Hunger programme at Edumetro on 25th January 2025 at 3:00 PM. Your participation will help provide meals and support to those in need. Join us and make a meaningful impact in the fight against hunger!",
        		image: "img/volunteer-edumetro.jpg",
        		buttonLabel: "Join",
        		buttonLink: "volunteer.php",
        		activityId: 2 
    		},
    		
    		puduDonation: {
        		title: "Feed to Educate",
        		details: "Food donations save their lives. Is the act of providing food sufficient? It may solve the immediate hunger issue in the short term, but not in the long run. Pudu's children need you!",
        		image: "img/pudu-donation.jpg",
        		buttonLabel: "Donate",
        		buttonLink: "donation.php",
    		},
    		
    		lunchboxDonation: {
        		title: "RM5 Lunch Box Donation",
        		details: "Donate RM5 to provide a nutritious lunch box to those in need. Every contribution counts!",
        		image: "img/lunchbox-donation.jpg",
        		buttonLabel: "Donate",
        		buttonLink: "donation.php",
    		},
    		
    		mealDonation: {
        		title: "Raise RM 10000 to Provide a Year's Worth of Meals for a Child or Young Person",
        		details: "Your contribution can transform a child’s life! By raising RM 1000, you’ll provide a year’s worth of nutritious meals to a child or young person in need. Every donation brings us closer to this goal—let’s make it happen together!",
        		image: "img/yearly-meal.jpg",
        		buttonLabel: "Donate",
        		buttonLink: "donation.php",
    		},
    		
    		endhungerDonation: {
        		title: "End Hunger Programme Donation",
        		details: "Together, we can end hunger. Contribute to our mission and make a difference today.",
        		image: "img/end-hunger-program.jpg",
        		buttonLabel: "Donate",
        		buttonLink: "donation.php",
    		},
    		
    		openDonation: {
        		title: "Open Donation Drive",
        		details: "We are collecting donations of clothes, food, and books to help those who are struggling. Your contributions will provide essential items to those in need, helping them rebuild their lives and restore their hope. Let’s come together and make a difference in the lives of others—every donation counts!",
        		image: "img/open-donation.jpg",
        		buttonLabel: "Donate",
        		buttonLink: "donation.php",
    		},
		};

		function showPopup(activityKey) {
    		const popup = document.getElementById("popupBox");
    		const title = document.getElementById("popupTitle");
    		const details = document.getElementById("popupDetails");
    		const image = document.getElementById("popupImage");
    		const button = document.getElementById("popupButton");

    		const activity = activities[activityKey];
            if (activity) {
                title.textContent = activity.title;
                details.textContent = activity.details;
                image.src = activity.image;
                image.alt = activity.title;
                button.textContent = activity.buttonLabel;
                
                // Check if it's a volunteer activity (has activityId)
                if (activity.activityId) {
                    button.onclick = () => {
                        // First check if user is logged in
                        <?php if (isset($_SESSION['user_id'])): ?>
                            window.location.href = `${activity.buttonLink}?activity=${activity.activityId}`;
                        <?php else: ?>
                            alert('Please log in to register for volunteer activities.');
                            window.location.href = 'login.php';
                        <?php endif; ?>
                    };
                } else {
                    // Handle donation activities as before
                    button.onclick = () => {
                        window.location.href = activity.buttonLink;
                    };
                }
        
                popup.style.display = "flex";
            }
        }


		function closePopup() {
    		const popup = document.getElementById("popupBox");
    		popup.style.display = "none";
		}
		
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
        
        document.getElementById('location').addEventListener('change', function() {
            if (this.value === 'add more') {
                window.location.href = 'wishlist.php';
            }
        });
    </script>
</body>
</html>