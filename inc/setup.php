<?php
/**
 * Theme setup and main query adjustments.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register theme supports, menu locations and image sizes.
 */
function theme_craft_setup() {
	load_theme_textdomain( 'theme-craft', THEME_CRAFT_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );

	add_theme_support(
		'html5',
		[
			'search-form',
			'gallery',
			'caption',
			'style',
			'script',
		]
	);

	register_nav_menus(
		[
			'primary'         => esc_html__( 'Primary', 'theme-craft' ),
			'page-index'      => esc_html__( 'Page Index (sidebar on pages)', 'theme-craft' ),
			'footer-catalog'  => esc_html__( 'Footer — first column', 'theme-craft' ),
			'footer-support'  => esc_html__( 'Footer — second column', 'theme-craft' ),
		]
	);

	add_image_size( 'theme-craft-card', 800, 600, true );
	add_image_size( 'theme-craft-preview', 1600, 1000, true );
	add_image_size( 'theme-craft-thumb', 500, 312, true );
	add_image_size( 'theme-craft-download', 600, 375, true );
	add_image_size( 'theme-craft-ledger', 300, 225, true );
	add_image_size( 'theme-craft-mini', 200, 140, true );

	set_post_thumbnail_size( 800, 600, true );
}

/**
 * Expose the theme's image sizes in the media size dropdown.
 */
function theme_craft_image_size_names( $sizes ) {
	return array_merge(
		$sizes,
		[
			'theme-craft-card'     => esc_html__( 'Catalogue card (800×600)', 'theme-craft' ),
			'theme-craft-preview'  => esc_html__( 'Large preview (1600×1000)', 'theme-craft' ),
			'theme-craft-thumb'    => esc_html__( 'Gallery thumbnail (500×312)', 'theme-craft' ),
			'theme-craft-download' => esc_html__( 'Download card (600×375)', 'theme-craft' ),
		]
	);
}
add_filter( 'image_size_names_choose', 'theme_craft_image_size_names' );

/**
 * Set per-view post counts on the main query.
 */
function theme_craft_adjust_queries( $query ) {
	if ( is_admin() || ! $query->is_main_query() ) {
		return;
	}

	if ( $query->is_home() ) {
		$query->set( 'posts_per_page', 6 );

		return;
	}

	if ( $query->is_date() ) {
		$query->set( 'posts_per_page', 3 );

		return;
	}

	if ( $query->is_category() || $query->is_tag() ) {
		$query->set( 'posts_per_page', 6 );

		return;
	}

	if ( $query->is_search() ) {
		$query->set( 'posts_per_page', 6 );

		$ordered = theme_craft_get_scored_search_ids( (string) $query->get( 's' ) );

		$query->set( 'post__in', empty( $ordered ) ? [ 0 ] : $ordered );
		$query->set( 'orderby', 'post__in' );
	}
}

/**
 * Prime the attachment caches behind a set of post thumbnails.
 */
function theme_craft_prime_thumbnails( $posts, $query ) {
	if ( is_admin() || empty( $posts ) ) {
		return $posts;
	}

	if ( ! reset( $posts ) instanceof WP_Post ) {
		return $posts;
	}

	if ( false === $query->get( 'update_post_meta_cache' ) ) {
		return $posts;
	}

	if ( $query->is_singular() && ! $query->is_singular( 'post' ) ) {
		return $posts;
	}

	update_post_thumbnail_cache( $query );

	return $posts;
}
add_filter( 'the_posts', 'theme_craft_prime_thumbnails', 10, 2 );

/**
 * Drop the built-in search clause once the scored IDs are in place.
 */
function theme_craft_drop_search_clause( $search, $query ) {
	if ( is_admin() || ! $query->is_main_query() || ! $query->is_search() ) {
		return $search;
	}

	return $query->get( 'post__in' ) ? '' : $search;
}
add_filter( 'posts_search', 'theme_craft_drop_search_clause', 10, 2 );
