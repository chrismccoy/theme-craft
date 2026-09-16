<?php
/**
 * The compact search form.
 */

defined( 'ABSPATH' ) || exit;

$theme_craft_field_id = wp_unique_id( 'theme-craft-search-' );
?>
<form role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="mb-2 block font-mono text-spec uppercase tracking-[0.14em] text-graphite" for="<?php echo esc_attr( $theme_craft_field_id ); ?>">
		<?php echo esc_html( theme_craft_mod( 'error_search_label' ) ); ?>
	</label>

	<div class="flex gap-2">
		<input
			id="<?php echo esc_attr( $theme_craft_field_id ); ?>"
			class="w-full rounded border border-rule bg-plate px-4 py-3 text-[0.9375rem] text-ink transition placeholder:text-graphite/70 focus:border-ink focus:outline-none focus:ring-2 focus:ring-ultra/30"
			type="search"
			name="s"
			value="<?php echo esc_attr( get_search_query() ); ?>"
			placeholder="<?php echo esc_attr( theme_craft_mod( 'error_search_hint' ) ); ?>"
		/>

		<button type="submit" class="inline-flex items-center justify-center gap-2 rounded border border-ink bg-ink px-[1.375rem] py-3 font-mono text-label uppercase text-plate shadow-key transition duration-150 hover:-translate-x-px hover:-translate-y-px hover:shadow-key-slip focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-ultra motion-reduce:transition-none">
			<?php echo esc_html( theme_craft_mod( 'error_search_button' ) ); ?>
		</button>
	</div>
</form>
