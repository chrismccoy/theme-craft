<?php
/**
 * A search result.
 */

defined( 'ABSPATH' ) || exit;

$theme_craft_score = ( isset( $args['score'] ) && is_array( $args['score'] ) )
	? $args['score']
	: [
		'percent' => 0,
		'label'   => '',
	];

$theme_craft_band = [];

if ( $theme_craft_score['percent'] > 0 && '' !== $theme_craft_score['label'] ) {
	$theme_craft_band = [
		'left'  => sprintf(
			__( 'Match %s%%', 'theme-craft' ),
			number_format_i18n( $theme_craft_score['percent'] )
		),
		'right' => $theme_craft_score['label'],
	];
}

$theme_craft_terms = strtolower(
	implode(
		' ',
		array_filter(
			array_merge(
				[
					get_the_title(),
					(string) theme_craft_meta( 'subtitle' ),
				],
				wp_list_pluck( (array) get_the_category(), 'name' ),
				wp_list_pluck( (array) get_the_tags(), 'name' )
			)
		)
	)
);

get_template_part(
	'template-parts/card',
	null,
	[
		'heading'    => 'h2',
		'band'       => $theme_craft_band,
		'data_terms' => $theme_craft_terms,
	]
);
