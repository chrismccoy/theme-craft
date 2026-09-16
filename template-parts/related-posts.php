<?php
/**
 * Related items beneath a single post.
 */

defined( 'ABSPATH' ) || exit;

$theme_craft_ids = ( isset( $args['post_ids'] ) && is_array( $args['post_ids'] ) ) ? $args['post_ids'] : [];

if ( empty( $theme_craft_ids ) ) {
	return;
}

$theme_craft_query = new WP_Query(
	[
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'post__in'            => $theme_craft_ids,
		'orderby'             => 'post__in',
		'posts_per_page'      => count( $theme_craft_ids ),
		'no_found_rows'       => true,
		'ignore_sticky_posts' => true,
	]
);

if ( ! $theme_craft_query->have_posts() ) {
	return;
}
?>

<div class="border-t border-rule pt-12">
	<h2 class="font-display text-display-m"><?php echo esc_html( theme_craft_mod( 'related_title' ) ); ?></h2>

	<div class="mt-8 grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
		<?php
		while ( $theme_craft_query->have_posts() ) :
			$theme_craft_query->the_post();

			get_template_part( 'template-parts/card', null, [ 'heading' => 'h3' ] );
		endwhile;
		?>
	</div>
</div>

<?php
wp_reset_postdata();
