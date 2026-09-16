<?php
/**
 * The pagination.
 */

defined( 'ABSPATH' ) || exit;

$theme_craft_args = wp_parse_args(
	$args ?? [],
	[
		'pagination' => [],
		'noun'       => __( 'Entries', 'theme-craft' ),
		'label'      => __( 'Pages', 'theme-craft' ),
		'wrap_class' => 'mt-12 flex flex-col gap-5 border-t border-rule pt-6 sm:flex-row sm:items-center sm:justify-between',
		'suffix'     => '',
	]
);

$theme_craft_pager = $theme_craft_args['pagination'];

if ( empty( $theme_craft_pager['items'] ) ) {
	return;
}

$theme_craft_page_link  = 'grid h-11 w-11 place-items-center sm:h-10 sm:w-10 rounded border font-mono text-meta leading-none transition duration-150 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-ultra motion-reduce:transition-none [font-feature-settings:\'tnum\'_1]';
$theme_craft_step_link  = 'inline-flex h-11 items-center sm:h-10 rounded border px-3.5 font-mono text-spec uppercase transition duration-150 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-ultra motion-reduce:transition-none';
$theme_craft_step_off   = 'inline-flex h-11 items-center sm:h-10 rounded border border-hair px-3.5 font-mono text-spec uppercase text-well';
?>

<nav id="pager" class="<?php echo esc_attr( $theme_craft_args['wrap_class'] ); ?>" aria-label="<?php echo esc_attr( $theme_craft_args['label'] ); ?>">
	<p class="flex flex-wrap items-center gap-x-3 gap-y-1.5 font-mono text-meta uppercase text-graphite [font-feature-settings:'tnum'_1]">
		<?php
		$theme_craft_range = sprintf(
			_x( '%1$s–%2$s', 'item range', 'theme-craft' ),
			number_format_i18n( $theme_craft_pager['first_item'] ),
			number_format_i18n( $theme_craft_pager['last_item'] )
		);

		printf(
			esc_html__( '%1$s %2$s of %3$s', 'theme-craft' ),
			esc_html( $theme_craft_args['noun'] ),
			'<b class="font-normal text-ink">' . esc_html( $theme_craft_range ) . '</b>',
			esc_html( number_format_i18n( $theme_craft_pager['found_posts'] ) )
		);
		?>

		<?php if ( '' !== $theme_craft_args['suffix'] ) : ?>
			<i class="h-[3px] w-[3px] shrink-0 rounded-full bg-well"></i>
			<?php echo esc_html( $theme_craft_args['suffix'] ); ?>
		<?php endif; ?>
	</p>

	<div class="flex flex-wrap items-center gap-1.5">
		<?php if ( $theme_craft_pager['prev']['disabled'] ) : ?>
			<span class="<?php echo esc_attr( $theme_craft_step_off ); ?>"><?php esc_html_e( '← Prev', 'theme-craft' ); ?></span>
		<?php else : ?>
			<a href="<?php echo esc_url( $theme_craft_pager['prev']['url'] ); ?>" rel="prev" class="<?php echo esc_attr( $theme_craft_step_link . ' border-rule text-ink hover:border-ink hover:shadow-key' ); ?>"><?php esc_html_e( '← Prev', 'theme-craft' ); ?></a>
		<?php endif; ?>

		<?php foreach ( $theme_craft_pager['items'] as $theme_craft_item ) : ?>
			<?php if ( 'ellipsis' === $theme_craft_item['type'] ) : ?>
				<span class="grid h-11 w-11 place-items-center sm:h-10 sm:w-10 font-mono text-meta leading-none text-graphite" aria-hidden="true">…</span>
			<?php elseif ( $theme_craft_item['current'] ) : ?>
				<span aria-current="page" class="grid h-11 w-11 place-items-center sm:h-10 sm:w-10 rounded border border-ink bg-ink font-mono text-meta leading-none text-plate shadow-key [font-feature-settings:'tnum'_1]"><?php echo esc_html( number_format_i18n( $theme_craft_item['number'] ) ); ?><span class="sr-only"><?php esc_html_e( ', current page', 'theme-craft' ); ?></span></span>
			<?php else : ?>
				<a
					href="<?php echo esc_url( $theme_craft_item['url'] ); ?>"
					aria-label="
					<?php
					printf(
						esc_attr__( 'Page %s', 'theme-craft' ),
						esc_attr( number_format_i18n( $theme_craft_item['number'] ) )
					);
					?>
					"
					class="<?php echo esc_attr( $theme_craft_page_link . ' border-rule text-graphite hover:border-ink hover:text-ink hover:shadow-key' ); ?>"
				><?php echo esc_html( number_format_i18n( $theme_craft_item['number'] ) ); ?></a>
			<?php endif; ?>
		<?php endforeach; ?>

		<?php if ( $theme_craft_pager['next']['disabled'] ) : ?>
			<span class="<?php echo esc_attr( $theme_craft_step_off ); ?>"><?php esc_html_e( 'Next →', 'theme-craft' ); ?></span>
		<?php else : ?>
			<a href="<?php echo esc_url( $theme_craft_pager['next']['url'] ); ?>" rel="next" class="<?php echo esc_attr( $theme_craft_step_link . ' border-rule text-ink hover:border-ink hover:shadow-key' ); ?>"><?php esc_html_e( 'Next →', 'theme-craft' ); ?></a>
		<?php endif; ?>
	</div>
</nav>
