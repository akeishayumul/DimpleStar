<!DOCTYPE html>
<?php
	include 'php_includes/connection.php';
	include 'php_includes/book.php';
?>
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
					<li><a href="about.php">About Us</a></li>
					<li><a href="terminal.php">Terminals</a></li>
					<li><a href="routeschedule.php">Routes / Schedules</a></li>
					<li><a href="contact.php">Contact</a></li>
					<li class="current"><a class="cta" href="book.php">Book Now</a></li>
				</ul>
			</nav>
			<div class="auth">
				<h3><?php include_once("php_includes/date_time.php"); ?></h3>
			</div>
		</div>
	</header>

	<main id="main">
		<section class="section padded">
			<div class="container">
				<article class="glass-card reveal">
					<div class="card-head"><h1> BOOK NOW!</h1></div>
					<div class="card-body">
						<form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post" class="booking-form">
							<div class="grid-2" style="gap:16px; align-items:end">
								<div style="grid-column:span 2">
									<label><input type="radio" name="way" value="2" onclick="document.getElementById('datepick2').disabled=false"> Two Way </input></label>
									<label style="margin-left:12px"><input type="radio" name="way" value="1" onclick="document.getElementById('datepick2').disabled=true" checked> One Way </input></label>
								</div>
								<label>Origin: 
									<select name="Origin">
										<option value="0">Select</option>
										<option value="San Lazaro">San Lazaro</option>
										<option value="Espana">Espana</option>
										<option value="Alabang">Alabang</option>
										<option value="Cabuyao">Cabuyao</option>
										<option value="Naujan">Naujan</option>
										<option value="Victoria">Victoria</option>
										<option value="Pinamalayan">Pinamalayan</option>
										<option value="Gloria">Gloria</option>
										<option value="Bongabong">Bongabong</option>
										<option value="Roxas">Roxas</option>
										<option value="Mansalay">Mansalay</option>
										<option value="Bulalacao">Bulalacao</option>
										<option value="Magsaysay">Magsaysay</option>
										<option value="San Jose">San Jose</option>
										<option value="Pola">Pola</option>
										<option value="Soccoro">Soccoro</option>
									</select>
								</label>
								<label>Destination: 
									<select name="Destination">
										<option value="0">Select</option>
										<option value="San Lazaro">San Lazaro</option>
										<option value="Espana">Espana</option>
										<option value="Alabang">Alabang</option>
										<option value="Cabuyao">Cabuyao</option>
										<option value="Naujan">Naujan</option>
										<option value="Victoria">Victoria</option>
										<option value="Pinamalayan">Pinamalayan</option>
										<option value="Gloria">Gloria</option>
										<option value="Bongabong">Bongabong</option>
										<option value="Roxas">Roxas</option>
										<option value="Mansalay">Mansalay</option>
										<option value="Bulalacao">Bulalacao</option>
										<option value="Magsaysay">Magsaysay</option>
										<option value="San Jose">San Jose</option>
										<option value="Pola">Pola</option>
										<option value="Soccoro">Soccoro</option>
									</select>
								</label>
								<label> No.Of Passangers:
									<input type="number" name="no_of_pass" required />
								</label>
								<label> Departure
									<input id="datepick1" size="10" name="Departure" />
								</label>
								<label> Return
									<input id="datepick2" size="10"  name="Return" disabled/>
								</label>
								<label>Bus Type: 
									<select name="bustype">
										<option value="0">Select</option>
										<option value="Air Conditioned">Air Conditioned</option>
										<option value="Ordinary">Ordinary</option>
									</select>
								</label>
								<div style="grid-column: span 2; padding-top:8px">
									<input type="submit" name="submit" id="submit" value="Submit" class="btn btn-primary"></input>
								</div>
							</div>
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

	<script type="text/javascript" src="js/datepickr.js"></script>
	<script>
		new datepickr('datepick1', { 'dateFormat': '20y-m-d' });
		new datepickr('datepick2', { 'dateFormat': '20y-m-d' });
	</script>
	<script src="js/premium.js"></script>
</body>
</html>