<?php
/**
 * Asset registration for the front end and the admin.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Build a cache-busting version string for a theme asset.
 */
function theme_craft_asset_version( $relative_path ) {
	if ( ! defined( 'WP_DEBUG' ) || ! WP_DEBUG ) {
		return THEME_CRAFT_VERSION;
	}

	$absolute = THEME_CRAFT_DIR . $relative_path;

	return file_exists( $absolute ) ? (string) filemtime( $absolute ) : THEME_CRAFT_VERSION;
}

/**
 * Get the Google Fonts stylesheet URL.
 */
function theme_craft_fonts_url() {
	$url = 'https://fonts.googleapis.com/css2'
		. '?family=Fraunces:ital,opsz,wght,SOFT,WONK@0,9..144,100..700,0..100,0..1;1,9..144,100..700,0..100,0..1'
		. '&family=Archivo:ital,wdth,wght@0,62..125,400..700;1,62..125,400..700'
		. '&family=Martian+Mono:wdth,wght@75..112.5,300..700'
		. '&display=swap';

	/**
	 * Filter the webfont stylesheet URL.
	 */
	return apply_filters( 'theme_craft_fonts_url', $url );
}

/**
 * Add preconnect hints for the font hosts.
 */
function theme_craft_resource_hints( $hints, $relation_type ) {
	if ( 'preconnect' !== $relation_type || '' === theme_craft_fonts_url() ) {
		return $hints;
	}

	$hints[] = 'https://fonts.googleapis.com';
	$hints[] = [
		'href'        => 'https://fonts.gstatic.com',
		'crossorigin' => 'anonymous',
	];

	return $hints;
}

/**
 * Enqueue front-end styles and scripts.
 */
function theme_craft_scripts() {
	$fonts_url = theme_craft_fonts_url();

	if ( '' !== $fonts_url ) {
		wp_enqueue_style( 'theme-craft-fonts', $fonts_url, [], null );
	}

	wp_enqueue_style(
		'theme-craft-style',
		THEME_CRAFT_URI . '/assets/css/theme.css',
		[],
		theme_craft_asset_version( '/assets/css/theme.css' )
	);

	$script_args = [
		'in_footer' => true,
		'strategy'  => 'defer',
	];

	if ( is_home() || is_front_page() ) {
		wp_enqueue_script(
			'theme-craft-catalog-filter',
			THEME_CRAFT_URI . '/assets/js/catalog-filter.js',
			[],
			theme_craft_asset_version( '/assets/js/catalog-filter.js' ),
			$script_args
		);

		wp_localize_script(
			'theme-craft-catalog-filter',
			'themeCraftCatalog',
			[
				'endpoint' => esc_url_raw( rest_url( 'theme-craft/v1/catalog' ) ),
				'nonce'    => wp_create_nonce( 'wp_rest' ),
				'strings'  => [
					'error' => __( 'Could not load the catalogue. Try again.', 'theme-craft' ),
				],
			]
		);
	}

	if ( is_search() ) {
		wp_enqueue_script(
			'theme-craft-search-filter',
			THEME_CRAFT_URI . '/assets/js/search-filter.js',
			[],
			theme_craft_asset_version( '/assets/js/search-filter.js' ),
			$script_args
		);

		wp_localize_script(
			'theme-craft-search-filter',
			'themeCraftSearch',
			[
				'endpoint' => esc_url_raw( rest_url( 'theme-craft/v1/catalog' ) ),
				'nonce'    => wp_create_nonce( 'wp_rest' ),
				'strings'  => [
					/* translators: %d: number of matching results. */
					'countOne'  => __( '%d theme', 'theme-craft' ),
					/* translators: %d: number of matching results. */
					'countMany' => __( '%d themes', 'theme-craft' ),
					'none'      => __( 'none', 'theme-craft' ),
					'error'     => __( 'Search is unavailable right now.', 'theme-craft' ),
				],
			]
		);
	}

	if ( is_page_template( 'template-pages/template-contact.php' ) ) {
		wp_enqueue_script(
			'theme-craft-contact-form',
			THEME_CRAFT_URI . '/assets/js/contact-form.js',
			[],
			theme_craft_asset_version( '/assets/js/contact-form.js' ),
			$script_args
		);

		wp_localize_script(
			'theme-craft-contact-form',
			'themeCraftContact',
			[
				'endpoint' => esc_url_raw( rest_url( 'theme-craft/v1/contact' ) ),
				'nonce'    => wp_create_nonce( 'wp_rest' ),
				'strings'  => [
					'sending' => __( 'Sending…', 'theme-craft' ),
					'failed'  => __( 'That did not send. Try again, or email us directly.', 'theme-craft' ),
				],
			]
		);
	}

}

/**
 * Enqueue admin assets for the custom field repeaters.
 */
function theme_craft_admin_scripts( $hook_suffix ) {
	if ( 'post.php' !== $hook_suffix && 'post-new.php' !== $hook_suffix ) {
		return;
	}

	$screen = get_current_screen();

	if ( ! $screen instanceof WP_Screen ) {
		return;
	}

	$post_types = array_unique( wp_list_pluck( theme_craft_meta_schema(), 'post_type' ) );

	if ( ! in_array( $screen->post_type, $post_types, true ) ) {
		return;
	}

	wp_enqueue_style(
		'theme-craft-admin',
		THEME_CRAFT_URI . '/assets/css/admin.css',
		[],
		theme_craft_asset_version( '/assets/css/admin.css' )
	);

	wp_enqueue_media();

	wp_enqueue_script(
		'theme-craft-admin-repeater',
		THEME_CRAFT_URI . '/assets/js/admin-repeater.js',
		[ 'media-editor' ],
		theme_craft_asset_version( '/assets/js/admin-repeater.js' ),
		[
			'in_footer' => true,
			'strategy'  => 'defer',
		]
	);

	wp_localize_script(
		'theme-craft-admin-repeater',
		'themeCraftRepeater',
		[
			'rowToken' => THEME_CRAFT_ROW_TOKEN,
			'strings'  => [
				'confirmRemove' => __( 'Remove this row?', 'theme-craft' ),
				'chooseImage'   => __( 'Choose an image', 'theme-craft' ),
				'useImage'      => __( 'Use this image', 'theme-craft' ),
			],
		]
	);
}
