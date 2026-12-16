<?php
/**
 * Contact Form 7 reCaptcha v2 Controller.
 * Replaces the default v3 integration when v2 is selected.
 *
 * :: Action Hooks
 * :: Filter Hooks
 * :: Helper Methods
 */
namespace IQFix_WPCF7\Core;

if( ! defined( 'ABSPATH' ) ) {
	return;
}

class Recaptcha_V2 {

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
	 * Add reCaptcha v2 action hooks.
	 *
	 * @return void
	 */
	private function action_hooks() {

		add_action( 'setup_theme',        array( $this, 'manage_hooks' ) );
		add_action( 'wpcf7_init',         array( $this, 'add_recaptcha_tag' ), 20 );
		add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_scripts' ), 50 );
		add_action( 'wp_enqueue_scripts', array( $this, 'inline_css' ) );

		// Admin
		add_action( 'wpcf7_admin_init',   array( $this, 'add_tag_generator' ), 45 );

	}


	/**
	 * Remove Contact Form 7's v3 hooks and attach the v2 verifier.
	 *
	 * @return void
	 */
	public function manage_hooks() {

		remove_filter( 'wpcf7_spam', 'wpcf7_recaptcha_verify_response', 9 );
		add_filter( 'wpcf7_spam', array( $this, 'check_with_google' ), 9 );

		remove_action( 'wp_enqueue_scripts', 'wpcf7_recaptcha_enqueue_scripts', 20 );
		remove_action( 'wp_footer', 'wpcf7_recaptcha_onload_script', 40 );

	}


	/**
	 * Replace Contact Form 7's reCaptcha form tag with the v2 handler.
	 *
	 * @return void
	 */
	public function add_recaptcha_tag() {

		wpcf7_remove_form_tag( 'recaptcha' );
		wpcf7_add_form_tag( 'recaptcha', array( $this, 'form_tag_handler' ), array(
			'display-block' => true,
		) );

	}


	/**
	 * Register the Google reCaptcha API and local controller scripts.
	 *
	 * Adapted from Contact Form 7 v5.0.5 by Takayuki Miyoshi.
	 *
	 * @return void
	 */
	public function enqueue_scripts() {

		if( ! $this->should_enqueue_scripts() ) {
			return;
		}

		$this->register_scripts();
		wp_enqueue_script( 'google-recaptcha' );

	}


	/**
	 * Render a reCaptcha v2 form tag.
	 *
	 * Adapted from Contact Form 7 v5.0.5 by Takayuki Miyoshi.
	 *
	 * @param WPCF7_FormTag $tag Contact Form 7 form tag.
	 *
	 * @return String $html
	 */
	public function form_tag_handler( $tag ) {

		if( ! wp_script_is( 'google-recaptcha', 'enqueued' ) ) {
			$this->register_scripts();
			wp_enqueue_script( 'google-recaptcha' );
		}

		$html  = sprintf( '<span %1$s></span>', wpcf7_format_atts( array(
			'id' 					=> $tag->get_id_option(),
			'class' 				=> $tag->get_class_option( wpcf7_form_controls_class( $tag->type, 'g-recaptcha' ) ),
			'data-type' 			=> $tag->get_option( 'type', '(audio|image)', true ),
			'data-size' 			=> $tag->get_option( 'size', '(compact|normal|invisible)', true ),
			'data-theme' 			=> $tag->get_option( 'theme', '(dark|light)', true ),
			'data-align' 			=> $tag->get_option( 'align', '(left|center|right)', true ),
			'data-badge' 			=> $tag->get_option( 'badge', '(bottomright|bottomleft|inline)', true ),
			'data-sitekey' 			=> \WPCF7_RECAPTCHA::get_instance()->get_sitekey(),
			'data-tabindex' 		=> $tag->get_option( 'tabindex', 'signed_int', true ),
			'data-callback' 		=> $tag->get_option( 'callback', '', true ),
			'data-expired-callback' => $tag->get_option( 'expired_callback', '', true ),
		) ) );
		$html .= $this->noscript( \WPCF7_RECAPTCHA::get_instance()->get_sitekey() );

		return sprintf( '<span class="wpcf7-form-control-wrap recaptcha" data-name="recaptcha">%s</span>', $html );

	}


	/**
	 * Add alignment styles for the reCaptcha iframe.
	 *
	 * @return void
	 */
	public function inline_css() {

		if( ! $this->should_enqueue_scripts() ) {
			return;
		}

		$css  = '.wpcf7 .wpcf7-recaptcha iframe {margin-bottom: 0;}';
		$css .= '.wpcf7 .wpcf7-recaptcha[data-align="center"] > div {margin: 0 auto;}';
		$css .= '.wpcf7 .wpcf7-recaptcha[data-align="right"] > div {margin: 0 0 0 auto;}';
		wp_add_inline_style( 'contact-form-7', $css );

	}


	/**
	 * Register the reCaptcha form-tag generator.
	 *
	 * @return void
	 */
	public function add_tag_generator() {

		\WPCF7_TagGenerator::get_instance()->add(
			'recaptcha',
			esc_html__( 'reCaptcha', 'wpcf7-recaptcha' ),
			array( $this, 'tag_generator' ),
			array( 'version' => 2 )
		);

	}


	/**
	 * Display the reCaptcha form-tag generator.
	 *
	 * @param WPCF7_ContactForm $contact_form Contact Form 7 instance.
	 * @param Array             $args Generator arguments.
	 *
	 * @return void
	 */
	public function tag_generator( $contact_form, $args = '' ) {

		$args      = wp_parse_args( $args, array() );
		$recaptcha = Recaptcha::get_instance();

		include dirname( __FILE__ ) . '/assets/views/tag-generator.php';

	}



	/**------------------------------------------------------------------------------------------------ **/
	/** :: Filter Hooks :: **/
	/**------------------------------------------------------------------------------------------------ **/
	/**
	 * Add reCaptcha v2 filter hooks.
	 *
	 * @return void
	 */
	private function filter_hooks() {

		add_filter( 'wpcf7_validate_recaptcha',  array( $this, 'validation' ), 10, 2 );
		add_filter( 'wpcf7_validate_recaptcha*', array( $this, 'validation' ), 10, 2 );
		add_filter( 'wpcf7_form_tag',            array( $this, 'tag_name' ) );
		add_filter( 'wpcf7_messages',            array( $this, 'messages' ) );

	}


	/**
	 * Verify the reCaptcha response for forms containing the v2 tag.
	 *
	 * @param Boolean $spam Existing spam status.
	 *
	 * @return Boolean $spam
	 */
	public function check_with_google( $spam ) {

		if( $spam ) {
			return $spam;
		}

		$contact_form = wpcf7_get_current_contact_form();

		if( ! $contact_form || empty( $contact_form->scan_form_tags( array( 'type' => 'recaptcha' ) ) ) ) {
			return $spam;
		}

		$recaptcha = Recaptcha::get_instance();

		// Fail closed when a protected form does not have a complete key pair.
		if( ! $recaptcha->is_active() ) {
			return true;
		}

		$response = ( isset( $_POST['g-recaptcha-response'] ) ) ? sanitize_text_field( wp_unslash( $_POST['g-recaptcha-response'] ) ) : '';
		return ! $recaptcha->verify( $response );

	}


	/**
	 * Validate that the reCaptcha response exists.
	 *
	 * @param Object $result Contact Form 7 validation result.
	 * @param Object $tag Form tag being validated.
	 *
	 * @return Object $result
	 */
	public function validation( $result, $tag ) {

		if( empty( $tag->name ) ) {
			$tag->name = 'recaptcha';
		}

		if( ! isset( $_POST['g-recaptcha-response'] ) ) {
			$message = wpcf7_get_message( 'iqfix_recaptcha_no_set' );
			$result->invalidate( $tag, ( ! empty( $message ) ) ? $message : __( 'Could not verify the reCaptcha response.', 'wpcf7-recaptcha' ) );
		} else if( empty( $_POST['g-recaptcha-response'] ) ) {
			$message = wpcf7_get_message( 'iqfix_recaptcha_response_empty' );
			$result->invalidate( $tag, ( ! empty( $message ) ) ? $message : __( 'Please verify that you are not a robot.', 'wpcf7-recaptcha' ) );
		}

		return $result;

	}


	/**
	 * Ensure the reCaptcha form tag has a name.
	 *
	 * @param Array $tag Contact Form 7 form tag.
	 *
	 * @return Array $tag
	 */
	public function tag_name( $tag ) {

		if( empty( $tag['name'] ) && isset( $tag['type'] ) && 'recaptcha' === $tag['type'] ) {
			$tag['name'] = 'recaptcha';
		}

		return $tag;

	}


	/**
	 * Add reCaptcha validation messages to Contact Form 7.
	 *
	 * @param Array $messages Contact Form 7 messages.
	 *
	 * @return Array
	 */
	public function messages( $messages ) {

		return array_merge( $messages, array(
			'iqfix_recaptcha_no_set' => array(
				'description' => __( 'This message shows whenever the reCaptcha is completely blocked. Added by plugin: ReCaptcha for Contact Form 7.', 'wpcf7-recaptcha' ),
				'default'     => __( 'Could not verify the reCaptcha response.', 'wpcf7-recaptcha' ),
			),
			'iqfix_recaptcha_response_empty' => array(
				'description' => __( 'This message shows whenever the reCaptcha is unchecked upon submission. Added by plugin: ReCaptcha for Contact Form 7.', 'wpcf7-recaptcha' ),
				'default'     => __( 'Please verify that you are not a robot.', 'wpcf7-recaptcha' ),
			),
		) );

	}



	/**------------------------------------------------------------------------------------------------ **/
	/** :: Helper Methods :: **/
	/**------------------------------------------------------------------------------------------------ **/
	/**
	 * Determine whether reCaptcha assets should be enqueued early.
	 *
	 * @return Boolean
	 */
	public function should_enqueue_scripts() {

		$setting = \WPCF7::get_option( 'iqfix_recaptcha_enqueue', 'global' );
		$enqueue = true;

		if( 'localized' === $setting ) {
			$content = get_the_content();
			$enqueue = has_shortcode( $content, 'contact-form-7' ) || has_block( 'contact-form-7/contact-form-selector', $content );
		}

		return (bool)apply_filters( 'wpcf7_recaptcha_enqueue_scripts', $enqueue );

	}


	/**
	 * Register the Google reCaptcha API and local controller scripts.
	 *
	 * @return void
	 */
	private function register_scripts() {

		// Return Early - Another integration already registered the API script.
		if( wp_script_is( 'google-recaptcha', 'registered' ) ) {
			return;
		}

		$source = \IQFix_WPCF7_Deity::verify_recaptcha_source( \WPCF7::get_option( 'iqfix_recaptcha_source' ) );
		$url    = add_query_arg( array(
			'hl'     => esc_attr( apply_filters( 'wpcf7_recaptcha_locale', get_locale() ) ),
			'onload' => 'recaptchaCallback',
			'render' => 'explicit',
		), sprintf( 'https://www.%s/recaptcha/api.js', $source ) );

		wp_register_script(
			'wpcf7-recaptcha-controls',
			\IQFix_WPCF7_Deity::get_asset_url( 'js/wpcf7-recaptcha-controls.js' ),
			array(),
			\IQFix_WPCF7_Deity::$version,
			true
		);
		wp_register_script( 'google-recaptcha', $url, array( 'wpcf7-recaptcha-controls' ), '2.0', true );

	}


	/**
	 * Render the no-JavaScript reCaptcha fallback.
	 *
	 * Adapted from Contact Form 7 v5.0.5 by Takayuki Miyoshi.
	 *
	 * @param String|Boolean $sitekey Configured site key, or false if unavailable.
	 *
	 * @return String
	 */
	private function noscript( $sitekey ) {

		if( empty( $sitekey ) ) {
			return '';
		}

		$source = \IQFix_WPCF7_Deity::verify_recaptcha_source( \WPCF7::get_option( 'iqfix_recaptcha_source' ) );
		$url    = add_query_arg( 'k', $sitekey, sprintf( 'https://www.%s/recaptcha/api/fallback', $source ) );

		ob_start();

		?><noscript>
			<div class="grecaptcha-noscript">
				<iframe src="<?php echo esc_url( $url ); ?>" frameborder="0" scrolling="no" width="310" height="430"></iframe>
				<textarea name="g-recaptcha-response" rows="3" cols="40" placeholder="<?php esc_attr_e( 'reCaptcha Response Here', 'wpcf7-recaptcha' ); ?>"></textarea>
			</div>
		</noscript><?php

		return ob_get_clean();

	}

}
