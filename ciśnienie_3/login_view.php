<?php
require_once dirname(__FILE__) . '/config.php';
include _ROOT_PATH . '/templates/top.php';
?>

<section>
	<p>Konta testowe: <strong>admin / admin</strong> (rola: <code>admin</code>) lub <strong>user / user</strong> (rola: <code>user</code>)</p>

	<form method="post" action="<?php print(_APP_URL); ?>/login.php">
		<div class="fields">
			<div class="field">
				<label for="id_login">Login</label>
				<input type="text" name="login" id="id_login" value="<?php print(isset($form['login']) ? htmlspecialchars($form['login']) : ''); ?>" />
			</div>
			<div class="field">
				<label for="id_pass">Hasło</label>
				<input type="password" name="pass" id="id_pass" />
			</div>
		</div>
		<ul class="actions">
			<li><input type="submit" value="Zaloguj" class="primary" /></li>
		</ul>
	</form>

	<?php if (isset($messages) && count($messages) > 0) { ?>
		<div class="box" style="margin-top: 2em; border-color: #e55;">
			<h3>Błędy logowania</h3>
			<ul>
				<?php foreach ($messages as $msg) { ?>
					<li><?php echo htmlspecialchars($msg); ?></li>
				<?php } ?>
			</ul>
		</div>
	<?php } ?>
</section>

<?php include _ROOT_PATH . '/templates/bottom.php'; ?>