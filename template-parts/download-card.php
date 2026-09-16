<?php
/**
 * A card on the Downloads template.
 */

defined( 'ABSPATH' ) || exit;

$theme_craft_id     = get_the_ID();
$theme_craft_action = theme_craft_action_link( $theme_craft_id );
$theme_craft_badge  = (string) theme_craft_meta( 'badge', $theme_craft_id );
$theme_craft_child  = (string) theme_craft_meta( 'child_theme_url', $theme_craft_id );
$theme_craft_figma  = (string) theme_craft_meta( 'figma_url', $theme_craft_id );
$theme_craft_log    = (string) theme_craft_meta( 'changelog_url', $theme_craft_id );
$theme_craft_ver    = (string) theme_craft_meta( 'version', $theme_craft_id );
$theme_craft_free   = ( 'free' === $theme_craft_action['type'] );

$theme_craft_small = 'inline-flex items-center justify-center gap-2 rounded border border-ink bg-plate px-3.5 py-2 font-mono text-spec uppercase text-ink shadow-key transition duration-150 hover:-translate-x-px hover:-translate-y-px hover:shadow-key-slip focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-ultra motion-reduce:transition-none';
?>

<article <?php post_class( 'flex flex-col rounded border border-rule bg-plate shadow-sheet' ); ?>>
	<div class="flex items-start justify-between gap-4 p-5">
		<div>
			<h2 class="font-display text-display-s">
				<a href="<?php the_permalink(); ?>" class="focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-ultra"><?php the_title(); ?></a>
			</h2>

			<p class="mt-1 flex flex-wrap items-center gap-x-3.5 gap-y-1.5 font-mono text-spec uppercase text-graphite">
				<?php if ( '' !== $theme_craft_ver ) : ?>
					<span class="inline-flex items-center gap-1.5">
						<span class="sr-only"><?php esc_html_e( 'Version: ', 'theme-craft' ); ?></span>
						<?php theme_craft_icon( 'version' ); ?>
						<?php echo esc_html( $theme_craft_ver ); ?>
					</span>
				<?php endif; ?>

				<span class="inline-flex items-center gap-1.5">
					<span class="sr-only"><?php esc_html_e( 'Updated: ', 'theme-craft' ); ?></span>
					<?php theme_craft_icon( 'calendar' ); ?>
					<?php echo esc_html( get_the_modified_date( 'M d, Y' ) ); ?>
				</span>
			</p>
		</div>

		<?php if ( '' !== $theme_craft_badge ) : ?>
			<span class="font-mono text-meta uppercase text-ultra"><?php echo esc_html( $theme_craft_badge ); ?></span>
		<?php elseif ( ! $theme_craft_free ) : ?>
			<?php theme_craft_price_tag( $theme_craft_id ); ?>
		<?php endif; ?>
	</div>

	<?php if ( has_post_thumbnail() ) : ?>
		<div class="mx-5 aspect-[16/10] overflow-hidden rounded-sm bg-well">
			<?php
			the_post_thumbnail(
				'theme-craft-download',
				[
					'alt'     => '',
					'loading' => 'lazy',
					'class'   => 'h-full w-full object-cover',
				]
			);
			?>
		</div>
	<?php endif; ?>

	<div class="mt-auto space-y-3 p-5">
		<?php if ( '' !== $theme_craft_action['url'] ) : ?>
			<a href="<?php echo esc_url( $theme_craft_action['url'] ); ?>" class="inline-flex w-full items-center justify-center gap-2 rounded border border-ink bg-ink px-[1.375rem] py-3 font-mono text-label uppercase text-plate shadow-key transition duration-150 hover:-translate-x-px hover:-translate-y-px hover:shadow-key-slip active:translate-x-px active:translate-y-px active:shadow-key-press focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-ultra motion-reduce:transition-none">
				<?php echo esc_html( $theme_craft_action['text'] ); ?>
			</a>
		<?php endif; ?>

		<?php if ( '' !== $theme_craft_child || '' !== $theme_craft_figma ) : ?>
			<div class="grid grid-cols-2 gap-2">
				<?php if ( '' !== $theme_craft_child ) : ?>
					<a href="<?php echo esc_url( $theme_craft_child ); ?>" class="<?php echo esc_attr( $theme_craft_small ); ?>"><?php esc_html_e( 'Child theme', 'theme-craft' ); ?></a>
				<?php endif; ?>

				<?php if ( '' !== $theme_craft_figma ) : ?>
					<a href="<?php echo esc_url( $theme_craft_figma ); ?>" class="<?php echo esc_attr( $theme_craft_small ); ?>"><?php esc_html_e( 'Design file ↗', 'theme-craft' ); ?></a>
				<?php endif; ?>
			</div>
		<?php endif; ?>

		<div class="flex items-center justify-between border-t border-hair pt-3">
			<a href="<?php echo esc_url( '' !== $theme_craft_log ? $theme_craft_log : get_permalink() ); ?>" class="font-mono text-meta uppercase underline decoration-well decoration-1 underline-offset-[3px] transition-colors hover:decoration-ultra focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-ultra">
				<?php esc_html_e( 'Changelog', 'theme-craft' ); ?>
			</a>

			<span class="font-mono text-meta uppercase text-graphite"><?php echo esc_html( theme_craft_mod( 'license_badge_1' ) ); ?></span>
		</div>
	</div>
</article>
