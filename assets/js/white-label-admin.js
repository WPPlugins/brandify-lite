/**
 * Media picker + color picker on white label settings.
 *
 * @package Brandify_Lite
 */
( function ( $ ) {
	'use strict';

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

		var frame;
		$( '.brandify-lite-upload-logo' ).on( 'click', function ( e ) {
			e.preventDefault();
			var $input = $( this ).closest( 'td' ).find( '.brandify-lite-logo-url' );

			if ( frame ) {
				frame.open();
				return;
			}

			frame = wp.media( {
				title: brandifyLiteWhiteLabel.i18nChooseLogo,
				button: { text: brandifyLiteWhiteLabel.i18nUseLogo },
				library: { type: 'image' },
				multiple: false,
			} );

			frame.on( 'select', function () {
				var attachment = frame.state().get( 'selection' ).first().toJSON();
				$input.val( attachment.url );
			} );

			frame.open();
		} );
	} );
} )( jQuery );