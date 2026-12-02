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

function load_latest_news_for_launcher() {
	$latest_news = mysql_select_single("SELECT `title`, `text`, `date` FROM `znote_news` ORDER BY `id` DESC LIMIT 1;");

	if ($latest_news === false) {
		return array('news' => null);
	}

	return array('news' => array(
		'title' => strip_news_markup($latest_news['title']),
		'summary' => summarize_news_text($latest_news['text']),
		'date' => date('Y-m-d', (int) $latest_news['date'])
	));
}

$response['data'] = loadCachedLauncherData('launcherLatestNews', LATEST_NEWS_CACHE_SECONDS, 'load_latest_news_for_launcher');

sendLauncherResponse($response);
?>
