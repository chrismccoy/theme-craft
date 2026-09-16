<?php
/**
 * Date and general archives.
 */

defined( 'ABSPATH' ) || exit;

$theme_craft_is_month = is_month();
$theme_craft_year     = (int) get_query_var( 'year' );
$theme_craft_month    = (int) get_query_var( 'monthnum' );
$theme_craft_found    = (int) $GLOBALS['wp_query']->found_posts;

if ( $theme_craft_is_month && $theme_craft_year ) {
	$theme_craft_title_1 = date_i18n( 'F', mktime( 0, 0, 0, max( 1, $theme_craft_month ), 1, $theme_craft_year ) );
	$theme_craft_title_2 = (string) $theme_craft_year;
} elseif ( is_year() && $theme_craft_year ) {
	$theme_craft_title_1 = (string) $theme_craft_year;
	$theme_craft_title_2 = '';
} else {
	$theme_craft_title_1 = wp_strip_all_tags( get_the_archive_title() );
	$theme_craft_title_2 = '';
}

$theme_craft_index = theme_craft_get_archive_index();

$theme_craft_previous = $theme_craft_is_month ? theme_craft_get_adjacent_month( $theme_craft_year, $theme_craft_month, -1, $theme_craft_index ) : null;
$theme_craft_next     = $theme_craft_is_month ? theme_craft_get_adjacent_month( $theme_craft_year, $theme_craft_month, 1, $theme_craft_index ) : null;

get_header(
	null,
	[
		'running_head' => theme_craft_running_head_slots(
			'head_archive',
			[
				'title' => trim( $theme_craft_title_1 . ' ' . $theme_craft_title_2 ),
				'found' => number_format_i18n( $theme_craft_found ),
			]
		),
	]
);

?>

<section class="mx-auto w-full max-w-shell px-6 pb-12 pt-12 md:px-10 lg:pt-16">
	<?php
	theme_craft_breadcrumbs(
		array_values(
			array_filter(
				[
					[
						'label' => (string) theme_craft_mod( 'footer_col2_title' ),
						'url'   => home_url( '/' ),
					],
					[ 'label' => __( 'Archive', 'theme-craft' ) ],
					$theme_craft_year ? [
						'label' => (string) $theme_craft_year,
						'url'   => get_year_link( $theme_craft_year ),
					] : null,
					$theme_craft_is_month ? [
						'label'   => $theme_craft_title_1,
						'current' => true,
					] : null,
				]
			)
		)
	);
	?>

	<div class="mt-8 grid gap-12 lg:grid-cols-12 lg:gap-12">
		<div class="lg:col-span-7">
			<?php if ( '' !== trim( (string) theme_craft_mod( 'archive_eyebrow' ) ) ) : ?>
				<p class="flex w-fit animate-fade-up items-center gap-2.5 font-mono text-label uppercase text-graphite before:h-px before:w-7 before:bg-ink before:content-['']">
					<?php echo esc_html( theme_craft_mod( 'archive_eyebrow' ) ); ?>
				</p>
			<?php endif; ?>

			<h1 class="mt-5 font-display text-display-xl [font-variation-settings:'opsz'_144,'SOFT'_30,'WONK'_1]">
				<span class="inline-block animate-set-in"><?php echo esc_html( $theme_craft_title_1 ); ?></span>
				<?php if ( '' !== $theme_craft_title_2 ) : ?>
					<span class="inline-block animate-set-in [animation-delay:90ms]"><?php echo esc_html( $theme_craft_title_2 ); ?></span>
				<?php endif; ?>
			</h1>

			<?php if ( '' !== trim( (string) get_the_archive_description() ) ) : ?>
				<div class="mt-7 max-w-[46ch] animate-fade-up text-lede text-graphite [animation-delay:180ms]">
					<?php echo wp_kses_post( get_the_archive_description() ); ?>
				</div>
			<?php endif; ?>

			<?php if ( $theme_craft_previous || $theme_craft_next ) : ?>
				<div class="mt-8 flex animate-fade-up flex-wrap gap-3 [animation-delay:270ms]">
					<?php if ( $theme_craft_previous ) : ?>
						<a href="<?php echo esc_url( $theme_craft_previous['url'] ); ?>" class="inline-flex items-center justify-center gap-2 rounded border border-rule px-[1.375rem] py-3 font-mono text-label uppercase text-ink transition duration-150 hover:border-ink hover:shadow-key focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-ultra motion-reduce:transition-none">
							<?php
							printf(
								esc_html__( '← %s', 'theme-craft' ),
								esc_html( $theme_craft_previous['label'] )
							);
							?>
						</a>
					<?php endif; ?>

					<?php if ( $theme_craft_next ) : ?>
						<a href="<?php echo esc_url( $theme_craft_next['url'] ); ?>" class="inline-flex items-center justify-center gap-2 rounded border border-rule px-[1.375rem] py-3 font-mono text-label uppercase text-ink transition duration-150 hover:border-ink hover:shadow-key focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-ultra motion-reduce:transition-none">
							<?php
							printf(
								esc_html__( '%s →', 'theme-craft' ),
								esc_html( $theme_craft_next['label'] )
							);
							?>
						</a>
					<?php endif; ?>
				</div>
			<?php endif; ?>
		</div>

		<?php if ( ! empty( $theme_craft_index ) ) : ?>
			<div class="animate-fade-up [animation-delay:270ms] lg:col-span-5 lg:border-l lg:border-rule lg:pl-10">
				<p class="font-mono text-meta uppercase text-graphite"><?php echo esc_html( theme_craft_mod( 'archive_year_title' ) ); ?></p>

				<div class="mt-6 space-y-6">
					<?php foreach ( $theme_craft_index as $theme_craft_position => $theme_craft_entry ) : ?>
						<?php $theme_craft_is_current_year = ( $theme_craft_entry['year'] === $theme_craft_year ); ?>
						<div class="<?php echo esc_attr( $theme_craft_position > 0 ? 'border-t border-hair pt-5' : '' ); ?>">
							<p class="flex items-baseline justify-between">
								<?php if ( $theme_craft_is_current_year ) : ?>
									<span class="font-display text-display-s"><?php echo esc_html( (string) $theme_craft_entry['year'] ); ?></span>
								<?php else : ?>
									<a href="<?php echo esc_url( get_year_link( $theme_craft_entry['year'] ) ); ?>" class="font-display text-display-s underline decoration-well decoration-1 underline-offset-[3px] transition-colors hover:decoration-ultra"><?php echo esc_html( (string) $theme_craft_entry['year'] ); ?></a>
								<?php endif; ?>
								<span class="font-mono text-meta uppercase text-graphite">
									<?php
									printf(
										esc_html( _n( '%s theme', '%s themes', $theme_craft_entry['total'], 'theme-craft' ) ),
										esc_html( number_format_i18n( $theme_craft_entry['total'] ) )
									);
									?>
								</span>
							</p>

							<?php if ( $theme_craft_is_current_year ) : ?>
								<div class="mt-3 flex flex-wrap gap-1.5">
									<?php foreach ( $theme_craft_entry['months'] as $theme_craft_item ) : ?>
										<?php $theme_craft_active = ( $theme_craft_is_month && $theme_craft_item['month'] === $theme_craft_month ); ?>
										<a
											href="<?php echo esc_url( $theme_craft_item['url'] ); ?>"
											class="<?php echo esc_attr( $theme_craft_active ? 'rounded border border-ink bg-ink px-3.5 py-2 font-mono text-spec uppercase text-plate' : 'rounded border border-rule px-3.5 py-2 font-mono text-spec uppercase text-graphite transition hover:border-ink hover:text-ink' ); ?>"
											<?php if ( $theme_craft_active ) : ?>aria-current="page"<?php endif; ?>
										>
											<?php
											printf(
												esc_html__( '%1$s · %2$s', 'theme-craft' ),
												esc_html( $theme_craft_item['label'] ),
												esc_html( number_format_i18n( $theme_craft_item['count'] ) )
											);
											?>
										</a>
									<?php endforeach; ?>
								</div>
							<?php endif; ?>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
		<?php endif; ?>
	</div>
</section>

<div class="mx-auto w-full max-w-shell px-6 pb-28 md:px-10">
	<?php if ( have_posts() ) : ?>
		<div class="border-y border-rule py-3">
			<div class="hidden gap-5 md:grid md:grid-cols-[8rem_5.5rem_1fr_9rem_4rem]">
				<?php for ( $theme_craft_column = 1; $theme_craft_column <= 5; $theme_craft_column++ ) : ?>
					<span class="<?php echo esc_attr( 5 === $theme_craft_column ? 'text-right font-mono text-meta uppercase text-graphite' : 'font-mono text-meta uppercase text-graphite' ); ?>">
						<?php echo esc_html( theme_craft_mod( 'archive_col_' . $theme_craft_column ) ); ?>
					</span>
				<?php endfor; ?>
			</div>
			<p class="font-mono text-meta uppercase text-graphite md:hidden">
				<?php
				printf(
					esc_html( _n( '%s entry, newest first', '%s entries, newest first', $theme_craft_found, 'theme-craft' ) ),
					esc_html( number_format_i18n( $theme_craft_found ) )
				);
				?>
			</p>
		</div>

		<?php
		while ( have_posts() ) :
			the_post();

			get_template_part( 'template-parts/ledger-row' );
		endwhile;

		theme_craft_pagination(
			[
				'noun'       => __( 'Entries', 'theme-craft' ),
				'wrap_class' => 'mt-7 flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between',
			]
		);
		?>
	<?php else : ?>
		<?php get_template_part( 'template-parts/content-none' ); ?>
	<?php endif; ?>

	<?php theme_craft_colophon_note( 'note_archive' ); ?>
</div>

<?php
get_footer();
