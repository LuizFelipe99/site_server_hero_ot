<?php
require_once 'engine/init.php';
include 'layout/overall/header.php';

if ($config['log_ip']) {
	znote_visitor_insert_detailed_data(3);
}

$house = house_load(isset($_GET['id']) ? (int) $_GET['id'] : 0);

if (!$house) {
	echo render_page_header('fa-home', 'Casas', 'Casa não encontrada', 'Essa casa não existe ou o link está incorreto.');
	echo '<p class="page-empty"><a href="houses.php">Voltar para a lista de casas</a></p>';
	include 'layout/overall/footer.php';
	exit();
}

$house_town_name = isset($config['towns'][(int) $house['town_id']]) ? $config['towns'][(int) $house['town_id']] : 'Cidade ' . (int) $house['town_id'];
$house_status = house_describe_status($house);

echo render_page_header('fa-home', htmlspecialchars($house_town_name), htmlspecialchars($house['name']));
?>
<div class="page-card">
	<dl class="page-details">
		<dt>Cidade</dt>
		<dd><a href="houses.php?id=<?php echo (int) $house['town_id']; ?>"><?php echo htmlspecialchars($house_town_name); ?></a></dd>
		<dt>Tamanho</dt>
		<dd><?php echo (int) $house['size']; ?> sqm</dd>
		<dt>Camas</dt>
		<dd><?php echo (int) $house['beds']; ?></dd>
		<dt>Aluguel</dt>
		<dd><?php echo house_format_gold($house['rent']); ?></dd>
		<dt>Situação</dt>
		<dd>
			<?php if ($house_status === 'owned' && $house['owner_name'] !== null): ?>
				Casa de <a href="characterprofile.php?name=<?php echo urlencode($house['owner_name']); ?>"><?php echo htmlspecialchars($house['owner_name']); ?></a>
			<?php elseif ($house_status === 'auction'): ?>
				Em leilão. Maior lance: <?php echo house_format_gold($house['highest_bid']); ?> de <?php echo htmlspecialchars($house['bidder_name']); ?>, termina em <?php echo date('d/m/Y \à\s H:i', (int) $house['bid_end_date']); ?>.
			<?php else: ?>
				Disponível
			<?php endif; ?>
		</dd>
	</dl>
	<?php if ($house_status !== 'owned'): ?>
		<p class="page-note"><i class="fa fa-info-circle"></i> Para dar lance, abra o <b>Cyclopedia</b> dentro do jogo, na aba <b>Houses</b>.</p>
	<?php endif; ?>
</div>
<?php include 'layout/overall/footer.php'; ?>
