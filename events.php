<?php require_once 'engine/init.php'; include 'layout/overall/header.php';

const UPCOMING_EVENTS_LIMIT = 6;
const DAILY_BOSS_DAYS_SHOWN = 7;
const EVENT_DISPLAY_DATE_FORMAT = 'd/m';

function count_server_event_remaining_days($server_event) {
	$today = new DateTime('today');
	return (int) $today->diff($server_event['endDate'])->days + 1;
}

function describe_server_event_remaining_time($server_event) {
	$remaining_days = count_server_event_remaining_days($server_event);

	if ($remaining_days <= 1) {
		return 'Último dia';
	}

	return 'Faltam ' . $remaining_days . ' dias';
}

function render_server_event_card($server_event, $is_active) {
	$event_period = $is_active
		? 'Até ' . $server_event['endDate']->format(EVENT_DISPLAY_DATE_FORMAT)
		: $server_event['startDate']->format(EVENT_DISPLAY_DATE_FORMAT) . ' a ' . $server_event['endDate']->format(EVENT_DISPLAY_DATE_FORMAT);
	?>
	<article class="event-card<?php echo $is_active ? ' is-active' : ''; ?>" style="--event-color: <?php echo htmlspecialchars($server_event['color']); ?>;">
		<header class="event-card-header">
			<h3><?php echo htmlspecialchars($server_event['name']); ?></h3>
			<?php if ($is_active): ?>
				<span class="event-card-status"><span class="event-card-pulse"></span> <?php echo describe_server_event_remaining_time($server_event); ?></span>
			<?php endif; ?>
		</header>
		<?php if ($server_event['description'] !== ''): ?>
			<p><?php echo htmlspecialchars($server_event['description']); ?></p>
		<?php endif; ?>
		<footer class="event-card-period"><i class="fa fa-calendar"></i> <?php echo $event_period; ?></footer>
	</article>
	<?php
}

$daily_boss_summary = daily_boss_summary();
$daily_boss_days = $daily_boss_summary === null ? array() : daily_boss_upcoming_days(DAILY_BOSS_DAYS_SHOWN);
$active_server_events = list_active_server_events();
$upcoming_server_events = array_slice(list_upcoming_server_events(), 0, UPCOMING_EVENTS_LIMIT);
?>
<section class="events-page">
	<div class="register-hero">
		<span class="register-eyebrow"><i class="fa fa-calendar"></i> Eventos</span>
		<h1>Eventos do Noxum OT</h1>
		<p>O boss diário de cada dia, os bônus que estão valendo agora e os próximos que vêm por aí. Tudo isso também aparece na agenda do launcher.</p>
	</div>

	<?php if ($daily_boss_summary !== null): ?>
		<h2 class="events-section-title">Boss diário</h2>
		<div class="daily-boss-panel">
			<p class="daily-boss-schedule"><i class="fa fa-fire"></i> O portal abre todo dia às <b><?php echo $daily_boss_summary['openTime']; ?></b> e o boss nasce às <b><?php echo $daily_boss_summary['spawnTime']; ?></b>. O portal fecha 30 segundos depois que ele morre. Dentro da arena não há PvP.</p>
			<ol class="daily-boss-week">
				<?php foreach ($daily_boss_days as $daily_boss_day): ?>
					<li class="daily-boss-day<?php if ($daily_boss_day['isToday']) echo ' is-today'; ?>"<?php if ($daily_boss_day['boss'] !== null): ?> style="--boss-color: <?php echo htmlspecialchars($daily_boss_day['boss']['color']); ?>;"<?php endif; ?>>
						<span class="daily-boss-weekday"><?php echo $daily_boss_day['isToday'] ? 'Hoje' : $daily_boss_day['weekday']; ?></span>
						<span class="daily-boss-date"><?php echo $daily_boss_day['date']; ?></span>
						<?php if ($daily_boss_day['boss'] !== null): ?>
							<span class="daily-boss-name"><?php echo htmlspecialchars($daily_boss_day['boss']['name']); ?></span>
							<?php if ($daily_boss_day['boss']['title'] !== ''): ?>
								<span class="daily-boss-title"><?php echo htmlspecialchars($daily_boss_day['boss']['title']); ?></span>
							<?php endif; ?>
						<?php else: ?>
							<span class="daily-boss-title">Sem boss</span>
						<?php endif; ?>
					</li>
				<?php endforeach; ?>
			</ol>
		</div>
	<?php endif; ?>

	<h2 class="events-section-title">Acontecendo agora</h2>
	<?php if (empty($active_server_events)): ?>
		<div class="account-notice account-notice-info"><i class="fa fa-info-circle"></i><div>Nenhum evento ativo no momento. Fique de olho nos próximos.</div></div>
	<?php else: ?>
		<div class="events-grid">
			<?php foreach ($active_server_events as $active_server_event): ?>
				<?php render_server_event_card($active_server_event, true); ?>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>

	<h2 class="events-section-title">Próximos eventos</h2>
	<?php if (empty($upcoming_server_events)): ?>
		<div class="account-notice account-notice-info"><i class="fa fa-info-circle"></i><div>Nenhum evento agendado por enquanto.</div></div>
	<?php else: ?>
		<div class="events-grid">
			<?php foreach ($upcoming_server_events as $upcoming_server_event): ?>
				<?php render_server_event_card($upcoming_server_event, false); ?>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>
</section>
<?php include 'layout/overall/footer.php'; ?>
