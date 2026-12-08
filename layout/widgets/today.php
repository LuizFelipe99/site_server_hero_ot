<?php
	require_once __DIR__ . '/../../engine/function/boosted.php';

	$today_boosted_creatures = loadBoostedCreaturesWithCache(120);
	$today_next_server_save = home_next_server_save();
	$today_server_save_timestamp = $today_next_server_save->getTimestamp();
	$today_boosted_labels = array('boss' => 'Boss boostado', 'creature' => 'Criatura boostada');
	$today_daily_boss = daily_boss_for_date(new DateTime('today', home_timezone()));
	$today_daily_boss_summary = daily_boss_summary();
?>
<div class="well widget today-widget">
	<div class="header">
		Hoje no Noxum
	</div>
	<div class="body">
		<?php foreach ($today_boosted_labels as $today_boosted_kind => $today_boosted_label): ?>
			<?php
				$today_boosted_entry = is_array($today_boosted_creatures) ? $today_boosted_creatures[$today_boosted_kind] : null;
				if ($today_boosted_entry === null) {
					continue;
				}
				$today_boosted_image_url = $today_boosted_entry['localImagePath'] !== null ? $today_boosted_entry['localImagePath'] : $today_boosted_entry['externalImageUrl'];
			?>
			<div class="today-boosted today-boosted-<?php echo $today_boosted_kind; ?>">
				<div class="today-portrait">
					<?php if ($today_boosted_image_url !== null): ?>
						<img src="<?php echo htmlspecialchars($today_boosted_image_url); ?>" alt="" loading="lazy">
					<?php endif; ?>
				</div>
				<div class="today-info">
					<span class="today-label"><?php echo $today_boosted_label; ?></span>
					<span class="today-name"><?php echo htmlspecialchars($today_boosted_entry['name']); ?></span>
				</div>
			</div>
		<?php endforeach; ?>

		<?php if ($today_daily_boss !== null && $today_daily_boss_summary !== null): ?>
			<div class="today-daily-boss">
				<span class="today-label"><i class="fa fa-fire"></i> Boss diário · <?php echo $today_daily_boss_summary['openTime']; ?></span>
				<span class="today-name" style="color: <?php echo htmlspecialchars($today_daily_boss['color']); ?>;"><?php echo htmlspecialchars($today_daily_boss['name']); ?></span>
			</div>
		<?php endif; ?>

		<div class="today-countdown">
			<span class="today-label"><i class="fa fa-refresh"></i> Server save às <?php echo $today_next_server_save->format('H:i'); ?></span>
			<span class="today-timer" data-countdown-target="<?php echo $today_server_save_timestamp; ?>"><?php echo gmdate('H:i:s', max(0, $today_server_save_timestamp - time())); ?></span>
		</div>
	</div>
</div>
