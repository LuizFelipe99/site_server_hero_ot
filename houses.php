<?php
require_once 'engine/init.php';
include 'layout/overall/header.php';

if ($config['log_ip']) {
	znote_visitor_insert_detailed_data(3);
}

$towns_with_houses = houses_list_towns_with_houses();
$selected_town_id = houses_resolve_town_id(isset($_GET['id']) ? (int) $_GET['id'] : 0, $towns_with_houses);
$selected_sort_column = isset($_GET['order']) && isset(HOUSES_SORT_COLUMNS[$_GET['order']]) ? $_GET['order'] : 'name';
$selected_sort_direction = isset($_GET['type']) && isset(HOUSES_SORT_DIRECTIONS[$_GET['type']]) ? $_GET['type'] : 'asc';
$town_houses = $selected_town_id > 0 ? houses_load_by_town($selected_town_id, $selected_sort_column, $selected_sort_direction) : array();
$house_status_labels = array('owned' => 'Ocupada', 'auction' => 'Em leilão', 'available' => 'Disponível');

echo render_page_header('fa-home', 'Casas', 'Casas do Noxum', 'Veja quem mora em cada cidade e quais casas estão livres. O leilão é feito dentro do jogo, pelo Cyclopedia.');
?>
<form action="houses.php" method="get" class="page-filters">
	<label>
		<span>Cidade</span>
		<select name="id">
			<?php foreach ($towns_with_houses as $town_id => $town): ?>
				<option value="<?php echo $town_id; ?>"<?php if ($town_id === $selected_town_id) echo ' selected'; ?>><?php echo htmlspecialchars($town['name']); ?> (<?php echo $town['houseCount']; ?>)</option>
			<?php endforeach; ?>
		</select>
	</label>
	<label>
		<span>Ordenar por</span>
		<select name="order">
			<?php foreach (HOUSES_SORT_COLUMNS as $sort_column => $sort_label): ?>
				<option value="<?php echo $sort_column; ?>"<?php if ($sort_column === $selected_sort_column) echo ' selected'; ?>><?php echo $sort_label; ?></option>
			<?php endforeach; ?>
		</select>
	</label>
	<label>
		<span>Ordem</span>
		<select name="type">
			<?php foreach (HOUSES_SORT_DIRECTIONS as $sort_direction => $direction_label): ?>
				<option value="<?php echo $sort_direction; ?>"<?php if ($sort_direction === $selected_sort_direction) echo ' selected'; ?>><?php echo $direction_label; ?></option>
			<?php endforeach; ?>
		</select>
	</label>
	<button type="submit" class="button-play"><i class="fa fa-search"></i> Ver casas</button>
</form>

<?php if (empty($town_houses)): ?>
	<p class="page-empty">Nenhuma casa encontrada nesta cidade.</p>
<?php else: ?>
	<table class="page-table">
		<thead>
			<tr>
				<th>Casa</th>
				<th>Tamanho</th>
				<th>Camas</th>
				<th>Aluguel</th>
				<th>Situação</th>
			</tr>
		</thead>
		<tbody>
			<?php foreach ($town_houses as $town_house): ?>
				<?php $house_status = house_describe_status($town_house); ?>
				<tr>
					<td><a href="house.php?id=<?php echo (int) $town_house['id']; ?>"><?php echo htmlspecialchars($town_house['name']); ?></a></td>
					<td><?php echo (int) $town_house['size']; ?> sqm</td>
					<td><?php echo (int) $town_house['beds']; ?></td>
					<td><?php echo house_format_gold($town_house['rent']); ?></td>
					<td>
						<?php if ($house_status === 'owned' && $town_house['owner_name'] !== null): ?>
							<a href="characterprofile.php?name=<?php echo urlencode($town_house['owner_name']); ?>"><?php echo htmlspecialchars($town_house['owner_name']); ?></a>
						<?php else: ?>
							<span class="house-status house-status-<?php echo $house_status; ?>"><?php echo $house_status_labels[$house_status]; ?></span>
						<?php endif; ?>
					</td>
				</tr>
			<?php endforeach; ?>
		</tbody>
	</table>
<?php endif; ?>
<?php include 'layout/overall/footer.php'; ?>
