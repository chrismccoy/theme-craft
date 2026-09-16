<?php
/**
 * The sticky catalog filter bar.
 */

defined( 'ABSPATH' ) || exit;

$theme_craft_categories = theme_craft_get_catalog_categories();
$theme_craft_total      = theme_craft_total_posts();
$theme_craft_current    = is_category() ? (int) get_queried_object_id() : 0;

$theme_craft_pill = 'rounded border px-3.5 py-2 font-mono text-spec uppercase transition focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ultra';
$theme_craft_on   = 'border-ink bg-ink text-plate';
$theme_craft_off  = 'border-rule bg-transparent text-graphite hover:border-ink hover:text-ink';
?>

<div class="sticky top-0 z-30 -mx-6 border-b border-rule bg-paper/90 px-6 py-3 backdrop-blur sm:top-[4.25rem] md:-mx-10 md:px-10">
	<div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
		<?php if ( ! empty( $theme_craft_categories ) ) : ?>
			<div class="flex flex-wrap gap-1.5" id="filters" role="group" aria-label="<?php echo esc_attr( theme_craft_mod( 'filter_group_label' ) ); ?>">
				<a
					href="<?php echo esc_url( home_url( '/' ) ); ?>"
					data-filter=""
					aria-pressed="<?php echo esc_attr( $theme_craft_current ? 'false' : 'true' ); ?>"
					class="<?php echo esc_attr( $theme_craft_pill . ' ' . ( $theme_craft_current ? $theme_craft_off : $theme_craft_on ) ); ?>"
				>
					<?php
					printf(
						esc_html__( '%1$s %2$s', 'theme-craft' ),
						esc_html( theme_craft_mod( 'filter_all_label' ) ),
						esc_html( number_format_i18n( $theme_craft_total ) )
					);
					?>
				</a>

				<?php foreach ( $theme_craft_categories as $theme_craft_category ) : ?>
					<?php $theme_craft_active = ( $theme_craft_category->term_id === $theme_craft_current ); ?>
					<a
						href="<?php echo esc_url( get_category_link( $theme_craft_category->term_id ) ); ?>"
						data-filter="<?php echo esc_attr( $theme_craft_category->slug ); ?>"
						aria-pressed="<?php echo esc_attr( $theme_craft_active ? 'true' : 'false' ); ?>"
						class="<?php echo esc_attr( $theme_craft_pill . ' ' . ( $theme_craft_active ? $theme_craft_on : $theme_craft_off ) ); ?>"
					><?php echo esc_html( $theme_craft_category->name ); ?></a>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>

		<div class="md:w-[280px]">
			<form role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>" id="catalog-search">
				<label class="sr-only" for="search"><?php echo esc_html( theme_craft_mod( 'search_field_label' ) ); ?></label>
				<input
					id="search"
					type="search"
					name="s"
					value=""
					placeholder="<?php echo esc_attr( theme_craft_mod( 'search_placeholder' ) ); ?>"
					class="w-full rounded border border-rule bg-paper px-4 py-3 text-[0.9375rem] text-ink transition placeholder:text-graphite/70 focus:border-ink focus:bg-plate focus:outline-none focus:ring-2 focus:ring-ultra/30"
				/>
			</form>
		</div>
	</div>
</div>
