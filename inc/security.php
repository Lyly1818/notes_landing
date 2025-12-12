<?php
/**
 * Security Functions
 *
 * @package Notes_Landing
 * @since 0.0.1
 */

// Prevent direct file access.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Sanitize text input
 *
 * @param string $input The input to sanitize.
 * @return string Sanitized input.
 */
function notes_landing_sanitize_text( $input ) {
	return sanitize_text_field( $input );
}

/**
 * Sanitize email input
 *
 * @param string $email The email to sanitize.
 * @return string Sanitized email.
 */
function notes_landing_sanitize_email( $email ) {
	return sanitize_email( $email );
}

/**
 * Sanitize URL input
 *
 * @param string $url The URL to sanitize.
 * @return string Sanitized URL.
 */
function notes_landing_sanitize_url( $url ) {
	return esc_url_raw( $url );
}

/**
 * Verify nonce
 *
 * @param string $nonce  The nonce value.
 * @param string $action The nonce action.
 * @return bool True if valid, false otherwise.
 */
function notes_landing_verify_nonce( $nonce, $action ) {
	return wp_verify_nonce( $nonce, $action );
}

/**
 * Create nonce
 *
 * @param string $action The nonce action.
 * @return string The nonce value.
 */
function notes_landing_create_nonce( $action ) {
	return wp_create_nonce( $action );
}

/**
 * Sanitize checkbox input (returns boolean)
 *
 * @param mixed $input The input value.
 * @return bool True if checked, false otherwise.
 */
function notes_landing_sanitize_checkbox( $input ) {
	return ( isset( $input ) && true === $input ) ? true : false;
}

/**
 * Sanitize HTML content
 *
 * @param string $input The HTML content.
 * @return string Sanitized HTML.
 */
function notes_landing_sanitize_html( $input ) {
	return wp_kses_post( $input );
}

/**
 * Sanitize integer
 *
 * @param mixed $input The input to sanitize.
 * @return int Sanitized integer.
 */
function notes_landing_sanitize_int( $input ) {
	return absint( $input );
}
