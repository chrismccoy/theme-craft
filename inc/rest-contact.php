<?php
/**
 * Contact form endpoint and no-JavaScript fallback.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register the contact route.
 */
function theme_craft_register_contact_route() {
	register_rest_route(
		'theme-craft/v1',
		'/contact',
		[
			'methods'             => WP_REST_Server::CREATABLE,
			'callback'            => 'theme_craft_rest_contact',
			'permission_callback' => '__return_true',
			'args'                => [
				'name'    => [
					'type'              => 'string',
					'default'           => '',
					'sanitize_callback' => 'sanitize_text_field',
				],
				'email'   => [
					'type'              => 'string',
					'required'          => true,
					'sanitize_callback' => 'sanitize_email',
				],
				'topic'   => [
					'type'              => 'string',
					'default'           => '',
					'sanitize_callback' => 'sanitize_text_field',
				],
				'item'    => [
					'type'              => 'string',
					'default'           => '',
					'sanitize_callback' => 'sanitize_text_field',
				],
				'message' => [
					'type'              => 'string',
					'required'          => true,
					'sanitize_callback' => 'sanitize_textarea_field',
				],
				'consent' => [
					'type'    => 'boolean',
					'default' => false,
				],
				'website' => [
					'type'              => 'string',
					'default'           => '',
					'sanitize_callback' => 'sanitize_text_field',
				],
			],
		]
	);
}

/**
 * Handle a REST submission.
 */
function theme_craft_rest_contact( $request ) {
	$result = theme_craft_process_contact(
		[
			'name'    => (string) $request->get_param( 'name' ),
			'email'   => (string) $request->get_param( 'email' ),
			'topic'   => (string) $request->get_param( 'topic' ),
			'item'    => (string) $request->get_param( 'item' ),
			'message' => (string) $request->get_param( 'message' ),
			'consent' => (bool) $request->get_param( 'consent' ),
			'website' => (string) $request->get_param( 'website' ),
		]
	);

	if ( is_wp_error( $result ) ) {
		return $result;
	}

	return rest_ensure_response( [ 'sent' => true ] );
}

/**
 * Validate, rate-limit and send a contact message.
 */
function theme_craft_process_contact( $data ) {
	if ( '' !== trim( (string) $data['website'] ) ) {
		return true;
	}

	if ( empty( $data['consent'] ) ) {
		return new WP_Error(
			'theme_craft_consent',
			__( 'Please agree to the privacy policy before sending.', 'theme-craft' ),
			[ 'status' => 400 ]
		);
	}

	if ( ! is_email( $data['email'] ) ) {
		return new WP_Error(
			'theme_craft_email',
			__( 'That email address does not look right.', 'theme-craft' ),
			[ 'status' => 400 ]
		);
	}

	if ( '' === trim( (string) $data['message'] ) ) {
		return new WP_Error(
			'theme_craft_message',
			__( 'Add a message before sending.', 'theme-craft' ),
			[ 'status' => 400 ]
		);
	}

	$limit_key = 'tc_contact_rate_' . theme_craft_client_fingerprint();
	$attempts  = (int) get_transient( $limit_key );

	/**
	 * Filter how many messages one sender may submit per hour.
	 */
	$limit = (int) apply_filters( 'theme_craft_contact_rate_limit', 5 );

	if ( $attempts >= $limit ) {
		return new WP_Error(
			'theme_craft_rate_limit',
			__( 'That is a lot of messages in a short time. Try again a little later.', 'theme-craft' ),
			[ 'status' => 429 ]
		);
	}

	set_transient( $limit_key, $attempts + 1, HOUR_IN_SECONDS );

	$recipient = (string) theme_craft_mod( 'contact_recipient' );

	if ( '' === $recipient || ! is_email( $recipient ) ) {
		$recipient = (string) get_option( 'admin_email' );
	}

	$subject = sprintf(
		__( '[%1$s] %2$s', 'theme-craft' ),
		wp_specialchars_decode( (string) get_bloginfo( 'name' ), ENT_QUOTES ),
		'' !== $data['topic'] ? $data['topic'] : __( 'Message from the contact form', 'theme-craft' )
	);

	$lines = [
		sprintf( /* translators: %s: sender name. */ __( 'Name: %s', 'theme-craft' ), $data['name'] ),
		sprintf( /* translators: %s: sender email address. */ __( 'Email: %s', 'theme-craft' ), $data['email'] ),
		sprintf( /* translators: %s: selected topic. */ __( 'Topic: %s', 'theme-craft' ), $data['topic'] ),
		sprintf( /* translators: %s: selected catalogue item. */ __( 'Item: %s', 'theme-craft' ), $data['item'] ),
		'',
		$data['message'],
	];

	$sent = wp_mail(
		$recipient,
		$subject,
		implode( "\n", $lines ),
		[ 'Reply-To: ' . $data['name'] . ' <' . $data['email'] . '>' ]
	);

	if ( ! $sent ) {
		return new WP_Error(
			'theme_craft_send_failed',
			__( 'The message could not be sent. Please email us directly.', 'theme-craft' ),
			[ 'status' => 500 ]
		);
	}

	return true;
}

/**
 * Build a per-sender key for rate limiting.
 */
function theme_craft_client_fingerprint() {
	$address = isset( $_SERVER['REMOTE_ADDR'] )
		? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) )
		: 'unknown';

	return wp_hash( $address );
}

/**
 * Handle a submission from a browser without JavaScript.
 */
function theme_craft_handle_contact_post() {
	$nonce = isset( $_POST['theme_craft_contact_nonce'] )
		? sanitize_text_field( wp_unslash( $_POST['theme_craft_contact_nonce'] ) )
		: '';

	if ( ! wp_verify_nonce( $nonce, 'theme_craft_contact' ) ) {
		wp_die(
			esc_html__( 'That form has expired. Go back, reload the page and try again.', 'theme-craft' ),
			esc_html__( 'Security check failed', 'theme-craft' ),
			[ 'response' => 403 ]
		);
	}

	$redirect = isset( $_POST['theme_craft_redirect'] )
		? esc_url_raw( wp_unslash( $_POST['theme_craft_redirect'] ) )
		: home_url( '/' );

	$redirect = wp_validate_redirect( $redirect, home_url( '/' ) );

	$result = theme_craft_process_contact(
		[
			'name'    => isset( $_POST['name'] ) ? sanitize_text_field( wp_unslash( $_POST['name'] ) ) : '',
			'email'   => isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '',
			'topic'   => isset( $_POST['topic'] ) ? sanitize_text_field( wp_unslash( $_POST['topic'] ) ) : '',
			'item'    => isset( $_POST['item'] ) ? sanitize_text_field( wp_unslash( $_POST['item'] ) ) : '',
			'message' => isset( $_POST['message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['message'] ) ) : '',
			'consent' => ! empty( $_POST['consent'] ),
			'website' => isset( $_POST['website'] ) ? sanitize_text_field( wp_unslash( $_POST['website'] ) ) : '',
		]
	);

	$status = is_wp_error( $result ) ? 'error' : 'sent';

	wp_safe_redirect( add_query_arg( 'contact', $status, $redirect ) . '#contact-form' );

	exit;
}
