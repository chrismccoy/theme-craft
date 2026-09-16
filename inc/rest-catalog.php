<?php
/**
 * Catalogue REST endpoint.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register the catalogue route.
 */
function theme_craft_register_catalog_route() {
	register_rest_route(
		'theme-craft/v1',
		'/catalog',
		[
			'methods'             => WP_REST_Server::READABLE,
			'callback'            => 'theme_craft_rest_catalog',
			'permission_callback' => '__return_true',
			'args'                => [
				'category' => [
					'type'              => 'string',
					'default'           => '',
					'sanitize_callback' => 'theme_craft_sanitize_slug',
				],
				'search'   => [
					'type'              => 'string',
					'default'           => '',
					'sanitize_callback' => 'sanitize_text_field',
				],
				'paged'    => [
					'type'              => 'integer',
					'default'           => 1,
					'sanitize_callback' => 'absint',
				],
				'per_page' => [
					'type'              => 'integer',
					'default'           => 6,
					'sanitize_callback' => 'absint',
				],
			],
		]
	);
}

/**
 * Sanitise a category slug arriving from a REST request.
 */
function theme_craft_sanitize_slug( $value ) {
	return sanitize_title( (string) $value );
}

/**
 * Return a rendered slice of the catalogue.
 */
function theme_craft_rest_catalog( $request ) {
	$category = (string) $request->get_param( 'category' );
	$search   = trim( (string) $request->get_param( 'search' ) );
	$paged    = max( 1, (int) $request->get_param( 'paged' ) );
	$per_page = min( 24, max( 1, (int) $request->get_param( 'per_page' ) ) );

	$args = [
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'posts_per_page'      => $per_page,
		'paged'               => $paged,
		'ignore_sticky_posts' => true,
	];

	if ( '' !== $category ) {
		$args['category_name'] = $category;
	}

	if ( '' !== $search ) {
		$ordered = theme_craft_get_scored_search_ids( $search );

		if ( empty( $ordered ) ) {
			return rest_ensure_response(
				[
					'canonical'  => theme_craft_catalog_url( 1, $category, $search ),
					'grid'       => theme_craft_capture(
						'theme_craft_catalog_grid',
						new WP_Query(
							[
								'post__in'       => [ 0 ],
								'posts_per_page' => 1,
								'no_found_rows'  => true,
							]
						)
					),
					'pagination' => '',
					'found'      => 0,
					'label'      => theme_craft_result_label( 0 ),
				]
			);
		}

		$args['post__in'] = $ordered;
		$args['orderby']  = 'post__in';

		unset( $args['s'] );
	}

	$query = new WP_Query( $args );

	$pagination = theme_craft_get_pagination(
		[
			'query'        => $query,
			'current'      => $paged,
			'url_callback' => static function ( $page ) use ( $category, $search ) {
				return theme_craft_catalog_url( $page, $category, $search );
			},
		]
	);

	$response = [
		'canonical'  => theme_craft_catalog_url( $paged, $category, $search ),
		'grid'       => theme_craft_capture( 'theme_craft_catalog_grid', $query ),
		'pagination' => theme_craft_capture(
			'theme_craft_pagination',
			[
				'pagination' => $pagination,
				'noun'       => __( 'Themes', 'theme-craft' ),
			]
		),
		'found'      => (int) $query->found_posts,
		'label'      => theme_craft_result_label( (int) $query->found_posts ),
	];

	wp_reset_postdata();

	return rest_ensure_response( $response );
}

/**
 * Build a front-end URL for a filtered catalogue page.
 */
function theme_craft_catalog_url( $page, $category, $search ) {
	$base = (string) home_url( '/' );

	if ( '' !== $category ) {
		$term = get_category_by_slug( $category );

		if ( $term instanceof WP_Term ) {
			$link = (string) get_category_link( $term->term_id );

			if ( '' !== $link ) {
				$base = $link;
			}
		}
	}

	$query = [];

	if ( '' !== $search ) {
		$query['s'] = $search;
	}

	if ( $page > 1 ) {
		if ( '' !== (string) get_option( 'permalink_structure' ) ) {
			$base = trailingslashit( $base ) . 'page/' . (int) $page . '/';
		} else {
			$query['paged'] = (int) $page;
		}
	}

	return empty( $query ) ? $base : add_query_arg( $query, $base );
}

/**
 * Format a result count for display.
 */
function theme_craft_result_label( $found ) {
	return sprintf(
		esc_html( _n( '%s theme', '%s themes', $found, 'theme-craft' ) ),
		number_format_i18n( $found )
	);
}

/**
 * Capture the output of a template tag as a string.
 */
function theme_craft_capture( $callback, $argument = null ) {
	if ( ! is_callable( $callback ) ) {
		return '';
	}

	ob_start();
	call_user_func( $callback, $argument );

	return (string) ob_get_clean();
}
