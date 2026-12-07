<?php
require_once 'engine/init.php';
include 'layout/overall/header.php';

function killers_load_cached($cacheName, $loader) {
	$cache = new Cache('engine/cache/' . $cacheName);
	if (!$cache->hasExpired()) {
		return $cache->load();
	}
	$loadedRows = $loader();
	if ($loadedRows !== false) {
		$cache->setContent($loadedRows);
		$cache->save();
	}
	return $loadedRows;
}

$top_killers = killers_load_cached('killers', 'fetchMurders');
$top_victims = killers_load_cached('victims', 'fetchLoosers');
$latest_player_kills = killers_load_cached('lastkillers', function () {
	return mysql_select_multi("SELECT `p`.`name` AS `victim`, `d`.`killed_by` AS `killed_by`, `d`.`time` AS `time` FROM `player_deaths` AS `d` INNER JOIN `players` AS `p` ON `d`.`player_id` = `p`.`id` WHERE `d`.`is_player` = '1' ORDER BY `time` DESC LIMIT 20;");
});

echo render_page_header('fa-crosshairs', 'Comunidade', 'Matadores', 'Quem mais matou, quem mais morreu e as últimas mortes entre jogadores.');

if (empty($top_killers) && empty($latest_player_kills)) {
	echo '<p class="page-empty">Nenhuma morte entre jogadores ainda.</p>';
	include 'layout/overall/footer.php';
	exit();
}
?>
<div class="page-columns">
	<div>
		<h2 class="page-section-title">Maiores matadores</h2>
		<table class="page-table">
			<thead><tr><th>Nome</th><th>Mortes causadas</th></tr></thead>
			<tbody>
				<?php foreach ($top_killers ?: array() as $top_killer): ?>
					<tr>
						<td><a href="characterprofile.php?name=<?php echo urlencode($top_killer['killed_by']); ?>"><?php echo htmlspecialchars($top_killer['killed_by']); ?></a></td>
						<td><?php echo (int) $top_killer['kills']; ?></td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
	</div>
	<div>
		<h2 class="page-section-title">Maiores vítimas</h2>
		<table class="page-table">
			<thead><tr><th>Nome</th><th>Mortes</th></tr></thead>
			<tbody>
				<?php foreach ($top_victims ?: array() as $top_victim): ?>
					<tr>
						<td><a href="characterprofile.php?name=<?php echo urlencode($top_victim['name']); ?>"><?php echo htmlspecialchars($top_victim['name']); ?></a></td>
						<td><?php echo (int) $top_victim['Deaths']; ?></td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
	</div>
</div>

<h2 class="page-section-title">Últimas mortes entre jogadores</h2>
<table class="page-table">
	<thead><tr><th>Matador</th><th>Quando</th><th>Vítima</th></tr></thead>
	<tbody>
		<?php foreach ($latest_player_kills ?: array() as $latest_player_kill): ?>
			<tr>
				<td><a href="characterprofile.php?name=<?php echo urlencode($latest_player_kill['killed_by']); ?>"><?php echo htmlspecialchars($latest_player_kill['killed_by']); ?></a></td>
				<td><?php echo getClock($latest_player_kill['time'], true); ?></td>
				<td><a href="characterprofile.php?name=<?php echo urlencode($latest_player_kill['victim']); ?>"><?php echo htmlspecialchars($latest_player_kill['victim']); ?></a></td>
			</tr>
		<?php endforeach; ?>
	</tbody>
</table>
<?php include 'layout/overall/footer.php'; ?>
