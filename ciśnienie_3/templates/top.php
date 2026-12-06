<!DOCTYPE HTML>
<html>
	<head>
		<title><?php echo isset($page_title) ? htmlspecialchars($page_title) : 'Kalkulator Ciśnienia'; ?> - Massively</title>
		<meta charset="utf-8" />
		<meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=no" />
		<link rel="stylesheet" href="<?php print(_APP_URL); ?>/assets/css/main.css" />
		<noscript><link rel="stylesheet" href="<?php print(_APP_URL); ?>/assets/css/noscript.css" /></noscript>
	</head>
	<body class="is-preload">

		<!-- Wrapper -->
			<div id="wrapper">

				<!-- Header -->
					<header id="header">
						<a href="<?php print(_APP_URL); ?>/index.php" class="logo">
							<?php echo isset($page_title) ? htmlspecialchars($page_title) : 'Kalkulator Ciśnienia'; ?>
						</a>
					</header>

				<!-- Nav -->
					<nav id="nav">
						<ul class="links">
							<li class="active"><a href="<?php print(_APP_URL); ?>/index.php">Kalkulator p = F / A</a></li>
							<?php if (!empty($_SESSION['user'])) { ?>
								<li><a href="<?php print(_APP_URL); ?>/logout.php">Wyloguj</a></li>
							<?php } ?>
						</ul>
					</nav>

				<!-- Main -->
					<div id="main">
						<header class="major">
							<h2><?php echo isset($page_title) ? htmlspecialchars($page_title) : 'Kalkulator Ciśnienia'; ?></h2>
							<p><?php echo isset($page_description) ? htmlspecialchars($page_description) : 'Wzór: p = F / A'; ?></p>
						</header>