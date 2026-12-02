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

const LATEST_NEWS_ENTRY_LIMIT = 3;

function describe_news_post($news_post) {
	return array(
		'title' => strip_news_markup($news_post['title']),
		'summary' => summarize_news_text($news_post['text']),
		'date' => date('Y-m-d', (int) $news_post['date'])
	);
}

function describe_site_update($site_update) {
	return array(
		'title' => $site_update['title'],
		'summary' => summarize_news_text(implode(' ', $site_update['items'])),
		'date' => $site_update['date']
	);
}

function load_recent_news_posts() {
	$news_posts = mysql_select_multi("SELECT `title`, `text`, `date` FROM `znote_news` ORDER BY `id` DESC LIMIT " . LATEST_NEWS_ENTRY_LIMIT . ";");

	if (empty($news_posts)) {
		return array();
	}

	return array_map('describe_news_post', $news_posts);
}

function load_recent_site_updates() {
	$site_updates = include $GLOBALS['filepath'] . 'engine/data/site_updates.php';

	if (!is_array($site_updates)) {
		return array();
	}

	return array_map('describe_site_update', array_slice($site_updates, 0, LATEST_NEWS_ENTRY_LIMIT));
}

function compare_entries_newest_first($first_entry, $second_entry) {
	return strcmp($second_entry['date'], $first_entry['date']);
}

function load_latest_news_for_launcher() {
	$recent_entries = array_merge(load_recent_site_updates(), load_recent_news_posts());
	usort($recent_entries, 'compare_entries_newest_first');
	$latest_entries = array_slice($recent_entries, 0, LATEST_NEWS_ENTRY_LIMIT);

	return array(
		'news' => empty($latest_entries) ? null : $latest_entries[0],
		'items' => $latest_entries
	);
}

$response['data'] = loadCachedLauncherData('launcherLatestNews', LATEST_NEWS_CACHE_SECONDS, 'load_latest_news_for_launcher');

sendLauncherResponse($response);
?>
