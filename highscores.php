<?php require_once 'engine/init.php'; include 'layout/overall/header.php';

if ($config['log_ip']) {
	znote_visitor_insert_detailed_data(3);
}

// Fetch highscore type
$type = (isset($_GET['type'])) ? (int)getValue($_GET['type']) : 7;
if ($type > 9) $type = 7;

// Fetch highscore vocation
$configVocations = $config['vocations'];
//$debug['configVocations'] = $configVocations;

$vocationIds = array_keys($configVocations);

$vocation = 'all';
if (isset($_GET['vocation']) && is_numeric($_GET['vocation'])) {
	$vocation = (int)$_GET['vocation'];
	if (!in_array($vocation, $vocationIds)) {
		$vocation = "all";
	}
}

// Fetch highscore page
$page = getValue(@$_GET['page']);
if (!$page || $page == 0) $page = 1;
else $page = (int)$page;

$highscore = $config['highscore'];
$loadFlags = ($config['country_flags']['enabled'] && $config['country_flags']['highscores']) ? true : false;
$loadOutfits = ($config['show_outfits']['highscores']) ? true : false;

$rows = $highscore['rows'];
$rowsPerPage = $highscore['rowsPerPage'];

function skillName($type) {
	$types = array(
		1 => "Clava",
		2 => "Espada",
		3 => "Machado",
		4 => "Distância",
		5 => "Escudo",
		6 => "Pesca",
		7 => "Experiência",
		8 => "Magic Level",
		9 => "Punho",
	);
	return $types[(int)$type];
}

function pageCheck($index, $page, $rowPerPage) {
	return ($index < ($page * $rowPerPage) && $index >= ($page * $rowPerPage) - $rowPerPage) ? true : false;
}

$cache = new Cache('engine/cache/highscores');
if ($cache->hasExpired()) {
	$vocGroups = fetchAllScores($rows, $config['ServerEngine'], $highscore['ignoreGroupId'], $configVocations, $vocation, $loadFlags, $loadOutfits);
	$cache->setContent($vocGroups);
	$cache->save();
} else {
	$vocGroups = $cache->load();
}

if ($vocGroups) {
	$vocGroup = (is_array($vocGroups[$vocation])) ? $vocGroups[$vocation] : $vocGroups[$vocGroups[$vocation]];
	?>

	<?php echo render_page_header('fa-trophy', 'Highscores', 'Ranking de ' . skillName($type), ($vocation === 'all') ? 'Todas as vocações' : vocation_id_to_name($vocation)); ?>

	<form action="" method="GET" class="page-filters">

		<select name="type">
			<option value="7" <?php if ($type == 7) echo "selected"; ?>>Experiência</option>
			<option value="8" <?php if ($type == 8) echo "selected"; ?>>Magic Level</option>
			<option value="5" <?php if ($type == 5) echo "selected"; ?>>Escudo</option>
			<option value="2" <?php if ($type == 2) echo "selected"; ?>>Espada</option>
			<option value="1" <?php if ($type == 1) echo "selected"; ?>>Clava</option>
			<option value="3" <?php if ($type == 3) echo "selected"; ?>>Machado</option>
			<option value="4" <?php if ($type == 4) echo "selected"; ?>>Distância</option>
			<option value="6" <?php if ($type == 6) echo "selected"; ?>>Pesca</option>
			<option value="9" <?php if ($type == 9) echo "selected"; ?>>Punho</option>
		</select>

		<select name="vocation">
			<option value="all" <?php if (!is_int($vocation)) echo "selected"; ?>>Todas as vocações</option>
			<?php
			foreach ($configVocations as $v_id => $v_data) {
				if ($v_data['fromVoc'] === false) {
					$selected = (is_int($vocation) && $vocation == $v_id) ? " selected $vocation = $v_id" : "";
					echo '<option value="'. $v_id .'"'. $selected .'>'. $v_data['name'] .'</option>';
				}
			}
			?>
		</select>

		<select name="page">
			<?php
			$pages = ($vocGroup[$type] !== false) ? ceil(min(($highscore['rows'] / $highscore['rowsPerPage']), (count($vocGroup[$type]) / $highscore['rowsPerPage']))) : 1;
			for ($i = 0; $i < $pages; $i++) {
				$x = $i + 1;
				if ($x == $page) echo "<option value='".$x."' selected>Página ".$x."</option>";
				else echo "<option value='".$x."'>Página ".$x."</option>";
			}
			?>
		</select>

		<button type="submit" class="button-play"><i class="fa fa-search"></i> Ver ranking</button>
	</form>

	<table id="highscoresTable" class="page-table">

		<tr class="yellow">
			<?php if ($loadOutfits) echo "<td>Outfit</td>"; ?>
			<td>#</td>
			<td>Nome</td>
			<td>Vocação</td>
			<td><?php echo $type === 7 ? 'Level' : 'Nível'; ?></td>
			<?php if ($type === 7) echo "<td>Experiência</td>"; ?>
		</tr>

		<?php
		if ($vocGroup[$type] === false) {
			?>
			<tr>
				<td colspan="5">Ainda não há ninguém neste ranking.</td>
			</tr>
			<?php
		} else {
			for ($i = 0; $i < count($vocGroup[$type]); $i++) {
				if (pageCheck($i, $page, $rowsPerPage)) {
					$flag = ($loadFlags === true && strlen($vocGroup[$type][$i]['flag']) > 1) ? '<img src="' . $config['country_flags']['server'] . '/' . $vocGroup[$type][$i]['flag'] . '.png">  ' : '';
					?>
					<tr>
						<?php if ($loadOutfits): ?>
							<td class="outfitColumn"><img src="<?php echo $config['show_outfits']['imageServer']; ?>?id=<?php echo $vocGroup[$type][$i]['type']; ?>&addons=<?php echo $vocGroup[$type][$i]['addons']; ?>&head=<?php echo $vocGroup[$type][$i]['head']; ?>&body=<?php echo $vocGroup[$type][$i]['body']; ?>&legs=<?php echo $vocGroup[$type][$i]['legs']; ?>&feet=<?php echo $vocGroup[$type][$i]['feet']; ?>" alt="img"></td>
						<?php endif; ?>
						<td><?php echo $i+1; ?></td>
						<td><?php echo $flag; ?><a href="characterprofile.php?name=<?php echo $vocGroup[$type][$i]['name']; ?>"><?php echo $vocGroup[$type][$i]['name']; ?></a></td>
						<td><?php echo vocation_id_to_name($vocGroup[$type][$i]['vocation']); ?></td>
						<td><?php echo $vocGroup[$type][$i]['value']; ?></td>
						<?php if ($type === 7) echo "<td>". number_format((int) $vocGroup[$type][$i]['experience'], 0, ',', '.') ."</td>"; ?>
					</tr>
					<?php
				}
			}
		}
		?>
	</table>
	<?php
}
include 'layout/overall/footer.php'; ?>
