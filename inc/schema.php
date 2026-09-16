<?php
/**
 * Schema.org structured data.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Print the JSON-LD graph for the current view.
 */
function theme_craft_output_schema() {
	/**
	 * Filter whether structured data is emitted.
	 */
	if ( ! apply_filters( 'theme_craft_enable_schema', true ) ) {
		return;
	}

	$graph = array_values( array_filter( theme_craft_schema_graph() ) );

	if ( empty( $graph ) ) {
		return;
	}

	$payload = wp_json_encode(
		[
			'@context' => 'https://schema.org',
			'@graph'   => $graph,
		],
		JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE
	);

	if ( false === $payload ) {
		return;
	}

	printf(
		"<script type=\"application/ld+json\">%s</script>\n",
		$payload
	);
}

/**
 * Assemble the nodes describing the current view.
 */
function theme_craft_schema_graph() {
	$graph = [ theme_craft_schema_organisation() ];

	if ( is_front_page() || is_home() ) {
		$graph[] = theme_craft_schema_website();

		return $graph;
	}

	if ( is_singular( 'post' ) ) {
		$graph[] = theme_craft_schema_product();
		$graph[] = theme_craft_schema_breadcrumbs();

		return $graph;
	}

	if ( is_page() ) {
		$graph[] = [
			'@type'      => 'WebPage',
			'@id'        => get_permalink() . '#webpage',
			'url'        => get_permalink(),
			'name'       => get_the_title(),
			'inLanguage' => get_bloginfo( 'language' ),
			'dateModified' => get_the_modified_date( DATE_W3C ),
		];

		$graph[] = theme_craft_schema_breadcrumbs();

		return $graph;
	}

	if ( is_archive() || is_search() ) {
		$graph[] = theme_craft_schema_breadcrumbs();
	}

	return $graph;
}

/**
 * Describe the site's publisher.
 */
function theme_craft_schema_organisation() {
	return [
		'@type' => 'Organization',
		'@id'   => home_url( '/' ) . '#organization',
		'name'  => get_bloginfo( 'name' ),
		'url'   => home_url( '/' ),
	];
}

/**
 * Describe the site itself, including its search action.
 */
function theme_craft_schema_website() {
	return [
		'@type'           => 'WebSite',
		'@id'             => home_url( '/' ) . '#website',
		'url'             => home_url( '/' ),
		'name'            => get_bloginfo( 'name' ),
		'description'     => get_bloginfo( 'description' ),
		'inLanguage'      => get_bloginfo( 'language' ),
		'publisher'       => [ '@id' => home_url( '/' ) . '#organization' ],
		'potentialAction' => [
			'@type'       => 'SearchAction',
			'target'      => [
				'@type'       => 'EntryPoint',
				'urlTemplate' => home_url( '/?s={search_term_string}' ),
			],
			'query-input' => 'required name=search_term_string',
		],
	];
}

/**
 * Describe a catalogue item.
 */
function theme_craft_schema_product() {
	$post_id = get_the_ID();

	$product = [
		'@type'       => 'Product',
		'@id'         => get_permalink() . '#product',
		'name'        => get_the_title(),
		'url'         => get_permalink(),
		'description' => wp_strip_all_tags( (string) theme_craft_meta( 'lede', $post_id, get_the_excerpt() ) ),
		'brand'       => [ '@id' => home_url( '/' ) . '#organization' ],
	];

	if ( has_post_thumbnail( $post_id ) ) {
		$image = get_the_post_thumbnail_url( $post_id, 'theme-craft-preview' );

		if ( $image ) {
			$product['image'] = $image;
		}
	}

	$version = (string) theme_craft_meta( 'version', $post_id );

	if ( '' !== $version ) {
		$product['releaseNotes'] = $version;
	}

	$action   = theme_craft_action_link( $post_id );
	$is_free  = ( 'free' === $action['type'] );
	$raw      = $is_free ? '0' : (string) theme_craft_meta( 'price', $post_id );
	$numeric  = filter_var( $raw, FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION );

	if ( is_numeric( $numeric ) ) {
		$product['offers'] = [
			'@type'         => 'Offer',
			'price'         => (string) $numeric,
			'priceCurrency' => (string) theme_craft_mod( 'currency_code' ),
			'availability'  => 'https://schema.org/InStock',
			'url'           => '' !== $action['url'] ? $action['url'] : get_permalink(),
		];
	}

	$rating = theme_craft_meta( 'rating', $post_id );
	$count  = filter_var( (string) theme_craft_meta( 'rating_count', $post_id ), FILTER_SANITIZE_NUMBER_INT );

	if ( is_numeric( $rating ) && is_numeric( $count ) && (int) $count > 0 ) {
		$product['aggregateRating'] = [
			'@type'       => 'AggregateRating',
			'ratingValue' => (string) $rating,
			'ratingCount' => (string) (int) $count,
			'bestRating'  => '5',
			'worstRating' => '1',
		];
	}

	return $product;
}

/**
 * Describe the trail leading to the current view.
 */
function theme_craft_schema_breadcrumbs() {
	$crumbs = [
		[
			'name' => (string) get_bloginfo( 'name' ),
			'url'  => (string) home_url( '/' ),
		],
	];

	if ( is_singular( 'post' ) ) {
		$categories = get_the_category();

		if ( ! empty( $categories ) ) {
			$crumbs[] = [
				'name' => $categories[0]->name,
				'url'  => (string) get_category_link( $categories[0]->term_id ),
			];
		}

		$crumbs[] = [
			'name' => get_the_title(),
			'url'  => (string) get_permalink(),
		];
	} elseif ( is_page() ) {
		$crumbs[] = [
			'name' => get_the_title(),
			'url'  => (string) get_permalink(),
		];
	} elseif ( is_category() || is_tag() ) {
		$term = get_queried_object();

		if ( $term instanceof WP_Term ) {
			$crumbs[] = [
				'name' => $term->name,
				'url'  => (string) get_term_link( $term ),
			];
		}
	} elseif ( is_search() ) {
		$crumbs[] = [
			'name' => sprintf(
				__( 'Search: %s', 'theme-craft' ),
				get_search_query()
			),
			'url'  => (string) get_search_link(),
		];
	} elseif ( is_date() ) {
		$crumbs[] = [
			'name' => (string) get_the_date( 'F Y' ),
			'url'  => (string) get_month_link( (int) get_the_date( 'Y' ), (int) get_the_date( 'm' ) ),
		];
	}

	if ( 2 > count( $crumbs ) ) {
		return null;
	}

	$items = [];

	foreach ( $crumbs as $position => $crumb ) {
		$items[] = [
			'@type'    => 'ListItem',
			'position' => $position + 1,
			'name'     => $crumb['name'],
			'item'     => $crumb['url'],
		];
	}

	return [
		'@type'           => 'BreadcrumbList',
		'itemListElement' => $items,
	];
}
