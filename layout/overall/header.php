<?php
	require_once 'layout/layout_config.php';
	$launch_seconds = (strtotime($countDown) - time());
	$delay_hide = $launch_seconds + $countDown_hide;
	$current_page_name = isset($page_filename) ? $page_filename : '';
	$is_home_page = ($current_page_name === '' || $current_page_name === 'index');
	$players_online_count = user_count_online();

?>
<!DOCTYPE html>
<html lang="pt-BR" dir="ltr">
	<head>
		<meta charset="utf-8">
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<title><?php echo $config['site_title']; ?></title>
		<link rel="icon" href="layout/img/favicon.ico?v=3">
		<link rel="apple-touch-icon" href="layout/img/apple-touch-icon.png?v=1">
		<meta name="theme-color" content="#0b0a0a">

		<link rel="preconnect" href="https://fonts.googleapis.com">
		<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
		<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;600;700;800&family=Inter:wght@400;500;600&display=swap">
		<link rel="stylesheet" href="layout/css/style.css?aio=14">
		<link rel="stylesheet" href="layout/fontawesome/css/font-awesome.min.css?aio=1">
		<link rel="stylesheet" href="layout/css/resp.css?aio=5">

		<script src="layout/js/jquery.js" charset="utf-8"></script>

		<?php if ($delay_hide > 0): ?>
			<script src="layout/js/countdown.js" charset="utf-8"></script>
		<?php endif; ?>

		<script type="text/javascript">
			$(document).ready(function(){
				<?php if ($delay_hide > 0): ?>
					countDown("countDownTimer", <?php echo $launch_seconds; ?>, "<?php echo $countDown_complete; ?>");
				<?php endif; ?>

				$('.loginBtn').click(function(){
					$('.loginContainer input:first-of-type').focus();
				});
				$('#accountLink').click(function(e) {
					if (this.href.indexOf('#') >= 0) {
						$('.loginContainer input:first-of-type').focus();
					}
				});
			});
		</script>
	</head>
	<body<?php if (strlen($current_page_name) > 0) echo " class='page_{$current_page_name}'"; ?>>
		<?php include 'layout/menu.php'; ?>

		<header class="hero<?php if (!$is_home_page) echo ' hero-compact'; ?>">
			<div class="hero-backdrop"></div>
			<div class="hero-content">
				<div class="hero-main">
					<h1 class="hero-brand">
						<img class="hero-emblem" src="layout/img/noxum-emblem.webp?v=1" alt="" width="512" height="508">
						<span class="hero-wordmark"><?php echo $layout_server_wordmark; ?><small class="hero-wordmark-suffix"><?php echo $layout_server_wordmark_suffix; ?></small></span>
					</h1>
					<?php if ($is_home_page): ?>
						<p class="hero-tagline"><?php echo $layout_server_tagline; ?></p>
						<div class="hero-actions">
							<a class="button-play" href="downloads.php"><i class="fa fa-play"></i> Jogar agora</a>
							<a class="button-ghost" href="register.php"><i class="fa fa-user-plus"></i> Criar conta</a>
							<a class="button-discord" href="<?php echo htmlspecialchars($layout_discord_url); ?>" target="_blank" rel="noopener noreferrer"><?php echo render_discord_icon(); ?> Entrar no Discord</a>
						</div>
					<?php endif; ?>
				</div>
				<?php if ($is_home_page): ?>
					<figure class="hero-trailer">
						<video class="hero-trailer-video" autoplay muted loop playsinline preload="metadata" poster="layout/video/noxum-arena-poster.webp?v=1" data-trailer-video>
							<source src="layout/video/noxum-arena.mp4?v=1" type="video/mp4">
						</video>
						<button type="button" class="hero-trailer-sound" data-trailer-sound aria-pressed="false"><i class="fa fa-volume-off"></i> <span>Ativar som</span></button>
						<figcaption class="hero-trailer-caption"><span>Novo</span> Arena de Bosses</figcaption>
					</figure>
				<?php endif; ?>
			</div>
		</header>

		<div class="main">
			<div class="well feedContainer preventCollapse">
				<?php if ($delay_hide > 0): ?>
					<div class="well topPane preventCollapse">
						<div class="well pull-left">
							<div id="countDownTimer" data-date="<?=$countDown?>"></div>
						</div>
					</div>
				<?php endif; ?>
				<div class="pull-left leftPane">
