<?php
/**
 * Demo content admin screen.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register the Tools screen.
 */
function theme_craft_demo_menu() {
	add_management_page(
		__( 'Theme Craft Demo', 'theme-craft' ),
		__( 'Theme Craft Demo', 'theme-craft' ),
		'manage_options',
		'theme-craft-demo',
		'theme_craft_demo_screen'
	);
}

/**
 * Get the URL that continues a run.
 */
function theme_craft_demo_continue_url() {
	return wp_nonce_url(
		add_query_arg( 'action', 'theme_craft_demo_run', admin_url( 'admin-post.php' ) ),
		'theme_craft_demo_run'
	);
}

/**
 * Emit the meta refresh that continues an unfinished run.
 */
function theme_craft_demo_head() {
	$screen = get_current_screen();

	if ( ! $screen instanceof WP_Screen || 'tools_page_theme-craft-demo' !== $screen->id ) {
		return;
	}

	if ( ! Theme_Craft_Demo_Importer::has_content() || Theme_Craft_Demo_Importer::is_complete() ) {
		return;
	}

	$status = isset( $_GET['theme_craft_demo'] ) ? sanitize_key( wp_unslash( $_GET['theme_craft_demo'] ) ) : '';

	if ( 'running' !== $status ) {
		return;
	}

	printf(
		'<meta http-equiv="refresh" content="1;url=%s" />',
		esc_url( theme_craft_demo_continue_url() )
	);
}

/**
 * Render the Tools screen.
 */
function theme_craft_demo_screen() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$status    = isset( $_GET['theme_craft_demo'] ) ? sanitize_key( wp_unslash( $_GET['theme_craft_demo'] ) ) : '';
	$message   = isset( $_GET['theme_craft_message'] ) ? sanitize_text_field( wp_unslash( $_GET['theme_craft_message'] ) ) : '';
	$started   = Theme_Craft_Demo_Importer::has_content();
	$complete  = Theme_Craft_Demo_Importer::is_complete();
	$progress  = Theme_Craft_Demo_Importer::get_progress();
	$supported = Theme_Craft_Demo_Image::is_supported();
	$items     = count( theme_craft_demo_items() );
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Theme Craft Demo', 'theme-craft' ); ?></h1>

		<?php if ( 'error' === $status && '' !== $message ) : ?>
			<div class="notice notice-error"><p><?php echo esc_html( $message ); ?></p></div>
		<?php endif; ?>

		<?php if ( 'removed' === $status ) : ?>
			<div class="notice notice-success"><p><?php esc_html_e( 'Demo content removed.', 'theme-craft' ); ?></p></div>
		<?php endif; ?>

		<?php if ( ! $supported ) : ?>
			<div class="notice notice-error">
				<p><?php esc_html_e( 'The GD image extension is not available on this server. Demo images are drawn locally rather than downloaded, so the import cannot run without it.', 'theme-craft' ); ?></p>
			</div>
		<?php endif; ?>

		<?php if ( $complete ) : ?>
			<div class="notice notice-success">
				<p>
					<?php
					printf(
						esc_html__( 'Demo content is installed: %d catalogue items, four categories, eight tags, three pages and four menus.', 'theme-craft' ),
						(int) $items
					);
					?>
				</p>
			</div>

			<p><?php esc_html_e( 'Removing the demo deletes only what the importer created. Anything you wrote yourself is left alone.', 'theme-craft' ); ?></p>

			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<input type="hidden" name="action" value="theme_craft_demo_reset" />
				<?php wp_nonce_field( 'theme_craft_demo_reset' ); ?>

				<?php
				submit_button(
					__( 'Remove demo content', 'theme-craft' ),
					'delete',
					'submit',
					false
				);
				?>
			</form>

		<?php elseif ( $started ) : ?>
			<h2><?php echo esc_html( $progress['label'] ); ?></h2>

			<div style="max-width:32rem;height:1.5rem;border:1px solid #c3c4c7;background:#f6f7f7;">
				<div style="height:100%;width:<?php echo esc_attr( (string) $progress['percent'] ); ?>%;background:#2438c8;"></div>
			</div>

			<p>
				<?php
				printf(
					esc_html__( '%d%% complete. Leave this page open — it continues on its own.', 'theme-craft' ),
					(int) $progress['percent']
				);
				?>
			</p>

			<p>
				<a class="button button-primary" href="<?php echo esc_url( theme_craft_demo_continue_url() ); ?>">
					<?php esc_html_e( 'Continue', 'theme-craft' ); ?>
				</a>
			</p>

		<?php else : ?>
			<p>
				<?php
				printf(
					esc_html__( 'Fills this site with a worked example of the theme: %d catalogue items with every custom field populated, four categories, eight tags, an About page, a Contact page, a Downloads page, and all four menus built and assigned.', 'theme-craft' ),
					(int) $items
				);
				?>
			</p>

			<p><?php esc_html_e( 'Images are drawn on the server in the theme palette, so nothing is downloaded and no external service is contacted. The run happens in batches and continues by itself; on a slow host it takes a couple of minutes.', 'theme-craft' ); ?></p>

			<p><strong><?php esc_html_e( 'Run this on a fresh site or a staging copy.', 'theme-craft' ); ?></strong> <?php esc_html_e( 'It publishes content and changes your reading and menu settings.', 'theme-craft' ); ?></p>

			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<input type="hidden" name="action" value="theme_craft_demo_run" />
				<?php wp_nonce_field( 'theme_craft_demo_run' ); ?>

				<?php
				submit_button(
					__( 'Import demo content', 'theme-craft' ),
					'primary',
					'submit',
					false,
					$supported ? [] : [ 'disabled' => 'disabled' ]
				);
				?>
			</form>
		<?php endif; ?>
	</div>
	<?php
}

/**
 * Handle a request to run the next batch.
 */
function theme_craft_demo_handle_run() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You are not allowed to import demo content.', 'theme-craft' ), '', [ 'response' => 403 ] );
	}

	check_admin_referer( 'theme_craft_demo_run' );

	$result = Theme_Craft_Demo_Importer::run_batch();
	$target = admin_url( 'tools.php?page=theme-craft-demo' );

	if ( is_wp_error( $result ) ) {
		wp_safe_redirect(
			add_query_arg(
				[
					'theme_craft_demo'    => 'error',
					'theme_craft_message' => rawurlencode( $result->get_error_message() ),
				],
				$target
			)
		);

		exit;
	}

	wp_safe_redirect( add_query_arg( 'theme_craft_demo', 'running', $target ) );

	exit;
}

/**
 * Handle a request to remove the demo content.
 */
function theme_craft_demo_handle_reset() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You are not allowed to remove demo content.', 'theme-craft' ), '', [ 'response' => 403 ] );
	}

	check_admin_referer( 'theme_craft_demo_reset' );

	Theme_Craft_Demo_Importer::remove();

	wp_safe_redirect(
		add_query_arg( 'theme_craft_demo', 'removed', admin_url( 'tools.php?page=theme-craft-demo' ) )
	);

	exit;
}
