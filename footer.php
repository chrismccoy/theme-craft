<?php
/**
 * Site Footer
 */

defined( 'ABSPATH' ) || exit;

$theme_craft_singular_id = is_singular( 'post' ) ? (int) get_queried_object_id() : 0;

$theme_craft_colophon_pad = ( $theme_craft_singular_id && '' !== theme_craft_action_link( $theme_craft_singular_id )['url'] )
	? 'px-6 py-6 pb-24 md:px-10 lg:pb-6'
	: 'px-6 py-6 md:px-10';

$theme_craft_colophon = array_values(
	array_filter(
		[
			sprintf(
				__( '© %1$s %2$s', 'theme-craft' ),
				date_i18n( 'Y' ),
				get_bloginfo( 'name' )
			),
			(string) theme_craft_mod( 'colophon_2' ),
			(string) theme_craft_mod( 'colophon_3' ),
		],
		static function ( $item ) {
			return '' !== trim( $item );
		}
	)
);

$theme_craft_last_colophon = count( $theme_craft_colophon ) - 1;
$theme_craft_blurb         = (string) theme_craft_mod( 'footer_blurb' );
?>
</main>

<footer class="border-t border-rule">
	<div class="mx-auto grid w-full max-w-shell gap-10 px-6 py-14 md:grid-cols-12 md:px-10">
		<div class="md:col-span-5">
			<?php theme_craft_site_mark( false ); ?>

			<?php if ( '' !== trim( $theme_craft_blurb ) ) : ?>
				<p class="mt-4 max-w-[34ch] text-[13px] leading-6 text-graphite">
					<?php echo wp_kses_post( $theme_craft_blurb ); ?>
				</p>
			<?php endif; ?>
		</div>

		<?php
		theme_craft_footer_nav( 'footer-catalog', (string) theme_craft_mod( 'footer_col2_title' ), 'md:col-span-3' );
		theme_craft_footer_nav( 'footer-support', (string) theme_craft_mod( 'footer_col3_title' ), 'md:col-span-4' );
		?>
	</div>

	<div class="mx-auto w-full max-w-shell border-t border-hair <?php echo esc_attr( $theme_craft_colophon_pad ); ?>">
		<p class="flex flex-wrap items-center gap-x-3 gap-y-1.5 font-mono text-spec uppercase text-graphite">
			<?php foreach ( $theme_craft_colophon as $theme_craft_index => $theme_craft_item ) : ?>
				<?php echo esc_html( $theme_craft_item ); ?>
				<?php if ( $theme_craft_index !== $theme_craft_last_colophon ) : ?>
					<i class="h-[3px] w-[3px] shrink-0 rounded-full bg-well"></i>
				<?php endif; ?>
			<?php endforeach; ?>
		</p>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
