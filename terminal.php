<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8" />
	<meta http-equiv="X-UA-Compatible" content="IE=edge" />
	<meta name="viewport" content="width=device-width, initial-scale=1" />
	<title>Dimple Star Transport</title>
	<link rel="icon" href="images/icon.ico" type="image/x-icon">
	<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
	<link rel="stylesheet" type="text/css" href="style/style.css" />
	<link rel="stylesheet" type="text/css" href="style/premium.css" />
</head>
<body class="theme-light">
	<a class="skip-link" href="#main">Skip to content</a>
	<header class="site-header glass sticky">
		<div class="container nav-row">
			<a class="brand" href="index.php" aria-label="Dimple Star Transport">
				<img src="images/logo.png" alt="Dimple Star Transport" class="brand-logo" />
			</a>
			<nav class="primary-nav" aria-label="Primary">
				<button class="nav-toggle" aria-controls="nav" aria-expanded="false">
					<span class="bar"></span><span class="bar"></span><span class="bar"></span>
				</button>
				<ul id="nav" class="nav-list">
					<li><a href="index.php">Home</a></li>
					<li class="current"><a href="terminal.php">Terminals</a></li>
					<li><a href="routeschedule.php">Routes / Schedules</a></li>
					<li><a href="contact.php">Contact</a></li>
					<li><a href="about.php">About Us</a></li>
					<li><a class="cta" href="book.php">Book Now</a></li>
				</ul>
			</nav>
			<div class="auth">
				<?php
					session_start();
					if(isset($_SESSION['email'])){
						$email = $_SESSION['email'];
						echo "Welcome,". $email. "!";
						echo "<a href='logout.php'>Logout</a>";
					}
					if(empty($email)){
						echo "<a href='signlog.php'></a>.";
					}?>
			</div>
		</div>
	</header>

	<main id="main">
		<section class="section padded">
			<div class="container">
				<article class="glass-card reveal">
					<div class="card-head"><h1 style="text-align:center;">TERMINALS</h1></div>
					<div class="card-body">
						<h3>Espana Terminal</h3>
						<iframe width="100%" height="300" frameborder="0" scrolling="no" marginheight="0" marginwidth="0" src="https://maps.google.com.ph/maps?f=q&amp;source=s_q&amp;hl=en&amp;geocode=&amp;q=Dimple+Star,+836BAntipoloStSampaloc,521,Manila,&amp;aq=0&amp;oq=Metro+Manila&amp;sll=14.6125312,120.9948033&amp;sspn=0.011772,0.021136&amp;t=h&amp;ie=UTF8&amp;hq=&amp;hnear=Dimple+Star&amp;ll=14.6125312,120.9948033&amp;spn=0.011772,0.021136&amp;z=14&amp;output=embed"></iframe><br /><small><a href="https://www.google.com/maps/place/Dimple+Star/@14.6125312,120.9948033,770m/data=!3m2!1e3!4b1!4m2!3m1!1s0x3397b60300001d5d:0xd30645794daddf84?hl=en;z=14" style="color:#0000FF;text-align:left">View Larger Map</a></small>
						<br><h4>Contact#+63.02.985.1451/+63.908.926.9163</h4>
						<br /><hr><br />
						<h3>San Jose Terminal</h3>
						<iframe width="100%" height="300" frameborder="0" scrolling="no" marginheight="0" marginwidth="0" src="https://maps.google.com.ph/maps?f=q&amp;source=s_q&amp;hl=en&amp;geocode=&amp;q=Dimple+Star+Transport,+BonifacioSt,SanJose,OccidentalMindoro,&amp;aq=0&amp;oq=&amp;sll=12.3540632,121.0618653&amp;sspn=0.011772,0.021136&amp;t=h&amp;ie=UTF8&amp;hq=&amp;hnear=Dimple+Star+Transport&amp;ll=12.3540632,121.0618653&amp;spn=0.011772,0.021136&amp;z=14&amp;output=embed"></iframe><br /><small><a href="https://www.google.com/maps/place/Dimple+Star+Transport/@14.6143711,120.9841972,458m/data=!3m2!1e3!4b1!4m2!3m1!1s0x3397b5fe6f7ebf6b:0xc34baa5ed38261eb?hl=en;z=14" style="color:#0000FF;text-align:left">View Larger Map</a></small>
						<br><h4>Contact#+63.02.6684151/+63.921.568.6449</h4>
					</div>
				</article>
				
			</div>
		</section>
	</main>

	<footer class="site-footer">
		<div class="container footer-row">
			<a href="index.php" class="footer-brand" aria-label="Dimple Star Transport">
				<img src="images/logo.png" alt="Dimple Star Transport" />
			</a>
			<p class="copyright">&copy;Dimple Star Transport<br /></p>
		</div>
	</footer>

	<script src="js/premium.js"></script>
</body>
</html>