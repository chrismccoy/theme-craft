<?php
/**
 * Theme functions and definitions.
 */

defined( 'ABSPATH' ) || exit;

define( 'THEME_CRAFT_VERSION', '1.0.0' );
define( 'THEME_CRAFT_DIR', get_template_directory() );
define( 'THEME_CRAFT_URI', get_template_directory_uri() );

if ( ! isset( $content_width ) ) {
	$content_width = 1440;
}

require THEME_CRAFT_DIR . '/inc/customizer-defaults.php';
require THEME_CRAFT_DIR . '/inc/template-functions.php';
require THEME_CRAFT_DIR . '/inc/cache.php';
require THEME_CRAFT_DIR . '/inc/template-tags.php';
require THEME_CRAFT_DIR . '/inc/navigation.php';
require THEME_CRAFT_DIR . '/inc/setup.php';
require THEME_CRAFT_DIR . '/inc/enqueue.php';
require THEME_CRAFT_DIR . '/inc/customizer.php';
require THEME_CRAFT_DIR . '/inc/meta-fields.php';
require THEME_CRAFT_DIR . '/inc/meta-boxes.php';
require THEME_CRAFT_DIR . '/inc/schema.php';
require THEME_CRAFT_DIR . '/inc/rest-catalog.php';
require THEME_CRAFT_DIR . '/inc/rest-contact.php';

if ( is_admin() ) {
	require THEME_CRAFT_DIR . '/inc/demo-data.php';
	require THEME_CRAFT_DIR . '/inc/demo-images.php';
	require THEME_CRAFT_DIR . '/inc/demo-content.php';
	require THEME_CRAFT_DIR . '/inc/admin-demo.php';
}

add_action( 'after_setup_theme', 'theme_craft_setup' );
add_action( 'after_switch_theme', 'theme_craft_seed_defaults' );
add_action( 'pre_get_posts', 'theme_craft_adjust_queries' );

add_action( 'wp_enqueue_scripts', 'theme_craft_scripts' );
add_action( 'admin_enqueue_scripts', 'theme_craft_admin_scripts' );
add_filter( 'wp_resource_hints', 'theme_craft_resource_hints', 10, 2 );

add_action( 'customize_register', 'theme_craft_customize_register' );
add_action( 'init', 'theme_craft_register_meta' );
add_action( 'add_meta_boxes', 'theme_craft_register_meta_boxes' );
add_action( 'save_post', 'theme_craft_save_meta_boxes', 10, 2 );

add_action( 'wp_head', 'theme_craft_output_schema', 20 );

add_action( 'rest_api_init', 'theme_craft_register_catalog_route' );
add_action( 'rest_api_init', 'theme_craft_register_contact_route' );
add_action( 'admin_post_theme_craft_contact', 'theme_craft_handle_contact_post' );
add_action( 'admin_post_nopriv_theme_craft_contact', 'theme_craft_handle_contact_post' );

if ( is_admin() ) {
	add_action( 'admin_menu', 'theme_craft_demo_menu' );
	add_action( 'admin_head', 'theme_craft_demo_head' );
	add_action( 'admin_post_theme_craft_demo_run', 'theme_craft_demo_handle_run' );
	add_action( 'admin_post_theme_craft_demo_reset', 'theme_craft_demo_handle_reset' );
}

add_action( 'save_post', 'theme_craft_flush_post_caches', 10, 2 );
add_action( 'transition_post_status', 'theme_craft_flush_status_caches', 10, 3 );
add_action( 'deleted_post', 'theme_craft_flush_caches' );
add_action( 'customize_save_after', 'theme_craft_flush_caches' );
add_action( 'switch_theme', 'theme_craft_flush_caches' );
