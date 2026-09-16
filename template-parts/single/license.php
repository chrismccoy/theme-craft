<?php
/**
 * The licence panel.
 */

defined( 'ABSPATH' ) || exit;

$theme_craft_id      = get_the_ID();
$theme_craft_action  = theme_craft_action_link( $theme_craft_id );
$theme_craft_price   = theme_craft_price( $theme_craft_id );
$theme_craft_preview = (string) theme_craft_meta( 'preview_url', $theme_craft_id );

$theme_craft_badges = array_values(
	array_filter(
		[
			(string) theme_craft_mod( 'license_badge_1' ),
			(string) theme_craft_mod( 'license_badge_2' ),
			(string) theme_craft_mod( 'license_badge_3' ),
		]
	)
);

$theme_craft_last = count( $theme_craft_badges ) - 1;
?>

<div class="rounded border border-ink bg-ink p-8 text-plate shadow-dark-slip md:p-10 lg:col-span-8">
	<div class="flex flex-col justify-between gap-8 md:flex-row">
		<div>
			<?php if ( '' !== trim( (string) theme_craft_mod( 'license_eyebrow' ) ) ) : ?>
				<p class="flex w-fit items-center gap-2.5 font-mono text-label uppercase text-plate/60 before:h-px before:w-7 before:bg-plate/60 before:content-['']">
					<?php echo esc_html( theme_craft_mod( 'license_eyebrow' ) ); ?>
				</p>
			<?php endif; ?>

			<h2 class="mt-5 font-display text-display-l">
				<?php
				printf(
					esc_html__( '%1$s %2$s', 'theme-craft' ),
					esc_html( theme_craft_mod( 'license_title_prefix' ) ),
					esc_html( get_the_title( $theme_craft_id ) )
				);
				?>
				<?php if ( '' !== trim( (string) theme_craft_mod( 'license_title_2' ) ) ) : ?>
					<br><em class="italic text-plate/55"><?php echo esc_html( theme_craft_mod( 'license_title_2' ) ); ?></em>
				<?php endif; ?>
			</h2>

			<?php if ( '' !== trim( (string) theme_craft_mod( 'license_body' ) ) ) : ?>
				<p class="mt-6 max-w-[34ch] text-[15px] leading-7 text-plate/70">
					<?php echo wp_kses_post( theme_craft_mod( 'license_body' ) ); ?>
				</p>
			<?php endif; ?>

			<?php if ( '' !== $theme_craft_price ) : ?>
				<p class="mt-8 font-mono text-2xl font-medium tracking-[-0.01em] text-periwinkle [font-feature-settings:'tnum'_1]">
					<?php echo esc_html( $theme_craft_price ); ?>
					<?php if ( '' !== trim( (string) theme_craft_mod( 'license_price_note' ) ) ) : ?>
						<span class="font-mono text-spec uppercase text-plate/55"><?php echo esc_html( theme_craft_mod( 'license_price_note' ) ); ?></span>
					<?php endif; ?>
				</p>
			<?php endif; ?>
		</div>

		<div class="flex w-full flex-col gap-3 md:w-64">
			<?php if ( '' !== $theme_craft_action['url'] ) : ?>
				<a href="<?php echo esc_url( $theme_craft_action['url'] ); ?>" class="inline-flex items-center justify-center gap-2 rounded border border-plate bg-plate px-[1.375rem] py-3 font-mono text-label uppercase text-ink shadow-key-slip transition duration-150 hover:-translate-x-px hover:-translate-y-px focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-plate motion-reduce:transition-none">
					<?php echo esc_html( $theme_craft_action['text'] ); ?>
				</a>
			<?php endif; ?>

			<?php if ( '' !== $theme_craft_preview ) : ?>
				<a href="<?php echo esc_url( $theme_craft_preview ); ?>" class="inline-flex items-center justify-center gap-2 rounded border border-plate/25 px-[1.375rem] py-3 font-mono text-label uppercase text-plate transition duration-150 hover:border-plate focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-plate motion-reduce:transition-none">
					<?php echo esc_html( theme_craft_mod( 'single_preview_label' ) ); ?>
				</a>
			<?php endif; ?>

			<?php if ( ! empty( $theme_craft_badges ) ) : ?>
				<p class="mt-2 flex flex-wrap items-center gap-x-3 gap-y-1.5 font-mono text-spec uppercase text-plate/60">
					<?php foreach ( $theme_craft_badges as $theme_craft_index => $theme_craft_badge ) : ?>
						<?php echo esc_html( $theme_craft_badge ); ?>
						<?php if ( $theme_craft_index !== $theme_craft_last ) : ?>
							<i class="h-[3px] w-[3px] shrink-0 rounded-full bg-plate/40"></i>
						<?php endif; ?>
					<?php endforeach; ?>
				</p>
			<?php endif; ?>

			<?php if ( '' !== trim( (string) theme_craft_mod( 'license_downloads_note' ) ) ) : ?>
				<p class="mt-4 text-[13px] leading-6 text-plate/55">
					<?php echo wp_kses_post( theme_craft_mod( 'license_downloads_note' ) ); ?>
				</p>
			<?php endif; ?>
		</div>
	</div>
</div>
