<?php require_once '../../module.php';
require_once '../../launcher_support.php';

$response['version']['module'] = 1;

const LATEST_NEWS_CACHE_SECONDS = 300;
const LATEST_NEWS_SUMMARY_LENGTH = 160;

function strip_news_markup($news_text) {
	$text_without_bbcode = preg_replace('/\[[^\]]*\]/', ' ', $news_text);
	$plain_text = html_entity_decode(strip_tags($text_without_bbcode), ENT_QUOTES, 'UTF-8');
	return trim(preg_replace('/\s+/u', ' ', $plain_text));
}

function summarize_news_text($news_text) {
	$plain_text = strip_news_markup($news_text);

	if (mb_strlen($plain_text, 'UTF-8') <= LATEST_NEWS_SUMMARY_LENGTH) {
		return $plain_text;
	}

	return rtrim(mb_substr($plain_text, 0, LATEST_NEWS_SUMMARY_LENGTH, 'UTF-8')) . '…';
}

function load_latest_news_post() {
	$latest_news = mysql_select_single("SELECT `title`, `text`, `date` FROM `znote_news` ORDER BY `id` DESC LIMIT 1;");

	if ($latest_news === false) {
		return null;
	}

	return array(
		'title' => strip_news_markup($latest_news['title']),
		'summary' => summarize_news_text($latest_news['text']),
		'date' => date('Y-m-d', (int) $latest_news['date'])
	);
}

function load_latest_site_update() {
	$site_updates = include $GLOBALS['filepath'] . 'engine/data/site_updates.php';

	if (!is_array($site_updates) || empty($site_updates)) {
		return null;
	}

	$latest_site_update = $site_updates[0];

	return array(
		'title' => $latest_site_update['title'],
		'summary' => summarize_news_text(implode(' ', $latest_site_update['items'])),
		'date' => $latest_site_update['date']
	);
}

function pick_most_recent_entry($first_entry, $second_entry) {
	if ($first_entry === null) {
		return $second_entry;
	}

	if ($second_entry === null) {
		return $first_entry;
	}

	return strcmp($first_entry['date'], $second_entry['date']) >= 0 ? $first_entry : $second_entry;
}

function load_latest_news_for_launcher() {
	return array('news' => pick_most_recent_entry(load_latest_site_update(), load_latest_news_post()));
}

$response['data'] = loadCachedLauncherData('launcherLatestNews', LATEST_NEWS_CACHE_SECONDS, 'load_latest_news_for_launcher');

sendLauncherResponse($response);
?>
