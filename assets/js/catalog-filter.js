/**
 * Catalog filtering.
 */

(function () {
	'use strict';

	var config = window.themeCraftCatalog || {};

	if (!config.endpoint) {
		return;
	}

	var strings = config.strings || {};
	var results = document.getElementById('catalog-results');
	var filters = document.getElementById('filters');
	var searchForm = document.getElementById('catalog-search');
	var searchField = document.getElementById('search');

	if (!results) {
		return;
	}

	var state = { category: '', search: '', paged: 1 };
	var timer = null;
	var request = 0;
	var pending = null;

	var DEBOUNCE_MS = 400;

	function load(push) {
		var url = new URL(config.endpoint);

		url.searchParams.set('category', state.category);
		url.searchParams.set('search', state.search);
		url.searchParams.set('paged', String(state.paged));

		request += 1;

		var ticket = request;

		results.setAttribute('aria-busy', 'true');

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

				results.innerHTML = (data.grid || '') + (data.pagination || '');
				results.removeAttribute('aria-busy');

				if (push && data.canonical) {
					history.pushState({ themeCraft: state }, '', data.canonical);
				}
			})
			.catch(function () {
				if (ticket !== request) {
					return;
				}

				results.removeAttribute('aria-busy');
				results.textContent = strings.error || '';
			});
	}

	function syncFilters() {
		if (!filters) {
			return;
		}

		var buttons = filters.querySelectorAll('[data-filter]');

		Array.prototype.forEach.call(buttons, function (button) {
			var active = button.getAttribute('data-filter') === state.category;

			button.setAttribute('aria-pressed', active ? 'true' : 'false');

			if (active) {
				button.classList.remove('border-rule', 'bg-transparent', 'text-graphite', 'hover:border-ink', 'hover:text-ink');
				button.classList.add('border-ink', 'bg-ink', 'text-plate');
			} else {
				button.classList.remove('border-ink', 'bg-ink', 'text-plate');
				button.classList.add('border-rule', 'bg-transparent', 'text-graphite', 'hover:border-ink', 'hover:text-ink');
			}
		});
	}

	if (filters) {
		filters.addEventListener('click', function (event) {
			var button = event.target.closest ? event.target.closest('[data-filter]') : null;

			if (!button || !filters.contains(button)) {
				return;
			}

			event.preventDefault();

			state.category = button.getAttribute('data-filter') || '';
			state.paged = 1;

			if ('' === state.category) {
				state.search = '';

				if (searchField) {
					searchField.value = '';
				}
			}

			syncFilters();
			load(true);
		});
	}

	if (searchForm && searchField) {
		searchForm.addEventListener('submit', function (event) {
			event.preventDefault();

			state.search = searchField.value.trim();
			state.paged = 1;

			load(true);
		});

		searchField.addEventListener('input', function () {
			window.clearTimeout(timer);

			timer = window.setTimeout(function () {
				state.search = searchField.value.trim();
				state.paged = 1;

				load(true);
			}, DEBOUNCE_MS);
		});
	}

	results.addEventListener('click', function (event) {
		var link = event.target.closest ? event.target.closest('a[href]') : null;

		if (!link || !results.contains(link)) {
			return;
		}

		var pager = link.closest('#pager');

		if (!pager) {
			return;
		}

		event.preventDefault();

		var target = new URL(link.href, window.location.origin);
		var paged = parseInt(target.searchParams.get('paged'), 10);

		if (!paged) {
			var segments = target.pathname.split('/').filter(Boolean);
			var last = segments[segments.length - 1];

			paged = parseInt(last, 10) || 1;
		}

		state.paged = paged;

		load(true);
		results.scrollIntoView({ behavior: 'smooth', block: 'start' });
	});

	window.addEventListener('popstate', function (event) {
		if (!event.state || !event.state.themeCraft) {
			return;
		}

		state = event.state.themeCraft;

		if (searchField) {
			searchField.value = state.search;
		}

		syncFilters();
		load(false);
	});
})();
