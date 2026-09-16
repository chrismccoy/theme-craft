<?php
/**
 * Template tags.
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'theme_craft_skip_link' ) ) :
	/**
	 * Print the skip-to-content link.
	 */
	function theme_craft_skip_link() {
		?>
		<a class="skip-link" href="#primary"><?php esc_html_e( 'Skip to content', 'theme-craft' ); ?></a>
		<?php
	}
endif;

if ( ! function_exists( 'theme_craft_icon' ) ) :
	/**
	 * Print one of the theme's inline icons.
	 */
	function theme_craft_icon( $name ) {
		$open  = '<svg viewBox="0 0 16 16" class="h-3 w-3 shrink-0" fill="none" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">';
		$close = '</svg>';

		$paths = [
			'calendar' => '<rect x="3.93" y="3.27" width="8.15" height="7.44" rx=".71"/><path d="M3.93 5.75h8.15M6.23 2.21v1.77M9.77 2.21v1.77"/>',
			'folder'   => '<path d="M2.41 10.71v-8.5h3.76l1.34 1.78h6.08v6.72z"/>',
			'tag'      => '<path d="M6.56 2.21 5.56 10.71M10.58 2.21l-1 8.5M3.78 4.83h8.35M3.47 8.08h8.35"/>',
			'version'  => '<path d="M3.75 2.21h3.69l4.81 4.81-3.69 3.69-4.81-4.81z"/><circle cx="5.88" cy="4.33" r=".72"/>',
		];

		if ( ! isset( $paths[ $name ] ) ) {
			return;
		}

		echo $open . $paths[ $name ] . $close;
	}
endif;

if ( ! function_exists( 'theme_craft_site_mark' ) ) :
	/**
	 * Print the wordmark.
	 */
	function theme_craft_site_mark( $linked = true ) {
		$classes = "font-display text-[1.375rem] leading-none tracking-[-0.03em] [font-variation-settings:'opsz'_36,'SOFT'_30,'WONK'_1]";
		$suffix  = (string) theme_craft_mod( 'mark_suffix' );

		$classes .= ' theme-craft-site-mark';

		if ( $linked ) {
			printf(
				'<a href="%1$s" class="%2$s focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-ultra" aria-label="%3$s">%4$s',
				esc_url( home_url( '/' ) ),
				esc_attr( $classes ),
				esc_attr( sprintf( __( '%s, home', 'theme-craft' ), get_bloginfo( 'name' ) ) ),
				esc_html( get_bloginfo( 'name' ) )
			);
		} else {
			printf( '<p class="%1$s">%2$s', esc_attr( $classes ), esc_html( get_bloginfo( 'name' ) ) );
		}

		if ( '' !== $suffix ) {
			printf( '<span class="text-graphite">%s</span>', esc_html( $suffix ) );
		}

		if ( $linked ) {
			echo '</a>';
		} else {
			echo '</p>';
		}
	}
endif;

if ( ! function_exists( 'theme_craft_primary_nav' ) ) :
	/**
	 * Print the primary navigation links.
	 */
	function theme_craft_primary_nav() {
		if ( ! has_nav_menu( 'primary' ) ) {
			return;
		}

		wp_nav_menu(
			[
				'theme_location'      => 'primary',
				'container'           => false,
				'items_wrap'          => '%3$s',
				'depth'               => 1,
				'fallback_cb'         => false,
				'walker'              => new Theme_Craft_Nav_Walker(),
				'theme_craft_variant' => 'primary',
			]
		);
	}
endif;

if ( ! function_exists( 'theme_craft_page_index_nav' ) ) :
	/**
	 * Print the sticky page index used on pages.
	 */
	function theme_craft_page_index_nav() {
		if ( ! has_nav_menu( 'page-index' ) ) {
			return;
		}

		?>
		<p class="font-mono text-meta uppercase text-graphite"><?php echo esc_html( theme_craft_mod( 'page_index_title' ) ); ?></p>
		<nav class="mt-4 flex flex-col items-start gap-1" aria-label="<?php esc_attr_e( 'Pages', 'theme-craft' ); ?>">
			<?php
			wp_nav_menu(
				[
					'theme_location'      => 'page-index',
					'container'           => false,
					'items_wrap'          => '%3$s',
					'depth'               => 1,
					'fallback_cb'         => false,
					'walker'              => new Theme_Craft_Nav_Walker(),
					'theme_craft_variant' => 'pill',
				]
			);
			?>
		</nav>
		<?php
	}
endif;

if ( ! function_exists( 'theme_craft_footer_nav' ) ) :
	/**
	 * Print one footer navigation column.
	 */
	function theme_craft_footer_nav( $location, $title, $col_class ) {
		if ( ! has_nav_menu( $location ) ) {
			return;
		}

		?>
		<nav class="<?php echo esc_attr( $col_class ); ?>" aria-label="<?php echo esc_attr( $title ); ?>">
			<p class="font-mono text-meta uppercase text-graphite"><?php echo esc_html( $title ); ?></p>
			<?php
			wp_nav_menu(
				[
					'theme_location' => $location,
					'container'      => false,
					'depth'          => 1,
					'fallback_cb'    => false,
					'menu_class'     => 'mt-4 space-y-2 text-[14px]',
				]
			);
			?>
		</nav>
		<?php
	}
endif;

if ( ! function_exists( 'theme_craft_header_cta_button' ) ) :
	/**
	 * Print the call-to-action button at the end of the primary navigation.
	 */
	function theme_craft_header_cta_button() {
		$cta = theme_craft_header_cta();

		if ( '' === $cta['text'] || '' === $cta['url'] ) {
			return;
		}

		$base = 'inline-flex items-center justify-center gap-2 rounded border px-3.5 py-2 font-mono text-spec uppercase shadow-key transition duration-150 hover:-translate-x-px hover:-translate-y-px hover:shadow-key-slip active:translate-x-px active:translate-y-px active:shadow-key-press focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-ultra motion-reduce:transition-none';

		$style = ( 'inverted' === $cta['style'] )
			? 'border-ink bg-plate text-ink'
			: 'border-ink bg-ink text-plate';

		printf(
			'<a href="%1$s" class="%2$s">%3$s</a>',
			esc_url( $cta['url'] ),
			esc_attr( $base . ' ' . $style ),
			esc_html( $cta['text'] )
		);
	}
endif;

if ( ! function_exists( 'theme_craft_running_head' ) ) :
	/**
	 * Print the running head strip beneath the site header.
	 */
	function theme_craft_running_head( $slots ) {
		$slots = array_values(
			array_filter(
				$slots,
				static function ( $slot ) {
					return is_array( $slot ) && '' !== trim( (string) $slot['label'] ) . trim( (string) $slot['value'] );
				}
			)
		);

		if ( empty( $slots ) ) {
			return;
		}

		$last = count( $slots ) - 1;
		?>
		<div class="overflow-x-auto border-y border-rule [scrollbar-width:none] [&::-webkit-scrollbar]:hidden">
			<div class="mx-auto w-full max-w-shell px-6 md:px-10">
				<div class="flex w-full min-w-max font-mono text-[0.625rem] uppercase tracking-[0.08em]">
					<?php foreach ( $slots as $index => $slot ) : ?>
						<?php
						if ( 0 === $index ) {
							$slot_class = 'flex items-center gap-2 whitespace-nowrap py-3 pr-5 text-graphite';
						} else {
							$slot_class = 'flex items-center gap-2 whitespace-nowrap border-l border-hair px-5 py-3 text-graphite';
						}

						if ( $index === $last && 0 !== $last ) {
							$slot_class = 'ml-auto ' . $slot_class;
						}
						?>
						<span class="<?php echo esc_attr( $slot_class ); ?>">
							<?php echo esc_html( $slot['label'] ); ?>
							<b class="font-normal text-ink"><?php echo esc_html( $slot['value'] ); ?></b>
						</span>
					<?php endforeach; ?>
				</div>
			</div>
		</div>
		<?php
	}
endif;

if ( ! function_exists( 'theme_craft_price_tag' ) ) :
	/**
	 * Print a post's price in the design's numeric treatment.
	 */
	function theme_craft_price_tag( $post_id = null ) {
		$price = theme_craft_price( $post_id );

		if ( '' === $price ) {
			return;
		}

		printf(
			'<span class="font-mono text-[0.8125rem] font-medium tracking-[0.02em] text-ultra [font-feature-settings:\'tnum\'_1]">%s</span>',
			esc_html( $price )
		);
	}
endif;

if ( ! function_exists( 'theme_craft_card_meta' ) ) :
	/**
	 * Print the date, category and tag row shown on catalogue cards.
	 */
	function theme_craft_card_meta() {
		$categories = get_the_category();
		$tags       = get_the_tags();
		$link_class = 'underline decoration-well decoration-1 underline-offset-[3px] transition-colors hover:text-ink hover:decoration-ultra focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ultra';
		?>
		<span class="flex flex-wrap items-center gap-x-3.5 gap-y-1.5 font-mono text-spec uppercase text-graphite">
			<span class="inline-flex items-center gap-1.5">
				<span class="sr-only"><?php esc_html_e( 'Published: ', 'theme-craft' ); ?></span>
				<?php theme_craft_icon( 'calendar' ); ?>
				<?php echo esc_html( get_the_date( 'M d' ) ); ?>
			</span>

			<?php if ( ! empty( $categories ) ) : ?>
				<span class="inline-flex items-center gap-1.5">
					<span class="sr-only"><?php esc_html_e( 'Category: ', 'theme-craft' ); ?></span>
					<?php theme_craft_icon( 'folder' ); ?>
					<?php foreach ( $categories as $index => $category ) : ?>
						<a href="<?php echo esc_url( get_category_link( $category->term_id ) ); ?>" class="<?php echo esc_attr( $link_class . ( $index > 0 ? ' ml-2' : '' ) ); ?>"><?php echo esc_html( $category->name ); ?></a>
					<?php endforeach; ?>
				</span>
			<?php endif; ?>

			<?php if ( ! empty( $tags ) ) : ?>
				<span class="inline-flex items-center gap-1.5">
					<span class="sr-only"><?php esc_html_e( 'Tags: ', 'theme-craft' ); ?></span>
					<?php theme_craft_icon( 'tag' ); ?>
					<?php foreach ( $tags as $index => $tag ) : ?>
						<a href="<?php echo esc_url( get_tag_link( $tag->term_id ) ); ?>" class="<?php echo esc_attr( $link_class . ( $index > 0 ? ' ml-2' : '' ) ); ?>"><?php echo esc_html( $tag->name ); ?></a>
					<?php endforeach; ?>
				</span>
			<?php endif; ?>
		</span>
		<?php
	}
endif;

if ( ! function_exists( 'theme_craft_breadcrumbs' ) ) :
	/**
	 * Print a breadcrumb trail.
	 */
	function theme_craft_breadcrumbs( $items ) {
		if ( empty( $items ) ) {
			return;
		}

		$link_class = 'underline decoration-well decoration-1 underline-offset-[3px] transition-colors hover:decoration-ultra';
		$last       = count( $items ) - 1;
		?>
		<nav class="font-mono text-meta uppercase text-graphite" aria-label="<?php esc_attr_e( 'Breadcrumb', 'theme-craft' ); ?>">
			<?php foreach ( $items as $index => $item ) : ?>
				<?php if ( ! empty( $item['url'] ) ) : ?>
					<a href="<?php echo esc_url( $item['url'] ); ?>" class="<?php echo esc_attr( $link_class ); ?>"><?php echo esc_html( $item['label'] ); ?></a>
				<?php elseif ( ! empty( $item['current'] ) ) : ?>
					<span class="text-ink" aria-current="page"><?php echo esc_html( $item['label'] ); ?></span>
				<?php else : ?>
					<span><?php echo esc_html( $item['label'] ); ?></span>
				<?php endif; ?>
				<?php echo ( $index !== $last ) ? ' / ' : ''; ?>
			<?php endforeach; ?>
		</nav>
		<?php
	}
endif;

if ( ! function_exists( 'theme_craft_pagination' ) ) :
	/**
	 * Print the pager.
	 */
	function theme_craft_pagination( $args = [] ) {
		$args = wp_parse_args(
			$args,
			[
				'label'      => __( 'Pages', 'theme-craft' ),
				'noun'       => __( 'Entries', 'theme-craft' ),
				'wrap_class' => 'mt-12 flex flex-col gap-5 border-t border-rule pt-6 sm:flex-row sm:items-center sm:justify-between',
				'suffix'     => '',
			]
		);

		if ( ! isset( $args['pagination'] ) ) {
			$args['pagination'] = theme_craft_get_pagination();
		}

		get_template_part( 'template-parts/pagination', null, $args );
	}
endif;

if ( ! function_exists( 'theme_craft_catalog_grid' ) ) :
	/**
	 * Print the catalogue grid.
	 */
	function theme_craft_catalog_grid( $query = null ) {
		$query = ( $query instanceof WP_Query ) ? $query : $GLOBALS['wp_query'];

		if ( ! $query->have_posts() ) {
			get_template_part( 'template-parts/content-none' );

			return;
		}
		?>
		<div id="grid" class="mt-10 grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
			<?php
			while ( $query->have_posts() ) :
				$query->the_post();

				get_template_part( 'template-parts/card', null, [ 'heading' => 'h3' ] );
			endwhile;
			?>
		</div>
		<?php
		wp_reset_postdata();
	}
endif;

if ( ! function_exists( 'theme_craft_reading_time' ) ) :
	/**
	 * Print the reading time estimate.
	 */
	function theme_craft_reading_time( $post_id = null ) {
		$minutes = theme_craft_get_reading_time( $post_id );

		if ( 1 > $minutes ) {
			return;
		}

		printf(
			esc_html( _n( '%d min', '%d min', $minutes, 'theme-craft' ) ),
			(int) $minutes
		);
	}
endif;

if ( ! function_exists( 'theme_craft_updated_on' ) ) :
	/**
	 * Print the last-modified date as a machine-readable time element.
	 */
	function theme_craft_updated_on( $post_id = null ) {
		$post_id = $post_id ? (int) $post_id : get_the_ID();

		if ( ! $post_id ) {
			return;
		}

		$updated = theme_craft_is_updated( $post_id );

		printf(
			'<time datetime="%1$s">%2$s</time>',
			esc_attr( $updated ? get_the_modified_date( DATE_W3C, $post_id ) : get_the_date( DATE_W3C, $post_id ) ),
			esc_html( $updated ? get_the_modified_date( 'M d, Y', $post_id ) : get_the_date( 'M d, Y', $post_id ) )
		);
	}
endif;

if ( ! function_exists( 'theme_craft_colophon_note' ) ) :
	/**
	 * Print the small ruled note that closes several templates.
	 */
	function theme_craft_colophon_note( $setting, $extra_class = 'mt-14 max-w-[54ch]' ) {
		$note = (string) theme_craft_mod( $setting );

		if ( '' === trim( $note ) ) {
			return;
		}

		printf(
			'<p class="%1$s border-l border-ink pl-3.5 font-mono text-spec uppercase leading-[1.7] text-graphite">%2$s</p>',
			esc_attr( $extra_class ),
			wp_kses_post( $note )
		);
	}
endif;
