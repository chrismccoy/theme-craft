<?php
/**
 * The preview column: the featured image in a browser-chrome panel, with
 * smaller previews beneath it.
 */

defined( 'ABSPATH' ) || exit;

$theme_craft_id     = get_the_ID();
$theme_craft_domain = (string) theme_craft_meta( 'preview_domain', $theme_craft_id );
$theme_craft_dims   = (string) theme_craft_meta( 'preview_dims', $theme_craft_id );
$theme_craft_shots  = theme_craft_repeater( 'gallery', $theme_craft_id );

if ( ! has_post_thumbnail( $theme_craft_id ) && empty( $theme_craft_shots ) ) {
	return;
}

$theme_craft_shot_ids = array_filter(
	array_map(
		static function ( $shot ) {
			return isset( $shot['attachment_id'] ) ? absint( $shot['attachment_id'] ) : 0;
		},
		$theme_craft_shots
	)
);

if ( ! empty( $theme_craft_shot_ids ) ) {
	_prime_post_caches( $theme_craft_shot_ids, false, true );
}
?>

<div class="lg:col-span-7 lg:sticky lg:top-6 lg:self-start">
	<?php if ( has_post_thumbnail( $theme_craft_id ) ) : ?>
		<div class="overflow-hidden rounded border border-rule bg-plate shadow-sheet">
			<?php if ( '' !== $theme_craft_domain || '' !== $theme_craft_dims ) : ?>
				<div class="flex items-center justify-between gap-4 border-b border-hair px-4 py-3">
					<span class="font-mono text-meta uppercase text-graphite"><?php echo esc_html( $theme_craft_domain ); ?></span>
					<?php if ( '' !== $theme_craft_dims ) : ?>
						<span class="hidden font-mono text-meta uppercase text-graphite sm:inline"><?php echo esc_html( $theme_craft_dims ); ?></span>
					<?php endif; ?>
				</div>
			<?php endif; ?>

			<div class="aspect-[16/10] overflow-hidden bg-well">
				<?php
				echo get_the_post_thumbnail(
					$theme_craft_id,
					'theme-craft-preview',
					[
						'alt'           => sprintf(
							esc_attr__( '%s preview', 'theme-craft' ),
							esc_attr( get_the_title( $theme_craft_id ) )
						),
						'fetchpriority' => 'high',
						'class'         => 'h-full w-full object-cover',
					]
				);
				?>
			</div>
		</div>
	<?php endif; ?>

	<?php if ( ! empty( $theme_craft_shots ) ) : ?>
		<div class="mt-6 grid grid-cols-3 gap-4">
			<?php foreach ( $theme_craft_shots as $theme_craft_shot ) : ?>
				<?php
				$theme_craft_attachment = isset( $theme_craft_shot['attachment_id'] ) ? absint( $theme_craft_shot['attachment_id'] ) : 0;

				if ( ! $theme_craft_attachment ) {
					continue;
				}

				$theme_craft_caption = isset( $theme_craft_shot['caption'] ) ? (string) $theme_craft_shot['caption'] : '';
				$theme_craft_full    = (string) wp_get_attachment_image_url( $theme_craft_attachment, 'full' );
				?>
				<a href="<?php echo esc_url( $theme_craft_full ); ?>" class="group block overflow-hidden rounded border border-rule bg-plate shadow-sheet transition duration-150 hover:-translate-x-0.5 hover:-translate-y-0.5 hover:shadow-sheet-slip focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-ultra motion-reduce:transition-none">
					<div class="aspect-[16/10] overflow-hidden bg-well">
						<?php
						echo wp_get_attachment_image(
							$theme_craft_attachment,
							'theme-craft-thumb',
							false,
							[
								'alt'     => $theme_craft_caption,
								'loading' => 'lazy',
								'class'   => 'h-full w-full object-cover transition-transform duration-700 group-hover:scale-[1.03] motion-reduce:transition-none motion-reduce:group-hover:scale-100',
							]
						);
						?>
					</div>

					<?php if ( '' !== $theme_craft_caption ) : ?>
						<p class="px-3 py-2 font-mono text-meta uppercase text-graphite"><?php echo esc_html( $theme_craft_caption ); ?></p>
					<?php endif; ?>
				</a>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>
</div>
