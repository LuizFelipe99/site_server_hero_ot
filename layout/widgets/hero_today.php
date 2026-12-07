<?php
	$hero_today_labels = array('boss' => 'Boss boostado', 'creature' => 'Criatura boostada');
	$hero_server_save_timestamp = $hero_today['nextServerSave']->getTimestamp();
?>
<aside class="hero-today" aria-label="Hoje no servidor">
	<div class="hero-today-header">
		<span class="hero-today-title">Hoje no Noxum</span>
		<span class="hero-today-date"><?php echo (new DateTime('now', home_timezone()))->format('d/m'); ?></span>
	</div>

	<?php foreach ($hero_today_labels as $hero_boosted_kind => $hero_boosted_label): ?>
		<?php
			$hero_boosted_entry = $hero_today['boosted'][$hero_boosted_kind];
			if ($hero_boosted_entry === null) {
				continue;
			}
			$hero_boosted_image_url = $hero_boosted_entry['localImagePath'] !== null ? $hero_boosted_entry['localImagePath'] : $hero_boosted_entry['externalImageUrl'];
		?>
		<div class="hero-today-boosted hero-today-<?php echo $hero_boosted_kind; ?>">
			<div class="hero-today-portrait">
				<?php if ($hero_boosted_image_url !== null): ?>
					<img src="<?php echo htmlspecialchars($hero_boosted_image_url); ?>" alt="" loading="lazy">
				<?php endif; ?>
			</div>
			<div class="hero-today-info">
				<span class="hero-today-label"><?php echo $hero_boosted_label; ?></span>
				<span class="hero-today-name"><?php echo htmlspecialchars($hero_boosted_entry['name']); ?></span>
			</div>
		</div>
	<?php endforeach; ?>

	<div class="hero-today-countdown">
		<span class="hero-today-label"><i class="fa fa-refresh"></i> Server save às <?php echo $hero_today['nextServerSave']->format('H:i'); ?></span>
		<span class="hero-today-timer" data-countdown-target="<?php echo $hero_server_save_timestamp; ?>"><?php echo gmdate('H:i:s', max(0, $hero_server_save_timestamp - time())); ?></span>
	</div>
</aside>
