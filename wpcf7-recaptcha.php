<?php
/**
 * Plugin Name: ReCaptcha v2 for Contact Form 7
 * Description: ReCaptcha v2 Fix for Contact Form 7 5.1 and later.
 * Version: 1.6.0
 * Author: IQComputing
 * Author URI: https://www.iqcomputing.com/
 * License: GPLv3 or later
 * License URI: https://www.gnu.org/licenses/gpl-3.0.html
 * Text Domain: wpcf7-recaptcha
 */

if( ! defined( 'ABSPATH' ) ) {
	return;
}

/**
 * IQComputing Contact Form 7 reCaptcha driver.
 */
class IQFix_WPCF7_Deity {

	/**
	 * Plugin version.
	 *
	 * @var String
	 */
	public static $version = '1.6.0';


	/**
	 * Initialize plugin controllers.
	 *
	 * @return void
	 */
	public static function register() {

		// Return Early - Contact Form 7 is not active.
		if( ! class_exists( 'WPCF7' ) ) {
			return;
		}

		/**
		 * Initialize settings before reading the selected version.
		 * Its network option filter may provide the selection used below,
		 * and the settings page must remain available when v2 is disabled.
		 */
		\IQFix_WPCF7\Core\Admin_Settings::initialize();

		$selection   = (int) WPCF7::get_option( 'iqfix_recaptcha', 2 );
		$cf7_version = ( defined( 'WPCF7_VERSION' ) ) ? WPCF7_VERSION : WPCF7::get_option( 'version', '0' );

		// Prevent Contact Form 7 from displaying its historical v2-to-v3 warning.
		WPCF7::update_option( 'recaptcha_v2_v3_warning', false );

		// Return Early - Contact Form 7 already supports v2 or v2 is not selected.
		if( 2 !== $selection || version_compare( $cf7_version, '5.1', '<' ) ) {
			return;
		}

		// Initialize plugin controllers.
		\IQFix_WPCF7\Core\Recaptcha_V2::initialize();
		if( class_exists( 'Flamingo_Contact' ) ) \IQFix_WPCF7\Core\Flamingo::register();

	}


	/**
	 * Restrict the reCaptcha host to Google's supported domains.
	 *
	 * @param String $expectation Requested reCaptcha host.
	 *
	 * @return String $source
	 */
	public static function verify_recaptcha_source( $expectation = 'google.com' ) {
		return in_array( $expectation, array( 'google.com', 'recaptcha.net' ), true ) ? $expectation : 'google.com';
	}


	/**
	 * Return a URL to a plugin asset.
	 *
	 * @param String $asset Relative asset path.
	 *
	 * @return String
	 */
	public static function get_asset_url( $asset ) {
		return sprintf( '%s/core/assets/%s', rtrim( plugin_dir_url( __FILE__ ), '\\/' ), ltrim( $asset, '\\/' ) );
	}

}

/**
 * Autoload and initialize.
 */
require_once rtrim( __DIR__, '\\/' ) . '/_autoload.php';
add_action( 'plugins_loaded', array( 'IQFix_WPCF7_Deity', 'register' ) );
