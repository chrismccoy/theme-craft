/**
 * Repeating field groups in the post editor.
 */

(function () {
	'use strict';

	var config = window.themeCraftRepeater || {};
	var TOKEN = config.rowToken || '__tc_index__';
	var strings = config.strings || {};

	function fieldKeyFromName(name) {
		var parts = String(name).split('[');

		if (parts.length < 4) {
			return '';
		}

		return parts[3].replace(']', '');
	}

	function nameWithIndex(name, index) {
		var parts = String(name).split('[');

		if (parts.length < 4) {
			return name;
		}

		parts[2] = index + ']';

		return parts.join('[');
	}

	function renumber(repeater) {
		var group = repeater.getAttribute('data-repeater') || 'row';
		var rows = repeater.querySelectorAll('.theme-craft-rows > .theme-craft-row');

		Array.prototype.forEach.call(rows, function (row, index) {
			var controls = row.querySelectorAll('input, textarea, select');

			Array.prototype.forEach.call(controls, function (control) {
				var name = control.getAttribute('name');

				if (!name) {
					return;
				}

				var key = fieldKeyFromName(name);
				var id = 'tc-' + group + '-' + index + '-' + key;
				var label = key ? row.querySelector('label[for="' + control.id + '"]') : null;

				control.setAttribute('name', nameWithIndex(name, index));

				if (label) {
					label.setAttribute('for', id);
				}

				control.id = id;
			});
		});
	}

	function addRow(repeater) {
		var template = repeater.querySelector('.theme-craft-row-template');
		var list = repeater.querySelector('.theme-craft-rows');

		if (!template || !list) {
			return;
		}

		var index = list.querySelectorAll(':scope > .theme-craft-row').length;
		var markup = template.innerHTML.split(TOKEN).join(String(index));
		var holder = document.createElement('div');

		holder.innerHTML = markup;

		var row = holder.querySelector('.theme-craft-row');

		if (!row) {
			return;
		}

		list.appendChild(row);
		renumber(repeater);

		var first = row.querySelector('input:not([type="hidden"]), textarea, select');

		if (first) {
			first.focus();
		}
	}

	function pickImage(button) {
		if (!window.wp || !window.wp.media) {
			return;
		}

		var field = button.closest('.theme-craft-field');

		if (!field) {
			return;
		}

		var input = field.querySelector('input[type="hidden"]');
		var preview = field.querySelector('[data-preview]');

		var frame = window.wp.media({
			title: strings.chooseImage || 'Choose an image',
			button: { text: strings.useImage || 'Use this image' },
			library: { type: 'image' },
			multiple: false
		});

		frame.on('select', function () {
			var attachment = frame.state().get('selection').first().toJSON();

			if (input) {
				input.value = attachment.id;
			}

			if (preview) {
				var sizes = attachment.sizes || {};
				var source = sizes.thumbnail ? sizes.thumbnail.url : attachment.url;

				preview.textContent = '';

				var image = document.createElement('img');
				image.src = source;
				image.alt = attachment.alt || '';

				preview.appendChild(image);
			}
		});

		frame.open();
	}

	function clearImage(button) {
		var field = button.closest('.theme-craft-field');

		if (!field) {
			return;
		}

		var input = field.querySelector('input[type="hidden"]');
		var preview = field.querySelector('[data-preview]');

		if (input) {
			input.value = '';
		}

		if (preview) {
			preview.textContent = '';
		}
	}

	document.addEventListener('click', function (event) {
		var target = event.target;

		if (!target || !target.closest) {
			return;
		}

		var addButton = target.closest('.theme-craft-add-row');

		if (addButton) {
			event.preventDefault();
			addRow(addButton.closest('.theme-craft-repeater'));

			return;
		}

		var removeButton = target.closest('.theme-craft-remove-row');

		if (removeButton) {
			event.preventDefault();

			var row = removeButton.closest('.theme-craft-row');
			var repeater = removeButton.closest('.theme-craft-repeater');

			if (!row || !repeater) {
				return;
			}

			if (!window.confirm(strings.confirmRemove || 'Remove this row?')) {
				return;
			}

			row.parentNode.removeChild(row);
			renumber(repeater);

			return;
		}

		var pickButton = target.closest('.theme-craft-pick-image');

		if (pickButton) {
			event.preventDefault();
			pickImage(pickButton);

			return;
		}

		var clearButton = target.closest('.theme-craft-clear-image');

		if (clearButton) {
			event.preventDefault();
			clearImage(clearButton);
		}
	});

	document.addEventListener('DOMContentLoaded', function () {
		var repeaters = document.querySelectorAll('.theme-craft-repeater');

		Array.prototype.forEach.call(repeaters, renumber);
	});
})();
