<?php
/**
 * A single post
 */

defined( 'ABSPATH' ) || exit;

$theme_craft_id = (int) get_queried_object_id();

get_header(
	null,
	[
		'running_head' => theme_craft_running_head_slots(
			'head_single',
			[
				'title'   => get_the_title( $theme_craft_id ),
				'version' => (string) theme_craft_meta( 'version', $theme_craft_id ),
				'css'     => (string) theme_craft_meta( 'css_size', $theme_craft_id ),
				'date'    => get_the_date( 'M d, Y', $theme_craft_id ),
				'updated' => get_the_modified_date( 'M d, Y', $theme_craft_id ),
			]
		),
	]
);

while ( have_posts() ) :
	the_post();

	$theme_craft_decisions = theme_craft_repeater( 'decisions' );
	$theme_craft_included  = theme_craft_repeater( 'included' );
	$theme_craft_changelog = theme_craft_repeater( 'changelog' );
	$theme_craft_related   = theme_craft_get_related_posts( $theme_craft_id, 3 );
	?>

	<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>

		<section class="mx-auto grid w-full max-w-shell gap-12 px-6 pb-16 pt-12 md:px-10 lg:grid-cols-12 lg:gap-12 lg:pt-16">
			<?php
			get_template_part( 'template-parts/single/specimen' );
			get_template_part( 'template-parts/single/gallery' );
			?>
		</section>

		<?php if ( ! empty( $theme_craft_decisions ) ) : ?>
			<section class="mx-auto w-full max-w-shell px-6 pb-16 md:px-10">
				<?php get_template_part( 'template-parts/single/decisions', null, [ 'rows' => $theme_craft_decisions ] ); ?>
			</section>
		<?php endif; ?>

		<?php if ( ! empty( $theme_craft_included ) ) : ?>
			<section class="mx-auto w-full max-w-shell px-6 pb-16 md:px-10">
				<?php get_template_part( 'template-parts/single/included', null, [ 'rows' => $theme_craft_included ] ); ?>
			</section>
		<?php endif; ?>

		<?php
		$theme_craft_body = trim( (string) get_the_content() );

		if ( '' !== $theme_craft_body ) :
			?>
			<section class="mx-auto w-full max-w-shell px-6 pb-16 md:px-10">
				<div class="entry-content max-w-[62ch] border-t border-rule pt-12">
					<?php the_content(); ?>
				</div>
			</section>
		<?php endif; ?>

		<section id="buy" class="mx-auto w-full max-w-shell px-6 pb-32 md:px-10">
			<div class="grid gap-6 lg:grid-cols-12">
				<?php
				get_template_part( 'template-parts/single/license' );

				if ( ! empty( $theme_craft_changelog ) ) {
					get_template_part( 'template-parts/single/changelog', null, [ 'rows' => $theme_craft_changelog ] );
				}
				?>
			</div>

			<?php theme_craft_colophon_note( 'note_single', 'mt-10 max-w-[52ch]' ); ?>
		</section>

		<?php if ( ! empty( $theme_craft_related ) ) : ?>
			<section class="mx-auto w-full max-w-shell px-6 pb-28 md:px-10">
				<?php get_template_part( 'template-parts/related-posts', null, [ 'post_ids' => $theme_craft_related ] ); ?>
			</section>
		<?php endif; ?>

	</article>

	<?php get_template_part( 'template-parts/single/buy-bar' ); ?>

	<?php
endwhile;

get_footer();
