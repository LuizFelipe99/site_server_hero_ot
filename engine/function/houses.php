<?php

const HOUSES_CACHE_SECONDS = 300;
const HOUSES_SORT_COLUMNS = array('name' => 'Nome', 'size' => 'Tamanho', 'beds' => 'Camas', 'rent' => 'Aluguel');
const HOUSES_SORT_DIRECTIONS = array('asc' => 'Crescente', 'desc' => 'Decrescente');

function houses_list_towns_with_houses() {
	$cache = new Cache('engine/cache/houses-towns');
	if (!$cache->hasExpired()) {
		return $cache->load();
	}

	$townRows = mysql_select_multi("SELECT `town_id`, COUNT(`id`) AS `house_count` FROM `houses` GROUP BY `town_id` ORDER BY `town_id` ASC;");
	$configuredTowns = config('towns');
	$townsWithHouses = array();
	foreach ($townRows ?: array() as $townRow) {
		$townId = (int) $townRow['town_id'];
		$townsWithHouses[$townId] = array(
			'name' => isset($configuredTowns[$townId]) ? $configuredTowns[$townId] : 'Cidade ' . $townId,
			'houseCount' => (int) $townRow['house_count'],
		);
	}

	$cache->setContent($townsWithHouses);
	$cache->save();
	return $townsWithHouses;
}

function houses_resolve_town_id($requestedTownId, $townsWithHouses) {
	if (isset($townsWithHouses[$requestedTownId])) {
		return $requestedTownId;
	}
	$defaultTownId = (int) config('houseConfig')['HouseListDefaultTown'];
	if (isset($townsWithHouses[$defaultTownId])) {
		return $defaultTownId;
	}
	$townIds = array_keys($townsWithHouses);
	return empty($townIds) ? 0 : $townIds[0];
}

function houses_load_by_town($townId, $sortColumn, $sortDirection) {
	if (!isset(HOUSES_SORT_COLUMNS[$sortColumn])) {
		$sortColumn = 'name';
	}
	if (!isset(HOUSES_SORT_DIRECTIONS[$sortDirection])) {
		$sortDirection = 'asc';
	}

	$townId = (int) $townId;
	$cache = new Cache("engine/cache/houses-town-{$townId}-{$sortColumn}-{$sortDirection}");
	if (!$cache->hasExpired()) {
		return $cache->load();
	}

	$houses = mysql_select_multi("
		SELECT `houses`.`id`, `houses`.`name`, `houses`.`size`, `houses`.`beds`, `houses`.`rent`, `houses`.`owner`,
			`houses`.`bidder`, `houses`.`highest_bid`, `houses`.`bid_end_date`, `players`.`name` AS `owner_name`
		FROM `houses`
		LEFT JOIN `players` ON `players`.`id` = `houses`.`owner`
		WHERE `houses`.`town_id` = {$townId}
		ORDER BY `houses`.`{$sortColumn}` {$sortDirection}, `houses`.`id` ASC;
	");
	$houses = $houses ?: array();

	$cache->setContent($houses);
	$cache->save();
	return $houses;
}

function house_load($houseId) {
	$houseId = (int) $houseId;
	if ($houseId <= 0) {
		return false;
	}

	return mysql_select_single("
		SELECT `houses`.`id`, `houses`.`name`, `houses`.`town_id`, `houses`.`size`, `houses`.`beds`, `houses`.`rent`,
			`houses`.`owner`, `houses`.`paid`, `houses`.`bidder`, `houses`.`bidder_name`, `houses`.`highest_bid`, `houses`.`bid_end_date`,
			`players`.`name` AS `owner_name`
		FROM `houses`
		LEFT JOIN `players` ON `players`.`id` = `houses`.`owner`
		WHERE `houses`.`id` = {$houseId}
		LIMIT 1;
	");
}

function house_is_on_auction($house) {
	return (int) $house['owner'] === 0 && (int) $house['bidder'] > 0 && (int) $house['bid_end_date'] > time();
}

function house_describe_status($house) {
	if ((int) $house['owner'] > 0) {
		return 'owned';
	}
	if (house_is_on_auction($house)) {
		return 'auction';
	}
	return 'available';
}

function house_format_gold($amount) {
	return number_format((int) $amount, 0, ',', '.') . ' gp';
}
