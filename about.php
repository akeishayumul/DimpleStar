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
					<li><a href="terminal.php">Terminals</a></li>
					<li><a href="routeschedule.php">Routes / Schedules</a></li>
					<li><a href="contact.php">Contact</a></li>
					<li class="current"><a href="about.php">About Us</a></li>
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
			<div class="container grid-2">
				<article class="glass-card reveal" style="grid-column: span 2;">
					<div class="card-body about-center" style="display:flex; gap:24px; align-items:flex-start; flex-wrap:wrap">
						<div><h1>ABOUT US</h1><br>
							<img src="images/oldbus.jpg" alt="" width="470">
						</div>
						<div id ="fb">
							<?php include_once("php_includes/fblike.php"); ?>
						</div>
						<div style="flex-basis:100%"></div>
						<div>
							<h3>History</h3>
							Photo taken on October 16, 1993. Napat Transit (now Dimple Star Transport) NVR-963<br>
							(fleet No 800) going to Alabang and jeepneys under the Light Rail Line in Taft Ave near<br>
							United Nations Avenue, Ermita, Manila, Philippines.
							<br>
							Year 2004 of May changes has been made, Napat Transit became Dimple Star Transport.
							<br>
						</div>
						<table style="width:55%">
						  <tr>
							<br>
							<td><h3>Mission</h3></th>
							<td><h3>Vision</h3></th>     
						  </tr>
						  <tr>
							<td>To provide superior transport service to Metro Manila and Mindoro Province commuters. </td>
							<td>To lead the bus transport industry through its innovation service to the riding public. </td>       
                         
						 </tr>
						 </table>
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