<?php
/**
 * Contact Form 7 reCaptcha v2 verifier.
 * Adapted from Contact Form 7 v5.0.5 by Takayuki Miyoshi.
 */
namespace IQFix_WPCF7\Core;

if( ! defined( 'ABSPATH' ) ) {
	return;
}

class Recaptcha extends \WPCF7_RECAPTCHA {

	/**
	 * Singleton instance.
	 *
	 * @var Recaptcha
	 */
	private static $instance;


	/**
	 * Configured site-key pairs.
	 *
	 * @var Array
	 */
	private $sitekeys;


	/**
	 * Load configured reCaptcha credentials.
	 */
	private function __construct() {

		if( defined( 'WPCF7_RECAPTCHA_SITEKEY' ) && defined( 'WPCF7_RECAPTCHA_SECRET' ) ) {
			$this->sitekeys = array( WPCF7_RECAPTCHA_SITEKEY => WPCF7_RECAPTCHA_SECRET );
		} else {
			$this->sitekeys = \WPCF7::get_option( 'recaptcha' );
		}

	}


	/**
	 * Return the singleton instance.
	 *
	 * @return Recaptcha
	 */
	public static function get_instance() {

		if( empty( self::$instance ) ) {
			self::$instance = new self();
		}

		return self::$instance;
	}


	/**
	 * Determine whether a complete key pair is configured.
	 *
	 * @return Boolean
	 */
	public function is_active() {

		$sitekey = $this->get_sitekey();
		$secret  = $this->get_secret( $sitekey );

		return $sitekey && $secret;
	}


	/**
	 * Return the configured site key.
	 *
	 * @return String|Boolean
	 */
	public function get_sitekey() {

		if( empty( $this->sitekeys ) || ! is_array( $this->sitekeys ) ) {
			return false;
		}

		$sitekeys = array_keys( $this->sitekeys );
		return $sitekeys[0];
	}


	/**
	 * Return the secret associated with a site key.
	 *
	 * @param String $sitekey reCaptcha site key.
	 *
	 * @return String|Boolean
	 */
	public function get_secret( $sitekey ) {

		$sitekeys = (array) $this->sitekeys;
		return ( isset( $sitekeys[ $sitekey ] ) ) ? $sitekeys[ $sitekey ] : false;

	}


	/**
	 * Verify a reCaptcha response with Google.
	 *
	 * @param String $response_token Submitted reCaptcha token.
	 *
	 * @return Boolean $is_human
	 */
	public function verify( $response_token ) {

		$is_human = false;
		if( empty( $response_token ) ) return $is_human;

		$source   = \IQFix_WPCF7_Deity::verify_recaptcha_source( \WPCF7::get_option( 'iqfix_recaptcha_source' ) );
		$endpoint = sprintf( 'https://www.%s/recaptcha/api/siteverify', $source );
		$sitekey  = $this->get_sitekey();
		$request  = array(
			'body' => array(
				'secret'   => $this->get_secret( $sitekey ),
				'response' => $response_token,
				'remoteip' => ( isset( $_SERVER['REMOTE_ADDR'] ) ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '',
			),
		);
		$response = wp_safe_remote_post( esc_url_raw( $endpoint ), $request );

		if( 200 !== wp_remote_retrieve_response_code( $response ) ) {
			if( defined( 'WP_DEBUG' ) && WP_DEBUG && method_exists( $this, 'log' ) ) {
				$this->log( $endpoint, $request, $response );
			}
			return $is_human;
		}

		$response = json_decode( wp_remote_retrieve_body( $response ), true );
		$is_human = isset( $response['success'] ) && true === $response['success'];

		return apply_filters( 'wpcf7_recaptcha_verify_response', $is_human, $response );

	}

}
