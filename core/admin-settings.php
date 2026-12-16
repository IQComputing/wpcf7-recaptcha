<?php
/**
 * Contact Form 7 reCaptcha Settings Controller.
 *
 * :: Action Hooks
 * :: Filter Hooks
 * :: Helper Methods
 */
namespace IQFix_WPCF7\Core;

if( ! defined( 'ABSPATH' ) ) {
	return;
}

class Admin_Settings {

	/**
	 * Initialize controller hooks.
	 *
	 * @return void
	 */
	public static function initialize() {

		$class = new self();
		$class->action_hooks();
		$class->filter_hooks();

	}



	/**------------------------------------------------------------------------------------------------ **/
	/** :: Action Hooks :: **/
	/**------------------------------------------------------------------------------------------------ **/
	/**
	 * Add settings action hooks.
	 *
	 * @return void
	 */
	private function action_hooks() {

		add_action( 'admin_init',            array( $this, 'remove_recaptcha_upgrade_hook' ), 9 );
		add_action( 'admin_menu',            array( $this, 'register_submenu' ) );
		add_action( 'network_admin_menu',    array( $this, 'register_network_submenu' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_assets' ) );

	}


	/**
	 * Prevent Contact Form 7 from resetting v2 API keys during upgrades.
	 *
	 * @return void
	 */
	public function remove_recaptcha_upgrade_hook() {
		remove_action( 'wpcf7_upgrade', 'wpcf7_upgrade_recaptcha_v2_v3', 10 );
	}


	/**
	 * Enqueue settings-page assets.
	 *
	 * @param String $hook_suffix Current admin page hook.
	 *
	 * @return void
	 */
	public function enqueue_assets( $hook_suffix ) {

		// Return Early - Assets only belong on this plugin's settings page.
		if( false === strpos( $hook_suffix, 'recaptcha-version' ) ) {
			return;
		}

		wp_enqueue_style(
			'wpcf7-recaptcha-admin',
			\IQFix_WPCF7_Deity::get_asset_url( 'css/admin.css' ),
			array(),
			\IQFix_WPCF7_Deity::$version
		);

	}


	/**
	 * Register the Contact Form 7 settings submenu.
	 *
	 * @return void
	 */
	public function register_submenu() {

		global $menu;

		// Contact Form 7 moved its top-level menu to the dashboard.
		$parent_slug = in_array( 'wpcf7-dashboard', wp_list_pluck( $menu, 2 ), true ) ? 'wpcf7-dashboard' : 'wpcf7';
		$capability = ( defined( 'WPCF7_ADMIN_READ_WRITE_CAPABILITY' ) ) ? WPCF7_ADMIN_READ_WRITE_CAPABILITY : 'publish_pages';

		add_submenu_page(
			$parent_slug,
			esc_html__( 'reCaptcha Version', 'wpcf7-recaptcha' ),
			esc_html__( 'reCaptcha Version', 'wpcf7-recaptcha' ),
			$capability,
			'recaptcha-version',
			array( $this, 'display_settings_page' )
		);

	}


	/**
	 * Register the Network Admin settings submenu.
	 *
	 * @return void
	 */
	public function register_network_submenu() {

		add_submenu_page(
			'plugins.php',
			esc_html__( 'WPCF7 reCaptcha Settings', 'wpcf7-recaptcha' ),
			esc_html__( 'WPCF7 reCaptcha Settings', 'wpcf7-recaptcha' ),
			'manage_network_plugins',
			'recaptcha-version',
			array( $this, 'display_settings_page' )
		);

	}


	/**
	 * Display the reCaptcha settings page.
	 *
	 * @return void
	 */
	public function display_settings_page() {

		$updated     = $this->save_recaptcha_settings();
		$cf7_version = ( defined( 'WPCF7_VERSION' ) ) ? WPCF7_VERSION : \WPCF7::get_option( 'version', '0' );
		$selection   = \WPCF7::get_option( 'iqfix_recaptcha', 2 );
		$source      = \WPCF7::get_option( 'iqfix_recaptcha_source' );
		$enqueue     = \WPCF7::get_option( 'iqfix_recaptcha_enqueue', 'global' );
		$sitekey     = '';
		$secretkey   = '';

		if( is_network_admin() ) {
			$network_options = (array) get_site_option( 'network_iqfix_recaptcha', array() );
			$selection       = $network_options['iqfix_recaptcha'] ?? 2;
			$source          = ( ! empty( $network_options['recaptcha_source'] ) ) ? $network_options['recaptcha_source'] : '';
			$enqueue         = ( ! empty( $network_options['recaptcha_enqueue'] ) ) ? $network_options['recaptcha_enqueue'] : 'global';
			$sitekey         = ( ! empty( $network_options['sitekey'] ) ) ? $network_options['sitekey'] : '';
			$secretkey       = ( ! empty( $network_options['secret'] ) ) ? $network_options['secret'] : '';
		}

		if( version_compare( $cf7_version, '5.1', '<' ) ) {
			printf(
				'<div class="wrap"><h1>%1$s</h1><p>%2$s</p></div>',
				esc_html__( 'ReCaptcha v2 for Contact Form 7', 'wpcf7-recaptcha' ),
				esc_html__( 'This version of Contact Form 7 already uses reCaptcha version 2, you do not need \'ReCaptcha v2 for Contact Form 7\' installed at this time.', 'wpcf7-recaptcha' )
			);
			return;
		}

		include dirname( __FILE__ ) . '/assets/views/settings.php';

	}



	/**------------------------------------------------------------------------------------------------ **/
	/** :: Filter Hooks :: **/
	/**------------------------------------------------------------------------------------------------ **/
	/**
	 * Add settings filter hooks.
	 *
	 * @return void
	 */
	private function filter_hooks() {

		add_filter( 'option_wpcf7', array( $this, 'filter_network_options' ), 9 );
		
	}


	/**
	 * Apply network reCaptcha settings when site settings are empty.
	 *
	 * @param Mixed $value Contact Form 7 options.
	 *
	 * @return Mixed $value
	 */
	public function filter_network_options( $value ) {

		// Return Early - Network settings do not apply to a single-site installation.
		if( ! is_multisite() || empty( $value ) ) {
			return $value;
		}

		$page    = ( isset( $_GET['page'] ) ) ? sanitize_key( wp_unslash( $_GET['page'] ) ) : '';
		$service = ( isset( $_GET['service'] ) ) ? sanitize_key( wp_unslash( $_GET['service'] ) ) : '';
		$action  = ( isset( $_GET['action'] ) ) ? sanitize_key( wp_unslash( $_GET['action'] ) ) : '';

		// Return Early - Allow individual sites to configure their own API keys.
		if( is_admin() && 'wpcf7-integration' === $page && 'recaptcha' === $service && 'setup' === $action ) {
			return $value;
		}

		$network_options = (array) get_site_option( 'network_iqfix_recaptcha' );

		if( empty( $value['recaptcha'] ) && ! empty( $network_options['sitekey'] ) && ! empty( $network_options['secret'] ) ) {
			$value['recaptcha'] = array( $network_options['sitekey'] => $network_options['secret'] );
		}

		if( ! isset( $value['iqfix_recaptcha'] ) && isset( $network_options['iqfix_recaptcha'] ) ) {
			$value['iqfix_recaptcha'] = $network_options['iqfix_recaptcha'];
		}

		if( ! isset( $value['iqfix_recaptcha_source'] ) && ! empty( $network_options['recaptcha_source'] ) ) {
			$value['iqfix_recaptcha_source'] = $network_options['recaptcha_source'];
		}

		if( ! isset( $value['iqfix_recaptcha_enqueue'] ) && isset( $network_options['recaptcha_enqueue'] ) ) {
			$value['iqfix_recaptcha_enqueue'] = $network_options['recaptcha_enqueue'];
		}

		return $value;

	}



	/**------------------------------------------------------------------------------------------------ **/
	/** :: Helper Methods :: **/
	/**------------------------------------------------------------------------------------------------ **/
	/**
	 * Save settings submitted from the reCaptcha settings page.
	 *
	 * @return Boolean
	 */
	private function save_recaptcha_settings() {

		// Return Early - The settings form was not submitted.
		if( ! isset( $_POST['iqfix_recaptcha_version'], $_POST['iqfix_wpcf7_submit'] ) ) {
			return false;
		}

		$nonce = ( isset( $_POST['iqfix_wpcf7_nonce'] ) ) ? sanitize_text_field( wp_unslash( $_POST['iqfix_wpcf7_nonce'] ) ) : '';

		// Return Early - The request could not be verified.
		if( empty( $nonce ) || ! wp_verify_nonce( $nonce, 'iqfix_wpcf7_vers_select' ) ) {
			return false;
		}

		// Set capability needed to save settings.
		$capability = ( defined( 'WPCF7_ADMIN_READ_WRITE_CAPABILITY' ) ) ? WPCF7_ADMIN_READ_WRITE_CAPABILITY : 'publish_pages';
		if( is_network_admin() ) $capability = 'manage_network_plugins';

		// Return Early - The current user cannot update these settings.
		if( ! current_user_can( $capability ) ) {
			return false;
		}

		$selection = absint( wp_unslash( $_POST['iqfix_recaptcha_version'] ) );
		$source    = ( isset( $_POST['iqfix_recaptcha_source'] ) ) ? sanitize_text_field( wp_unslash( $_POST['iqfix_recaptcha_source'] ) ) : 'google.com';
		$source    = \IQFix_WPCF7_Deity::verify_recaptcha_source( $source );
		$enqueue   = ( isset( $_POST['iqfix_recaptcha_enqueue'] ) ) ? sanitize_key( wp_unslash( $_POST['iqfix_recaptcha_enqueue'] ) ) : 'global';
		$enqueue   = in_array( $enqueue, array( 'global', 'localized' ), true ) ? $enqueue : 'global';

		if( is_network_admin() && isset( $_POST['wpcf7_recaptcha_network'] ) && is_array( $_POST['wpcf7_recaptcha_network'] ) ) {

			$network         = wp_unslash( $_POST['wpcf7_recaptcha_network'] );
			$network_options = (array) get_site_option( 'network_iqfix_recaptcha', array() );
			$secret          = ( isset( $network_options['secret'] ) ) ? $network_options['secret'] : '';

			if( ! empty( $network['clear_secret'] ) ) {
				$secret = '';
			} else if( ! empty( $network['secretkey'] ) ) {
				$secret = sanitize_text_field( $network['secretkey'] );
			}

			update_site_option( 'network_iqfix_recaptcha', array(
				'sitekey'          => ( isset( $network['sitekey'] ) ) ? sanitize_text_field( $network['sitekey'] ) : '',
				'secret'           => $secret,
				'iqfix_recaptcha'  => $selection,
				'recaptcha_source' => $source,
				'recaptcha_enqueue' => $enqueue,
			) );

		} else {

			\WPCF7::update_option( 'iqfix_recaptcha', $selection );
			\WPCF7::update_option( 'iqfix_recaptcha_source', $source );
			\WPCF7::update_option( 'iqfix_recaptcha_enqueue', $enqueue );

		}

		return true;

	}

}
