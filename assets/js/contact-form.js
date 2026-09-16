/**
 * Contact form submission.
 */

(function () {
	'use strict';

	var config = window.themeCraftContact || {};

	if (!config.endpoint) {
		return;
	}

	var strings = config.strings || {};
	var form = document.getElementById('form');
	var sent = document.getElementById('sent');
	var error = document.getElementById('error');
	var again = document.getElementById('again');

	var defaultError = error ? error.textContent.trim() : '';

	if (!form || !sent) {
		return;
	}

	function showError(message) {
		if (!error) {
			return;
		}

		error.textContent = message;
		error.classList.remove('hidden');
	}

	function clearError() {
		if (error) {
			error.classList.add('hidden');
		}
	}

	form.addEventListener('submit', function (event) {
		event.preventDefault();

		if (!form.checkValidity()) {
			showError(defaultError);

			var invalid = form.querySelector(':invalid');

			if (invalid) {
				invalid.focus();
			}

			return;
		}

		clearError();

		var button = form.querySelector('button[type="submit"]');
		var original = button ? button.textContent : '';

		if (button) {
			button.disabled = true;
			button.textContent = strings.sending || '';
		}

		form.setAttribute('aria-busy', 'true');

		var data = new FormData(form);

		fetch(config.endpoint, {
			method: 'POST',
			headers: {
				'X-WP-Nonce': config.nonce || '',
				'Content-Type': 'application/json'
			},
			credentials: 'same-origin',
			body: JSON.stringify({
				name: data.get('name') || '',
				email: data.get('email') || '',
				topic: data.get('topic') || '',
				item: data.get('item') || '',
				message: data.get('message') || '',
				consent: Boolean(data.get('consent')),
				website: data.get('website') || ''
			})
		})
			.then(function (response) {
				return response.json().then(function (body) {
					return { ok: response.ok, body: body };
				});
			})
			.then(function (result) {
				if (!result.ok) {
					var message = result.body && result.body.message ? result.body.message : strings.failed;

					showError(message || '');

					return;
				}

				form.classList.add('hidden');
				sent.classList.remove('hidden');

				var heading = document.getElementById('sent-heading');

				if (heading) {
					heading.focus();
				}
			})
			.catch(function () {
				showError(strings.failed || '');
			})
			.finally(function () {
				form.removeAttribute('aria-busy');

				if (button) {
					button.disabled = false;
					button.textContent = original;
				}
			});
	});

	if (again) {
		again.addEventListener('click', function () {
			form.reset();
			clearError();

			sent.classList.add('hidden');
			form.classList.remove('hidden');

			var first = document.getElementById('name');

			if (first) {
				first.focus();
			}
		});
	}
})();
