<?php
/**
 * One row of the date archive
 */

defined( 'ABSPATH' ) || exit;

$theme_craft_id      = get_the_ID();
$theme_craft_event   = ( 'updated' === theme_craft_meta( 'event_type', $theme_craft_id, 'released' ) ) ? 'updated' : 'released';
$theme_craft_version = (string) theme_craft_meta( 'version', $theme_craft_id );
$theme_craft_sub     = (string) theme_craft_meta( 'subtitle', $theme_craft_id );

$theme_craft_marker = ( 'released' === $theme_craft_event ) ? 'before:bg-ultra' : 'before:bg-well';

if ( 'released' === $theme_craft_event ) {
	$theme_craft_label = '' !== $theme_craft_version
		? sprintf( __( 'Released %s', 'theme-craft' ), $theme_craft_version )
		: __( 'Released', 'theme-craft' );
} else {
	$theme_craft_label = '' !== $theme_craft_version
		? sprintf( __( 'Updated %s', 'theme-craft' ), $theme_craft_version )
		: __( 'Updated', 'theme-craft' );
}
?>

<a href="<?php the_permalink(); ?>" class="grid items-center gap-5 border-b border-hair py-5 transition-colors hover:bg-plate/60 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ultra md:grid-cols-[8rem_5.5rem_1fr_9rem_4rem]">
	<span class="whitespace-nowrap font-mono text-spec uppercase text-graphite"><?php echo esc_html( get_the_date( 'M d, Y' ) ); ?></span>

	<span class="block overflow-hidden rounded border border-rule bg-plate">
		<span class="block aspect-[4/3] overflow-hidden bg-well">
			<?php if ( has_post_thumbnail() ) : ?>
				<?php
				the_post_thumbnail(
					'theme-craft-ledger',
					[
						'alt'     => '',
						'loading' => 'lazy',
						'class'   => 'h-full w-full object-cover',
					]
				);
				?>
			<?php endif; ?>
		</span>
	</span>

	<span>
		<span class="block font-display text-display-s"><?php the_title(); ?></span>
		<?php if ( '' !== $theme_craft_sub ) : ?>
			<span class="mt-1 block text-[13px] text-graphite"><?php echo esc_html( $theme_craft_sub ); ?></span>
		<?php endif; ?>
	</span>

	<span class="<?php echo esc_attr( 'inline-flex items-center gap-2 font-mono text-spec uppercase before:h-1.5 before:w-1.5 before:content-[\'\'] ' . $theme_craft_marker ); ?>">
		<?php echo esc_html( $theme_craft_label ); ?>
	</span>

	<span class="md:text-right">
		<?php theme_craft_price_tag( $theme_craft_id ); ?>
	</span>
</a>
