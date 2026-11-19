<?php require_once dirname(__FILE__) . '/config.php'; ?>
<!DOCTYPE HTML>
<html>
<head>
<meta charset="utf-8" />
<title>Kalkulator Ciśnienia</title>
</head>
<body>

<div style="margin-bottom: 15px;">
	Zalogowany jako: <strong><?php print(htmlspecialchars($login)); ?></strong>
	(rola: <strong><?php print(htmlspecialchars($role)); ?></strong>) |
	<a href="<?php print(_APP_URL); ?>/logout.php">Wyloguj</a>
</div>

<h1>Kalkulator Ciśnienia</h1>
<p>Wzór: p = F / A (limit dla roli <em>user</em>: do 1000 Pa)</p>

<form action="<?php print(_APP_URL); ?>/calc.php" method="get">
	<label for="id_f">Siła (F) [N]: </label>
	<input id="id_f" type="text" name="f" value="<?php print(isset($form['f']) ? htmlspecialchars($form['f']) : ''); ?>" /><br /><br />

	<label for="id_a">Powierzchnia (A) [m²]: </label>
	<input id="id_a" type="text" name="a" value="<?php print(isset($form['a']) ? htmlspecialchars($form['a']) : ''); ?>" /><br /><br />

	<input type="submit" value="Oblicz ciśnienie" />
</form>

<?php
if (isset($messages) && count($messages) > 0) {
	echo '<ol style="margin: 20px; padding: 10px 10px 10px 30px; border-radius: 5px; background-color: #f88; width:380px;">';
	foreach ($messages as $msg) {
		echo '<li>' . htmlspecialchars($msg) . '</li>';
	}
	echo '</ol>';
}
?>

<?php if (isset($result)) { ?>
<div style="margin: 20px; padding: 10px; border-radius: 5px; background-color: #ff0; width:380px;">
<?php echo 'Wynik (Ciśnienie): <strong>' . htmlspecialchars((string)$result) . '</strong> Pa (N/m²)'; ?>
</div>
<?php } ?>

</body>
</html>