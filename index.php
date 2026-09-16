<?php
/**
 * The catalog index
 */

defined( 'ABSPATH' ) || exit;

$theme_craft_latest = get_posts(
	[
		'post_type'              => 'post',
		'post_status'            => 'publish',
		'numberposts'            => 1,
		'suppress_filters'       => false,
		'update_post_term_cache' => false,
	]
);

$theme_craft_featured_id = ! empty( $theme_craft_latest ) ? (int) $theme_craft_latest[0]->ID : 0;

get_header(
	null,
	[
		'running_head' => theme_craft_running_head_slots(
			'head_home',
			[
				'found'   => number_format_i18n( (int) $GLOBALS['wp_query']->found_posts ),
				'updated' => $theme_craft_featured_id ? get_the_modified_date( 'M Y', $theme_craft_featured_id ) : '',
			]
		),
	]
);

$theme_craft_stats = [];

for ( $theme_craft_i = 1; $theme_craft_i <= 4; $theme_craft_i++ ) {
	$theme_craft_value = (string) theme_craft_mod( 'hero_stat' . $theme_craft_i . '_value' );

	if ( '' === trim( $theme_craft_value ) ) {
		continue;
	}

	$theme_craft_stats[] = [
		'value' => $theme_craft_value,
		'unit'  => (string) theme_craft_mod( 'hero_stat' . $theme_craft_i . '_unit' ),
		'label' => (string) theme_craft_mod( 'hero_stat' . $theme_craft_i . '_label' ),
	];
}
?>

<section class="mx-auto grid w-full max-w-shell gap-12 px-6 pb-16 pt-14 md:px-10 lg:grid-cols-12 lg:gap-10 lg:pb-24 lg:pt-24">
	<div class="lg:col-span-7">
		<?php if ( '' !== trim( (string) theme_craft_mod( 'hero_eyebrow' ) ) ) : ?>
			<p class="flex w-fit animate-fade-up items-center gap-2.5 font-mono text-label uppercase text-graphite before:h-px before:w-7 before:bg-ink before:content-['']">
				<?php echo esc_html( theme_craft_mod( 'hero_eyebrow' ) ); ?>
			</p>
		<?php endif; ?>

		<h1 class="mt-6 font-display text-display-xl [font-variation-settings:'opsz'_144,'SOFT'_30,'WONK'_1] [text-wrap:balance]">
			<?php if ( '' !== trim( (string) theme_craft_mod( 'hero_line1' ) ) ) : ?>
				<span class="inline-block animate-set-in"><?php echo esc_html( theme_craft_mod( 'hero_line1' ) ); ?></span>
			<?php endif; ?>
			<?php if ( '' !== trim( (string) theme_craft_mod( 'hero_line2' ) ) ) : ?>
				<span class="inline-block animate-set-in [animation-delay:90ms]"><?php echo esc_html( theme_craft_mod( 'hero_line2' ) ); ?></span>
			<?php endif; ?>
		</h1>

		<?php if ( '' !== trim( (string) theme_craft_mod( 'hero_line3' ) ) ) : ?>
			<p class="mt-1 animate-fade-up font-display text-display-l italic text-graphite [animation-delay:180ms]">
				<?php echo esc_html( theme_craft_mod( 'hero_line3' ) ); ?>
			</p>
		<?php endif; ?>

		<?php if ( '' !== trim( (string) theme_craft_mod( 'hero_lede' ) ) ) : ?>
			<p class="mt-8 max-w-[46ch] animate-fade-up text-lede text-graphite [animation-delay:270ms]">
				<?php echo wp_kses_post( theme_craft_mod( 'hero_lede' ) ); ?>
			</p>
		<?php endif; ?>

		<div class="mt-10 flex animate-fade-up flex-wrap gap-3 [animation-delay:360ms]">
			<?php if ( '' !== trim( (string) theme_craft_mod( 'hero_cta1_text' ) ) ) : ?>
				<a href="<?php echo esc_url( theme_craft_mod( 'hero_cta1_url' ) ); ?>" class="inline-flex items-center justify-center gap-2 rounded border border-ink bg-ink px-[1.375rem] py-3 font-mono text-label uppercase text-plate shadow-key transition duration-150 hover:-translate-x-px hover:-translate-y-px hover:shadow-key-slip active:translate-x-px active:translate-y-px active:shadow-key-press focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-ultra motion-reduce:transition-none">
					<?php echo esc_html( theme_craft_mod( 'hero_cta1_text' ) ); ?>
				</a>
			<?php endif; ?>

			<?php if ( '' !== trim( (string) theme_craft_mod( 'hero_cta2_text' ) ) ) : ?>
				<a href="<?php echo esc_url( theme_craft_mod( 'hero_cta2_url' ) ); ?>" class="inline-flex items-center justify-center gap-2 rounded border border-rule px-[1.375rem] py-3 font-mono text-label uppercase text-ink transition duration-150 hover:border-ink hover:shadow-key focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-ultra motion-reduce:transition-none">
					<?php echo esc_html( theme_craft_mod( 'hero_cta2_text' ) ); ?>
				</a>
			<?php endif; ?>
		</div>

		<?php if ( ! empty( $theme_craft_stats ) ) : ?>
			<dl class="mt-14 grid animate-fade-up grid-cols-2 gap-x-6 gap-y-8 border-t border-rule pt-8 [animation-delay:450ms] sm:grid-cols-4">
				<?php foreach ( $theme_craft_stats as $theme_craft_stat ) : ?>
					<div>
						<dd class="font-display text-figure [font-variation-settings:'opsz'_48,'SOFT'_20,'WONK'_0]">
							<?php echo esc_html( $theme_craft_stat['value'] ); ?>
							<?php if ( '' !== trim( $theme_craft_stat['unit'] ) ) : ?>
								<span class="ml-0.5 text-[0.6em]"><?php echo esc_html( $theme_craft_stat['unit'] ); ?></span>
							<?php endif; ?>
						</dd>
						<dt class="mt-2 font-mono text-meta uppercase text-graphite"><?php echo esc_html( $theme_craft_stat['label'] ); ?></dt>
					</div>
				<?php endforeach; ?>
			</dl>
		<?php endif; ?>
	</div>

	<?php
	if ( $theme_craft_featured_id ) {
		get_template_part( 'template-parts/hero-featured', null, [ 'post_id' => $theme_craft_featured_id ] );
	}
	?>
</section>

<section id="catalog" class="mx-auto w-full max-w-shell px-6 pb-28 md:px-10">
	<?php get_template_part( 'template-parts/catalog-filter' ); ?>

	<div id="catalog-results">
		<?php
		theme_craft_catalog_grid();

		theme_craft_pagination( [ 'noun' => __( 'Themes', 'theme-craft' ) ] );
		?>
	</div>

	<?php get_template_part( 'template-parts/bundle-cta' ); ?>
</section>

<?php
get_footer();
