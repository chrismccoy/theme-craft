<?php
/**
 * A catalog card.
 */

defined( 'ABSPATH' ) || exit;

$theme_craft_args = wp_parse_args(
	$args ?? [],
	[
		'heading'    => 'h2',
		'band'       => [],
		'data_terms' => '',
	]
);

$theme_craft_heading = in_array( $theme_craft_args['heading'], [ 'h2', 'h3' ], true ) ? $theme_craft_args['heading'] : 'h2';
$theme_craft_id      = get_the_ID();
$theme_craft_demo    = (string) theme_craft_meta( 'demo_url', $theme_craft_id );
$theme_craft_sub     = (string) theme_craft_meta( 'subtitle', $theme_craft_id );

$theme_craft_slugs = implode( ' ', wp_list_pluck( (array) get_the_category( $theme_craft_id ), 'slug' ) );
?>

<article
	<?php post_class( 'theme-card group rounded border border-rule bg-plate shadow-sheet transition duration-150 hover:-translate-x-0.5 hover:-translate-y-0.5 hover:shadow-sheet-slip focus-within:-translate-x-0.5 focus-within:-translate-y-0.5 focus-within:shadow-sheet-slip motion-reduce:transition-none' ); ?>
	data-category="<?php echo esc_attr( $theme_craft_slugs ); ?>"
	data-name="<?php echo esc_attr( strtolower( get_the_title() ) ); ?>"
	<?php if ( '' !== $theme_craft_args['data_terms'] ) : ?>
		data-terms="<?php echo esc_attr( $theme_craft_args['data_terms'] ); ?>"
	<?php endif; ?>
>
	<?php if ( ! empty( $theme_craft_args['band'] ) ) : ?>
		<div class="flex items-center justify-between border-b border-hair px-4 py-3">
			<span class="font-mono text-meta uppercase text-graphite"><?php echo esc_html( $theme_craft_args['band']['left'] ); ?></span>
			<span class="font-mono text-meta uppercase text-graphite"><?php echo esc_html( $theme_craft_args['band']['right'] ); ?></span>
		</div>
	<?php endif; ?>

	<?php if ( has_post_thumbnail() ) : ?>
		<a href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true" class="block aspect-[4/3] overflow-hidden bg-well">
			<?php
			the_post_thumbnail(
				'theme-craft-card',
				[
					'alt'     => '',
					'loading' => 'lazy',
					'class'   => 'h-full w-full object-cover transition-transform duration-700 group-hover:scale-[1.03] motion-reduce:transition-none motion-reduce:group-hover:scale-100',
				]
			);
			?>
		</a>
	<?php endif; ?>

	<div class="flex items-start justify-between gap-4 p-4">
		<div>
			<<?php echo esc_html( $theme_craft_heading ); ?> class="font-display text-display-s">
				<a href="<?php the_permalink(); ?>" class="focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-ultra"><?php the_title(); ?></a>
			</<?php echo esc_html( $theme_craft_heading ); ?>>

			<?php if ( '' !== $theme_craft_sub ) : ?>
				<p class="mt-1.5 text-[13px] text-graphite"><?php echo esc_html( $theme_craft_sub ); ?></p>
			<?php endif; ?>
		</div>

		<?php theme_craft_price_tag( $theme_craft_id ); ?>
	</div>

	<div class="flex flex-wrap items-center justify-between gap-x-4 gap-y-2 border-t border-hair px-4 py-3">
		<?php theme_craft_card_meta(); ?>

		<?php if ( '' !== $theme_craft_demo ) : ?>
			<a href="<?php echo esc_url( $theme_craft_demo ); ?>" class="ml-auto font-mono text-spec uppercase underline decoration-well decoration-1 underline-offset-[3px] transition-colors hover:decoration-ultra focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-ultra">
				<?php
				printf(
					esc_html__( 'Live demo ↗%s', 'theme-craft' ),
					'<span class="sr-only"> ' . esc_html( get_the_title() ) . '</span>'
				);
				?>
			</a>
		<?php endif; ?>
	</div>
</article>
