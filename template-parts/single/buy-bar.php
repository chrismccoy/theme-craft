<?php
/**
 * The action bar fixed to the bottom of the viewport on small screens.
 */

defined( 'ABSPATH' ) || exit;

$theme_craft_id      = get_the_ID();
$theme_craft_action  = theme_craft_action_link( $theme_craft_id );
$theme_craft_preview = (string) theme_craft_meta( 'preview_url', $theme_craft_id );
$theme_craft_price   = theme_craft_price( $theme_craft_id );

if ( '' === $theme_craft_action['url'] ) {
	return;
}

$theme_craft_label = ( 'paid' === $theme_craft_action['type'] && '' !== $theme_craft_price )
	? sprintf( __( 'Buy %s', 'theme-craft' ), $theme_craft_price )
	: $theme_craft_action['text'];
?>

<div class="fixed inset-x-4 bottom-4 z-40 flex gap-2 rounded border border-rule bg-plate p-2 shadow-sheet lg:hidden">
	<a href="<?php echo esc_url( $theme_craft_action['url'] ); ?>" class="inline-flex flex-1 items-center justify-center gap-2 rounded border border-ink bg-ink px-4 py-3 font-mono text-spec uppercase text-plate focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ultra">
		<?php echo esc_html( $theme_craft_label ); ?>
	</a>

	<?php if ( '' !== $theme_craft_preview ) : ?>
		<a href="<?php echo esc_url( $theme_craft_preview ); ?>" class="inline-flex flex-1 items-center justify-center gap-2 rounded border border-ink bg-plate px-4 py-3 font-mono text-spec uppercase text-ink focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ultra">
			<?php echo esc_html( theme_craft_mod( 'buybar_preview_label' ) ); ?>
		</a>
	<?php endif; ?>
</div>
