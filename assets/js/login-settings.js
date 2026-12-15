/**
 * Login settings: color picker + media upload.
 *
 * @package Brandify_Lite
 */
( function ( $ ) {
	'use strict';

	function openMedia( targetId, title, buttonText ) {
		var frame;
		var $input = $( '#' + targetId );

		frame = wp.media( {
			title: title,
			button: { text: buttonText },
			library: { type: 'image' },
			multiple: false,
		} );

		frame.on( 'select', function () {
			var attachment = frame.state().get( 'selection' ).first().toJSON();
			$input.val( attachment.url );
		} );

		frame.open();
	}

	$( function () {
		if ( $.fn.wpColorPicker ) {
			$( '.brandify-lite-color-field' ).each( function () {
				var $field = $( this );
				$field.wpColorPicker( {
					defaultColor: $field.data( 'default-color' ) || '#2271b1',
					change: function () {
						$field.trigger( 'change' );
					},
				} );
			} );
		}

		$( '.brandify-lite-upload-logo' ).on( 'click', function ( e ) {
			e.preventDefault();
			var target = $( this ).data( 'target' ) || 'brandify_lite_login_logo';
			openMedia( target, brandifyLiteLogin.i18nChooseLogo, brandifyLiteLogin.i18nUseImage );
		} );

		$( '.brandify-lite-upload-bg' ).on( 'click', function ( e ) {
			e.preventDefault();
			var target = $( this ).data( 'target' ) || 'brandify_lite_login_bg_img';
			openMedia( target, brandifyLiteLogin.i18nChooseBg, brandifyLiteLogin.i18nUseImage );
		} );
	} );
} )( jQuery );