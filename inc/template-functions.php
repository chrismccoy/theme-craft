<?php
/**
 * Utility helpers.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Prefix applied to every post meta key the theme owns.
 */
const THEME_CRAFT_META_PREFIX = '_theme_craft_';

/**
 * Longest search query the relevance scorer will accept.
 */
const THEME_CRAFT_SEARCH_MAX_LENGTH = 60;

/**
 * How many matches the relevance scorer will rank.
 */
const THEME_CRAFT_SEARCH_SCORE_LIMIT = 60;

/**
 * Read a Customizer value, falling back to the seeded default.
 */
function theme_craft_mod( $key ) {
	$defaults = theme_craft_default_mods();
	$default  = array_key_exists( $key, $defaults ) ? $defaults[ $key ] : '';

	return get_theme_mod( $key, $default );
}

/**
 * Read a post meta value owned by the theme.
 */
function theme_craft_meta( $key, $post_id = null, $default = '' ) {
	$post_id = $post_id ? (int) $post_id : get_the_ID();

	if ( ! $post_id ) {
		return $default;
	}

	$value = get_post_meta( $post_id, THEME_CRAFT_META_PREFIX . $key, true );

	if ( '' === $value || null === $value || [] === $value ) {
		return $default;
	}

	return $value;
}

/**
 * Read a repeater meta value as a list of rows.
 */
function theme_craft_repeater( $key, $post_id = null ) {
	$rows = theme_craft_meta( $key, $post_id, [] );

	if ( ! is_array( $rows ) ) {
		return [];
	}

	return array_values( array_filter( $rows, 'is_array' ) );
}

/**
 * Get a post's pricing type.
 */
function theme_craft_pricing_type( $post_id = null ) {
	return ( 'free' === theme_craft_meta( 'pricing_type', $post_id, 'paid' ) ) ? 'free' : 'paid';
}

/**
 * Get a post's display price.
 */
function theme_craft_price( $post_id = null ) {
	if ( 'free' === theme_craft_pricing_type( $post_id ) ) {
		return (string) theme_craft_mod( 'price_free_label' );
	}

	return (string) theme_craft_meta( 'price', $post_id );
}

/**
 * Resolve the primary action link for a post.
 */
function theme_craft_action_link( $post_id = null ) {
	$post_id = $post_id ? (int) $post_id : get_the_ID();
	$type    = theme_craft_pricing_type( $post_id );
	$price   = theme_craft_price( $post_id );

	if ( 'free' === $type ) {
		$url  = (string) theme_craft_meta( 'download_url', $post_id );
		$size = (string) theme_craft_meta( 'zip_size', $post_id );

		$text = ( '' !== $size )
			? sprintf( __( 'Download — %s', 'theme-craft' ), $size )
			: __( 'Download', 'theme-craft' );
	} else {
		$url = (string) theme_craft_meta( 'purchase_url', $post_id );

		$text = ( '' !== $price )
			? sprintf( __( 'Buy for %s', 'theme-craft' ), $price )
			: __( 'Buy', 'theme-craft' );
	}

	if ( '' === $url && $post_id ) {
		$url = (string) get_permalink( $post_id );
	}

	return [
		'text' => $text,
		'url'  => $url,
		'type' => $type,
	];
}

/**
 * Resolve the header call-to-action button.
 */
function theme_craft_header_cta() {
	if ( is_404() ) {
		$cta = [
			'text'  => (string) theme_craft_mod( 'error_cta_text' ),
			'url'   => (string) theme_craft_mod( 'error_cta_url' ),
			'style' => 'filled',
		];
	} elseif ( is_page_template( 'template-pages/template-downloads.php' ) ) {
		$cta = [
			'text'  => (string) theme_craft_mod( 'downloads_cta_text' ),
			'url'   => (string) theme_craft_mod( 'downloads_cta_url' ),
			'style' => 'inverted',
		];
	} elseif ( is_singular( 'post' ) ) {
		$action = theme_craft_action_link( get_the_ID() );
		$price  = theme_craft_price( get_the_ID() );

		$text = ( 'paid' === $action['type'] && '' !== $price )
			? sprintf( __( 'Buy %1$s — %2$s', 'theme-craft' ), get_the_title(), $price )
			: $action['text'];

		$cta = [
			'text'  => $text,
			'url'   => $action['url'],
			'style' => 'filled',
		];
	} else {
		$cta = [
			'text'  => (string) theme_craft_mod( 'header_cta_text' ),
			'url'   => (string) theme_craft_mod( 'header_cta_url' ),
			'style' => 'filled',
		];
	}

	/**
	 * Filter the resolved header call-to-action.
	 */
	return apply_filters( 'theme_craft_header_cta', $cta );
}

/**
 * Build the data a pager needs, without producing any markup.
 */
function theme_craft_get_pagination( $args = [] ) {
	$query = ( isset( $args['query'] ) && $args['query'] instanceof WP_Query )
		? $args['query']
		: $GLOBALS['wp_query'];

	$end_size = isset( $args['end_size'] ) ? max( 1, (int) $args['end_size'] ) : 1;
	$mid_size = isset( $args['mid_size'] ) ? max( 0, (int) $args['mid_size'] ) : 2;

	$url_for = ( isset( $args['url_callback'] ) && is_callable( $args['url_callback'] ) )
		? $args['url_callback']
		: 'get_pagenum_link';

	$total_pages = (int) $query->max_num_pages;
	$found_posts = (int) $query->found_posts;
	$per_page    = (int) $query->get( 'posts_per_page' );

	if ( 1 > $per_page ) {
		$per_page    = $found_posts;
		$total_pages = 1;
	}

	if ( isset( $args['current'] ) ) {
		$paged = (int) $args['current'];
	} else {
		$paged = (int) get_query_var( 'paged' );

		if ( 1 > $paged ) {
			$paged = (int) get_query_var( 'page' );
		}
	}

	$current = max( 1, $paged );
	$current = min( $current, max( 1, $total_pages ) );

	$first_item = ( 0 === $found_posts ) ? 0 : ( ( $current - 1 ) * $per_page ) + 1;
	$last_item  = ( 0 === $found_posts ) ? 0 : min( $found_posts, $current * $per_page );

	$items          = [];
	$emitted_gap    = false;
	$window_start   = $current - $mid_size;
	$window_end     = $current + $mid_size;

	for ( $page = 1; $page <= $total_pages; $page++ ) {
		$in_window = ( $page <= $end_size )
			|| ( $page > $total_pages - $end_size )
			|| ( $page >= $window_start && $page <= $window_end );

		if ( $in_window ) {
			$items[] = [
				'type'    => 'page',
				'number'  => $page,
				'url'     => (string) call_user_func( $url_for, $page ),
				'current' => ( $page === $current ),
			];

			$emitted_gap = false;

			continue;
		}

		if ( ! $emitted_gap ) {
			$items[]     = [ 'type' => 'ellipsis' ];
			$emitted_gap = true;
		}
	}

	return [
		'current'     => $current,
		'total_pages' => $total_pages,
		'found_posts' => $found_posts,
		'per_page'    => $per_page,
		'first_item'  => $first_item,
		'last_item'   => $last_item,
		'prev'        => [
			'url'      => ( 1 < $current ) ? (string) call_user_func( $url_for, $current - 1 ) : '',
			'disabled' => ( 1 >= $current ),
		],
		'next'        => [
			'url'      => ( $current < $total_pages ) ? (string) call_user_func( $url_for, $current + 1 ) : '',
			'disabled' => ( $current >= $total_pages ),
		],
		'items'       => ( 2 > $total_pages ) ? [] : $items,
	];
}

/**
 * Map a term's post count onto one of the design's eight display sizes.
 */
function theme_craft_get_tag_scale( $count, $min_count, $max_count ) {
	$steps = [
		'text-[1.25rem]',
		'text-[1.375rem]',
		'text-[1.5rem]',
		'text-[1.625rem]',
		'text-[1.875rem]',
		'text-[2rem]',
		'text-[2.25rem]',
		'text-[2.75rem]',
	];

	$last = count( $steps ) - 1;

	if ( $max_count <= $min_count ) {
		return $steps[ (int) floor( $last / 2 ) ];
	}

	$ratio = ( $count - $min_count ) / ( $max_count - $min_count );
	$index = (int) round( $ratio * $last );

	return $steps[ max( 0, min( $last, $index ) ) ];
}

/**
 * Get aggregate statistics for a term.
 */
function theme_craft_get_term_stats( $term_id, $taxonomy = 'category' ) {
	$key = theme_craft_cache_key( 'term_stats', $taxonomy . ':' . (int) $term_id );

	return theme_craft_cache_remember(
		$key,
		static function () use ( $term_id, $taxonomy ) {
			$query = new WP_Query(
				[
					'post_type'              => 'post',
					'post_status'            => 'publish',
					'posts_per_page'         => 100,
					'fields'                 => 'ids',
					'no_found_rows'          => true,
					'update_post_term_cache' => false,
					'ignore_sticky_posts'    => true,
					'tax_query'              => [
						[
							'taxonomy' => $taxonomy,
							'field'    => 'term_id',
							'terms'    => (int) $term_id,
						],
					],
				]
			);

			if ( empty( $query->posts ) ) {
				return [
					'count'          => 0,
					'average_price'  => '',
					'average_rating' => '',
				];
			}

			update_meta_cache( 'post', $query->posts );

			$prices  = [];
			$ratings = [];

			foreach ( $query->posts as $post_id ) {
				$price = theme_craft_meta( 'price', $post_id );

				if ( '' !== $price ) {
					$digits = filter_var( $price, FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION );

					if ( '' !== $digits && is_numeric( $digits ) ) {
						$prices[] = (float) $digits;
					}
				}

				$rating = theme_craft_meta( 'rating', $post_id );

				if ( is_numeric( $rating ) ) {
					$ratings[] = (float) $rating;
				}
			}

			$currency = (string) theme_craft_mod( 'currency_symbol' );

			return [
				'count'          => count( $query->posts ),
				'average_price'  => empty( $prices ) ? '' : $currency . (string) (int) round( array_sum( $prices ) / count( $prices ) ),
				'average_rating' => empty( $ratings ) ? '' : number_format_i18n( array_sum( $ratings ) / count( $ratings ), 1 ),
			];
		},
		12 * HOUR_IN_SECONDS
	);
}

/**
 * Split a search query into comparable terms.
 */
function theme_craft_get_search_terms( $query ) {
	$normalised = strtolower( trim( str_replace( [ "\t", "\n", "\r" ], ' ', $query ) ) );
	$parts      = explode( ' ', $normalised );

	return array_values(
		array_filter(
			$parts,
			static function ( $term ) {
				return '' !== $term;
			}
		)
	);
}

/**
 * Get the relative weight of each scored field.
 */
function theme_craft_search_field_weights() {
	return [
		'title'       => 60,
		'category'    => 25,
		'tags'        => 10,
		'description' => 5,
	];
}

/**
 * Get the display name of each scored field.
 */
function theme_craft_search_field_labels() {
	return [
		'title'       => _x( 'Title', 'search match field', 'theme-craft' ),
		'category'    => _x( 'Category', 'search match field', 'theme-craft' ),
		'tags'        => _x( 'Tags', 'search match field', 'theme-craft' ),
		'description' => _x( 'Description', 'search match field', 'theme-craft' ),
	];
}

/**
 * Build the "Title + category" label from a list of matched fields.
 */
function theme_craft_search_score_label( $fields ) {
	$weights = theme_craft_search_field_weights();
	$labels  = theme_craft_search_field_labels();

	$fields = array_values(
		array_filter(
			(array) $fields,
			static function ( $field ) use ( $weights ) {
				return isset( $weights[ $field ] );
			}
		)
	);

	if ( empty( $fields ) ) {
		return '';
	}

	usort(
		$fields,
		static function ( $a, $b ) use ( $weights ) {
			return $weights[ $b ] <=> $weights[ $a ];
		}
	);

	$fields = array_slice( $fields, 0, 2 );
	$label  = $labels[ array_shift( $fields ) ];

	foreach ( $fields as $extra ) {
		$label = sprintf( _x( '%1$s + %2$s', 'search match fields', 'theme-craft' ), $label, strtolower( $labels[ $extra ] ) );
	}

	return $label;
}

/**
 * Score one post against a set of search terms.
 */
function theme_craft_get_search_score( $post_id, $terms ) {
	$empty = [
		'score'   => 0,
		'percent' => 0,
		'label'   => '',
		'fields'  => [],
	];

	if ( empty( $terms ) ) {
		return $empty;
	}

	$post = get_post( $post_id );

	if ( ! $post instanceof WP_Post ) {
		return $empty;
	}

	$category_names = wp_list_pluck( (array) get_the_category( $post_id ), 'name' );
	$tag_names      = wp_list_pluck( (array) get_the_tags( $post_id ), 'name' );

	$haystacks = [
		'title'       => strtolower( $post->post_title ),
		'category'    => strtolower( implode( ' ', $category_names ) ),
		'tags'        => strtolower( implode( ' ', is_array( $tag_names ) ? $tag_names : [] ) ),
		'description' => strtolower( wp_strip_all_tags( $post->post_excerpt . ' ' . $post->post_content ) ),
	];

	$weights = theme_craft_search_field_weights();
	$total   = 0.0;
	$hits    = [];
	$counts  = count( $terms );

	foreach ( $haystacks as $field => $haystack ) {
		if ( '' === $haystack ) {
			continue;
		}

		$matched = 0;

		foreach ( $terms as $term ) {
			if ( false !== strpos( $haystack, $term ) ) {
				$matched++;
			}
		}

		if ( 0 === $matched ) {
			continue;
		}

		$total += $weights[ $field ] * ( $matched / $counts );

		$hits[] = $field;
	}

	if ( empty( $hits ) ) {
		return $empty;
	}

	$percent = (int) round( 55 + ( min( 100.0, $total ) / 100 ) * 44 );

	return [
		'score'   => (int) round( $total * 100 ),
		'percent' => min( 99, $percent ),
		'label'   => theme_craft_search_score_label( $hits ),
		'fields'  => $hits,
	];
}

/**
 * Score every match for a query, ordered most relevant first.
 */
function theme_craft_get_search_scores( $search_query ) {
	static $memo = [];

	$search_query = trim( (string) $search_query );

	$length = function_exists( 'mb_strlen' ) ? mb_strlen( $search_query ) : strlen( $search_query );

	if ( '' === $search_query || $length > THEME_CRAFT_SEARCH_MAX_LENGTH ) {
		return [];
	}

	$memo_key = strtolower( $search_query );

	if ( isset( $memo[ $memo_key ] ) ) {
		return $memo[ $memo_key ];
	}

	/**
	 * Filter how many matches are ranked before the list is cut.
	 */
	$limit = max( 1, (int) apply_filters( 'theme_craft_search_score_limit', THEME_CRAFT_SEARCH_SCORE_LIMIT ) );

	$key = theme_craft_cache_key( 'search_order', strtolower( $search_query ) . ':' . $limit );

	$scored = theme_craft_cache_remember(
		$key,
		static function () use ( $search_query, $limit ) {
			$query = new WP_Query(
				[
					's'                   => $search_query,
					'post_type'           => 'post',
					'post_status'         => 'publish',
					'posts_per_page'      => $limit,
					'fields'              => 'ids',
					'no_found_rows'       => true,
					'ignore_sticky_posts' => true,
				]
			);

			if ( empty( $query->posts ) ) {
				return [];
			}

			_prime_post_caches( $query->posts, true, false );

			$terms  = theme_craft_get_search_terms( $search_query );
			$scored = [];

			foreach ( $query->posts as $post_id ) {
				$result = theme_craft_get_search_score( $post_id, $terms );

				$scored[ (int) $post_id ] = [
					'score'   => $result['score'],
					'percent' => $result['percent'],
					'fields'  => $result['fields'],
				];
			}

			uasort(
				$scored,
				static function ( $a, $b ) {
					return $b['score'] <=> $a['score'];
				}
			);

			return $scored;
		},
		HOUR_IN_SECONDS,
		wp_using_ext_object_cache() ? 5 * MINUTE_IN_SECONDS : false
	);

	$memo[ $memo_key ] = is_array( $scored ) ? $scored : [];

	return $memo[ $memo_key ];
}

/**
 * Get search result IDs ordered by relevance across the whole result set.
 */
function theme_craft_get_scored_search_ids( $search_query ) {
	return array_map( 'intval', array_keys( theme_craft_get_search_scores( $search_query ) ) );
}

/**
 * Get posts related to the given post.
 */
function theme_craft_get_related_posts( $post_id, $count = 3 ) {
	$post_id = (int) $post_id;
	$count   = max( 1, (int) $count );
	$key     = theme_craft_cache_key( 'related', $post_id . ':' . $count );

	return theme_craft_cache_remember(
		$key,
		static function () use ( $post_id, $count ) {
			$base = [
				'post_type'              => 'post',
				'post_status'            => 'publish',
				'posts_per_page'         => $count,
				'post__not_in'           => [ $post_id ],
				'fields'                 => 'ids',
				'no_found_rows'          => true,
				'update_post_meta_cache' => false,
				'update_post_term_cache' => false,
				'ignore_sticky_posts'    => true,
			];

			$categories = wp_get_post_categories( $post_id );

			if ( ! empty( $categories ) ) {
				$query = new WP_Query( array_merge( $base, [ 'category__in' => $categories ] ) );

				if ( ! empty( $query->posts ) ) {
					return array_map( 'intval', $query->posts );
				}
			}

			$tags = wp_get_post_tags( $post_id, [ 'fields' => 'ids' ] );

			if ( ! empty( $tags ) ) {
				$query = new WP_Query( array_merge( $base, [ 'tag__in' => $tags ] ) );

				return array_map( 'intval', $query->posts );
			}

			return [];
		},
		12 * HOUR_IN_SECONDS
	);
}

/**
 * Estimate reading time in whole minutes.
 */
function theme_craft_get_reading_time( $post_id = null ) {
	$post_id = $post_id ? (int) $post_id : get_the_ID();

	if ( ! $post_id ) {
		return 0;
	}

	$key = theme_craft_cache_key( 'reading_time', $post_id . ':' . get_post_modified_time( 'U', true, $post_id ) );

	return (int) theme_craft_cache_remember(
		$key,
		static function () use ( $post_id ) {
			$content = wp_strip_all_tags( (string) get_post_field( 'post_content', $post_id ) );
			$words   = str_word_count( $content );

			if ( 1 > $words ) {
				return 0;
			}

			/**
			 * Filter the reading speed used for the estimate.
			 */
			$wpm = (int) apply_filters( 'theme_craft_words_per_minute', 200 );

			return max( 1, (int) ceil( $words / max( 1, $wpm ) ) );
		},
		DAY_IN_SECONDS
	);
}

/**
 * Determine whether a post has been meaningfully updated since publication.
 */
function theme_craft_is_updated( $post_id = null ) {
	$post_id = $post_id ? (int) $post_id : get_the_ID();

	if ( ! $post_id ) {
		return false;
	}

	$published = (int) get_post_time( 'U', true, $post_id );
	$modified  = (int) get_post_modified_time( 'U', true, $post_id );

	return ( $modified - $published ) > DAY_IN_SECONDS;
}

/**
 * Parse a "Label | Value" block into rows.
 */
function theme_craft_parse_lines( $value, $limit = 0 ) {
	$rows  = [];
	$lines = explode( "\n", str_replace( "\r", '', (string) $value ) );

	foreach ( $lines as $line ) {
		$line = trim( $line );

		if ( '' === $line ) {
			continue;
		}

		$parts = explode( '|', $line, 2 );

		$rows[] = [
			'label' => trim( $parts[0] ),
			'value' => isset( $parts[1] ) ? trim( $parts[1] ) : '',
		];

		if ( $limit > 0 && count( $rows ) >= $limit ) {
			break;
		}
	}

	return $rows;
}

/**
 * Count published posts in the catalogue.
 */
function theme_craft_total_posts() {
	return (int) theme_craft_cache_remember(
		theme_craft_cache_key( 'total_posts' ),
		static function () {
			$counts = wp_count_posts( 'post' );

			return isset( $counts->publish ) ? (int) $counts->publish : 0;
		},
		12 * HOUR_IN_SECONDS
	);
}

/**
 * Build running head slots from a setting, resolving its tokens.
 */
function theme_craft_running_head_slots( $setting, $tokens = [] ) {
	$rows = theme_craft_parse_lines( theme_craft_mod( $setting ), 4 );

	if ( empty( $rows ) ) {
		return [];
	}

	$tokens = array_merge(
		[
			'count' => (string) number_format_i18n( theme_craft_total_posts() ),
			'year'  => (string) date_i18n( 'Y' ),
		],
		$tokens
	);

	$search  = [];
	$replace = [];

	foreach ( $tokens as $name => $value ) {
		$search[]  = '{' . $name . '}';
		$replace[] = (string) $value;
	}

	foreach ( $rows as $index => $row ) {
		$rows[ $index ]['value'] = trim( str_replace( $search, $replace, $row['value'] ) );

		if ( false !== strpos( $rows[ $index ]['value'], '{' ) ) {
			$rows[ $index ]['value'] = '';
		}
	}

	return $rows;
}

/**
 * Build a structured index of published posts by year and month.
 */
function theme_craft_get_archive_index() {
	return theme_craft_cache_remember(
		theme_craft_cache_key( 'archive_index' ),
		static function () {
			global $wpdb;

			$rows = $wpdb->get_results(
				"SELECT YEAR( post_date ) AS post_year,
				        MONTH( post_date ) AS post_month,
				        COUNT( * ) AS post_count
				 FROM {$wpdb->posts}
				 WHERE post_type = 'post'
				   AND post_status = 'publish'
				 GROUP BY post_year, post_month
				 ORDER BY post_year DESC, post_month DESC"
			);

			if ( empty( $rows ) ) {
				return [];
			}

			$years = [];

			foreach ( $rows as $row ) {
				$year  = (int) $row->post_year;
				$month = (int) $row->post_month;
				$count = (int) $row->post_count;

				if ( ! isset( $years[ $year ] ) ) {
					$years[ $year ] = [
						'year'   => $year,
						'total'  => 0,
						'months' => [],
					];
				}

				$years[ $year ]['total'] += $count;

				$years[ $year ]['months'][] = [
					'month' => $month,
					'label' => date_i18n( 'M', mktime( 0, 0, 0, $month, 1, $year ) ),
					'count' => $count,
					'url'   => (string) get_month_link( $year, $month ),
				];
			}

			return array_values( $years );
		},
		12 * HOUR_IN_SECONDS
	);
}

/**
 * Find the nearest month with posts, in either direction.
 */
function theme_craft_get_adjacent_month( $year, $month, $direction, $index = null ) {
	$index = is_array( $index ) ? $index : theme_craft_get_archive_index();
	$flat  = [];

	foreach ( $index as $entry ) {
		foreach ( $entry['months'] as $item ) {
			$flat[] = [
				'stamp' => ( $entry['year'] * 100 ) + $item['month'],
				'label' => date_i18n( 'F Y', mktime( 0, 0, 0, $item['month'], 1, $entry['year'] ) ),
				'url'   => $item['url'],
			];
		}
	}

	if ( empty( $flat ) ) {
		return null;
	}

	$current = ( (int) $year * 100 ) + (int) $month;
	$best    = null;

	foreach ( $flat as $item ) {
		if ( $direction < 0 && $item['stamp'] < $current ) {
			if ( null === $best || $item['stamp'] > $best['stamp'] ) {
				$best = $item;
			}
		}

		if ( $direction > 0 && $item['stamp'] > $current ) {
			if ( null === $best || $item['stamp'] < $best['stamp'] ) {
				$best = $item;
			}
		}
	}

	if ( null === $best ) {
		return null;
	}

	return [
		'label' => $best['label'],
		'url'   => $best['url'],
	];
}

/**
 * Count the tags in use across the catalogue.
 */
function theme_craft_count_tags() {
	$count = wp_count_terms(
		[
			'taxonomy'   => 'post_tag',
			'hide_empty' => true,
		]
	);

	return is_wp_error( $count ) ? 0 : (int) $count;
}

/**
 * Get the categories used by the catalogue filter.
 */
function theme_craft_get_catalog_categories() {
	$terms = get_terms(
		[
			'taxonomy'   => 'category',
			'hide_empty' => true,
			'orderby'    => 'count',
			'order'      => 'DESC',
			'number'     => 100,
		]
	);

	return is_wp_error( $terms ) ? [] : $terms;
}
