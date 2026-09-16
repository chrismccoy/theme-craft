<?php
/**
 * Shown when a query returns nothing.
 */

defined( 'ABSPATH' ) || exit;
?>

<p id="empty" class="py-24 text-center">
	<span class="block font-display text-display-m"><?php echo esc_html( theme_craft_mod( 'empty_title' ) ); ?></span>

	<?php if ( '' !== trim( (string) theme_craft_mod( 'empty_body' ) ) ) : ?>
		<span class="mt-4 inline-block font-mono text-meta uppercase text-graphite"><?php echo esc_html( theme_craft_mod( 'empty_body' ) ); ?></span>
	<?php endif; ?>
</p>
