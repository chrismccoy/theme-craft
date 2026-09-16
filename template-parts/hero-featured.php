<?php
/**
 * The newest item, presented as the top of a stack.
 */

defined( 'ABSPATH' ) || exit;

$theme_craft_id = isset( $args['post_id'] ) ? (int) $args['post_id'] : 0;

if ( ! $theme_craft_id ) {
	return;
}

$theme_craft_specs = array_values(
	array_filter(
		[
			(string) theme_craft_meta( 'css_size', $theme_craft_id ),
			(string) theme_craft_meta( 'pattern_count', $theme_craft_id ),
			(string) theme_craft_meta( 'lighthouse', $theme_craft_id ),
			(string) theme_craft_meta( 'version', $theme_craft_id ),
		]
	)
);

$theme_craft_last = count( $theme_craft_specs ) - 1;
$theme_craft_sub  = (string) theme_craft_meta( 'subtitle', $theme_craft_id );
?>

<div class="animate-fade-up [animation-delay:270ms] lg:col-span-5 lg:pl-6">
	<div class="relative pb-6 pr-6">
		<div class="absolute inset-0 translate-x-5 translate-y-5 rounded border border-rule bg-plate opacity-30" aria-hidden="true"></div>
		<div class="absolute inset-0 translate-x-2.5 translate-y-2.5 rounded border border-rule bg-plate opacity-60" aria-hidden="true"></div>

		<a href="<?php echo esc_url( get_permalink( $theme_craft_id ) ); ?>" class="group relative block rounded border border-rule bg-plate shadow-sheet transition duration-150 hover:-translate-x-0.5 hover:-translate-y-0.5 hover:shadow-sheet-slip focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-ultra motion-reduce:transition-none">
			<div class="flex items-center justify-between border-b border-hair px-4 py-3">
				<span class="font-mono text-meta uppercase text-graphite">
					<?php
					printf(
						esc_html__( '%1$s — %2$s', 'theme-craft' ),
						esc_html( theme_craft_mod( 'featured_label' ) ),
						esc_html( get_the_date( 'M d', $theme_craft_id ) )
					);
					?>
				</span>

				<?php theme_craft_price_tag( $theme_craft_id ); ?>
			</div>

			<?php if ( has_post_thumbnail( $theme_craft_id ) ) : ?>
				<div class="aspect-[4/3] overflow-hidden bg-well">
					<?php
					echo get_the_post_thumbnail(
						$theme_craft_id,
						'theme-craft-card',
						[
							'alt'           => sprintf(
								esc_attr__( '%s preview', 'theme-craft' ),
								esc_attr( get_the_title( $theme_craft_id ) )
							),
							'fetchpriority' => 'high',
							'class'         => 'h-full w-full object-cover transition-transform duration-700 group-hover:scale-[1.03] motion-reduce:transition-none motion-reduce:group-hover:scale-100',
						]
					);
					?>
				</div>
			<?php endif; ?>

			<div class="p-4">
				<h2 class="font-display text-display-s"><?php echo esc_html( get_the_title( $theme_craft_id ) ); ?></h2>

				<?php if ( '' !== $theme_craft_sub ) : ?>
					<p class="mt-1.5 text-[13px] text-graphite"><?php echo esc_html( $theme_craft_sub ); ?></p>
				<?php endif; ?>

				<?php if ( ! empty( $theme_craft_specs ) ) : ?>
					<div class="mt-4 flex flex-wrap items-center gap-x-3 gap-y-1.5 border-t border-hair pt-3 font-mono text-spec uppercase text-graphite">
						<?php foreach ( $theme_craft_specs as $theme_craft_index => $theme_craft_spec ) : ?>
							<span><?php echo esc_html( $theme_craft_spec ); ?></span>
							<?php if ( $theme_craft_index !== $theme_craft_last ) : ?>
								<i class="h-[3px] w-[3px] shrink-0 rounded-full bg-well"></i>
							<?php endif; ?>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			</div>
		</a>
	</div>
</div>
