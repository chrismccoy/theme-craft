<?php
/**
 * Category archive.
 */

defined( 'ABSPATH' ) || exit;

$theme_craft_term  = get_queried_object();
$theme_craft_found = (int) $GLOBALS['wp_query']->found_posts;
$theme_craft_stats = ( $theme_craft_term instanceof WP_Term )
	? theme_craft_get_term_stats( $theme_craft_term->term_id, 'category' )
	: [
		'count'          => $theme_craft_found,
		'average_price'  => '',
		'average_rating' => '',
	];

get_header(
	null,
	[
		'running_head' => theme_craft_running_head_slots(
			'head_category',
			[
				'title'    => single_cat_title( '', false ),
				'found'    => number_format_i18n( $theme_craft_found ),
				'avgprice' => $theme_craft_stats['average_price'],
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
			[ 'label' => __( 'Categories', 'theme-craft' ) ],
			[
				'label'   => single_cat_title( '', false ),
				'current' => true,
			],
		]
	);
	?>

	<div class="mt-8 grid gap-10 lg:grid-cols-12 lg:gap-12">
		<div class="lg:col-span-7">
			<?php if ( '' !== trim( (string) theme_craft_mod( 'category_eyebrow' ) ) ) : ?>
				<p class="flex w-fit animate-fade-up items-center gap-2.5 font-mono text-label uppercase text-graphite before:h-px before:w-7 before:bg-ink before:content-['']">
					<?php echo esc_html( theme_craft_mod( 'category_eyebrow' ) ); ?>
				</p>
			<?php endif; ?>

			<h1 class="mt-5 font-display text-display-xl [font-variation-settings:'opsz'_144,'SOFT'_30,'WONK'_1]">
				<span class="inline-block animate-set-in"><?php single_cat_title(); ?></span>
			</h1>

			<?php if ( '' !== trim( (string) category_description() ) ) : ?>
				<div class="mt-7 max-w-[46ch] animate-fade-up text-lede text-graphite [animation-delay:180ms]">
					<?php echo wp_kses_post( category_description() ); ?>
				</div>
			<?php endif; ?>
		</div>

		<div class="animate-fade-up [animation-delay:270ms] lg:col-span-5 lg:border-l lg:border-rule lg:pl-8">
			<dl class="grid grid-cols-3 gap-6">
				<div>
					<dd class="font-display text-figure [font-variation-settings:'opsz'_48,'SOFT'_20,'WONK'_0]"><?php echo esc_html( number_format_i18n( $theme_craft_stats['count'] ) ); ?></dd>
					<dt class="mt-2 font-mono text-meta uppercase text-graphite"><?php echo esc_html( theme_craft_mod( 'category_stat1_label' ) ); ?></dt>
				</div>

				<?php if ( '' !== $theme_craft_stats['average_price'] ) : ?>
					<div>
						<dd class="font-display text-figure [font-variation-settings:'opsz'_48,'SOFT'_20,'WONK'_0]"><?php echo esc_html( $theme_craft_stats['average_price'] ); ?></dd>
						<dt class="mt-2 font-mono text-meta uppercase text-graphite"><?php echo esc_html( theme_craft_mod( 'category_stat2_label' ) ); ?></dt>
					</div>
				<?php endif; ?>

				<?php if ( '' !== $theme_craft_stats['average_rating'] ) : ?>
					<div>
						<dd class="font-display text-figure [font-variation-settings:'opsz'_48,'SOFT'_20,'WONK'_0]"><?php echo esc_html( $theme_craft_stats['average_rating'] ); ?></dd>
						<dt class="mt-2 font-mono text-meta uppercase text-graphite"><?php echo esc_html( theme_craft_mod( 'category_stat3_label' ) ); ?></dt>
					</div>
				<?php endif; ?>
			</dl>

			<?php
			$theme_craft_siblings = theme_craft_get_catalog_categories();

			if ( count( $theme_craft_siblings ) > 1 ) :
				?>
				<p class="mt-8 font-mono text-meta uppercase text-graphite"><?php echo esc_html( theme_craft_mod( 'category_also_title' ) ); ?></p>
				<div class="mt-3 flex flex-wrap gap-1.5">
					<?php foreach ( $theme_craft_siblings as $theme_craft_sibling ) : ?>
						<?php $theme_craft_current = ( $theme_craft_term instanceof WP_Term && $theme_craft_sibling->term_id === $theme_craft_term->term_id ); ?>
						<a
							href="<?php echo esc_url( get_category_link( $theme_craft_sibling->term_id ) ); ?>"
							class="<?php echo esc_attr( $theme_craft_current ? 'rounded border border-ink bg-ink px-3.5 py-2 font-mono text-spec uppercase text-plate' : 'rounded border border-rule px-3.5 py-2 font-mono text-spec uppercase text-graphite transition hover:border-ink hover:text-ink' ); ?>"
							<?php if ( $theme_craft_current ) : ?>aria-current="page"<?php endif; ?>
						><?php echo esc_html( $theme_craft_sibling->name ); ?></a>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>
	</div>
</section>

<div class="mx-auto w-full max-w-shell px-6 pb-28 md:px-10">
	<div class="flex items-center justify-between gap-4 border-t border-rule py-4">
		<p class="font-mono text-meta uppercase text-graphite">
			<?php
			printf(
				esc_html( _n( '%s theme, newest first', '%s themes, newest first', $theme_craft_found, 'theme-craft' ) ),
				esc_html( number_format_i18n( $theme_craft_found ) )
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

	theme_craft_colophon_note( 'note_category' );
	?>
</div>

<?php
get_footer();
