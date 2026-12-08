<?php require_once '../../module.php';
require_once '../../launcher_support.php';
require_once $filepath . 'engine/function/server_events.php';
require_once $filepath . 'engine/function/server_info.php';
require_once $filepath . 'engine/function/home.php';
require_once $filepath . 'engine/function/daily_boss.php';

$response['version']['module'] = 1;

const SERVER_CALENDAR_CACHE_SECONDS = 300;

function describe_calendar_event_for_launcher($server_event) {
	return array(
		'name' => $server_event['name'],
		'description' => $server_event['description'],
		'startDate' => $server_event['startDate']->format(SERVER_EVENT_API_DATE_FORMAT),
		'endDate' => $server_event['endDate']->format(SERVER_EVENT_API_DATE_FORMAT),
		'color' => $server_event['color']
	);
}

function describe_daily_boss_for_launcher() {
	$daily_boss_summary = daily_boss_summary();
	if ($daily_boss_summary === null) {
		return null;
	}

	return array(
		'openTime' => $daily_boss_summary['openTime'],
		'spawnTime' => $daily_boss_summary['spawnTime'],
		'rotation' => array_map(function ($rotation_entry) {
			return array(
				'name' => $rotation_entry['name'],
				'title' => $rotation_entry['title'],
				'color' => $rotation_entry['color'],
				'weekdays' => $rotation_entry['weekdays']
			);
		}, $daily_boss_summary['rotation'])
	);
}

function load_server_calendar_for_launcher() {
	$calendar_month = home_build_calendar_month();

	return array(
		'serverSaveTime' => home_next_server_save()->format('H:i'),
		'events' => array_map('describe_calendar_event_for_launcher', $calendar_month['events']),
		'dailyBoss' => describe_daily_boss_for_launcher()
	);
}

$response['data'] = loadCachedLauncherData('launcherServerCalendar', SERVER_CALENDAR_CACHE_SECONDS, 'load_server_calendar_for_launcher');

sendLauncherResponse($response);
?>
