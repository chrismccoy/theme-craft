/**
 * Live search.
 */

(function () {
	'use strict';

	var config = window.themeCraftSearch || {};

	if (!config.endpoint) {
		return;
	}

	var strings = config.strings || {};
	var field = document.getElementById('q');
	var form = document.getElementById('search-form');
	var results = document.getElementById('results');
	var count = document.getElementById('count');
	var timer = null;
	var request = 0;
	var pending = null;

	if (!field || !form) {
		return;
	}

	var DEBOUNCE_MS = 400;

	function run(push) {
		var query = field.value.trim();
		var url = new URL(config.endpoint);

		url.searchParams.set('search', query);
		url.searchParams.set('paged', '1');

		request += 1;

		var ticket = request;

		if (pending) {
			pending.abort();
		}

		pending = typeof AbortController === 'function' ? new AbortController() : null;

		fetch(url.toString(), {
			headers: { 'X-WP-Nonce': config.nonce || '' },
			credentials: 'same-origin',
			signal: pending ? pending.signal : undefined
		})
			.then(function (response) {
				if (!response.ok) {
					throw new Error('Request failed');
				}

				return response.json();
			})
			.then(function (data) {
				if (ticket !== request) {
					return;
				}

				if (results) {
					results.innerHTML = data.grid || '';
				}

				if (count) {
					count.textContent = data.label || '';
				}

				if (push) {
					var target = new URL(window.location.origin + window.location.pathname);

					target.searchParams.set('s', query);
					history.pushState({ themeCraftSearch: query }, '', target.toString());
				}
			})
			.catch(function () {
				if (ticket === request && count) {
					count.textContent = strings.error || '';
				}
			});
	}

	form.addEventListener('submit', function (event) {
		event.preventDefault();
		window.clearTimeout(timer);
		run(true);
	});

	field.addEventListener('input', function () {
		window.clearTimeout(timer);

		timer = window.setTimeout(function () {
			run(true);
		}, DEBOUNCE_MS);
	});

	document.addEventListener('click', function (event) {
		var chip = event.target.closest ? event.target.closest('[data-suggest]') : null;

		if (!chip) {
			return;
		}

		event.preventDefault();

		field.value = chip.getAttribute('data-suggest') || '';

		window.clearTimeout(timer);
		run(true);
		field.focus();
	});

	window.addEventListener('keydown', function (event) {
		if ('/' !== event.key) {
			return;
		}

		var active = document.activeElement;

		if (active && (active === field || 'INPUT' === active.tagName || 'TEXTAREA' === active.tagName || active.isContentEditable)) {
			return;
		}

		event.preventDefault();
		field.focus();
		field.select();
	});

	window.addEventListener('popstate', function (event) {
		if (!event.state || 'undefined' === typeof event.state.themeCraftSearch) {
			return;
		}

		field.value = event.state.themeCraftSearch;
		run(false);
	});
})();
