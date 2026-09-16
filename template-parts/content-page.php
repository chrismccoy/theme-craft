<?php
/**
 * Page body.
 */

defined( 'ABSPATH' ) || exit;

$theme_craft_column  = isset( $args['column_class'] ) ? (string) $args['column_class'] : 'lg:col-span-9';
$theme_craft_eyebrow = (string) theme_craft_meta( 'page_eyebrow' );
$theme_craft_lede    = (string) theme_craft_meta( 'page_lede' );
$theme_craft_stats   = theme_craft_repeater( 'page_stats' );
?>

<article id="post-<?php the_ID(); ?>" <?php post_class( $theme_craft_column ); ?>>
	<?php if ( '' !== $theme_craft_eyebrow ) : ?>
		<p class="flex w-fit animate-fade-up items-center gap-2.5 font-mono text-label uppercase text-graphite before:h-px before:w-7 before:bg-ink before:content-['']">
			<?php echo esc_html( $theme_craft_eyebrow ); ?>
		</p>
	<?php endif; ?>

	<h1 class="mt-5 font-display text-display-l">
		<span class="inline-block animate-set-in"><?php the_title(); ?></span>
	</h1>

	<?php if ( '' !== $theme_craft_lede ) : ?>
		<p class="mt-8 max-w-[46ch] animate-fade-up text-lede text-graphite [animation-delay:270ms]">
			<?php echo wp_kses_post( $theme_craft_lede ); ?>
		</p>
	<?php endif; ?>

	<?php if ( ! empty( $theme_craft_stats ) ) : ?>
		<dl class="mt-12 grid grid-cols-2 gap-6 border-y border-rule py-8 sm:grid-cols-4">
			<?php foreach ( $theme_craft_stats as $theme_craft_stat ) : ?>
				<div>
					<dd class="font-display text-figure [font-variation-settings:'opsz'_48,'SOFT'_20,'WONK'_0]">
						<?php echo esc_html( $theme_craft_stat['value'] ); ?>
						<?php if ( '' !== trim( (string) $theme_craft_stat['unit'] ) ) : ?>
							<span class="ml-0.5 text-[0.6em]"><?php echo esc_html( $theme_craft_stat['unit'] ); ?></span>
						<?php endif; ?>
					</dd>
					<dt class="mt-2 font-mono text-meta uppercase text-graphite"><?php echo esc_html( $theme_craft_stat['label'] ); ?></dt>
				</div>
			<?php endforeach; ?>
		</dl>
	<?php endif; ?>

	<div class="entry-content mt-12">
		<?php
		the_content();

		wp_link_pages(
			[
				'before'   => '<nav class="mt-10 flex flex-wrap items-center gap-1.5 font-mono text-meta uppercase text-graphite" aria-label="' . esc_attr__( 'Page sections', 'theme-craft' ) . '">',
				'after'    => '</nav>',
				'separator' => '',
			]
		);
		?>
	</div>
</article>
