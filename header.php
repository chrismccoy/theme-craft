<?php
/**
 * Document header
 */

defined( 'ABSPATH' ) || exit;

$theme_craft_head_slots = ( isset( $args['running_head'] ) && is_array( $args['running_head'] ) )
	? $args['running_head']
	: [];
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<?php wp_head(); ?>
</head>

<body <?php body_class( 'bg-paper font-sans text-[15px] leading-relaxed text-ink antialiased selection:bg-ultra selection:text-plate' ); ?>>
<?php wp_body_open(); ?>

<?php theme_craft_skip_link(); ?>

<div class="bg-paper sm:sticky sm:top-0 sm:z-40">
	<header class="mx-auto flex w-full max-w-shell flex-wrap items-center justify-between gap-x-6 gap-y-4 px-6 py-5 md:px-10">
		<?php theme_craft_site_mark(); ?>

		<nav class="flex w-full flex-wrap items-center gap-x-5 gap-y-3 sm:w-auto md:gap-x-7" aria-label="<?php esc_attr_e( 'Primary', 'theme-craft' ); ?>">
			<?php
			theme_craft_primary_nav();
			theme_craft_header_cta_button();
			?>
		</nav>
	</header>
</div>

<?php theme_craft_running_head( $theme_craft_head_slots ); ?>

<main id="primary">
