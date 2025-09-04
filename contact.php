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
	<style>
	.contact-form-group {
  width: 100%;
  max-width: 420px;
  margin: 0 auto 24px auto;
  display: flex;
  flex-direction: column;
}
	</style>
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
					<li class="current"><a href="contact.php">Contact</a></li>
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
				<article class="glass-card reveal">
					<div class="card-head"><h1>CONTACT US</h1></div>
					<div class="card-body">
						Dimple Star Transport<br>
						Block 1 lot 10, southpoint Subd.<br>
						Brgy Banay-Banay, Cabuyao, Laguna<br>
						Phone:  0929 209 0712<br><br>
					</div>
				</article>
				<article class="glass-card reveal">
					<div class="card-head"><h3>Message Form</h3></div>
					<div class="card-body">
						<form class="validate" action="messageexec.php" method="POST">
							<div class="contact-form-group">
							<p>
								<label for="name" class="required label">Name:</label><br>
								<input id="name" class="contactform" type="text" name="name" />
							</p>
							</div>
							<div class="contact-form-group">
							<p>
								<label for="email" class="required label">Email:</label><br>
								<input id="email" class="contactform" placeholder="Example: aaron@gwaps.com" type="text" name="email" />
							</p>
							</div>
							<div class="contact-form-group">
							<p>
								<label for="subject" class="required label">Subject:</label><br>
								<input id="subject" class="contactform" type="text" name="subject" />
							</p>
							</div>
							<div class="contact-form-group">
							<p>
								<label id="message-label" for="message" class="required label">Message:</label><br>
								<textarea id="message" class="contactform" name="message" cols="28" rows="5"></textarea>
							</p>
							</div>
							<p>
								<label></label>
								<input class="submit btn btn-primary" id="submit-button" type="submit" name="Submit" value="Submit" />
							</p>
						</form>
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