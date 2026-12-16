<?php
/**
 * Contact Form 7 reCaptcha settings view.
 *
 * @var Boolean $updated
 * @var Mixed   $selection
 * @var String  $source
 * @var String  $enqueue
 * @var String  $sitekey
 * @var String  $secretkey
 */

if( ! defined( 'ABSPATH' ) ) {
	return;
}
?>
<div class="wrap">
	<h1><?php esc_html_e( 'ReCaptcha v2 for Contact Form 7', 'wpcf7-recaptcha' ); ?></h1>

	<?php if( $updated ) : ?>
		<div class="notice updated"><p><?php esc_html_e( 'Your reCaptcha settings have been updated.', 'wpcf7-recaptcha' ); ?></p></div>
	<?php endif; ?>

	<p>
		<?php
		printf(
			/* translators: %s: reCAPTCHA form tag. */
			esc_html__( 'For reCAPTCHA v2, enter v2 keys under Contact > Integration > reCAPTCHA and add the %s form tag to each form you want to protect. Contact Form 7’s built-in reCAPTCHA v3 uses v3 keys and runs without a form tag.', 'wpcf7-recaptcha' ),
			'<code>[recaptcha]</code>'
		);
		?>
	</p>

	<form method="post">
		<?php wp_nonce_field( 'iqfix_wpcf7_vers_select', 'iqfix_wpcf7_nonce' ); ?>

		<div>
			<label for="iqfix_recaptcha_version"><strong><?php esc_html_e( 'Select reCaptcha Usage', 'wpcf7-recaptcha' ); ?>:</strong></label><br />
			<select id="iqfix_recaptcha_version" name="iqfix_recaptcha_version">
				<option value="2" <?php selected( $selection, 2 ); ?>><?php esc_html_e( 'reCAPTCHA v2', 'wpcf7-recaptcha' ); ?></option>
				<option value="0" <?php selected( $selection, 0 ); ?>><?php esc_html_e( 'Default reCAPTCHA v3 (Contact Form 7)', 'wpcf7-recaptcha' ); ?></option>
			</select>
		</div>

		<p><?php esc_html_e( 'If you\'re not sure if your country blocks Google then you may leave this as default. Otherwise, if your country blocks google.com requests then please select the suggested recaptcha.net alternative below.', 'wpcf7-recaptcha' ); ?></p>

		<div style="margin-bottom:1.1em;">
			<label for="iqfix_recaptcha_source"><strong><?php esc_html_e( 'Select reCaptcha Source', 'wpcf7-recaptcha' ); ?>:</strong></label><br />
			<select id="iqfix_recaptcha_source" name="iqfix_recaptcha_source">
				<option value="google.com">google.com</option>
				<option value="recaptcha.net" <?php selected( $source, 'recaptcha.net' ); ?>>recaptcha.net</option>
			</select>
		</div>

		<div style="margin-bottom:1.1em;">
			<label for="iqfix_recaptcha_enqueue"><strong><?php esc_html_e( 'Enqueue Globally or Localized', 'wpcf7-recaptcha' ); ?>:</strong></label><br />
			<p style="margin-top: 0;"><?php esc_html_e( 'This plugin will try to localize enqueues to only pages with Contact Form 7. Enqueue Globally to display in popups, sidebars, and anywhere that may not be post content.', 'wpcf7-recaptcha' ); ?></p>
			<select id="iqfix_recaptcha_enqueue" name="iqfix_recaptcha_enqueue">
				<option value="global"><?php esc_html_e( 'Enqueue Globally', 'wpcf7-recaptcha' ); ?></option>
				<option value="localized" <?php selected( $enqueue, 'localized' ); ?>><?php esc_html_e( 'Localized to Post Content', 'wpcf7-recaptcha' ); ?></option>
			</select>
		</div>

		<?php if( is_network_admin() ) : ?>

			<hr />
			<h2><?php esc_html_e( 'Network Wide Settings', 'wpcf7-recaptcha' ); ?></h2>
			<p><strong><?php esc_html_e( 'Please read all of the below before committing to these changes.', 'wpcf7-recaptcha' ); ?></strong></p>
			<p><?php esc_html_e( 'You may set network-wide API keys below. Please ensure that every network site is on the domain list in the Google API Console for this API key. ReCaptcha keys can still be set (or unset) on a per-site basis if necessary.', 'wpcf7-recaptcha' ); ?></p>
			<p>
				<?php
				echo wp_kses_post( __( 'These keys automatically apply to every network site that does <strong>not</strong> have keys configured. If some network sites use reCaptcha v3, <u>do not use this option</u>; configure those sites individually.', 'wpcf7-recaptcha' ) );
				?>
			</p>

			<table class="form-table">
				<tbody>
					<tr>
						<th><label for="wpcf7_recaptcha_network_sitekey"><?php esc_html_e( 'Site Key', 'wpcf7-recaptcha' ); ?></label></th>
						<td><input id="wpcf7_recaptcha_network_sitekey" type="text" name="wpcf7_recaptcha_network[sitekey]" class="regular-text" value="<?php echo esc_attr( $sitekey ); ?>" /></td>
					</tr>
					<tr>
						<th><label for="wpcf7_recaptcha_network_secretkey"><?php esc_html_e( 'Secret Key', 'wpcf7-recaptcha' ); ?></label></th>
						<td>
							<input id="wpcf7_recaptcha_network_secretkey" type="password" name="wpcf7_recaptcha_network[secretkey]" class="regular-text" value="" autocomplete="new-password" />
							<p class="description"><?php esc_html_e( 'Leave blank to keep the saved secret key.', 'wpcf7-recaptcha' ); ?></p>
							<?php if( ! empty( $secretkey ) ) : ?>
								<label><input type="checkbox" name="wpcf7_recaptcha_network[clear_secret]" value="1" /> <?php esc_html_e( 'Clear the saved secret key', 'wpcf7-recaptcha' ); ?></label>
							<?php endif; ?>
						</td>
					</tr>
				</tbody>
			</table>

		<?php endif; ?>

		<?php submit_button( esc_html__( 'Submit', 'wpcf7-recaptcha' ), 'submit', 'iqfix_wpcf7_submit' ); ?>
	</form>

	<div id="wpcf7RecaptchaFacebook">
		<a href="https://www.facebook.com/iqcomputing" target="_blank" rel="noopener noreferrer">
			<img src="<?php echo esc_url( \IQFix_WPCF7_Deity::get_asset_url( 'images/facebook-like.png' ) ); ?>" width="540" height="410" alt="<?php esc_attr_e( 'Like IQComputing on Facebook mascot', 'wpcf7-recaptcha' ); ?>" />
		</a>
		<p><?php esc_html_e( 'Click the image above and like us on Facebook! Facebook is where you will receive the latest news on both this plugin and all future IQComputing plugins.', 'wpcf7-recaptcha' ); ?></p>
	</div>
</div>
