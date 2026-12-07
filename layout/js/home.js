(function () {
	var SWIPE_THRESHOLD_PIXELS = 40;

	function setupShowcase(showcaseElement) {
		var slides = showcaseElement.querySelectorAll('[data-showcase-slide]');
		var tabs = showcaseElement.querySelectorAll('[data-showcase-tab]');
		var progressBar = showcaseElement.querySelector('[data-showcase-progress]');
		var intervalMilliseconds = parseInt(showcaseElement.getAttribute('data-showcase-interval'), 10) || 7000;
		var prefersReducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
		var activeIndex = 0;
		var rotationTimer = null;
		var touchStartX = null;

		if (slides.length < 2) {
			return;
		}

		function restartProgressBar() {
			if (!progressBar) {
				return;
			}
			progressBar.classList.remove('is-running');
			void progressBar.offsetWidth;
			if (rotationTimer === null) {
				return;
			}
			progressBar.style.animationDuration = intervalMilliseconds + 'ms';
			progressBar.classList.add('is-running');
		}

		function showSlide(targetIndex) {
			activeIndex = (targetIndex + slides.length) % slides.length;
			for (var slideIndex = 0; slideIndex < slides.length; slideIndex++) {
				var isActive = slideIndex === activeIndex;
				slides[slideIndex].classList.toggle('is-active', isActive);
				slides[slideIndex].setAttribute('aria-hidden', isActive ? 'false' : 'true');
				tabs[slideIndex].classList.toggle('is-active', isActive);
				tabs[slideIndex].setAttribute('aria-selected', isActive ? 'true' : 'false');
			}
			restartProgressBar();
		}

		function stopRotation() {
			window.clearInterval(rotationTimer);
			rotationTimer = null;
			restartProgressBar();
		}

		function startRotation() {
			if (prefersReducedMotion) {
				return;
			}
			window.clearInterval(rotationTimer);
			rotationTimer = window.setInterval(function () {
				showSlide(activeIndex + 1);
			}, intervalMilliseconds);
			restartProgressBar();
		}

		function showSlideAndRestart(targetIndex) {
			showSlide(targetIndex);
			startRotation();
		}

		for (var tabIndex = 0; tabIndex < tabs.length; tabIndex++) {
			tabs[tabIndex].addEventListener('click', function (clickEvent) {
				showSlideAndRestart(parseInt(clickEvent.currentTarget.getAttribute('data-showcase-tab'), 10));
			});
		}

		showcaseElement.querySelector('[data-showcase-previous]').addEventListener('click', function () {
			showSlideAndRestart(activeIndex - 1);
		});
		showcaseElement.querySelector('[data-showcase-next]').addEventListener('click', function () {
			showSlideAndRestart(activeIndex + 1);
		});

		showcaseElement.addEventListener('mouseenter', stopRotation);
		showcaseElement.addEventListener('mouseleave', startRotation);
		showcaseElement.addEventListener('focusin', stopRotation);

		showcaseElement.addEventListener('touchstart', function (touchEvent) {
			touchStartX = touchEvent.touches[0].clientX;
		}, { passive: true });
		showcaseElement.addEventListener('touchend', function (touchEvent) {
			if (touchStartX === null) {
				return;
			}
			var horizontalDistance = touchEvent.changedTouches[0].clientX - touchStartX;
			touchStartX = null;
			if (Math.abs(horizontalDistance) < SWIPE_THRESHOLD_PIXELS) {
				return;
			}
			showSlideAndRestart(horizontalDistance < 0 ? activeIndex + 1 : activeIndex - 1);
		}, { passive: true });

		document.addEventListener('visibilitychange', function () {
			if (document.hidden) {
				stopRotation();
				return;
			}
			startRotation();
		});

		startRotation();
	}

	function formatRemainingTime(totalSeconds) {
		var hours = Math.floor(totalSeconds / 3600);
		var minutes = Math.floor((totalSeconds % 3600) / 60);
		var seconds = totalSeconds % 60;
		return [hours, minutes, seconds].map(function (timePart) {
			return timePart < 10 ? '0' + timePart : String(timePart);
		}).join(':');
	}

	function setupCountdown(timerElement) {
		var targetTimestamp = parseInt(timerElement.getAttribute('data-countdown-target'), 10);
		if (!targetTimestamp) {
			return;
		}

		function refreshTimer() {
			var remainingSeconds = Math.max(0, Math.round(targetTimestamp - Date.now() / 1000));
			timerElement.textContent = formatRemainingTime(remainingSeconds);
		}

		refreshTimer();
		window.setInterval(refreshTimer, 1000);
	}

	function setupTrailerSound(soundButton) {
		var trailerVideo = soundButton.parentNode.querySelector('[data-trailer-video]');
		var soundIcon = soundButton.querySelector('.fa');
		var soundLabel = soundButton.querySelector('span');
		if (!trailerVideo) {
			return;
		}

		soundButton.addEventListener('click', function () {
			trailerVideo.muted = !trailerVideo.muted;
			if (!trailerVideo.muted) {
				trailerVideo.currentTime = 0;
				trailerVideo.play();
			}
			soundButton.setAttribute('aria-pressed', trailerVideo.muted ? 'false' : 'true');
			soundIcon.className = trailerVideo.muted ? 'fa fa-volume-off' : 'fa fa-volume-up';
			soundLabel.textContent = trailerVideo.muted ? 'Ativar som' : 'Desativar som';
		});
	}

	document.querySelectorAll('[data-showcase]').forEach(setupShowcase);
	document.querySelectorAll('[data-trailer-sound]').forEach(setupTrailerSound);
	document.querySelectorAll('[data-countdown-target]').forEach(setupCountdown);
})();
