<?php
/**
 * Custom field schema, registration and sanitisation.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Get the meta box and field schema.
 */
function theme_craft_meta_schema() {
	$schema = [

		'theme_craft_commerce'  => [
			'title'       => __( 'Pricing & links', 'theme-craft' ),
			'post_type'   => 'post',
			'context'     => 'normal',
			'priority'    => 'high',
			'description' => __( 'Free items link straight to the file. Paid items link to an external checkout.', 'theme-craft' ),
			'fields'      => [
				'pricing_type' => [
					'type'    => 'select',
					'label'   => __( 'Pricing', 'theme-craft' ),
					'options' => [
						'paid' => __( 'Paid', 'theme-craft' ),
						'free' => __( 'Free', 'theme-craft' ),
					],
					'default' => 'paid',
				],
				'price'        => [
					'type'        => 'text',
					'label'       => __( 'Price', 'theme-craft' ),
					'description' => __( 'As it should read, for example $79. Paid items only.', 'theme-craft' ),
				],
				'purchase_url' => [
					'type'        => 'url',
					'label'       => __( 'Checkout link', 'theme-craft' ),
					'description' => __( 'Paid items only.', 'theme-craft' ),
				],
				'download_url' => [
					'type'        => 'url',
					'label'       => __( 'Download link', 'theme-craft' ),
					'description' => __( 'Free items only.', 'theme-craft' ),
				],
				'zip_size'     => [
					'type'        => 'text',
					'label'       => __( 'File size', 'theme-craft' ),
					'description' => __( 'For example 4.2 MB.', 'theme-craft' ),
				],
				'demo_url'     => [
					'type'  => 'url',
					'label' => __( 'Live demo link', 'theme-craft' ),
				],
				'preview_url'  => [
					'type'  => 'url',
					'label' => __( 'Live preview link', 'theme-craft' ),
				],
			],
		],

		'theme_craft_specs'     => [
			'title'     => __( 'Item details', 'theme-craft' ),
			'post_type' => 'post',
			'context'   => 'normal',
			'priority'  => 'high',
			'fields'    => [
				'subtitle'        => [
					'type'        => 'text',
					'label'       => __( 'Subtitle', 'theme-craft' ),
					'description' => __( 'One line beneath the name on catalogue cards.', 'theme-craft' ),
				],
				'eyebrow'         => [
					'type'        => 'text',
					'label'       => __( 'Eyebrow', 'theme-craft' ),
					'description' => __( 'Overrides the category list above the title on the single view.', 'theme-craft' ),
				],
				'lede'            => [
					'type'  => 'html',
					'label' => __( 'Standfirst', 'theme-craft' ),
				],
				'version'         => [
					'type'  => 'text',
					'label' => __( 'Version', 'theme-craft' ),
				],
				'css_size'        => [
					'type'  => 'text',
					'label' => __( 'CSS payload', 'theme-craft' ),
				],
				'pattern_count'   => [
					'type'  => 'text',
					'label' => __( 'Pattern count', 'theme-craft' ),
				],
				'lighthouse'      => [
					'type'  => 'text',
					'label' => __( 'Lighthouse score', 'theme-craft' ),
				],
				'rating'          => [
					'type'        => 'number',
					'label'       => __( 'Rating', 'theme-craft' ),
					'description' => __( 'Out of five, one decimal place.', 'theme-craft' ),
				],
				'rating_count'    => [
					'type'  => 'text',
					'label' => __( 'Number of ratings', 'theme-craft' ),
				],
				'event_type'      => [
					'type'        => 'select',
					'label'       => __( 'Archive event', 'theme-craft' ),
					'description' => __( 'How this item appears in the date archive ledger.', 'theme-craft' ),
					'options'     => [
						'released' => __( 'Released', 'theme-craft' ),
						'updated'  => __( 'Updated', 'theme-craft' ),
					],
					'default'     => 'released',
				],
				'badge'           => [
					'type'        => 'text',
					'label'       => __( 'Library badge', 'theme-craft' ),
					'description' => __( 'Shown on the Downloads card, for example "Update ready". Leave empty to hide it.', 'theme-craft' ),
				],
				'preview_domain'  => [
					'type'        => 'text',
					'label'       => __( 'Preview panel caption', 'theme-craft' ),
					'description' => __( 'For example founder.example.com / pricing.', 'theme-craft' ),
				],
				'preview_dims'    => [
					'type'        => 'text',
					'label'       => __( 'Preview panel dimensions', 'theme-craft' ),
					'description' => __( 'For example 1440 × 900.', 'theme-craft' ),
				],
				'changelog_url'   => [
					'type'  => 'url',
					'label' => __( 'Full changelog link', 'theme-craft' ),
				],
				'child_theme_url' => [
					'type'  => 'url',
					'label' => __( 'Child theme link', 'theme-craft' ),
				],
				'figma_url'       => [
					'type'  => 'url',
					'label' => __( 'Design file link', 'theme-craft' ),
				],
			],
		],

		'theme_craft_datasheet' => [
			'title'       => __( 'Datasheet', 'theme-craft' ),
			'post_type'   => 'post',
			'context'     => 'normal',
			'priority'    => 'default',
			'description' => __( 'The ruled specification list beside the title on the single view.', 'theme-craft' ),
			'repeater'    => 'datasheet',
			'fields'      => [
				'label' => [
					'type'  => 'text',
					'label' => __( 'Label', 'theme-craft' ),
				],
				'value' => [
					'type'  => 'text',
					'label' => __( 'Value', 'theme-craft' ),
				],
			],
		],

		'theme_craft_gallery'   => [
			'title'       => __( 'Preview gallery', 'theme-craft' ),
			'post_type'   => 'post',
			'context'     => 'normal',
			'priority'    => 'default',
			'description' => __( 'The small previews beneath the main image. The featured image supplies the large one.', 'theme-craft' ),
			'repeater'    => 'gallery',
			'fields'      => [
				'attachment_id' => [
					'type'  => 'image',
					'label' => __( 'Image', 'theme-craft' ),
				],
				'caption'       => [
					'type'  => 'text',
					'label' => __( 'Caption', 'theme-craft' ),
				],
			],
		],

		'theme_craft_decisions' => [
			'title'       => __( 'Build decisions', 'theme-craft' ),
			'post_type'   => 'post',
			'context'     => 'normal',
			'priority'    => 'default',
			'description' => __( 'The row of cards explaining how the item is built.', 'theme-craft' ),
			'repeater'    => 'decisions',
			'fields'      => [
				'kicker' => [
					'type'  => 'text',
					'label' => __( 'Kicker', 'theme-craft' ),
				],
				'title'  => [
					'type'  => 'text',
					'label' => __( 'Heading', 'theme-craft' ),
				],
				'body'   => [
					'type'  => 'html',
					'label' => __( 'Body', 'theme-craft' ),
				],
			],
		],

		'theme_craft_included'  => [
			'title'       => __( 'In the download', 'theme-craft' ),
			'post_type'   => 'post',
			'context'     => 'normal',
			'priority'    => 'default',
			'description' => __( 'Two-column list of what the download contains.', 'theme-craft' ),
			'repeater'    => 'included',
			'fields'      => [
				'label' => [
					'type'  => 'text',
					'label' => __( 'Item', 'theme-craft' ),
				],
				'badge' => [
					'type'  => 'text',
					'label' => __( 'Badge', 'theme-craft' ),
				],
			],
		],

		'theme_craft_changelog' => [
			'title'       => __( 'Changelog', 'theme-craft' ),
			'post_type'   => 'post',
			'context'     => 'normal',
			'priority'    => 'default',
			'description' => __( 'Newest entry first.', 'theme-craft' ),
			'repeater'    => 'changelog',
			'fields'      => [
				'version' => [
					'type'  => 'text',
					'label' => __( 'Version', 'theme-craft' ),
				],
				'date'    => [
					'type'  => 'text',
					'label' => __( 'Date', 'theme-craft' ),
				],
				'note'    => [
					'type'  => 'html',
					'label' => __( 'What changed', 'theme-craft' ),
				],
			],
		],

		'theme_craft_page_head' => [
			'title'     => __( 'Page header', 'theme-craft' ),
			'post_type' => 'page',
			'context'   => 'normal',
			'priority'  => 'high',
			'fields'    => [
				'page_eyebrow' => [
					'type'  => 'text',
					'label' => __( 'Eyebrow', 'theme-craft' ),
				],
				'page_lede'    => [
					'type'  => 'html',
					'label' => __( 'Standfirst', 'theme-craft' ),
				],
			],
		],

		'theme_craft_page_stats' => [
			'title'       => __( 'Page statistics', 'theme-craft' ),
			'post_type'   => 'page',
			'context'     => 'normal',
			'priority'    => 'default',
			'description' => __( 'The ruled figures beneath the standfirst. Leave empty to hide the row.', 'theme-craft' ),
			'repeater'    => 'page_stats',
			'fields'      => [
				'value' => [
					'type'  => 'text',
					'label' => __( 'Figure', 'theme-craft' ),
				],
				'unit'  => [
					'type'  => 'text',
					'label' => __( 'Unit', 'theme-craft' ),
				],
				'label' => [
					'type'  => 'text',
					'label' => __( 'Label', 'theme-craft' ),
				],
			],
		],

		'theme_craft_quicklinks' => [
			'title'       => __( 'Quick links', 'theme-craft' ),
			'post_type'   => 'page',
			'context'     => 'side',
			'priority'    => 'default',
			'description' => __( 'Used by the Contact template for its "faster than writing" list.', 'theme-craft' ),
			'repeater'    => 'quicklinks',
			'fields'      => [
				'label' => [
					'type'  => 'text',
					'label' => __( 'Label', 'theme-craft' ),
				],
				'url'   => [
					'type'  => 'url',
					'label' => __( 'Link', 'theme-craft' ),
				],
			],
		],
	];

	/**
	 * Filter the custom field schema.
	 */
	return apply_filters( 'theme_craft_meta_schema', $schema );
}

/**
 * Sanitise a single field value according to its type.
 */
function theme_craft_sanitise_field( $value, $field ) {
	$type = isset( $field['type'] ) ? $field['type'] : 'text';

	switch ( $type ) {
		case 'html':
			return wp_kses_post( (string) $value );

		case 'textarea':
			return sanitize_textarea_field( (string) $value );

		case 'url':
			return esc_url_raw( (string) $value );

		case 'image':
			return (string) absint( $value );

		case 'number':
			$number = filter_var( (string) $value, FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION );

			return is_numeric( $number ) ? (string) $number : '';

		case 'select':
			$options = isset( $field['options'] ) ? array_keys( $field['options'] ) : [];

			return in_array( (string) $value, $options, true ) ? (string) $value : '';

		default:
			return sanitize_text_field( (string) $value );
	}
}

/**
 * Sanitise every row of a repeating group.
 */
function theme_craft_sanitise_rows( $rows, $fields ) {
	if ( ! is_array( $rows ) ) {
		return [];
	}

	$clean = [];

	foreach ( $rows as $row ) {
		if ( ! is_array( $row ) ) {
			continue;
		}

		$entry = [];
		$empty = true;

		foreach ( $fields as $key => $field ) {
			$raw           = isset( $row[ $key ] ) ? $row[ $key ] : '';
			$entry[ $key ] = theme_craft_sanitise_field( $raw, $field );

			if ( '' !== $entry[ $key ] && '0' !== $entry[ $key ] ) {
				$empty = false;
			}
		}

		if ( ! $empty ) {
			$clean[] = $entry;
		}
	}

	return array_values( $clean );
}

/**
 * Register the theme's post meta.
 */
function theme_craft_register_meta() {
	if ( ! is_admin()
		&& ! wp_doing_cron()
		&& ! wp_is_json_request()
		&& ! ( defined( 'WP_CLI' ) && WP_CLI ) ) {
		return;
	}

	$auth = static function () {
		return current_user_can( 'edit_posts' );
	};

	foreach ( theme_craft_meta_schema() as $box ) {
		$post_type = $box['post_type'];

		if ( isset( $box['repeater'] ) ) {
			$fields = $box['fields'];

			register_post_meta(
				$post_type,
				THEME_CRAFT_META_PREFIX . $box['repeater'],
				[
					'type'              => 'array',
					'single'            => true,
					'show_in_rest'      => false,
					'auth_callback'     => $auth,
					'sanitize_callback' => static function ( $value ) use ( $fields ) {
						return theme_craft_sanitise_rows( $value, $fields );
					},
				]
			);

			continue;
		}

		foreach ( $box['fields'] as $key => $field ) {
			register_post_meta(
				$post_type,
				THEME_CRAFT_META_PREFIX . $key,
				[
					'type'              => 'string',
					'single'            => true,
					'show_in_rest'      => false,
					'auth_callback'     => $auth,
					'sanitize_callback' => static function ( $value ) use ( $field ) {
						return theme_craft_sanitise_field( $value, $field );
					},
				]
			);
		}
	}
}
