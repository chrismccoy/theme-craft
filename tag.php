<?php
/**
 * Tag archive.
 */

defined( 'ABSPATH' ) || exit;

$theme_craft_term  = get_queried_object();
$theme_craft_found = (int) $GLOBALS['wp_query']->found_posts;

$theme_craft_tags = get_terms(
	[
		'taxonomy'   => 'post_tag',
		'hide_empty' => true,
		'orderby'    => 'count',
		'order'      => 'DESC',
		'number'     => 100,
	]
);

$theme_craft_tags = is_wp_error( $theme_craft_tags ) ? [] : $theme_craft_tags;

$theme_craft_counts = wp_list_pluck( $theme_craft_tags, 'count' );
$theme_craft_min    = ! empty( $theme_craft_counts ) ? (int) min( $theme_craft_counts ) : 0;
$theme_craft_max    = ! empty( $theme_craft_counts ) ? (int) max( $theme_craft_counts ) : 0;

get_header(
	null,
	[
		'running_head' => theme_craft_running_head_slots(
			'head_tag',
			[
				'title'    => single_tag_title( '', false ),
				'found'    => number_format_i18n( $theme_craft_found ),
				'tagcount' => number_format_i18n( theme_craft_count_tags() ),
			]
		),
	]
);
?>

<section class="mx-auto w-full max-w-shell px-6 pb-12 pt-12 md:px-10 lg:pt-16">
	<?php
	theme_craft_breadcrumbs(
		[
			[
				'label' => (string) theme_craft_mod( 'footer_col2_title' ),
				'url'   => home_url( '/' ),
			],
			[ 'label' => __( 'Tags', 'theme-craft' ) ],
			[
				'label'   => single_tag_title( '', false ),
				'current' => true,
			],
		]
	);
	?>

	<div class="mt-8 grid gap-12 lg:grid-cols-12 lg:gap-12">
		<div class="lg:col-span-6">
			<?php if ( '' !== trim( (string) theme_craft_mod( 'tag_eyebrow' ) ) ) : ?>
				<p class="flex w-fit animate-fade-up items-center gap-2.5 font-mono text-label uppercase text-graphite before:h-px before:w-7 before:bg-ink before:content-['']">
					<?php echo esc_html( theme_craft_mod( 'tag_eyebrow' ) ); ?>
				</p>
			<?php endif; ?>

			<h1 class="mt-5 font-display text-display-xl [font-variation-settings:'opsz'_144,'SOFT'_30,'WONK'_1]">
				<span class="inline-block animate-set-in"><?php single_tag_title( '#' ); ?></span>
			</h1>

			<?php if ( '' !== trim( (string) tag_description() ) ) : ?>
				<div class="mt-7 max-w-[46ch] animate-fade-up text-lede text-graphite [animation-delay:180ms]">
					<?php echo wp_kses_post( tag_description() ); ?>
				</div>
			<?php endif; ?>

			<?php if ( '' !== trim( (string) theme_craft_mod( 'tag_clear_label' ) ) ) : ?>
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="mt-8 inline-flex animate-fade-up items-center justify-center gap-2 rounded border border-rule px-[1.375rem] py-3 font-mono text-label uppercase text-ink transition duration-150 [animation-delay:270ms] hover:border-ink hover:shadow-key focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-ultra motion-reduce:transition-none">
					<?php echo esc_html( theme_craft_mod( 'tag_clear_label' ) ); ?>
				</a>
			<?php endif; ?>
		</div>

		<?php if ( ! empty( $theme_craft_tags ) ) : ?>
			<div class="animate-fade-up [animation-delay:270ms] lg:col-span-6 lg:border-l lg:border-rule lg:pl-10">
				<p class="font-mono text-meta uppercase text-graphite"><?php echo esc_html( theme_craft_mod( 'tag_index_title' ) ); ?></p>

				<div class="mt-6 flex flex-wrap items-baseline gap-x-5 gap-y-2">
					<?php foreach ( $theme_craft_tags as $theme_craft_tag ) : ?>
						<?php
						$theme_craft_size    = theme_craft_get_tag_scale( (int) $theme_craft_tag->count, $theme_craft_min, $theme_craft_max );
						$theme_craft_current = ( $theme_craft_term instanceof WP_Term && $theme_craft_tag->term_id === $theme_craft_term->term_id );
						$theme_craft_colour  = $theme_craft_current ? 'text-ink' : 'text-graphite transition-colors hover:text-ultra';
						?>
						<a
							href="<?php echo esc_url( get_tag_link( $theme_craft_tag->term_id ) ); ?>"
							class="<?php echo esc_attr( 'font-display leading-[1.1] tracking-[-0.02em] ' . $theme_craft_size . ' ' . $theme_craft_colour ); ?>"
							<?php if ( $theme_craft_current ) : ?>aria-current="page"<?php endif; ?>
						>#<?php echo esc_html( $theme_craft_tag->name ); ?><sup class="tag-count"><?php echo esc_html( number_format_i18n( $theme_craft_tag->count ) ); ?></sup></a>
					<?php endforeach; ?>
				</div>
			</div>
		<?php endif; ?>
	</div>
</section>

<div class="mx-auto w-full max-w-shell px-6 pb-28 md:px-10">
	<div class="flex items-center justify-between gap-4 border-t border-rule py-4">
		<p class="font-mono text-meta uppercase text-graphite">
			<?php
			printf(
				esc_html( _n( '%1$s theme tagged %2$s', '%1$s themes tagged %2$s', $theme_craft_found, 'theme-craft' ) ),
				esc_html( number_format_i18n( $theme_craft_found ) ),
				esc_html( single_tag_title( '', false ) )
			);
			?>
		</p>
		<p class="hidden font-mono text-meta uppercase text-graphite sm:block">
			<?php
			printf(
				esc_html__( 'Page %1$s of %2$s', 'theme-craft' ),
				esc_html( number_format_i18n( max( 1, (int) get_query_var( 'paged' ) ) ) ),
				esc_html( number_format_i18n( max( 1, (int) $GLOBALS['wp_query']->max_num_pages ) ) )
			);
			?>
		</p>
	</div>

	<?php
	theme_craft_catalog_grid();

	theme_craft_pagination( [ 'noun' => __( 'Themes', 'theme-craft' ) ] );

	theme_craft_colophon_note( 'note_tag' );
	?>
</div>

<?php
get_footer();
