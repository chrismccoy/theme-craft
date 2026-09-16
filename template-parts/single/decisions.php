<?php
/**
 * The build decisions: a heading beside a row of cards.
 */

defined( 'ABSPATH' ) || exit;

$theme_craft_rows = ( isset( $args['rows'] ) && is_array( $args['rows'] ) ) ? $args['rows'] : [];

if ( empty( $theme_craft_rows ) ) {
	return;
}
?>

<div class="grid gap-10 border-t border-rule pt-12 lg:grid-cols-12">
	<div class="lg:col-span-4">
		<?php if ( '' !== trim( (string) theme_craft_mod( 'decisions_eyebrow' ) ) ) : ?>
			<p class="flex w-fit items-center gap-2.5 font-mono text-label uppercase text-graphite before:h-px before:w-7 before:bg-ink before:content-['']">
				<?php echo esc_html( theme_craft_mod( 'decisions_eyebrow' ) ); ?>
			</p>
		<?php endif; ?>

		<h2 class="mt-5 font-display text-display-m">
			<?php echo esc_html( theme_craft_mod( 'decisions_title_1' ) ); ?>
			<?php if ( '' !== trim( (string) theme_craft_mod( 'decisions_title_2' ) ) ) : ?>
				<br><em class="italic text-graphite"><?php echo esc_html( theme_craft_mod( 'decisions_title_2' ) ); ?></em>
			<?php endif; ?>
		</h2>
	</div>

	<div class="grid gap-6 md:grid-cols-3 lg:col-span-8">
		<?php foreach ( $theme_craft_rows as $theme_craft_row ) : ?>
			<div class="rounded border border-rule bg-plate p-6 shadow-sheet">
				<?php if ( '' !== trim( (string) $theme_craft_row['kicker'] ) ) : ?>
					<p class="font-mono text-meta uppercase text-graphite"><?php echo esc_html( $theme_craft_row['kicker'] ); ?></p>
				<?php endif; ?>

				<?php if ( '' !== trim( (string) $theme_craft_row['title'] ) ) : ?>
					<h3 class="mt-4 font-display text-display-s"><?php echo esc_html( $theme_craft_row['title'] ); ?></h3>
				<?php endif; ?>

				<?php if ( '' !== trim( (string) $theme_craft_row['body'] ) ) : ?>
					<p class="mt-3 text-[14px] leading-6 text-graphite"><?php echo wp_kses_post( $theme_craft_row['body'] ); ?></p>
				<?php endif; ?>
			</div>
		<?php endforeach; ?>
	</div>
</div>
