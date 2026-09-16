<?php
/**
 * A static page.
 */

defined( 'ABSPATH' ) || exit;

$theme_craft_id      = (int) get_queried_object_id();
$theme_craft_minutes = theme_craft_get_reading_time( $theme_craft_id );
$theme_craft_indexed = has_nav_menu( 'page-index' );

get_header(
	null,
	[
		'running_head' => theme_craft_running_head_slots(
			'head_page',
			[
				'title'   => get_the_title( $theme_craft_id ),
				'date'    => get_the_date( 'M d, Y', $theme_craft_id ),
				'updated' => theme_craft_is_updated( $theme_craft_id )
					? get_the_modified_date( 'M d, Y', $theme_craft_id )
					: get_the_date( 'M d, Y', $theme_craft_id ),
				'reading' => $theme_craft_minutes
					? sprintf(
						_n( '%d min', '%d min', $theme_craft_minutes, 'theme-craft' ),
						$theme_craft_minutes
					)
					: '',
			]
		),
	]
);
?>

<section class="mx-auto grid w-full max-w-shell gap-12 px-6 pb-24 pt-12 md:px-10 lg:grid-cols-12 lg:gap-12 lg:pt-16">

	<?php if ( $theme_craft_indexed ) : ?>
		<aside class="lg:col-span-3 lg:sticky lg:top-6 lg:self-start">
			<?php
			theme_craft_page_index_nav();
			theme_craft_colophon_note( 'note_page', 'mt-8' );
			?>
		</aside>
	<?php endif; ?>

	<?php
	while ( have_posts() ) :
		the_post();

		get_template_part(
			'template-parts/content-page',
			null,
			[ 'column_class' => $theme_craft_indexed ? 'lg:col-span-9' : 'lg:col-span-12' ]
		);
	endwhile;

	if ( ! $theme_craft_indexed ) :
		?>
		<div class="lg:col-span-12">
			<?php theme_craft_colophon_note( 'note_page', 'max-w-[54ch]' ); ?>
		</div>
		<?php
	endif;
	?>

</section>

<?php
get_footer();
