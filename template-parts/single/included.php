<?php
/**
 * What the download contains: a heading beside a two-column ruled list.
 */

defined( 'ABSPATH' ) || exit;

$theme_craft_rows = ( isset( $args['rows'] ) && is_array( $args['rows'] ) ) ? $args['rows'] : [];

if ( empty( $theme_craft_rows ) ) {
	return;
}
?>

<div class="grid gap-10 border-t border-rule pt-12 lg:grid-cols-12">
	<div class="lg:col-span-4">
		<?php if ( '' !== trim( (string) theme_craft_mod( 'included_eyebrow' ) ) ) : ?>
			<p class="flex w-fit items-center gap-2.5 font-mono text-label uppercase text-graphite before:h-px before:w-7 before:bg-ink before:content-['']">
				<?php echo esc_html( theme_craft_mod( 'included_eyebrow' ) ); ?>
			</p>
		<?php endif; ?>

		<h2 class="mt-5 font-display text-display-m">
			<?php echo esc_html( theme_craft_mod( 'included_title_1' ) ); ?>
			<?php if ( '' !== trim( (string) theme_craft_mod( 'included_title_2' ) ) ) : ?>
				<br><em class="italic text-graphite"><?php echo esc_html( theme_craft_mod( 'included_title_2' ) ); ?></em>
			<?php endif; ?>
		</h2>

		<?php if ( '' !== trim( (string) theme_craft_mod( 'included_body' ) ) ) : ?>
			<p class="mt-5 max-w-[32ch] text-[14px] leading-6 text-graphite">
				<?php echo wp_kses_post( theme_craft_mod( 'included_body' ) ); ?>
			</p>
		<?php endif; ?>
	</div>

	<ul class="grid gap-x-10 gap-y-3 md:grid-cols-2 lg:col-span-8">
		<?php foreach ( $theme_craft_rows as $theme_craft_row ) : ?>
			<li class="flex justify-between gap-4 border-b border-hair py-2 text-[14px]">
				<span><?php echo esc_html( $theme_craft_row['label'] ); ?></span>
				<?php if ( '' !== trim( (string) $theme_craft_row['badge'] ) ) : ?>
					<span class="font-mono text-meta uppercase text-graphite"><?php echo esc_html( $theme_craft_row['badge'] ); ?></span>
				<?php endif; ?>
			</li>
		<?php endforeach; ?>
	</ul>
</div>
