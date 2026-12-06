<?php
require_once dirname(__FILE__) . '/config.php';
include _ROOT_PATH . '/templates/top.php';
?>

<section>
	<p>
		Zalogowany jako: <strong><?php print(htmlspecialchars($login)); ?></strong>
		(rola: <strong><?php print(htmlspecialchars($role)); ?></strong>)
		&mdash; <a href="<?php print(_APP_URL); ?>/logout.php">Wyloguj się</a>
	</p>

	<form method="get" action="<?php print(_APP_URL); ?>/calc.php">
		<div class="fields">
			<div class="field">
				<label for="id_f">Siła F [N]</label>
				<input type="text" name="f" id="id_f" value="<?php print(isset($form['f']) ? htmlspecialchars($form['f']) : ''); ?>" />
			</div>
			<div class="field">
				<label for="id_a">Powierzchnia A [m²]</label>
				<input type="text" name="a" id="id_a" value="<?php print(isset($form['a']) ? htmlspecialchars($form['a']) : ''); ?>" />
			</div>
		</div>
		<ul class="actions">
			<li><input type="submit" value="Oblicz ciśnienie" class="primary" /></li>
		</ul>
	</form>

	<?php if (isset($messages) && count($messages) > 0) { ?>
		<div class="box" style="margin-top: 2em; border-color: #e55;">
			<h3>Komunikaty</h3>
			<ul>
				<?php foreach ($messages as $msg) { ?>
					<li><?php echo htmlspecialchars($msg); ?></li>
				<?php } ?>
			</ul>
		</div>
	<?php } ?>

	<?php if (isset($result)) { ?>
		<div class="box" style="margin-top: 2em; border-color: #2e8b57;">
			<h3>Wynik</h3>
			<p>Ciśnienie <strong>p</strong> wynosi: <strong><?php echo htmlspecialchars((string)$result); ?> Pa</strong> (N/m²)</p>
		</div>
	<?php } ?>
</section>

<?php include _ROOT_PATH . '/templates/bottom.php'; ?>