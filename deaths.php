<?php
require_once 'engine/init.php';
include 'layout/overall/header.php';

$cache = new Cache('engine/cache/deaths');
if ($cache->hasExpired()) {
	$latest_deaths = fetchLatestDeaths();
	$cache->setContent($latest_deaths);
	$cache->save();
} else {
	$latest_deaths = $cache->load();
}

echo render_page_header('fa-bolt', 'Comunidade', 'Mortes recentes', 'As últimas mortes do servidor, para monstros e para outros jogadores.');

if (empty($latest_deaths)) {
	echo '<p class="page-empty">Nenhuma morte registrada ainda.</p>';
	include 'layout/overall/footer.php';
	exit();
}
?>
<table id="deathsTable" class="page-table">
	<thead>
		<tr>
			<th>Vítima</th>
			<th>Quando</th>
			<th>Morto por</th>
		</tr>
	</thead>
	<tbody>
		<?php foreach ($latest_deaths as $latest_death): ?>
			<tr>
				<td><a href="characterprofile.php?name=<?php echo urlencode($latest_death['victim']); ?>"><?php echo htmlspecialchars($latest_death['victim']); ?></a> <span class="page-muted">level <?php echo (int) $latest_death['level']; ?></span></td>
				<td><?php echo getClock($latest_death['time'], true); ?></td>
				<td>
					<?php if ((int) $latest_death['is_player'] === 1): ?>
						<a href="characterprofile.php?name=<?php echo urlencode($latest_death['killed_by']); ?>"><?php echo htmlspecialchars($latest_death['killed_by']); ?></a> <span class="page-tag">Jogador</span>
					<?php else: ?>
						<?php echo htmlspecialchars(ucfirst($latest_death['killed_by'])); ?>
					<?php endif; ?>
				</td>
			</tr>
		<?php endforeach; ?>
	</tbody>
</table>
<?php include 'layout/overall/footer.php'; ?>
