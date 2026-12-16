<?php
/**
 * Flamingo Integration Controller.
 * Prevents incomplete reCaptcha submissions from being stored as spam.
 *
 * :: Action Hooks
 */
namespace IQFix_WPCF7\Core;

if( ! defined( 'ABSPATH' ) ) {
	return;
}

class Flamingo {

	/**
	 * Initialize integration hooks.
	 *
	 * @return void
	 */
	public static function register() {

		$class = new self();
		$class->action_hooks();

	}



	/**------------------------------------------------------------------------------------------------ **/
	/** :: Action Hooks :: **/
	/**------------------------------------------------------------------------------------------------ **/
	/**
	 * Add Flamingo integration hooks.
	 *
	 * @return void
	 */
	private function action_hooks() {

		add_action( 'wpcf7_submit', array( $this, 'flamingo_acceptable_mail' ), 9, 2 );

	}


	/**
	 * Prevent Flamingo from storing a submission with an empty reCaptcha response.
	 *
	 * @param WPCF7_ContactForm $contact_form Contact Form 7 instance.
	 * @param Array             $result Submission result.
	 *
	 * @return void
	 */
	public function flamingo_acceptable_mail( $contact_form, $result ) {

		$recaptcha = $contact_form->scan_form_tags( array( 'type' => 'recaptcha' ) );
		if( ! empty( $recaptcha ) && empty( $_POST['g-recaptcha-response'] ) ) {
			remove_action( 'wpcf7_submit', 'wpcf7_flamingo_submit', 10 );
		}

	}

}
