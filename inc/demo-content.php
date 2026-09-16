<?php
/**
 * Demo content importer.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Creates and removes the demo catalogue.
 */
class Theme_Craft_Demo_Importer {

	/**
	 * Option holding progress and the record of what was created.
	 */
	const STATE_OPTION = 'theme_craft_demo_state';

	/**
	 * Catalogue items created per request.
	 */
	const POSTS_PER_BATCH = 5;

	/**
	 * Shared gallery images created per request.
	 */
	const IMAGES_PER_BATCH = 4;

	/**
	 * How many gallery images the catalogue shares.
	 */
	const GALLERY_POOL = 12;

	/**
	 * Get the current run state.
	 */
	public static function get_state() {
		$state = get_option( self::STATE_OPTION, [] );

		if ( ! is_array( $state ) || empty( $state ) ) {
			$state = self::fresh_state();
		}

		return $state;
	}

	/**
	 * Build an empty state.
	 */
	private static function fresh_state() {
		return [
			'step'    => 'terms',
			'index'   => 0,
			'created' => [
				'terms'       => [],
				'posts'       => [],
				'pages'       => [],
				'attachments' => [],
				'menus'       => [],
			],
			'gallery' => [],
			'started' => false,
		];
	}

	/**
	 * Persist the run state.
	 */
	private static function save_state( $state ) {
		update_option( self::STATE_OPTION, $state, false );
	}

	/**
	 * Whether a demo import has been completed or is part-way through.
	 */
	public static function has_content() {
		$state = self::get_state();

		return ! empty( $state['started'] );
	}

	/**
	 * Whether the run has finished.
	 */
	public static function is_complete() {
		$state = self::get_state();

		return 'done' === $state['step'];
	}

	/**
	 * Describe progress for the admin screen.
	 */
	public static function get_progress() {
		$state = self::get_state();
		$items = count( theme_craft_demo_items() );

		$weights = [
			'terms'    => 2,
			'gallery'  => 8,
			'pages'    => 5,
			'posts'    => 75,
			'menus'    => 6,
			'settings' => 4,
			'done'     => 0,
		];

		$order = [ 'terms', 'gallery', 'pages', 'posts', 'menus', 'settings', 'done' ];
		$done  = 0;

		foreach ( $order as $step ) {
			if ( $step === $state['step'] ) {
				break;
			}

			$done += $weights[ $step ];
		}

		if ( 'posts' === $state['step'] && $items > 0 ) {
			$done += (int) round( $weights['posts'] * ( $state['index'] / $items ) );
		}

		if ( 'gallery' === $state['step'] ) {
			$done += (int) round( $weights['gallery'] * ( $state['index'] / self::GALLERY_POOL ) );
		}

		$labels = [
			'terms'    => __( 'Creating categories and tags', 'theme-craft' ),
			'gallery'  => __( 'Drawing gallery images', 'theme-craft' ),
			'pages'    => __( 'Creating pages', 'theme-craft' ),
			'posts'    => __( 'Creating catalogue items', 'theme-craft' ),
			'menus'    => __( 'Building menus', 'theme-craft' ),
			'settings' => __( 'Applying settings', 'theme-craft' ),
			'done'     => __( 'Finished', 'theme-craft' ),
		];

		return [
			'percent' => min( 100, max( 0, $done ) ),
			'label'   => $labels[ $state['step'] ],
		];
	}

	/**
	 * Run one batch of work.
	 */
	public static function run_batch() {
		if ( ! Theme_Craft_Demo_Image::is_supported() ) {
			return new WP_Error(
				'theme_craft_no_gd',
				__( 'The GD image extension is not available on this server, so demo images cannot be generated. Ask your host to enable it, then try again.', 'theme-craft' )
			);
		}

		$state            = self::get_state();
		$state['started'] = true;

		switch ( $state['step'] ) {
			case 'terms':
				self::create_terms( $state );

				$state['step']  = 'gallery';
				$state['index'] = 0;
				break;

			case 'gallery':
				$state = self::create_gallery_batch( $state );
				break;

			case 'pages':
				self::create_pages( $state );

				$state['step']  = 'posts';
				$state['index'] = 0;
				break;

			case 'posts':
				$state = self::create_posts_batch( $state );
				break;

			case 'menus':
				self::create_menus( $state );

				$state['step']  = 'settings';
				$state['index'] = 0;
				break;

			case 'settings':
				self::apply_settings( $state );

				$state['step']  = 'done';
				$state['index'] = 0;
				break;
		}

		self::save_state( $state );

		return true;
	}

	/**
	 * Create the categories and tags.
	 */
	private static function create_terms( &$state ) {
		foreach ( theme_craft_demo_categories() as $slug => $category ) {
			$existing = get_term_by( 'slug', $slug, 'category' );

			if ( $existing instanceof WP_Term ) {
				continue;
			}

			$created = wp_insert_term(
				$category['name'],
				'category',
				[
					'slug'        => $slug,
					'description' => $category['description'],
				]
			);

			if ( ! is_wp_error( $created ) ) {
				$state['created']['terms'][] = [ 'id' => (int) $created['term_id'], 'taxonomy' => 'category' ];
			}
		}

		foreach ( theme_craft_demo_tags() as $slug => $name ) {
			$existing = get_term_by( 'slug', $slug, 'post_tag' );

			if ( $existing instanceof WP_Term ) {
				continue;
			}

			$created = wp_insert_term( $name, 'post_tag', [ 'slug' => $slug ] );

			if ( ! is_wp_error( $created ) ) {
				$state['created']['terms'][] = [ 'id' => (int) $created['term_id'], 'taxonomy' => 'post_tag' ];
			}
		}
	}

	/**
	 * Draw a slice of the shared gallery images.
	 */
	private static function create_gallery_batch( $state ) {
		$accents = [ 'ultra', 'ink', 'graphite', 'periwinkle' ];
		$made    = 0;

		while ( $state['index'] < self::GALLERY_POOL && $made < self::IMAGES_PER_BATCH ) {
			$seed = $state['index'];

			$attachment = Theme_Craft_Demo_Image::create_attachment(
				[
					'width'  => 1000,
					'height' => 625,
					'seed'   => $seed + 1,
					'accent' => $accents[ $seed % count( $accents ) ],
					'name'   => 'theme-craft-demo-panel-' . ( $seed + 1 ),
					'title'  => sprintf(
						__( 'Demo panel %d', 'theme-craft' ),
						$seed + 1
					),
					'alt'    => '',
				]
			);

			if ( ! is_wp_error( $attachment ) ) {
				$state['gallery'][]                = $attachment;
				$state['created']['attachments'][] = $attachment;
			}

			$state['index']++;
			$made++;
		}

		if ( $state['index'] >= self::GALLERY_POOL ) {
			$state['step']  = 'pages';
			$state['index'] = 0;
		}

		return $state;
	}

	/**
	 * Create the demo pages.
	 */
	private static function create_pages( &$state ) {
		foreach ( theme_craft_demo_pages() as $page ) {
			$existing = get_page_by_path( $page['slug'] );

			if ( $existing instanceof WP_Post ) {
				continue;
			}

			$page_id = wp_insert_post(
				[
					'post_type'    => 'page',
					'post_status'  => 'publish',
					'post_title'   => $page['title'],
					'post_name'    => $page['slug'],
					'post_content' => $page['content'],
				]
			);

			if ( is_wp_error( $page_id ) || ! $page_id ) {
				continue;
			}

			$state['created']['pages'][] = (int) $page_id;

			if ( '' !== $page['template'] ) {
				update_post_meta( $page_id, '_wp_page_template', $page['template'] );
			}

			update_post_meta( $page_id, THEME_CRAFT_META_PREFIX . 'page_eyebrow', $page['eyebrow'] );
			update_post_meta( $page_id, THEME_CRAFT_META_PREFIX . 'page_lede', $page['lede'] );

			if ( ! empty( $page['stats'] ) ) {
				update_post_meta( $page_id, THEME_CRAFT_META_PREFIX . 'page_stats', $page['stats'] );
			}

			if ( 'contact' === $page['slug'] ) {
				update_post_meta( $page_id, THEME_CRAFT_META_PREFIX . 'quicklinks', theme_craft_demo_quicklinks() );
			}
		}
	}

	/**
	 * Create a slice of the catalogue.
	 */
	private static function create_posts_batch( $state ) {
		$items   = theme_craft_demo_items();
		$total   = count( $items );
		$made    = 0;
		$accents = [ 'ultra', 'ink', 'graphite', 'periwinkle' ];

		while ( $state['index'] < $total && $made < self::POSTS_PER_BATCH ) {
			$index  = $state['index'];
			$fields = theme_craft_demo_item_fields( $index, $items[ $index ] );

			$post_id = wp_insert_post(
				[
					'post_type'     => 'post',
					'post_status'   => 'publish',
					'post_title'    => $fields['title'],
					'post_name'     => $fields['slug'],
					'post_content'  => $fields['content'],
					'post_date_gmt' => $fields['published'],
					'post_date'     => get_date_from_gmt( $fields['published'] ),
				]
			);

			if ( is_wp_error( $post_id ) || ! $post_id ) {
				$state['index']++;
				$made++;

				continue;
			}

			$state['created']['posts'][] = (int) $post_id;

			$category_term = get_term_by( 'slug', $fields['category'], 'category' );

			if ( $category_term instanceof WP_Term ) {
				wp_set_post_terms( $post_id, [ (int) $category_term->term_id ], 'category', false );
			}

			wp_set_post_terms( $post_id, $fields['tags'], 'post_tag', false );

			$meta = $fields['meta'];

			$pool = isset( $state['gallery'] ) ? array_values( $state['gallery'] ) : [];

			if ( ! empty( $pool ) ) {
				$gallery  = [];
				$captions = [ __( 'Home', 'theme-craft' ), __( 'Changelog', 'theme-craft' ), __( 'Careers', 'theme-craft' ) ];

				for ( $slot = 0; $slot < 3; $slot++ ) {
					$gallery[] = [
						'attachment_id' => (string) $pool[ ( $index + $slot ) % count( $pool ) ],
						'caption'       => $captions[ $slot ],
					];
				}

				$meta['gallery'] = $gallery;
			}

			foreach ( $meta as $key => $value ) {
				if ( '' === $value || [] === $value ) {
					continue;
				}

				update_post_meta( $post_id, THEME_CRAFT_META_PREFIX . $key, $value );
			}

			$featured = Theme_Craft_Demo_Image::create_attachment(
				[
					'width'  => 1600,
					'height' => 1200,
					'seed'   => $index,
					'accent' => $accents[ $index % count( $accents ) ],
					'name'   => 'theme-craft-demo-' . $fields['slug'],
					'title'  => $fields['title'],
					'alt'    => sprintf(
						__( '%s preview', 'theme-craft' ),
						$fields['title']
					),
				]
			);

			if ( ! is_wp_error( $featured ) ) {
				set_post_thumbnail( $post_id, $featured );
				wp_update_post(
					[
						'ID'          => $featured,
						'post_parent' => $post_id,
					]
				);

				$state['created']['attachments'][] = $featured;
			}

			$state['index']++;
			$made++;
		}

		if ( $state['index'] >= $total ) {
			$state['step']  = 'menus';
			$state['index'] = 0;
		}

		return $state;
	}

	/**
	 * Build and assign the four menus.
	 */
	private static function create_menus( &$state ) {
		$about     = get_page_by_path( 'about' );
		$contact   = get_page_by_path( 'contact' );
		$downloads = get_page_by_path( 'downloads' );

		$menus = [
			'primary'        => [
				'name'  => __( 'Primary', 'theme-craft' ),
				'items' => [
					[ 'title' => __( 'Catalog', 'theme-craft' ), 'url' => home_url( '/' ) ],
					[ 'title' => __( 'About', 'theme-craft' ), 'page' => $about ],
					[ 'title' => __( 'Downloads', 'theme-craft' ), 'page' => $downloads ],
					[ 'title' => __( 'Contact', 'theme-craft' ), 'page' => $contact ],
				],
			],
			'page-index'     => [
				'name'  => __( 'Page index', 'theme-craft' ),
				'items' => [
					[ 'title' => __( 'About', 'theme-craft' ), 'page' => $about ],
					[ 'title' => __( 'Contact', 'theme-craft' ), 'page' => $contact ],
					[ 'title' => __( 'Downloads', 'theme-craft' ), 'page' => $downloads ],
				],
			],
			'footer-catalog' => [
				'name'  => __( 'Footer catalogue', 'theme-craft' ),
				'items' => [
					[ 'title' => __( 'All themes', 'theme-craft' ), 'url' => home_url( '/' ) ],
					[ 'title' => __( 'Business', 'theme-craft' ), 'term' => [ 'business', 'category' ] ],
					[ 'title' => __( 'Tagged minimal', 'theme-craft' ), 'term' => [ 'minimal', 'post_tag' ] ],
					[ 'title' => __( 'Shop themes', 'theme-craft' ), 'term' => [ 'shop', 'category' ] ],
				],
			],
			'footer-support' => [
				'name'  => __( 'Footer support', 'theme-craft' ),
				'items' => [
					[ 'title' => __( 'Documentation', 'theme-craft' ), 'page' => $about ],
					[ 'title' => __( 'Your downloads', 'theme-craft' ), 'page' => $downloads ],
					[ 'title' => __( 'Contact', 'theme-craft' ), 'page' => $contact ],
				],
			],
		];

		$locations = get_theme_mod( 'nav_menu_locations', [] );
		$locations = is_array( $locations ) ? $locations : [];

		foreach ( $menus as $location => $menu ) {
			$existing = wp_get_nav_menu_object( $menu['name'] );

			if ( $existing ) {
				$menu_id = (int) $existing->term_id;
			} else {
				$menu_id = wp_create_nav_menu( $menu['name'] );

				if ( is_wp_error( $menu_id ) ) {
					continue;
				}

				$state['created']['menus'][] = (int) $menu_id;
			}

			foreach ( $menu['items'] as $item ) {
				$args = [
					'menu-item-title'  => $item['title'],
					'menu-item-status' => 'publish',
				];

				if ( isset( $item['page'] ) && $item['page'] instanceof WP_Post ) {
					$args['menu-item-object']    = 'page';
					$args['menu-item-object-id'] = (int) $item['page']->ID;
					$args['menu-item-type']      = 'post_type';
				} elseif ( isset( $item['term'] ) ) {
					$term = get_term_by( 'slug', $item['term'][0], $item['term'][1] );

					if ( ! $term instanceof WP_Term ) {
						continue;
					}

					$args['menu-item-object']    = $item['term'][1];
					$args['menu-item-object-id'] = (int) $term->term_id;
					$args['menu-item-type']      = 'taxonomy';
				} else {
					$args['menu-item-url']  = $item['url'];
					$args['menu-item-type'] = 'custom';
				}

				wp_update_nav_menu_item( $menu_id, 0, $args );
			}

			$locations[ $location ] = $menu_id;
		}

		set_theme_mod( 'nav_menu_locations', $locations );
	}

	/**
	 * Apply reading settings and seed the Customizer defaults.
	 */
	private static function apply_settings( &$state ) {
		unset( $state );

		update_option( 'show_on_front', 'posts' );

		theme_craft_seed_defaults();
		theme_craft_flush_caches();
	}

	/**
	 * Delete everything the importer created.
	 */
	public static function remove() {
		$state = self::get_state();

		foreach ( $state['created']['posts'] as $post_id ) {
			wp_delete_post( (int) $post_id, true );
		}

		foreach ( $state['created']['pages'] as $page_id ) {
			wp_delete_post( (int) $page_id, true );
		}

		foreach ( $state['created']['attachments'] as $attachment_id ) {
			wp_delete_attachment( (int) $attachment_id, true );
		}

		foreach ( $state['created']['menus'] as $menu_id ) {
			wp_delete_nav_menu( (int) $menu_id );
		}

		foreach ( $state['created']['terms'] as $term ) {
			wp_delete_term( (int) $term['id'], $term['taxonomy'] );
		}

		delete_option( self::STATE_OPTION );

		theme_craft_flush_caches();
	}
}
