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
					<li class="current"><a href="routeschedule.php">Routes / Schedules</a></li>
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
			<div class="container grid-2">
				<article class="glass-card reveal" style="grid-column: span 2;">
					<div class="card-body">
						<center>
						<h2>Routes we are serving</h2>
						</center>
						<hr>
						<div class="table-wrap" style="overflow:auto">
							<center>
						<table style="width:70%">
						  <tr>
							<br>
							<td><h3>Origin</h3></td>
							<td><h3>Regular Schedule</h3></td>     
							<td><h3>Destination</h3></td>
						  </tr>
						  <tr>
							<td>Ali Mall Cubao Terminal</td>
							<td>9:00 am / 10:00 am / 1:00 pm / 4:00pm</td>     
							<td>San Jose</td>
						  </tr>
						  <tr>
							<td>Alabang Terminal</td>
							<td>6:00 am / 7:00 am / 2:00 pm / 6:00 pm / 10:00 pm</td> 
							<td>San Jose</td>
						  </tr>
						  <tr>
							<td>Cabuyao Terminal</td>
							<td>8:00 am / 9:00 am / 4:00 pm / 8:00 pm</td>     
							<td>San Jose</td>
						  </tr>
						  <tr>
							<td>Espana Terminal</td>
							<td>4:30 am / 5:30 am / 12:00 am / 4:00 pm / 8:00 pm</td> 
							<td>San Jose</td>
						  </tr>
						  <tr>
							<td>San Lazaro Terminal</td>
							<td>3:00 am / 4:30 am / 11:00 am / 3:00 pm / 7:00 pm</td> 
							<td>San Jose</td>
						  </tr>
						  <tr>
							<td>Pasay Terminal</td>
							<td>5:00 am / 6:00 am / 1:00 pm / 3:00pm</td> 
							<td>San Jose</td>
						  </tr>
						</table>
				</center>
						</div>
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