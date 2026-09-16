<?php
/**
 * Template Name: Contact
 */

defined( 'ABSPATH' ) || exit;

$theme_craft_id      = (int) get_queried_object_id();
$theme_craft_eyebrow = (string) theme_craft_meta( 'page_eyebrow', $theme_craft_id );
$theme_craft_lede    = (string) theme_craft_meta( 'page_lede', $theme_craft_id );
$theme_craft_links   = theme_craft_repeater( 'quicklinks', $theme_craft_id );

$theme_craft_rows = array_values(
	array_filter(
		[
			[
				'label' => (string) theme_craft_mod( 'contact_support_label' ),
				'value' => (string) theme_craft_mod( 'contact_support_email' ),
				'mail'  => true,
			],
			[
				'label' => (string) theme_craft_mod( 'contact_sales_label' ),
				'value' => (string) theme_craft_mod( 'contact_sales_email' ),
				'mail'  => true,
			],
			[
				'label' => (string) theme_craft_mod( 'contact_timezone_label' ),
				'value' => (string) theme_craft_mod( 'contact_timezone_value' ),
				'mail'  => false,
			],
		],
		static function ( $row ) {
			return '' !== trim( $row['value'] );
		}
	)
);

$theme_craft_last = count( $theme_craft_rows ) - 1;

get_header(
	null,
	[
		'running_head' => theme_craft_running_head_slots(
			'head_contact',
			[
				'title'   => get_the_title( $theme_craft_id ),
				'updated' => get_the_modified_date( 'M d, Y', $theme_craft_id ),
			]
		),
	]
);
?>

<section class="mx-auto w-full max-w-shell px-6 pb-10 pt-12 md:px-10 lg:pt-16">
	<div class="max-w-[46rem]">
		<?php if ( '' !== $theme_craft_eyebrow ) : ?>
			<p class="flex w-fit animate-fade-up items-center gap-2.5 font-mono text-label uppercase text-graphite before:h-px before:w-7 before:bg-ink before:content-['']">
				<?php echo esc_html( $theme_craft_eyebrow ); ?>
			</p>
		<?php endif; ?>

		<h1 class="mt-5 font-display text-display-xl [font-variation-settings:'opsz'_144,'SOFT'_30,'WONK'_1]">
			<span class="inline-block animate-set-in"><?php echo esc_html( get_the_title( $theme_craft_id ) ); ?></span>
		</h1>

		<?php if ( '' !== $theme_craft_lede ) : ?>
			<p class="mt-7 max-w-[46ch] animate-fade-up text-lede text-graphite [animation-delay:180ms]">
				<?php echo wp_kses_post( $theme_craft_lede ); ?>
			</p>
		<?php endif; ?>
	</div>
</section>

<section class="mx-auto grid w-full max-w-shell gap-6 px-6 pb-28 md:px-10 lg:grid-cols-12">
	<?php get_template_part( 'template-parts/contact-form' ); ?>

	<div class="space-y-6 lg:col-span-5">
		<?php if ( ! empty( $theme_craft_rows ) || '' !== trim( (string) theme_craft_mod( 'contact_quote' ) ) ) : ?>
			<div class="rounded border border-ink bg-ink p-7 text-plate shadow-dark-slip md:p-9">
				<?php if ( '' !== trim( (string) theme_craft_mod( 'contact_direct_eyebrow' ) ) ) : ?>
					<p class="flex w-fit items-center gap-2.5 font-mono text-label uppercase text-plate/60 before:h-px before:w-7 before:bg-plate/60 before:content-['']">
						<?php echo esc_html( theme_craft_mod( 'contact_direct_eyebrow' ) ); ?>
					</p>
				<?php endif; ?>

				<h2 class="mt-5 font-display text-display-m">
					<?php echo esc_html( theme_craft_mod( 'contact_direct_title_1' ) ); ?>
					<?php if ( '' !== trim( (string) theme_craft_mod( 'contact_direct_title_2' ) ) ) : ?>
						<br><em class="italic text-plate/55"><?php echo esc_html( theme_craft_mod( 'contact_direct_title_2' ) ); ?></em>
					<?php endif; ?>
				</h2>

				<?php if ( ! empty( $theme_craft_rows ) ) : ?>
					<dl class="mt-8">
						<?php foreach ( $theme_craft_rows as $theme_craft_index => $theme_craft_row ) : ?>
							<div class="<?php echo esc_attr( $theme_craft_index === $theme_craft_last ? 'flex justify-between gap-4 py-3' : 'flex justify-between gap-4 border-b border-plate/15 py-3' ); ?>">
								<dt class="font-mono text-meta uppercase text-plate/60"><?php echo esc_html( $theme_craft_row['label'] ); ?></dt>
								<dd class="<?php echo esc_attr( $theme_craft_row['mail'] ? '' : 'font-mono text-meta uppercase' ); ?>">
									<?php if ( $theme_craft_row['mail'] ) : ?>
										<a href="<?php echo esc_url( 'mailto:' . $theme_craft_row['value'] ); ?>" class="text-[14px] text-plate underline decoration-plate/40 decoration-1 underline-offset-[3px] transition-colors hover:decoration-plate focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-plate"><?php echo esc_html( $theme_craft_row['value'] ); ?></a>
									<?php else : ?>
										<?php echo esc_html( $theme_craft_row['value'] ); ?>
									<?php endif; ?>
								</dd>
							</div>
						<?php endforeach; ?>
					</dl>
				<?php endif; ?>

				<?php if ( '' !== trim( (string) theme_craft_mod( 'contact_quote' ) ) ) : ?>
					<p class="mt-8 text-[14px] leading-7 text-plate/75"><?php echo wp_kses_post( theme_craft_mod( 'contact_quote' ) ); ?></p>
				<?php endif; ?>

				<?php if ( '' !== trim( (string) theme_craft_mod( 'contact_signer' ) ) ) : ?>
					<p class="mt-4 flex flex-wrap items-center gap-x-3 gap-y-1.5 font-mono text-spec uppercase text-plate/60">
						<?php echo esc_html( theme_craft_mod( 'contact_signer' ) ); ?>
						<?php if ( '' !== trim( (string) theme_craft_mod( 'contact_signer_role' ) ) ) : ?>
							<i class="h-[3px] w-[3px] shrink-0 rounded-full bg-plate/40"></i>
							<?php echo esc_html( theme_craft_mod( 'contact_signer_role' ) ); ?>
						<?php endif; ?>
					</p>
				<?php endif; ?>
			</div>
		<?php endif; ?>

		<?php if ( ! empty( $theme_craft_links ) ) : ?>
			<div class="rounded border border-rule bg-plate p-7 shadow-sheet">
				<?php if ( '' !== trim( (string) theme_craft_mod( 'contact_quick_eyebrow' ) ) ) : ?>
					<p class="flex w-fit items-center gap-2.5 font-mono text-label uppercase text-graphite before:h-px before:w-7 before:bg-ink before:content-['']">
						<?php echo esc_html( theme_craft_mod( 'contact_quick_eyebrow' ) ); ?>
					</p>
				<?php endif; ?>

				<ul class="mt-5 space-y-3 text-[14px]">
					<?php foreach ( $theme_craft_links as $theme_craft_link ) : ?>
						<li>
							<a href="<?php echo esc_url( $theme_craft_link['url'] ); ?>" class="underline decoration-well decoration-1 underline-offset-[3px] transition-colors hover:decoration-ultra focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ultra">
								<?php echo esc_html( $theme_craft_link['label'] ); ?>
							</a>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
		<?php endif; ?>

		<?php if ( '' !== trim( (string) theme_craft_mod( 'contact_custom_title' ) ) ) : ?>
			<div class="rounded border border-dashed border-rule p-6">
				<p class="font-display text-display-s"><?php echo esc_html( theme_craft_mod( 'contact_custom_title' ) ); ?></p>

				<?php if ( '' !== trim( (string) theme_craft_mod( 'contact_custom_body' ) ) ) : ?>
					<p class="mt-2 text-[14px] leading-6 text-graphite"><?php echo wp_kses_post( theme_craft_mod( 'contact_custom_body' ) ); ?></p>
				<?php endif; ?>

				<?php if ( '' !== trim( (string) theme_craft_mod( 'contact_custom_cta_text' ) ) ) : ?>
					<a href="<?php echo esc_url( theme_craft_mod( 'contact_custom_cta_url' ) ); ?>" class="mt-5 inline-flex items-center justify-center gap-2 rounded border border-rule px-[1.375rem] py-3 font-mono text-label uppercase text-ink transition duration-150 hover:border-ink hover:shadow-key focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-ultra motion-reduce:transition-none">
						<?php echo esc_html( theme_craft_mod( 'contact_custom_cta_text' ) ); ?>
					</a>
				<?php endif; ?>
			</div>
		<?php endif; ?>
	</div>
</section>

<?php
get_footer();
