<?php
/**
 * Template Name: Downloads
 */

defined( 'ABSPATH' ) || exit;

$theme_craft_id    = (int) get_queried_object_id();
$theme_craft_lede  = (string) theme_craft_meta( 'page_lede', $theme_craft_id );
$theme_craft_total = theme_craft_total_posts();

$theme_craft_panel_title = (string) theme_craft_mod( 'downloads_panel_title' );
$theme_craft_panel_rows  = theme_craft_parse_lines( theme_craft_mod( 'downloads_panel_rows' ) );
$theme_craft_has_panel   = ( '' !== trim( $theme_craft_panel_title ) );

$theme_craft_query = new WP_Query(
	[
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'posts_per_page'      => 24,
		'paged'               => max( 1, (int) get_query_var( 'paged' ) ),
		'ignore_sticky_posts' => true,
	]
);

get_header(
	null,
	[
		'running_head' => theme_craft_running_head_slots(
			'head_downloads',
			[
				'title'   => get_the_title( $theme_craft_id ),
				'updated' => get_the_modified_date( 'M d, Y', $theme_craft_id ),
			]
		),
	]
);
?>

<section class="mx-auto w-full max-w-shell px-6 pb-10 pt-12 md:px-10 lg:pt-16">
	<div class="grid gap-10 lg:grid-cols-12 lg:gap-12">
		<div class="<?php echo esc_attr( $theme_craft_has_panel ? 'lg:col-span-7' : 'lg:col-span-12' ); ?>">
			<?php if ( '' !== trim( (string) theme_craft_mod( 'downloads_eyebrow' ) ) ) : ?>
				<p class="flex w-fit animate-fade-up items-center gap-2.5 font-mono text-label uppercase text-graphite before:h-px before:w-7 before:bg-ink before:content-['']">
					<?php echo esc_html( theme_craft_mod( 'downloads_eyebrow' ) ); ?>
				</p>
			<?php endif; ?>

			<h1 class="mt-5 font-display text-display-xl [font-variation-settings:'opsz'_144,'SOFT'_30,'WONK'_1]">
				<span class="inline-block animate-set-in"><?php echo esc_html( get_the_title( $theme_craft_id ) ); ?></span>
			</h1>

			<?php
			$theme_craft_standfirst = ( '' !== $theme_craft_lede ) ? $theme_craft_lede : (string) theme_craft_mod( 'downloads_lede' );

			if ( '' !== trim( $theme_craft_standfirst ) ) :
				?>
				<p class="mt-7 max-w-[46ch] animate-fade-up text-lede text-graphite [animation-delay:180ms]">
					<?php echo wp_kses_post( $theme_craft_standfirst ); ?>
				</p>
			<?php endif; ?>
		</div>

		<?php if ( $theme_craft_has_panel ) : ?>
			<div class="animate-fade-up [animation-delay:270ms] lg:col-span-5">
				<div class="rounded border border-rule bg-plate p-6 shadow-sheet">
					<p class="font-mono text-meta uppercase text-graphite"><?php echo esc_html( $theme_craft_panel_title ); ?></p>

					<?php if ( '' !== trim( (string) theme_craft_mod( 'downloads_panel_body' ) ) ) : ?>
						<p class="mt-3 text-[14px] leading-6 text-graphite"><?php echo wp_kses_post( theme_craft_mod( 'downloads_panel_body' ) ); ?></p>
					<?php endif; ?>

					<?php if ( ! empty( $theme_craft_panel_rows ) ) : ?>
						<dl class="mt-6 space-y-2">
							<?php foreach ( $theme_craft_panel_rows as $theme_craft_row ) : ?>
								<div class="flex justify-between gap-4 border-t border-hair py-2">
									<dt class="font-mono text-meta uppercase text-graphite"><?php echo esc_html( $theme_craft_row['label'] ); ?></dt>
									<dd class="font-mono text-meta uppercase"><?php echo esc_html( $theme_craft_row['value'] ); ?></dd>
								</div>
							<?php endforeach; ?>
						</dl>
					<?php endif; ?>

					<?php if ( '' !== trim( (string) theme_craft_mod( 'downloads_panel_cta_text' ) ) ) : ?>
						<a href="<?php echo esc_url( theme_craft_mod( 'downloads_panel_cta_url' ) ); ?>" class="mt-6 inline-flex w-full items-center justify-center gap-2 rounded border border-ink bg-ink px-[1.375rem] py-3 font-mono text-label uppercase text-plate shadow-key transition duration-150 hover:-translate-x-px hover:-translate-y-px hover:shadow-key-slip focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-ultra motion-reduce:transition-none">
							<?php echo esc_html( theme_craft_mod( 'downloads_panel_cta_text' ) ); ?>
						</a>
					<?php endif; ?>
				</div>
			</div>
		<?php endif; ?>
	</div>
</section>

<div class="mx-auto w-full max-w-shell px-6 pb-28 md:px-10">
	<div class="flex items-center justify-between gap-4 border-t border-rule py-4">
		<p class="font-mono text-meta uppercase text-graphite">
			<?php
			echo esc_html(
				str_replace(
					'%d',
					number_format_i18n( $theme_craft_total ),
					(string) theme_craft_mod( 'downloads_count_text' )
				)
			);
			?>
		</p>

		<?php if ( '' !== trim( (string) theme_craft_mod( 'downloads_browse_text' ) ) ) : ?>
			<?php $theme_craft_browse = (string) theme_craft_mod( 'downloads_browse_url' ); ?>
			<a href="<?php echo esc_url( '' !== $theme_craft_browse ? $theme_craft_browse : home_url( '/' ) ); ?>" class="font-mono text-meta uppercase underline decoration-well decoration-1 underline-offset-[3px] transition-colors hover:decoration-ultra focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-ultra">
				<?php echo esc_html( theme_craft_mod( 'downloads_browse_text' ) ); ?>
			</a>
		<?php endif; ?>
	</div>

	<?php if ( $theme_craft_query->have_posts() ) : ?>
		<div class="mt-8 grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
			<?php
			while ( $theme_craft_query->have_posts() ) :
				$theme_craft_query->the_post();

				get_template_part( 'template-parts/download-card' );
			endwhile;

			wp_reset_postdata();
			?>

			<?php if ( '' !== trim( (string) theme_craft_mod( 'downloads_upsell_title' ) ) ) : ?>
				<article class="flex flex-col rounded border border-dashed border-rule bg-plate">
					<div class="p-5">
						<h2 class="font-display text-display-s text-graphite"><?php echo esc_html( theme_craft_mod( 'downloads_upsell_title' ) ); ?></h2>
					</div>

					<div class="mt-auto space-y-3 p-5">
						<?php if ( '' !== trim( (string) theme_craft_mod( 'downloads_upsell_cta_text' ) ) ) : ?>
							<a href="<?php echo esc_url( theme_craft_mod( 'downloads_upsell_cta_url' ) ); ?>" class="inline-flex w-full items-center justify-center gap-2 rounded border border-ink bg-plate px-[1.375rem] py-3 font-mono text-label uppercase text-ink shadow-key transition duration-150 hover:-translate-x-px hover:-translate-y-px hover:shadow-key-slip focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-ultra motion-reduce:transition-none">
								<?php echo esc_html( theme_craft_mod( 'downloads_upsell_cta_text' ) ); ?>
							</a>
						<?php endif; ?>

						<?php if ( '' !== trim( (string) theme_craft_mod( 'downloads_upsell_body' ) ) ) : ?>
							<p class="text-center text-[13px] leading-6 text-graphite"><?php echo wp_kses_post( theme_craft_mod( 'downloads_upsell_body' ) ); ?></p>
						<?php endif; ?>
					</div>
				</article>
			<?php endif; ?>
		</div>
	<?php else : ?>
		<?php get_template_part( 'template-parts/content-none' ); ?>
	<?php endif; ?>

	<?php if ( '' !== trim( (string) theme_craft_mod( 'downloads_footer_body' ) ) ) : ?>
		<div class="mt-10 flex flex-col justify-between gap-4 rounded border border-dashed border-rule p-6 md:flex-row md:items-center">
			<p class="max-w-[52ch] text-[14px] leading-6 text-graphite"><?php echo wp_kses_post( theme_craft_mod( 'downloads_footer_body' ) ); ?></p>

			<?php if ( '' !== trim( (string) theme_craft_mod( 'downloads_footer_cta_text' ) ) ) : ?>
				<a href="<?php echo esc_url( theme_craft_mod( 'downloads_footer_cta_url' ) ); ?>" class="inline-flex items-center justify-center gap-2 rounded border border-rule px-[1.375rem] py-3 font-mono text-label uppercase text-ink transition duration-150 hover:border-ink hover:shadow-key focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-ultra motion-reduce:transition-none">
					<?php echo esc_html( theme_craft_mod( 'downloads_footer_cta_text' ) ); ?>
				</a>
			<?php endif; ?>
		</div>
	<?php endif; ?>

	<?php theme_craft_colophon_note( 'note_downloads', 'mt-10 max-w-[54ch]' ); ?>
</div>

<?php
get_footer();
