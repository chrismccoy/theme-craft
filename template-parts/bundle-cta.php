<?php
/**
 * The bundle cta
 */

defined( 'ABSPATH' ) || exit;

$theme_craft_title_1 = (string) theme_craft_mod( 'bundle_title_1' );
$theme_craft_title_2 = (string) theme_craft_mod( 'bundle_title_2' );

if ( '' === trim( $theme_craft_title_1 . $theme_craft_title_2 ) ) {
	return;
}

$theme_craft_badges = array_values(
	array_filter(
		[
			(string) theme_craft_mod( 'bundle_badge_1' ),
			(string) theme_craft_mod( 'bundle_badge_2' ),
			(string) theme_craft_mod( 'bundle_badge_3' ),
		]
	)
);

$theme_craft_last = count( $theme_craft_badges ) - 1;
?>

<section class="mt-20 rounded border border-ink bg-ink p-8 text-plate shadow-dark-slip md:p-12">
	<div class="grid gap-10 lg:grid-cols-12">
		<div class="lg:col-span-7">
			<?php if ( '' !== trim( (string) theme_craft_mod( 'bundle_eyebrow' ) ) ) : ?>
				<p class="flex w-fit items-center gap-2.5 font-mono text-label uppercase text-plate/60 before:h-px before:w-7 before:bg-plate/60 before:content-['']">
					<?php echo esc_html( theme_craft_mod( 'bundle_eyebrow' ) ); ?>
				</p>
			<?php endif; ?>

			<h2 class="mt-5 font-display text-display-l">
				<?php echo esc_html( $theme_craft_title_1 ); ?>
				<?php if ( '' !== trim( $theme_craft_title_2 ) ) : ?>
					<br><em class="italic text-plate/55"><?php echo esc_html( $theme_craft_title_2 ); ?></em>
				<?php endif; ?>
			</h2>

			<?php if ( '' !== trim( (string) theme_craft_mod( 'bundle_body' ) ) ) : ?>
				<p class="mt-6 max-w-[44ch] text-[15px] leading-7 text-plate/70">
					<?php echo wp_kses_post( theme_craft_mod( 'bundle_body' ) ); ?>
				</p>
			<?php endif; ?>
		</div>

		<div class="lg:col-span-5 lg:border-l lg:border-plate/15 lg:pl-8">
			<?php if ( '' !== trim( (string) theme_craft_mod( 'bundle_price' ) ) ) : ?>
				<p class="font-mono text-2xl font-medium tracking-[-0.01em] text-periwinkle [font-feature-settings:'tnum'_1]">
					<?php echo esc_html( theme_craft_mod( 'bundle_price' ) ); ?>
					<?php if ( '' !== trim( (string) theme_craft_mod( 'bundle_price_note' ) ) ) : ?>
						<span class="font-mono text-spec uppercase text-plate/55"><?php echo esc_html( theme_craft_mod( 'bundle_price_note' ) ); ?></span>
					<?php endif; ?>
				</p>
			<?php endif; ?>

			<?php if ( '' !== trim( (string) theme_craft_mod( 'bundle_compare' ) ) ) : ?>
				<p class="mt-2 font-mono text-meta uppercase text-plate/55"><?php echo esc_html( theme_craft_mod( 'bundle_compare' ) ); ?></p>
			<?php endif; ?>

			<div class="mt-7 flex flex-col gap-3">
				<?php if ( '' !== trim( (string) theme_craft_mod( 'bundle_cta1_text' ) ) ) : ?>
					<a href="<?php echo esc_url( theme_craft_mod( 'bundle_cta1_url' ) ); ?>" class="inline-flex items-center justify-center gap-2 rounded border border-plate bg-plate px-[1.375rem] py-3 font-mono text-label uppercase text-ink shadow-key-slip transition duration-150 hover:-translate-x-px hover:-translate-y-px focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-plate motion-reduce:transition-none">
						<?php echo esc_html( theme_craft_mod( 'bundle_cta1_text' ) ); ?>
					</a>
				<?php endif; ?>

				<?php if ( '' !== trim( (string) theme_craft_mod( 'bundle_cta2_text' ) ) ) : ?>
					<a href="<?php echo esc_url( theme_craft_mod( 'bundle_cta2_url' ) ); ?>" class="inline-flex items-center justify-center gap-2 rounded border border-plate/25 px-[1.375rem] py-3 font-mono text-label uppercase text-plate transition duration-150 hover:border-plate focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-plate motion-reduce:transition-none">
						<?php echo esc_html( theme_craft_mod( 'bundle_cta2_text' ) ); ?>
					</a>
				<?php endif; ?>
			</div>

			<?php if ( ! empty( $theme_craft_badges ) ) : ?>
				<p class="mt-6 flex flex-wrap items-center gap-x-3 gap-y-1.5 font-mono text-spec uppercase text-plate/60">
					<?php foreach ( $theme_craft_badges as $theme_craft_index => $theme_craft_badge ) : ?>
						<?php echo esc_html( $theme_craft_badge ); ?>
						<?php if ( $theme_craft_index !== $theme_craft_last ) : ?>
							<i class="h-[3px] w-[3px] shrink-0 rounded-full bg-plate/40"></i>
						<?php endif; ?>
					<?php endforeach; ?>
				</p>
			<?php endif; ?>
		</div>
	</div>
</section>
