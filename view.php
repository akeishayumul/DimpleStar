<?php
	include 'php_includes/connection.php';
?>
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
						<li><a href="about.php">About Us</a></li>
						<li><a href="terminal.php">Terminals</a></li>
						<li><a href="routeschedule.php">Routes / Schedules</a></li>
						<li><a href="contact.php">Contact</a></li>
						<li><a href="book.php">Book Now</a></li>
					</ul>
				</nav>
			</div>
		</header>
		<main id="main">
			<section class="section padded">
				<div class="container">
					<article class="glass-card reveal">
						<div class="card-body">
							<?php include 'php_includes/buslist.php'; ?>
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