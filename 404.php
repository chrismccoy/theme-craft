<?php
/**
 * Not found.
 */

defined( 'ABSPATH' ) || exit;

$theme_craft_uri = isset( $_SERVER['REQUEST_URI'] )
	? sanitize_text_field( wp_unslash( $_SERVER['REQUEST_URI'] ) )
	: '';

$theme_craft_recent = wp_list_pluck(
	get_posts(
		[
			'post_type'              => 'post',
			'post_status'            => 'publish',
			'numberposts'            => 3,
			'suppress_filters'       => false,
			'update_post_term_cache' => false,
		]
	),
	'ID'
);

get_header(
	null,
	[
		'running_head' => theme_craft_running_head_slots(
			'head_error',
			[ 'uri' => $theme_craft_uri ]
		),
	]
);
?>

<div class="mx-auto grid w-full max-w-shell gap-12 px-6 pb-28 pt-16 md:px-10 lg:grid-cols-12 lg:gap-12 lg:pt-24">
	<div class="lg:col-span-7">
		<?php if ( '' !== trim( (string) theme_craft_mod( 'error_eyebrow' ) ) ) : ?>
			<p class="flex w-fit animate-fade-up items-center gap-2.5 font-mono text-label uppercase text-graphite before:h-px before:w-7 before:bg-ink before:content-['']">
				<?php echo esc_html( theme_craft_mod( 'error_eyebrow' ) ); ?>
			</p>
		<?php endif; ?>

		<h1 class="mt-5 font-display text-display-xl [font-variation-settings:'opsz'_144,'SOFT'_30,'WONK'_1]">
			<span class="inline-block animate-set-in"><?php echo esc_html( theme_craft_mod( 'error_title_1' ) ); ?></span>
			<?php if ( '' !== trim( (string) theme_craft_mod( 'error_title_2' ) ) ) : ?>
				<span class="inline-block animate-set-in [animation-delay:90ms]"><?php echo esc_html( theme_craft_mod( 'error_title_2' ) ); ?></span>
			<?php endif; ?>
		</h1>

		<p class="mt-8 max-w-[46ch] animate-fade-up text-lede text-graphite [animation-delay:180ms]">
			<?php if ( '' !== $theme_craft_uri ) : ?>
				<code class="rounded-sm border border-hair bg-plate px-1 py-0.5 font-mono text-[0.6875em] text-ink"><?php echo esc_html( $theme_craft_uri ); ?></code>
			<?php endif; ?>
			<?php echo wp_kses_post( theme_craft_mod( 'error_lede' ) ); ?>
		</p>

		<div class="mt-9 max-w-md animate-fade-up [animation-delay:270ms]">
			<?php get_search_form(); ?>
		</div>

		<div class="mt-8 flex animate-fade-up flex-wrap gap-3 [animation-delay:360ms]">
			<?php
			$theme_craft_links = [
				[
					'text' => (string) theme_craft_mod( 'error_link1_text' ),
					'url'  => (string) theme_craft_mod( 'error_link1_url' ),
				],
				[
					'text' => (string) theme_craft_mod( 'error_link2_text' ),
					'url'  => (string) theme_craft_mod( 'error_link2_url' ),
				],
			];

			foreach ( $theme_craft_links as $theme_craft_link ) :
				if ( '' === trim( $theme_craft_link['text'] ) ) {
					continue;
				}
				?>
				<a href="<?php echo esc_url( '' !== $theme_craft_link['url'] ? $theme_craft_link['url'] : home_url( '/' ) ); ?>" class="inline-flex items-center justify-center gap-2 rounded border border-rule px-[1.375rem] py-3 font-mono text-label uppercase text-ink transition duration-150 hover:border-ink hover:shadow-key focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-ultra motion-reduce:transition-none">
					<?php echo esc_html( $theme_craft_link['text'] ); ?>
				</a>
			<?php endforeach; ?>
		</div>
	</div>

	<?php if ( ! empty( $theme_craft_recent ) ) : ?>
		<div class="animate-fade-up [animation-delay:270ms] lg:col-span-5 lg:border-l lg:border-rule lg:pl-10">
			<p class="font-mono text-meta uppercase text-graphite"><?php echo esc_html( theme_craft_mod( 'error_recommended_title' ) ); ?></p>

			<div class="mt-5 space-y-3">
				<?php foreach ( $theme_craft_recent as $theme_craft_post_id ) : ?>
					<a href="<?php echo esc_url( get_permalink( $theme_craft_post_id ) ); ?>" class="flex items-center gap-4 rounded border border-rule bg-plate p-3 shadow-sheet transition duration-150 hover:-translate-x-0.5 hover:-translate-y-0.5 hover:shadow-sheet-slip focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-ultra motion-reduce:transition-none">
						<?php if ( has_post_thumbnail( $theme_craft_post_id ) ) : ?>
							<span class="block h-14 w-20 shrink-0 overflow-hidden rounded-sm bg-well">
								<?php
								echo get_the_post_thumbnail(
									$theme_craft_post_id,
									'theme-craft-mini',
									[
										'alt'     => '',
										'loading' => 'lazy',
										'class'   => 'h-full w-full object-cover',
									]
								);
								?>
							</span>
						<?php endif; ?>

						<span class="flex-1">
							<span class="block font-display text-display-s"><?php echo esc_html( get_the_title( $theme_craft_post_id ) ); ?></span>

							<?php
							$theme_craft_terms = get_the_category( $theme_craft_post_id );

							if ( ! empty( $theme_craft_terms ) ) :
								?>
								<span class="mt-1 block font-mono text-meta uppercase text-graphite">
									<?php echo esc_html( implode( ' · ', wp_list_pluck( $theme_craft_terms, 'name' ) ) ); ?>
								</span>
							<?php endif; ?>
						</span>

						<?php theme_craft_price_tag( $theme_craft_post_id ); ?>
					</a>
				<?php endforeach; ?>
			</div>

			<?php theme_craft_colophon_note( 'note_error', 'mt-10' ); ?>
		</div>
	<?php endif; ?>
</div>

<?php
get_footer();
