<?php
/**
 * The changelog card.
 */

defined( 'ABSPATH' ) || exit;

$theme_craft_rows = ( isset( $args['rows'] ) && is_array( $args['rows'] ) ) ? $args['rows'] : [];

if ( empty( $theme_craft_rows ) ) {
	return;
}

$theme_craft_last = count( $theme_craft_rows ) - 1;
$theme_craft_more = (string) theme_craft_meta( 'changelog_url' );
?>

<div class="rounded border border-rule bg-plate p-7 shadow-sheet lg:col-span-4">
	<?php if ( '' !== trim( (string) theme_craft_mod( 'changelog_eyebrow' ) ) ) : ?>
		<p class="flex w-fit items-center gap-2.5 font-mono text-label uppercase text-graphite before:h-px before:w-7 before:bg-ink before:content-['']">
			<?php echo esc_html( theme_craft_mod( 'changelog_eyebrow' ) ); ?>
		</p>
	<?php endif; ?>

	<div class="mt-6 space-y-5">
		<?php foreach ( $theme_craft_rows as $theme_craft_index => $theme_craft_row ) : ?>
			<div class="<?php echo esc_attr( $theme_craft_index === $theme_craft_last ? '' : 'border-b border-hair pb-5' ); ?>">
				<p class="font-mono text-meta uppercase">
					<?php echo esc_html( $theme_craft_row['version'] ); ?>
					<?php if ( '' !== trim( (string) $theme_craft_row['date'] ) ) : ?>
						<span class="text-graphite">
							<?php
							printf(
								esc_html__( '— %s', 'theme-craft' ),
								esc_html( $theme_craft_row['date'] )
							);
							?>
						</span>
					<?php endif; ?>
				</p>

				<?php if ( '' !== trim( (string) $theme_craft_row['note'] ) ) : ?>
					<p class="mt-2 text-[14px] leading-6 text-graphite"><?php echo wp_kses_post( $theme_craft_row['note'] ); ?></p>
				<?php endif; ?>
			</div>
		<?php endforeach; ?>
	</div>

	<?php if ( '' !== $theme_craft_more && '' !== trim( (string) theme_craft_mod( 'changelog_more_text' ) ) ) : ?>
		<a href="<?php echo esc_url( $theme_craft_more ); ?>" class="mt-6 inline-block font-mono text-meta uppercase underline decoration-well decoration-1 underline-offset-[3px] transition-colors hover:decoration-ultra focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-ultra">
			<?php echo esc_html( theme_craft_mod( 'changelog_more_text' ) ); ?>
		</a>
	<?php endif; ?>
</div>
