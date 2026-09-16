<?php
/**
 * The specimen column: what the item is and what it measures.
 */

defined( 'ABSPATH' ) || exit;

$theme_craft_id      = get_the_ID();
$theme_craft_eyebrow = (string) theme_craft_meta( 'eyebrow', $theme_craft_id );
$theme_craft_lede    = (string) theme_craft_meta( 'lede', $theme_craft_id );
$theme_craft_sheet   = theme_craft_repeater( 'datasheet', $theme_craft_id );
$theme_craft_action  = theme_craft_action_link( $theme_craft_id );
$theme_craft_preview = (string) theme_craft_meta( 'preview_url', $theme_craft_id );

if ( '' === $theme_craft_eyebrow ) {
	$theme_craft_terms   = wp_list_pluck( (array) get_the_category( $theme_craft_id ), 'name' );
	$theme_craft_eyebrow = implode( ' · ', $theme_craft_terms );
}

$theme_craft_last = count( $theme_craft_sheet ) - 1;
?>

<div class="lg:col-span-5">
	<?php if ( '' !== trim( (string) theme_craft_mod( 'single_back_label' ) ) ) : ?>
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="font-mono text-meta uppercase underline decoration-well decoration-1 underline-offset-[3px] transition-colors hover:decoration-ultra focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-ultra">
			<?php echo esc_html( theme_craft_mod( 'single_back_label' ) ); ?>
		</a>
	<?php endif; ?>

	<?php if ( '' !== $theme_craft_eyebrow ) : ?>
		<p class="mt-8 flex w-fit items-center gap-2.5 font-mono text-label uppercase text-graphite before:h-px before:w-7 before:bg-ink before:content-['']">
			<?php echo esc_html( $theme_craft_eyebrow ); ?>
		</p>
	<?php endif; ?>

	<h1 class="mt-5 font-display text-display-xl [font-variation-settings:'opsz'_144,'SOFT'_30,'WONK'_1]">
		<span class="inline-block animate-set-in"><?php the_title(); ?></span>
	</h1>

	<?php if ( '' !== $theme_craft_lede ) : ?>
		<p class="mt-7 max-w-[46ch] animate-fade-up text-lede text-graphite [animation-delay:180ms]">
			<?php echo wp_kses_post( $theme_craft_lede ); ?>
		</p>
	<?php endif; ?>

	<?php if ( ! empty( $theme_craft_sheet ) ) : ?>
		<dl class="mt-10 animate-fade-up border-t border-rule [animation-delay:270ms]">
			<?php foreach ( $theme_craft_sheet as $theme_craft_index => $theme_craft_row ) : ?>
				<div class="<?php echo esc_attr( $theme_craft_index === $theme_craft_last ? 'flex items-baseline justify-between gap-4 py-3' : 'flex items-baseline justify-between gap-4 border-b border-hair py-3' ); ?>">
					<dt class="font-mono text-meta uppercase text-graphite"><?php echo esc_html( $theme_craft_row['label'] ); ?></dt>
					<dd class="font-mono text-meta uppercase"><?php echo esc_html( $theme_craft_row['value'] ); ?></dd>
				</div>
			<?php endforeach; ?>
		</dl>
	<?php endif; ?>

	<div class="mt-10 hidden animate-fade-up flex-wrap gap-3 [animation-delay:360ms] lg:flex">
		<?php if ( '' !== $theme_craft_action['url'] ) : ?>
			<a href="<?php echo esc_url( $theme_craft_action['url'] ); ?>" class="inline-flex items-center justify-center gap-2 rounded border border-ink bg-ink px-[1.375rem] py-3 font-mono text-label uppercase text-plate shadow-key transition duration-150 hover:-translate-x-px hover:-translate-y-px hover:shadow-key-slip active:translate-x-px active:translate-y-px active:shadow-key-press focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-ultra motion-reduce:transition-none">
				<?php echo esc_html( $theme_craft_action['text'] ); ?>
			</a>
		<?php endif; ?>

		<?php if ( '' !== $theme_craft_preview ) : ?>
			<a href="<?php echo esc_url( $theme_craft_preview ); ?>" class="inline-flex items-center justify-center gap-2 rounded border border-rule px-[1.375rem] py-3 font-mono text-label uppercase text-ink transition duration-150 hover:border-ink hover:shadow-key focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-ultra motion-reduce:transition-none">
				<?php echo esc_html( theme_craft_mod( 'single_preview_label' ) ); ?>
			</a>
		<?php endif; ?>
	</div>
</div>
