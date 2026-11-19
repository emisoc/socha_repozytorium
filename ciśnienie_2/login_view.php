<?php require_once dirname(__FILE__) . '/config.php'; ?>
<!DOCTYPE HTML>
<html>
<head>
<meta charset="utf-8" />
<title>Logowanie – Kalkulator Ciśnienia</title>
</head>
<body>

<h1>Logowanie do Kalkulatora Ciśnienia</h1>
<p>Konta testowe: <strong>admin / admin</strong> (rola: admin) lub <strong>user / user</strong> (rola: user)</p>

<form action="<?php print(_APP_URL); ?>/login.php" method="post">
	<label for="id_login">Login: </label>
	<input id="id_login" type="text" name="login" value="<?php print(isset($form['login']) ? htmlspecialchars($form['login']) : ''); ?>" /><br /><br />

	<label for="id_pass">Hasło: </label>
	<input id="id_pass" type="password" name="pass" /><br /><br />

	<input type="submit" value="Zaloguj" />
</form>

<?php
if (isset($messages) && count($messages) > 0) {
	echo '<ol style="margin: 20px; padding: 10px 10px 10px 30px; border-radius: 5px; background-color: #f88; width:350px;">';
	foreach ($messages as $msg) {
		echo '<li>' . htmlspecialchars($msg) . '</li>';
	}
	echo '</ol>';
}
?>

</body>
</html>