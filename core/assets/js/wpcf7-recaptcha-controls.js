/**
 * Contact Form 7 reCaptcha v2 controls.
 */
( function() {

	const recaptchaWidgets = [];

	window.recaptchaCallback = function() {

		const forms   = document.getElementsByTagName( 'form' );
		const pattern = /(^|\s)g-recaptcha(\s|$)/;

		for( let i = 0; i < forms.length; i++ ) {
			const recaptchas = forms[ i ].getElementsByClassName( 'wpcf7-recaptcha' );

			for( let j = 0; j < recaptchas.length; j++ ) {
				const widget  = recaptchas[ j ];
				const sitekey = widget.getAttribute( 'data-sitekey' );

				if( widget.className && widget.className.match( pattern ) && sitekey ) {
					const params = {
						sitekey: sitekey,
						type: widget.getAttribute( 'data-type' ),
						size: widget.getAttribute( 'data-size' ),
						theme: widget.getAttribute( 'data-theme' ),
						align: widget.getAttribute( 'data-align' ),
						badge: widget.getAttribute( 'data-badge' ),
						tabindex: widget.getAttribute( 'data-tabindex' ),
					};

					const callback = widget.getAttribute( 'data-callback' );
					if( callback && 'function' === typeof window[ callback ] ) {
						params.callback = window[ callback ];
					}

					const expiredCallback = widget.getAttribute( 'data-expired-callback' );
					if( expiredCallback && 'function' === typeof window[ expiredCallback ] ) {
						params[ 'expired-callback' ] = window[ expiredCallback ];
					}

					recaptchaWidgets.push( window.grecaptcha.render( widget, params ) );
					break;
				}
			}
		}

	};

	/**
	 * Reset every widget after Contact Form 7 completes a submission.
	 */
	document.addEventListener( 'wpcf7submit', function( event ) {

		switch( event.detail.status ) {
			case 'spam':
			case 'mail_sent':
			case 'mail_failed':
				recaptchaWidgets.forEach( ( widgetId ) => window.grecaptcha.reset( widgetId ) );
			break;
		}

	}, false );

} )();
