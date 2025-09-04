<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8" />
	<meta http-equiv="X-UA-Compatible" content="IE=edge" />
	<meta name="viewport" content="width=device-width, initial-scale=1" />
	<title>Dimple Star Transport</title>
	<link rel="icon" href="images/icon.ico" type="image/x-icon">
	<!-- Typography -->
	<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
	<!-- Base legacy styles (kept for compatibility on other pages) -->
	<link rel="stylesheet" type="text/css" href="style/style.css" />
	<!-- Premium 2025 redesign styles -->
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
				<ul id="nav" class="nav-list nav-center">
					<li class="current"><a href="index.php">Home</a></li>
					<li><a href="terminal.php">Terminals</a></li>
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
						   echo "<span class='welcome'>Welcome, ". htmlspecialchars($email) . "!</span>";
						   echo "<a class='btn btn-ghost btn-sm interactive' href='logout.php'><span class='btn-icon'>⎋</span> Logout</a>";
					   } else {
						   echo "<a class='btn btn-glass btn-sm interactive signup-btn' href='signlog.php'><span class='signup-text'>Sign Up</span></a>";
						   echo "<a class='btn btn-glass btn-sm interactive signup-btn' href='signlog.php'><span class='signup-text'>Login</span></a>";
					   }
				   ?>
			</div>
		</div>
	</header>

	<main id="main">
		<!-- Premium Carousel Hero Section -->
		<section class="hero full-viewport">
			<div class="carousel-container">
				<div class="carousel">
					<div class="carousel-slide active"><img src="slide/images/b1.png" alt="Premium Bus 1"></div>
					<div class="carousel-slide"><img src="slide/images/b2.png" alt="Premium Bus 2"></div>
					<div class="carousel-slide"><img src="slide/images/b3.png" alt="Premium Bus 3"></div>
					<div class="carousel-slide"><img src="slide/images/b4.png" alt="Premium Bus 4"></div>
					<button class="carousel-arrow left" aria-label="Previous"><span>&#10094;</span></button>
					<button class="carousel-arrow right" aria-label="Next"><span>&#10095;</span></button>
					<div class="carousel-indicators">
						<button class="indicator active" aria-label="Go to slide 1"></button>
						<button class="indicator" aria-label="Go to slide 2"></button>
						<button class="indicator" aria-label="Go to slide 3"></button>
						<button class="indicator" aria-label="Go to slide 4"></button>
					</div>
				</div>
			</div>
			<div class="container hero-content reveal">
				<h1 class="hero-title text-glow">Dimple Star Transport</h1>
				<p class="hero-sub">Premium bus services connecting you to your destination with comfort, safety, and reliability.</p>
				<div class="hero-cta-row">
					<a href="book.php" class="btn btn-primary interactive">
						Book Now
					</a>
					<a href="routeschedule.php" class="btn btn-ghost interactive">Routes / Schedules</a>
				</div>
			</div>
		</section>

		<!-- Info cards section (restructures original content) -->
		<section class="section padded split-2 dark">
			<div class="container grid-2">
				<article class="glass-card card-hover reveal">
					<header class="card-head">
						<h2 class="card-title">Contact us at:</h2>
					</header>
					<div class="card-body">
						<p class="headline text-gradient">0929 209 0712</p>
						<p>Block 1 lot 10, southpoint Subd.<br>Brgy Banay-Banay, Cabuyao, Laguna<br></p>
						<div class="divider"></div>
						<a href="contact.php" class="btn btn-outline btn-small interactive">Get Directions</a>
					</div>
				</article>
				<article class="glass-card card-hover reveal reveal-delay-1">
					<header class="card-head">
						<h2 class="card-title">Current Time</h2>
					</header>
					<div class="card-body">
						<h3 class="headline text-gradient"><?php include_once("php_includes/date_time.php"); ?></h3>
						<p class="text-sm muted">Real-time updates for all schedules</p>
						<div class="divider"></div>
						<a href="routeschedule.php" class="btn btn-outline btn-small interactive">View Schedules</a>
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