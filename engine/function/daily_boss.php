<?php

const DAILY_BOSS_SCHEDULE_RELATIVE_PATH = '/data/json/dailyboss/schedule.json';
const DAILY_BOSS_DEFAULT_COLOR = '#c0392b';
const DAILY_BOSS_WEEKDAY_KEYS = array('sunday', 'monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday');
const DAILY_BOSS_WEEKDAY_LABELS = array('Dom', 'Seg', 'Ter', 'Qua', 'Qui', 'Sex', 'Sáb');

function daily_boss_load_schedule() {
	static $loaded_schedule = null;
	if ($loaded_schedule !== null) {
		return $loaded_schedule;
	}

	$loaded_schedule = false;
	$server_path = config('server_path');
	if (empty($server_path)) {
		return $loaded_schedule;
	}

	$schedule_file_path = rtrim($server_path, '/\\') . DAILY_BOSS_SCHEDULE_RELATIVE_PATH;
	if (!is_readable($schedule_file_path)) {
		return $loaded_schedule;
	}

	$decoded_schedule = json_decode(file_get_contents($schedule_file_path), true);
	if (!is_array($decoded_schedule) || !isset($decoded_schedule['bossesByWeekday']) || !is_array($decoded_schedule['bossesByWeekday'])) {
		return $loaded_schedule;
	}

	$loaded_schedule = $decoded_schedule;
	return $loaded_schedule;
}

function daily_boss_format_time($hour, $minute) {
	return sprintf('%02d:%02d', (int) $hour, (int) $minute);
}

function daily_boss_open_time($schedule) {
	return daily_boss_format_time($schedule['openHour'], $schedule['openMinute']);
}

function daily_boss_spawn_time($schedule) {
	$spawn_minute_of_day = (int) $schedule['openHour'] * 60 + (int) $schedule['openMinute'] + (int) $schedule['bossSpawnDelayMinutes'];
	return daily_boss_format_time(intdiv($spawn_minute_of_day, 60) % 24, $spawn_minute_of_day % 60);
}

function daily_boss_describe($schedule, $boss_name) {
	$boss_details = isset($schedule['bosses'][$boss_name]) && is_array($schedule['bosses'][$boss_name]) ? $schedule['bosses'][$boss_name] : array();
	return array(
		'name' => $boss_name,
		'title' => isset($boss_details['title']) ? $boss_details['title'] : '',
		'color' => isset($boss_details['color']) ? $boss_details['color'] : DAILY_BOSS_DEFAULT_COLOR,
	);
}

function daily_boss_for_date(DateTime $date) {
	$schedule = daily_boss_load_schedule();
	if ($schedule === false) {
		return null;
	}

	$weekday_key = DAILY_BOSS_WEEKDAY_KEYS[(int) $date->format('w')];
	if (empty($schedule['bossesByWeekday'][$weekday_key])) {
		return null;
	}

	return daily_boss_describe($schedule, $schedule['bossesByWeekday'][$weekday_key]);
}

function daily_boss_weekly_rotation() {
	$schedule = daily_boss_load_schedule();
	if ($schedule === false) {
		return array();
	}

	$rotation_by_boss = array();
	foreach (DAILY_BOSS_WEEKDAY_KEYS as $weekday_index => $weekday_key) {
		if (empty($schedule['bossesByWeekday'][$weekday_key])) {
			continue;
		}
		$boss_name = $schedule['bossesByWeekday'][$weekday_key];
		if (!isset($rotation_by_boss[$boss_name])) {
			$rotation_by_boss[$boss_name] = daily_boss_describe($schedule, $boss_name) + array('weekdays' => array());
		}
		$rotation_by_boss[$boss_name]['weekdays'][] = $weekday_index;
	}

	return array_values($rotation_by_boss);
}

function daily_boss_describe_weekdays($weekday_indexes) {
	$weekday_labels = array_map(function ($weekday_index) {
		return DAILY_BOSS_WEEKDAY_LABELS[$weekday_index];
	}, $weekday_indexes);

	if (count($weekday_labels) <= 1) {
		return implode('', $weekday_labels);
	}

	$last_label = array_pop($weekday_labels);
	return implode(', ', $weekday_labels) . ' e ' . $last_label;
}

function daily_boss_summary() {
	$schedule = daily_boss_load_schedule();
	if ($schedule === false) {
		return null;
	}

	return array(
		'openTime' => daily_boss_open_time($schedule),
		'spawnTime' => daily_boss_spawn_time($schedule),
		'rotation' => daily_boss_weekly_rotation(),
	);
}

function daily_boss_upcoming_days($day_count) {
	$upcoming_days = array();
	$current_day = new DateTime('today', home_timezone());
	for ($day_offset = 0; $day_offset < $day_count; $day_offset++) {
		$upcoming_days[] = array(
			'weekday' => DAILY_BOSS_WEEKDAY_LABELS[(int) $current_day->format('w')],
			'date' => $current_day->format('d/m'),
			'isToday' => $day_offset === 0,
			'boss' => daily_boss_for_date($current_day),
		);
		$current_day = (clone $current_day)->modify('+1 day');
	}
	return $upcoming_days;
}
