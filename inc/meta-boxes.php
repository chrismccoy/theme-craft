<?php
/**
 * Meta box registration, rendering and saving.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Placeholder substituted for a row index inside the row template.
 */
const THEME_CRAFT_ROW_TOKEN = '__tc_index__';

/**
 * Register every meta box described by the schema.
 */
function theme_craft_register_meta_boxes() {
	foreach ( theme_craft_meta_schema() as $box_id => $box ) {
		add_meta_box(
			$box_id,
			$box['title'],
			'theme_craft_render_meta_box',
			$box['post_type'],
			$box['context'],
			$box['priority'],
			[ 'box_id' => $box_id ]
		);
	}
}

/**
 * Render a meta box.
 */
function theme_craft_render_meta_box( $post, $meta_box ) {
	$schema = theme_craft_meta_schema();
	$box_id = isset( $meta_box['args']['box_id'] ) ? $meta_box['args']['box_id'] : '';

	if ( ! isset( $schema[ $box_id ] ) ) {
		return;
	}

	$box = $schema[ $box_id ];

	wp_nonce_field( 'theme_craft_save_meta', 'theme_craft_meta_nonce' );

	if ( ! empty( $box['description'] ) ) {
		printf( '<p class="description" style="margin:0 0 14px;">%s</p>', esc_html( $box['description'] ) );
	}

	if ( isset( $box['repeater'] ) ) {
		theme_craft_render_repeater( $box, $post->ID );

		return;
	}

	$grid_class = ( 'side' === $box['context'] )
		? 'theme-craft-fields'
		: 'theme-craft-fields theme-craft-fields--wide';

	printf( '<div class="%s">', esc_attr( $grid_class ) );

	foreach ( $box['fields'] as $key => $field ) {
		$value = get_post_meta( $post->ID, THEME_CRAFT_META_PREFIX . $key, true );

		theme_craft_render_field( 'theme_craft_meta[' . $key . ']', $field, $value, 'theme_craft_field_' . $key );
	}

	echo '</div>';
}

/**
 * Render a repeating group with its rows, template and controls.
 */
function theme_craft_render_repeater( $box, $post_id ) {
	$repeater = $box['repeater'];
	$rows     = get_post_meta( $post_id, THEME_CRAFT_META_PREFIX . $repeater, true );
	$rows     = is_array( $rows ) ? array_values( array_filter( $rows, 'is_array' ) ) : [];
	?>
	<div class="theme-craft-repeater" data-repeater="<?php echo esc_attr( $repeater ); ?>">
		<div class="theme-craft-rows">
			<?php foreach ( $rows as $index => $row ) : ?>
				<?php theme_craft_render_repeater_row( $box, (string) $index, $row ); ?>
			<?php endforeach; ?>
		</div>

		<template class="theme-craft-row-template">
			<?php theme_craft_render_repeater_row( $box, THEME_CRAFT_ROW_TOKEN, [] ); ?>
		</template>

		<p>
			<button type="button" class="button theme-craft-add-row">
				<?php esc_html_e( 'Add row', 'theme-craft' ); ?>
			</button>
		</p>
	</div>
	<?php
}

/**
 * Render one repeater row.
 */
function theme_craft_render_repeater_row( $box, $index, $row ) {
	$repeater = $box['repeater'];
	$columns  = count( $box['fields'] );
	?>
	<div class="theme-craft-row">
		<div class="theme-craft-row-fields" style="--theme-craft-columns:<?php echo (int) $columns; ?>;">
			<?php
			foreach ( $box['fields'] as $key => $field ) {
				$name  = 'theme_craft_repeater[' . $repeater . '][' . $index . '][' . $key . ']';
				$id    = 'tc_' . $repeater . '_' . $index . '_' . $key;
				$value = isset( $row[ $key ] ) ? $row[ $key ] : '';

				theme_craft_render_field( $name, $field, $value, $id );
			}
			?>
		</div>

		<div class="theme-craft-row-action">
			<span class="theme-craft-row-action-spacer" aria-hidden="true"></span>

			<button type="button" class="button button-primary theme-craft-remove-row">
				<?php esc_html_e( 'Remove', 'theme-craft' ); ?>
			</button>
		</div>
	</div>
	<?php
}

/**
 * Render a single labelled field control.
 */
function theme_craft_render_field( $name, $field, $value, $id ) {
	$type  = isset( $field['type'] ) ? $field['type'] : 'text';
	$value = (string) $value;

	if ( '' === $value && isset( $field['default'] ) ) {
		$value = (string) $field['default'];
	}

	$full  = in_array( $type, [ 'html', 'textarea', 'lines' ], true ) || ! empty( $field['full_width'] );
	$class = $full ? 'theme-craft-field theme-craft-field--full' : 'theme-craft-field';

	printf( '<div class="%s">', esc_attr( $class ) );

	printf(
		'<label for="%1$s">%2$s</label>',
		esc_attr( $id ),
		esc_html( $field['label'] )
	);

	switch ( $type ) {
		case 'select':
			printf( '<select id="%1$s" name="%2$s">', esc_attr( $id ), esc_attr( $name ) );

			foreach ( $field['options'] as $option_value => $option_label ) {
				printf(
					'<option value="%1$s"%2$s>%3$s</option>',
					esc_attr( $option_value ),
					selected( $value, $option_value, false ),
					esc_html( $option_label )
				);
			}

			echo '</select>';
			break;

		case 'html':
		case 'textarea':
			printf(
				'<textarea id="%1$s" name="%2$s" rows="3">%3$s</textarea>',
				esc_attr( $id ),
				esc_attr( $name ),
				esc_textarea( $value )
			);
			break;

		case 'image':
			$attachment_id = absint( $value );
			$thumbnail     = $attachment_id ? wp_get_attachment_image( $attachment_id, 'thumbnail' ) : '';

			printf(
				'<div class="theme-craft-image" data-preview>%s</div>',
				wp_kses_post( $thumbnail )
			);

			printf(
				'<input type="hidden" id="%1$s" name="%2$s" value="%3$s" />',
				esc_attr( $id ),
				esc_attr( $name ),
				esc_attr( (string) $attachment_id )
			);

			printf(
				'<button type="button" class="button theme-craft-pick-image">%s</button> ',
				esc_html__( 'Choose image', 'theme-craft' )
			);

			printf(
				'<button type="button" class="button button-primary theme-craft-clear-image">%s</button>',
				esc_html__( 'Clear', 'theme-craft' )
			);
			break;

		case 'number':
			printf(
				'<input type="number" step="0.1" id="%1$s" name="%2$s" value="%3$s" />',
				esc_attr( $id ),
				esc_attr( $name ),
				esc_attr( $value )
			);
			break;

		case 'url':
			printf(
				'<input type="url" id="%1$s" name="%2$s" value="%3$s" />',
				esc_attr( $id ),
				esc_attr( $name ),
				esc_attr( $value )
			);
			break;

		default:
			printf(
				'<input type="text" id="%1$s" name="%2$s" value="%3$s" />',
				esc_attr( $id ),
				esc_attr( $name ),
				esc_attr( $value )
			);
	}

	if ( ! empty( $field['description'] ) ) {
		printf( '<p class="description">%s</p>', esc_html( $field['description'] ) );
	}

	echo '</div>';
}

/**
 * Save every field described by the schema.
 */
function theme_craft_save_meta_boxes( $post_id, $post ) {
	if ( ! isset( $_POST['theme_craft_meta_nonce'] ) ) {
		return;
	}

	$nonce = sanitize_text_field( wp_unslash( $_POST['theme_craft_meta_nonce'] ) );

	if ( ! wp_verify_nonce( $nonce, 'theme_craft_save_meta' ) ) {
		return;
	}

	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	if ( wp_is_post_revision( $post_id ) || wp_is_post_autosave( $post_id ) ) {
		return;
	}

	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$submitted_simple = isset( $_POST['theme_craft_meta'] ) ? wp_unslash( (array) $_POST['theme_craft_meta'] ) : [];
	$submitted_rows = isset( $_POST['theme_craft_repeater'] ) ? wp_unslash( (array) $_POST['theme_craft_repeater'] ) : [];

	foreach ( theme_craft_meta_schema() as $box ) {
		if ( $post->post_type !== $box['post_type'] ) {
			continue;
		}

		if ( isset( $box['repeater'] ) ) {
			$repeater = $box['repeater'];

			$raw   = isset( $submitted_rows[ $repeater ] ) ? (array) $submitted_rows[ $repeater ] : [];
			$clean = theme_craft_sanitise_rows( $raw, $box['fields'] );

			if ( empty( $clean ) ) {
				delete_post_meta( $post_id, THEME_CRAFT_META_PREFIX . $repeater );
			} else {
				update_post_meta( $post_id, THEME_CRAFT_META_PREFIX . $repeater, $clean );
			}

			continue;
		}

		foreach ( $box['fields'] as $key => $field ) {
			if ( ! array_key_exists( $key, $submitted_simple ) ) {
				continue;
			}

			$clean = theme_craft_sanitise_field( $submitted_simple[ $key ], $field );

			if ( '' === $clean ) {
				delete_post_meta( $post_id, THEME_CRAFT_META_PREFIX . $key );
			} else {
				update_post_meta( $post_id, THEME_CRAFT_META_PREFIX . $key, $clean );
			}
		}
	}
}
