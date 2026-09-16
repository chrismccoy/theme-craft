<?php
/**
 * Customizer registration.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Map a schema control type onto a Customizer control type.
 */
function theme_craft_control_type( $type ) {
	$map = [
		'text'     => 'text',
		'textarea' => 'textarea',
		'lines'    => 'textarea',
		'html'     => 'textarea',
		'url'      => 'url',
		'email'    => 'email',
	];

	return isset( $map[ $type ] ) ? $map[ $type ] : 'text';
}

/**
 * Register the theme's Customizer panel, sections, settings and controls.
 */
function theme_craft_customize_register( $wp_customize ) {
	$wp_customize->add_panel(
		'theme_craft',
		[
			'title'       => __( 'Theme Craft content', 'theme-craft' ),
			'description' => __( 'Every piece of copy the theme renders that is not a post, a page or a menu. Each field ships with the design\'s original wording.', 'theme-craft' ),
			'priority'    => 30,
		]
	);

	$section_priority = 10;

	foreach ( theme_craft_setting_schema() as $section_id => $section ) {
		$wp_customize->add_section(
			$section_id,
			[
				'title'       => $section['title'],
				'description' => isset( $section['description'] ) ? $section['description'] : '',
				'panel'       => 'theme_craft',
				'priority'    => $section_priority,
			]
		);

		$section_priority += 10;
		$control_priority  = 10;

		foreach ( $section['settings'] as $setting_id => $setting ) {
			list( $type, $default, $label ) = $setting;

			$wp_customize->add_setting(
				$setting_id,
				[
					'default'           => $default,
					'type'              => 'theme_mod',
					'capability'        => 'edit_theme_options',
					'transport'         => 'refresh',
					'sanitize_callback' => theme_craft_sanitiser_for( $type ),
				]
			);

			$wp_customize->add_control(
				$setting_id,
				[
					'label'       => $label,
					'section'     => $section_id,
					'type'        => theme_craft_control_type( $type ),
					'priority'    => $control_priority,
					'description' => isset( $setting[3] ) ? $setting[3] : '',
				]
			);

			$control_priority += 10;
		}
	}

	if ( isset( $wp_customize->selective_refresh ) ) {
		$blogname = $wp_customize->get_setting( 'blogname' );

		if ( $blogname instanceof WP_Customize_Setting ) {
			$blogname->transport = 'postMessage';

			$wp_customize->selective_refresh->add_partial(
				'blogname',
				[
					'selector'        => '.theme-craft-site-mark',
					'render_callback' => 'theme_craft_render_site_mark_partial',
				]
			);
		}
	}
}

/**
 * Render callback for the wordmark partial.
 */
function theme_craft_render_site_mark_partial() {
	return get_bloginfo( 'name', 'display' );
}
