<?php
	$home_rates = home_describe_rates();
	$home_next_server_save = home_next_server_save();
	$home_character_count = home_count_characters();
	$home_showcase_slides = home_list_showcase_slides();
	$home_timeline = home_build_timeline();
	$home_calendar = home_build_calendar_month();
	$home_active_events = list_active_server_events();
	$home_latest_deaths = home_list_latest_deaths();
	$home_newest_characters = home_list_newest_characters();
	$home_week_day_labels = array('Dom', 'Seg', 'Ter', 'Qua', 'Qui', 'Sex', 'Sáb');
	$home_daily_boss = daily_boss_summary();
?>
<section class="home">
	<div class="showcase" data-showcase data-showcase-interval="7000">
		<div class="showcase-viewport">
			<?php foreach ($home_showcase_slides as $home_slide_index => $home_slide): ?>
				<article class="showcase-slide<?php if ($home_slide_index === 0) echo ' is-active'; ?>" data-showcase-slide id="showcase-<?php echo $home_slide['key']; ?>" role="tabpanel" aria-hidden="<?php echo $home_slide_index === 0 ? 'false' : 'true'; ?>">
					<img class="showcase-art" src="layout/img/slides/<?php echo $home_slide['key']; ?>.webp?v=2" alt="" width="1280" height="520"<?php if ($home_slide_index > 0) echo ' loading="lazy"'; ?>>
					<div class="showcase-copy">
						<span class="showcase-eyebrow"><?php echo $home_slide['eyebrow']; ?></span>
						<h2 class="showcase-title"><?php echo $home_slide['title']; ?></h2>
						<p class="showcase-text"><?php echo $home_slide['text']; ?></p>
						<ul class="showcase-highlights">
							<?php foreach ($home_slide['highlights'] as $home_slide_highlight): ?>
								<li><?php echo $home_slide_highlight; ?></li>
							<?php endforeach; ?>
						</ul>
						<a class="showcase-link" href="<?php echo $home_slide['link']; ?>"><?php echo $home_slide['linkLabel']; ?> <i class="fa fa-angle-right"></i></a>
					</div>
				</article>
			<?php endforeach; ?>
			<button type="button" class="showcase-arrow showcase-arrow-previous" data-showcase-previous aria-label="Anterior"><i class="fa fa-angle-left"></i></button>
			<button type="button" class="showcase-arrow showcase-arrow-next" data-showcase-next aria-label="Próximo"><i class="fa fa-angle-right"></i></button>
			<span class="showcase-progress" data-showcase-progress></span>
		</div>
		<div class="showcase-tabs" role="tablist">
			<?php foreach ($home_showcase_slides as $home_slide_index => $home_slide): ?>
				<button type="button" class="showcase-tab<?php if ($home_slide_index === 0) echo ' is-active'; ?>" data-showcase-tab="<?php echo $home_slide_index; ?>" role="tab" aria-controls="showcase-<?php echo $home_slide['key']; ?>" aria-selected="<?php echo $home_slide_index === 0 ? 'true' : 'false'; ?>"><?php echo $home_slide['tab']; ?></button>
			<?php endforeach; ?>
		</div>
	</div>

	<div class="home-stats">
		<div class="home-stat">
			<span class="home-stat-value"><span class="status-dot"></span><?php echo (int) $players_online_count; ?></span>
			<span class="home-stat-label">Jogadores online</span>
		</div>
		<div class="home-stat">
			<span class="home-stat-value"><?php echo number_format($home_character_count, 0, ',', '.'); ?></span>
			<span class="home-stat-label">Personagens criados</span>
		</div>
		<?php if ($home_rates['experienceStart'] !== null): ?>
			<div class="home-stat">
				<span class="home-stat-value"><?php echo $home_rates['experienceStart']; ?>x</span>
				<span class="home-stat-label">Exp inicial</span>
			</div>
		<?php endif; ?>
		<?php if ($home_rates['loot'] !== null): ?>
			<div class="home-stat">
				<span class="home-stat-value"><?php echo $home_rates['loot']; ?>x</span>
				<span class="home-stat-label">Loot</span>
			</div>
		<?php endif; ?>
	</div>

	<div class="home-section">
		<div class="home-section-header">
			<h2><i class="fa fa-history"></i> Últimas atualizações</h2>
			<a class="home-section-link" href="novidades.php">Ver todas <i class="fa fa-angle-right"></i></a>
		</div>

		<ol class="timeline">
			<?php foreach ($home_timeline as $home_timeline_index => $home_timeline_entry): ?>
				<?php $home_timeline_day = home_format_timeline_day($home_timeline_entry['date']); ?>
				<li class="timeline-entry<?php if ($home_timeline_index === 0) echo ' is-latest'; ?>">
					<time class="timeline-date" datetime="<?php echo htmlspecialchars($home_timeline_entry['date']); ?>">
						<span class="timeline-day"><?php echo $home_timeline_day['day']; ?></span>
						<span class="timeline-month"><?php echo $home_timeline_day['month']; ?></span>
					</time>
					<span class="timeline-marker" aria-hidden="true"></span>
					<div class="timeline-body">
						<span class="timeline-tag"><?php echo htmlspecialchars($home_timeline_entry['tag']); ?></span>
						<h3 class="timeline-title"><a href="<?php echo htmlspecialchars($home_timeline_entry['link']); ?>"><?php echo htmlspecialchars($home_timeline_entry['title']); ?></a></h3>
						<?php if ($home_timeline_index === 0): ?>
							<ul class="timeline-items">
								<?php foreach ($home_timeline_entry['items'] as $home_timeline_item): ?>
									<li><?php echo htmlspecialchars($home_timeline_item); ?></li>
								<?php endforeach; ?>
							</ul>
							<?php if ($home_timeline_entry['hiddenItemCount'] > 0): ?>
								<a class="home-update-more" href="<?php echo htmlspecialchars($home_timeline_entry['link']); ?>">+<?php echo $home_timeline_entry['hiddenItemCount']; ?> <?php echo $home_timeline_entry['hiddenItemCount'] === 1 ? 'mudança' : 'mudanças'; ?> <i class="fa fa-angle-right"></i></a>
							<?php endif; ?>
						<?php endif; ?>
					</div>
				</li>
			<?php endforeach; ?>
		</ol>
	</div>

	<div class="home-section">
		<div class="home-section-header">
			<h2><i class="fa fa-calendar"></i> Calendário</h2>
			<a class="home-section-link" href="events.php">Eventos <i class="fa fa-angle-right"></i></a>
		</div>

		<div class="home-calendar-layout">
			<div class="home-calendar">
				<div class="home-calendar-title"><?php echo $home_calendar['title']; ?></div>
				<div class="home-calendar-grid">
					<?php foreach ($home_week_day_labels as $home_week_day_label): ?>
						<span class="home-calendar-weekday"><?php echo $home_week_day_label; ?></span>
					<?php endforeach; ?>
					<?php for ($home_blank_day = 0; $home_blank_day < $home_calendar['leadingBlankDays']; $home_blank_day++): ?>
						<span class="home-calendar-day is-blank"></span>
					<?php endfor; ?>
					<?php foreach ($home_calendar['days'] as $home_calendar_day): ?>
						<?php
							$home_day_classes = 'home-calendar-day';
							if ($home_calendar_day['isToday']) $home_day_classes .= ' is-today';
							if ($home_calendar_day['isPast']) $home_day_classes .= ' is-past';
							if (!empty($home_calendar_day['events'])) $home_day_classes .= ' has-event';
							$home_day_titles = array();
							$home_day_dot_colors = array();
							if ($home_calendar_day['dailyBoss'] !== null) {
								$home_day_titles[] = 'Boss diário: ' . $home_calendar_day['dailyBoss']['name'];
								$home_day_dot_colors[] = $home_calendar_day['dailyBoss']['color'];
							}
							foreach ($home_calendar_day['events'] as $home_day_event) {
								$home_day_titles[] = $home_day_event['name'];
								$home_day_dot_colors[] = $home_day_event['color'];
							}
						?>
						<span class="<?php echo $home_day_classes; ?>"<?php if (!empty($home_day_titles)): ?> title="<?php echo htmlspecialchars(implode(', ', $home_day_titles)); ?>"<?php endif; ?>>
							<?php echo $home_calendar_day['number']; ?>
							<?php if (!empty($home_day_dot_colors)): ?>
								<span class="home-calendar-dots">
									<?php foreach (array_slice($home_day_dot_colors, 0, 3) as $home_day_dot_color): ?>
										<i style="background: <?php echo htmlspecialchars($home_day_dot_color); ?>;"></i>
									<?php endforeach; ?>
								</span>
							<?php endif; ?>
						</span>
					<?php endforeach; ?>
				</div>
			</div>

			<div class="home-calendar-agenda">
				<h3>Todo dia</h3>
				<ul class="home-agenda-list">
					<li><i class="fa fa-refresh"></i><div><b><?php echo $home_next_server_save->format('H:i'); ?> · Server save</b><span>O servidor reinicia e aplica as atualizações.</span></div></li>
					<li><i class="fa fa-star"></i><div><b><?php echo $home_next_server_save->format('H:i'); ?> · Novos boostados</b><span>Criatura e boss boostados trocam a cada server save.</span></div></li>
					<?php if ($home_daily_boss !== null): ?>
						<li><i class="fa fa-fire"></i><div><b><?php echo $home_daily_boss['openTime']; ?> · Portal do boss diário</b><span>O boss nasce às <?php echo $home_daily_boss['spawnTime']; ?>. O portal fecha 30 segundos depois que ele morre.</span></div></li>
						<?php foreach ($home_daily_boss['rotation'] as $home_daily_boss_entry): ?>
							<li class="home-agenda-boss"><i class="fa fa-circle" style="color: <?php echo htmlspecialchars($home_daily_boss_entry['color']); ?>;"></i><div><b><?php echo htmlspecialchars($home_daily_boss_entry['name']); ?><?php if ($home_daily_boss_entry['title'] !== ''): ?>, <?php echo htmlspecialchars($home_daily_boss_entry['title']); ?><?php endif; ?></b><span><?php echo daily_boss_describe_weekdays($home_daily_boss_entry['weekdays']); ?></span></div></li>
						<?php endforeach; ?>
					<?php endif; ?>
				</ul>

				<h3>Eventos do mês</h3>
				<?php if (empty($home_calendar['events'])): ?>
					<p class="home-muted">Nenhum evento de bônus marcado neste mês. Os eventos são anunciados no <a href="<?php echo htmlspecialchars($layout_discord_url); ?>" target="_blank" rel="noopener noreferrer">Discord</a>.</p>
				<?php else: ?>
					<ul class="home-agenda-list">
						<?php foreach ($home_calendar['events'] as $home_month_event): ?>
							<?php $home_event_is_active = in_array($home_month_event, $home_active_events, false); ?>
							<li>
								<i class="fa fa-circle" style="color: <?php echo htmlspecialchars($home_month_event['color']); ?>;"></i>
								<div>
									<b><?php echo htmlspecialchars($home_month_event['name']); ?><?php if ($home_event_is_active): ?> <span class="home-live">ao vivo</span><?php endif; ?></b>
									<span><?php echo $home_month_event['startDate']->format('d/m'); ?> a <?php echo $home_month_event['endDate']->format('d/m'); ?><?php if ($home_month_event['description'] !== ''): ?> · <?php echo htmlspecialchars($home_month_event['description']); ?><?php endif; ?></span>
								</div>
							</li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
			</div>
		</div>
	</div>

	<div class="home-section">
		<div class="home-section-header">
			<h2><i class="fa fa-bolt"></i> Acontecendo no servidor</h2>
		</div>

		<div class="home-activity">
			<div class="home-activity-column">
				<h3><i class="fa fa-user-plus"></i> Novos aventureiros</h3>
				<?php if (empty($home_newest_characters)): ?>
					<p class="home-muted">Seja o primeiro a criar um personagem.</p>
				<?php else: ?>
					<ul class="home-activity-list">
						<?php foreach ($home_newest_characters as $home_new_character): ?>
							<li>
								<a href="characterprofile.php?name=<?php echo urlencode($home_new_character['name']); ?>"><?php echo htmlspecialchars($home_new_character['name']); ?></a>
								<span><?php echo htmlspecialchars(vocation_id_to_name($home_new_character['vocation'])); ?> · level <?php echo (int) $home_new_character['level']; ?></span>
							</li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
			</div>

			<div class="home-activity-column">
				<h3><i class="fa fa-crosshairs"></i> Últimas mortes</h3>
				<?php if (empty($home_latest_deaths)): ?>
					<p class="home-muted">Ninguém morreu ainda. Por enquanto.</p>
				<?php else: ?>
					<ul class="home-activity-list">
						<?php foreach ($home_latest_deaths as $home_death): ?>
							<li>
								<a href="characterprofile.php?name=<?php echo urlencode($home_death['name']); ?>"><?php echo htmlspecialchars($home_death['name']); ?></a>
								<span>level <?php echo (int) $home_death['level']; ?> · por <?php echo htmlspecialchars($home_death['killed_by']); ?> · <?php echo home_describe_time_ago($home_death['time']); ?></span>
							</li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
				<a class="home-section-link" href="deaths.php">Ver todas <i class="fa fa-angle-right"></i></a>
			</div>
		</div>
	</div>

</section>
<script src="layout/js/home.js?v=2" defer></script>
