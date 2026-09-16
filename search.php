<?php
/**
 * Search results.
 */

defined( 'ABSPATH' ) || exit;

$theme_craft_query = get_search_query();
$theme_craft_found = (int) $GLOBALS['wp_query']->found_posts;
$theme_craft_label = theme_craft_result_label( $theme_craft_found );

$theme_craft_suggestions = [];

for ( $theme_craft_i = 1; $theme_craft_i <= 4; $theme_craft_i++ ) {
	$theme_craft_suggestion = trim( (string) theme_craft_mod( 'search_suggestion_' . $theme_craft_i ) );

	if ( '' !== $theme_craft_suggestion ) {
		$theme_craft_suggestions[] = $theme_craft_suggestion;
	}
}

get_header(
	null,
	[
		'running_head' => theme_craft_running_head_slots(
			'head_search',
			[
				'query' => '' !== $theme_craft_query ? $theme_craft_query : __( 'none', 'theme-craft' ),
				'found' => number_format_i18n( $theme_craft_found ),
			]
		),
	]
);
?>

<section class="mx-auto w-full max-w-shell px-6 pb-10 pt-12 md:px-10 lg:pt-16">
	<?php if ( '' !== trim( (string) theme_craft_mod( 'search_eyebrow' ) ) ) : ?>
		<p class="flex w-fit animate-fade-up items-center gap-2.5 font-mono text-label uppercase text-graphite before:h-px before:w-7 before:bg-ink before:content-['']">
			<?php echo esc_html( theme_craft_mod( 'search_eyebrow' ) ); ?>
		</p>
	<?php endif; ?>

	<h1 class="sr-only">
		<?php if ( '' !== $theme_craft_query ) : ?>
			<?php
			printf(
				esc_html__( 'Search results for %s', 'theme-craft' ),
				esc_html( $theme_craft_query )
			);
			?>
		<?php else : ?>
			<?php echo esc_html( theme_craft_mod( 'search_eyebrow' ) ); ?>
		<?php endif; ?>
	</h1>

	<div class="mt-6 animate-fade-up [animation-delay:90ms]">
		<form role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>" id="search-form">
			<label class="sr-only" for="q"><?php echo esc_html( theme_craft_mod( 'search_input_label' ) ); ?></label>

			<input
				id="q"
				type="search"
				name="s"
				value="<?php echo esc_attr( $theme_craft_query ); ?>"
				placeholder="<?php echo esc_attr( theme_craft_mod( 'search_input_hint' ) ); ?>"
				autocomplete="off"
				class="w-full border-0 bg-transparent p-0 font-display text-[clamp(2.25rem,6vw,4.5rem)] leading-none tracking-[-0.03em] text-ink outline-none placeholder:text-well [font-variation-settings:'opsz'_96,'SOFT'_30,'WONK'_1] [&::-webkit-search-cancel-button]:hidden"
			/>

			<div class="mt-5 flex flex-wrap items-center justify-between gap-4 border-t border-rule pt-4">
				<p class="font-mono text-meta uppercase text-graphite">
					<?php
					printf(
						esc_html__( '%s match your search', 'theme-craft' ),
						'<span id="count" class="text-ink">' . esc_html( $theme_craft_label ) . '</span>'
					);
					?>
				</p>

				<?php if ( '' !== trim( (string) theme_craft_mod( 'search_hint' ) ) ) : ?>
					<p class="hidden font-mono text-meta uppercase text-graphite md:block"><?php echo esc_html( theme_craft_mod( 'search_hint' ) ); ?></p>
				<?php endif; ?>
			</div>

			<?php if ( ! empty( $theme_craft_suggestions ) ) : ?>
				<div class="mt-6 flex animate-fade-up flex-wrap items-center gap-3 [animation-delay:180ms]">
					<span class="font-mono text-meta uppercase text-graphite"><?php echo esc_html( theme_craft_mod( 'search_try_label' ) ); ?></span>

					<div class="flex flex-wrap gap-1.5">
						<?php foreach ( $theme_craft_suggestions as $theme_craft_suggestion ) : ?>
							<button
								type="submit"
								name="s"
								value="<?php echo esc_attr( $theme_craft_suggestion ); ?>"
								data-suggest="<?php echo esc_attr( $theme_craft_suggestion ); ?>"
								class="rounded border border-rule px-3.5 py-2 font-mono text-spec uppercase text-graphite transition hover:border-ink hover:text-ink focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ultra"
							><?php echo esc_html( $theme_craft_suggestion ); ?></button>
						<?php endforeach; ?>
					</div>
				</div>
			<?php endif; ?>
		</form>
	</div>
</section>

<div class="mx-auto w-full max-w-shell px-6 pb-28 md:px-10">
	<?php if ( have_posts() ) : ?>
		<div id="results" class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
			<?php
			$theme_craft_scores = theme_craft_get_search_scores( get_search_query( false ) );

			while ( have_posts() ) :
				the_post();

				$theme_craft_score = isset( $theme_craft_scores[ get_the_ID() ] )
					? $theme_craft_scores[ get_the_ID() ]
					: [
						'percent' => 0,
						'fields'  => [],
					];

				get_template_part(
					'template-parts/search-result',
					null,
					[
						'score' => [
							'percent' => (int) $theme_craft_score['percent'],
							'label'   => theme_craft_search_score_label( $theme_craft_score['fields'] ),
						],
					]
				);
			endwhile;
			?>
		</div>

		<?php theme_craft_pagination( [ 'noun' => __( 'Results', 'theme-craft' ) ] ); ?>
	<?php else : ?>
		<div id="empty" class="py-20">
			<p class="font-display text-display-l">
				<?php echo esc_html( theme_craft_mod( 'search_empty_title' ) ); ?>
				<em class="italic text-graphite">
					<?php
					if ( '' !== $theme_craft_query ) {
						printf( '“%s”', esc_html( $theme_craft_query ) );
					} else {
						esc_html_e( 'that', 'theme-craft' );
					}
					?>
				</em>
			</p>

			<?php if ( '' !== trim( (string) theme_craft_mod( 'search_empty_body' ) ) ) : ?>
				<p class="mt-5 max-w-[46ch] text-lede text-graphite"><?php echo wp_kses_post( theme_craft_mod( 'search_empty_body' ) ); ?></p>
			<?php endif; ?>

			<div class="mt-8 flex flex-wrap gap-3">
				<a href="<?php echo esc_url( home_url( '/?s=' ) ); ?>" id="clear" class="inline-flex items-center justify-center gap-2 rounded border border-ink bg-ink px-[1.375rem] py-3 font-mono text-label uppercase text-plate shadow-key transition duration-150 hover:-translate-x-px hover:-translate-y-px hover:shadow-key-slip focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-ultra motion-reduce:transition-none">
					<?php echo esc_html( theme_craft_mod( 'search_clear_label' ) ); ?>
				</a>

				<?php if ( '' !== trim( (string) theme_craft_mod( 'search_browse_label' ) ) ) : ?>
					<?php $theme_craft_browse = (string) theme_craft_mod( 'search_browse_url' ); ?>
					<a href="<?php echo esc_url( '' !== $theme_craft_browse ? $theme_craft_browse : home_url( '/' ) ); ?>" class="inline-flex items-center justify-center gap-2 rounded border border-rule px-[1.375rem] py-3 font-mono text-label uppercase text-ink transition duration-150 hover:border-ink hover:shadow-key focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-ultra motion-reduce:transition-none">
						<?php echo esc_html( theme_craft_mod( 'search_browse_label' ) ); ?>
					</a>
				<?php endif; ?>
			</div>
		</div>
	<?php endif; ?>

	<?php theme_craft_colophon_note( 'note_search' ); ?>
</div>

<?php
get_footer();
