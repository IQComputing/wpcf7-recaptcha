<?php
/**
 * Contact Form 7 reCaptcha form-tag generator view.
 *
 * @var Array         $args
 * @var \IQFix_WPCF7\Core\Recaptcha $recaptcha
 */

if( ! defined( 'ABSPATH' ) ) {
	return;
}

$content_id = ( isset( $args['content'] ) ) ? sanitize_key( $args['content'] ) : 'wpcf7-tag-generator';
?>
<header class="description-box">
	<h3><?php esc_html_e( 'ReCaptcha form tag generator', 'wpcf7-recaptcha' ); ?></h3>
	<p>
		<?php
		printf(
			/* translators: %s: Contact Form 7 reCaptcha documentation link. */
			esc_html__( 'Generate a form-tag for a reCaptcha widget. For more details, see %s.', 'wpcf7-recaptcha' ),
			wpcf7_link( 'https://contactform7.com/recaptcha/', esc_html__( 'reCaptcha', 'wpcf7-recaptcha' ) )
		);
		?>
	</p>
</header>

<div class="control-box">
	<?php if( $recaptcha->is_active() ) : ?>
		<fieldset>
			<legend id="<?php echo esc_attr( $content_id . '-recaptcha' ); ?>"><?php esc_html_e( 'Field type', 'wpcf7-recaptcha' ); ?></legend>
			<select data-tag-part="basetype" aria-labelledby="<?php echo esc_attr( $content_id . '-recaptcha' ); ?>">
				<option value="recaptcha"><?php esc_html_e( 'ReCaptcha', 'wpcf7-recaptcha' ); ?></option>
			</select>
		</fieldset>

		<fieldset>
			<legend><?php esc_html_e( 'Size', 'wpcf7-recaptcha' ); ?></legend>
			<label for="<?php echo esc_attr( $content_id . '-size-normal' ); ?>"><input type="radio" name="size" id="<?php echo esc_attr( $content_id . '-size-normal' ); ?>" value="normal" checked="checked" data-tag-part="option" data-tag-option="size:normal" /><?php esc_html_e( 'Normal', 'wpcf7-recaptcha' ); ?></label><br />
			<label for="<?php echo esc_attr( $content_id . '-size-compact' ); ?>"><input type="radio" name="size" id="<?php echo esc_attr( $content_id . '-size-compact' ); ?>" value="compact" data-tag-part="option" data-tag-option="size:compact" /><?php esc_html_e( 'Compact', 'wpcf7-recaptcha' ); ?></label>
		</fieldset>

		<fieldset>
			<legend><?php esc_html_e( 'Theme', 'wpcf7-recaptcha' ); ?></legend>
			<label for="<?php echo esc_attr( $content_id . '-theme-light' ); ?>"><input type="radio" name="theme" id="<?php echo esc_attr( $content_id . '-theme-light' ); ?>" value="light" checked="checked" data-tag-part="option" data-tag-option="theme:light" /><?php esc_html_e( 'Light', 'wpcf7-recaptcha' ); ?></label><br />
			<label for="<?php echo esc_attr( $content_id . '-theme-dark' ); ?>"><input type="radio" name="theme" id="<?php echo esc_attr( $content_id . '-theme-dark' ); ?>" value="dark" data-tag-part="option" data-tag-option="theme:dark" /><?php esc_html_e( 'Dark', 'wpcf7-recaptcha' ); ?></label>
		</fieldset>

		<fieldset>
			<legend><?php esc_html_e( 'Alignment', 'wpcf7-recaptcha' ); ?></legend>
			<label for="<?php echo esc_attr( $content_id . '-align-left' ); ?>"><input type="radio" name="align" id="<?php echo esc_attr( $content_id . '-align-left' ); ?>" value="left" checked="checked" data-tag-part="option" data-tag-option="align:left" /><?php esc_html_e( 'Left', 'wpcf7-recaptcha' ); ?></label><br />
			<label for="<?php echo esc_attr( $content_id . '-align-center' ); ?>"><input type="radio" name="align" id="<?php echo esc_attr( $content_id . '-align-center' ); ?>" value="center" data-tag-part="option" data-tag-option="align:center" /><?php esc_html_e( 'Center', 'wpcf7-recaptcha' ); ?></label><br />
			<label for="<?php echo esc_attr( $content_id . '-align-right' ); ?>"><input type="radio" name="align" id="<?php echo esc_attr( $content_id . '-align-right' ); ?>" value="right" data-tag-part="option" data-tag-option="align:right" /><?php esc_html_e( 'Right', 'wpcf7-recaptcha' ); ?></label>
		</fieldset>

		<fieldset>
			<legend><label for="<?php echo esc_attr( $content_id . '-id' ); ?>"><?php esc_html_e( 'Id attribute', 'wpcf7-recaptcha' ); ?></label></legend>
			<input type="text" name="id" id="<?php echo esc_attr( $content_id . '-id' ); ?>" data-tag-part="option" data-tag-option="id:" />
		</fieldset>
	<?php else : ?>
		<fieldset>
			<legend>
				<?php
				printf(
					/* translators: %s: Contact Form 7 reCaptcha documentation link. */
					esc_html__( 'To use reCaptcha, first you need to install an API key pair. For more details, see %s.', 'wpcf7-recaptcha' ),
					wpcf7_link( 'https://contactform7.com/recaptcha/', esc_html__( 'reCaptcha', 'wpcf7-recaptcha' ) )
				);
				?>
			</legend>
		</fieldset>
	<?php endif; ?>
</div>

<footer class="insert-box">
	<div class="flex-container">
		<input type="text" class="code selectable" readonly="readonly" data-tag-part="tag" aria-label="<?php esc_attr_e( 'The reCaptcha form tag to be copy / pasted into your form.', 'wpcf7-recaptcha' ); ?>" />
		<button type="button" class="button button-primary" data-taggen="insert-tag"><?php esc_html_e( 'Insert Tag', 'wpcf7-recaptcha' ); ?></button>
	</div>
</footer>
