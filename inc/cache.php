<?php
/**
 * Transient caching helpers.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Get the current cache version.
 */
function theme_craft_cache_version() {
	$version = (int) get_option( 'theme_craft_cache_version', 1 );

	return ( 1 > $version ) ? 1 : $version;
}

/**
 * Build a namespaced transient key.
 */
function theme_craft_cache_key( $base, $suffix = '' ) {
	$key = 'tc_' . theme_craft_cache_version() . '_' . sanitize_key( $base );

	if ( '' !== $suffix ) {
		$key .= '_' . md5( (string) $suffix );
	}

	return $key;
}

/**
 * Grace period during which an expired entry is still served.
 */
const THEME_CRAFT_CACHE_GRACE = 300;

/**
 * How long a refresh lock is honoured before it is treated as abandoned.
 */
const THEME_CRAFT_CACHE_LOCK_TTL = 30;

/**
 * Read a cached value, computing and storing it on a miss.
 */
function theme_craft_cache_remember( $key, $callback, $ttl = HOUR_IN_SECONDS, $empty_ttl = null ) {
	$entry = get_transient( $key );

	if ( is_array( $entry ) && array_key_exists( 'tc_value', $entry ) && isset( $entry['tc_soft'] ) ) {
		if ( time() < (int) $entry['tc_soft'] ) {
			return $entry['tc_value'];
		}

		if ( ! theme_craft_cache_lock( $key ) ) {
			return $entry['tc_value'];
		}

		$value = call_user_func( $callback );

		theme_craft_cache_store( $key, $value, $ttl, $empty_ttl );
		theme_craft_cache_unlock( $key );

		return $value;
	}

	$value = call_user_func( $callback );

	theme_craft_cache_store( $key, $value, $ttl, $empty_ttl );

	return $value;
}

/**
 * Write a value into the cache, wrapped with its soft expiry.
 */
function theme_craft_cache_store( $key, $value, $ttl, $empty_ttl = null ) {
	if ( false === $value ) {
		return;
	}

	if ( empty( $value ) && null !== $empty_ttl ) {
		if ( false === $empty_ttl ) {
			return;
		}

		$ttl = (int) $empty_ttl;
	}

	$ttl = max( 1, (int) $ttl );

	set_transient(
		$key,
		[
			'tc_soft'  => time() + $ttl,
			'tc_value' => $value,
		],
		$ttl + THEME_CRAFT_CACHE_GRACE
	);
}

/**
 * Try to become the one request that refreshes a key.
 */
function theme_craft_cache_lock( $key ) {
	$lock = $key . '_lock';

	if ( wp_using_ext_object_cache() ) {
		return (bool) wp_cache_add( $lock, 1, 'theme_craft_locks', THEME_CRAFT_CACHE_LOCK_TTL );
	}

	if ( false !== get_transient( $lock ) ) {
		return false;
	}

	set_transient( $lock, time(), THEME_CRAFT_CACHE_LOCK_TTL );

	return true;
}

/**
 * Release a refresh lock.
 */
function theme_craft_cache_unlock( $key ) {
	$lock = $key . '_lock';

	if ( wp_using_ext_object_cache() ) {
		wp_cache_delete( $lock, 'theme_craft_locks' );

		return;
	}

	delete_transient( $lock );
}

/**
 * Invalidate every cached value the theme owns.
 */
function theme_craft_flush_caches() {
	static $flushed = false;

	if ( $flushed ) {
		return;
	}

	$flushed = true;

	update_option( 'theme_craft_cache_version', theme_craft_cache_version() + 1, false );
}

/**
 * Invalidate the cache after a post save that a visitor would notice.
 */
function theme_craft_flush_post_caches( $post_id, $post = null ) {
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	if ( wp_is_post_revision( $post_id ) || wp_is_post_autosave( $post_id ) ) {
		return;
	}

	$post = ( $post instanceof WP_Post ) ? $post : get_post( $post_id );

	if ( ! $post instanceof WP_Post ) {
		return;
	}

	if ( 'publish' !== $post->post_status ) {
		return;
	}

	if ( ! in_array( $post->post_type, [ 'post', 'page' ], true ) ) {
		return;
	}

	theme_craft_flush_caches();
}

/**
 * Invalidate the cache when a post enters or leaves the catalogue.
 */
function theme_craft_flush_status_caches( $new_status, $old_status, $post ) {
	if ( $new_status === $old_status ) {
		return;
	}

	if ( 'publish' !== $new_status && 'publish' !== $old_status ) {
		return;
	}

	if ( ! $post instanceof WP_Post || ! in_array( $post->post_type, [ 'post', 'page' ], true ) ) {
		return;
	}

	theme_craft_flush_caches();
}
