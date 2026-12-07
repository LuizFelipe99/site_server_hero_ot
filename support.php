<?php
require_once 'engine/init.php';
include 'layout/overall/header.php';

$cache = new Cache('engine/cache/support');
if ($cache->hasExpired()) {
	$staff_members = support_list();
	$staff_by_group = array();
	foreach ($config['ingame_positions'] as $group_id => $group_name) {
		foreach ($staff_members ?: array() as $staff_member) {
			if ((int) $staff_member['group_id'] === (int) $group_id && $staff_member['name'] !== $config['website_char']) {
				$staff_by_group[$group_name][] = $staff_member;
			}
		}
	}
	$cache->setContent($staff_by_group);
	$cache->save();
} else {
	$staff_by_group = $cache->load();
}

echo render_page_header('fa-life-ring', 'Suporte', 'Equipe no jogo', 'Quem da equipe pode te ajudar dentro do jogo. Para dúvidas e problemas, chame no Discord.');

if (empty($staff_by_group)) {
	echo '<p class="page-empty">Nenhum membro da equipe cadastrado.</p>';
	include 'layout/overall/footer.php';
	exit();
}
?>
<table id="supportTable" class="page-table">
	<thead>
		<tr>
			<th>Cargo</th>
			<th>Nome</th>
			<th>Status</th>
		</tr>
	</thead>
	<tbody>
		<?php foreach (array_reverse($staff_by_group) as $group_name => $group_members): ?>
			<?php foreach ($group_members as $group_member): ?>
				<tr>
					<td><?php echo htmlspecialchars($group_name); ?></td>
					<td><a href="characterprofile.php?name=<?php echo urlencode($group_member['name']); ?>"><?php echo htmlspecialchars($group_member['name']); ?></a></td>
					<td><?php echo online_id_to_name($group_member['online']); ?></td>
				</tr>
			<?php endforeach; ?>
		<?php endforeach; ?>
	</tbody>
</table>
<?php include 'layout/overall/footer.php'; ?>
