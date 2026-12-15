/**
 * Brandify Lite — Dark Mode (admin).
 *
 * @package Brandify_Lite
 */

( function ( $ ) {
	'use strict';

	$( document ).ready( function () {
		initDarkMode();

		$( '#wp-admin-bar-brandify-lite-dark-mode-toggle' ).on( 'click', function ( e ) {
			e.preventDefault();
			toggleDarkMode();
		} );

		$( document ).on( 'click', '.brandify-dark-mode-widget-toggle', function ( e ) {
			e.preventDefault();
			toggleDarkMode();
		} );

		if ( brandifyLiteDarkMode.autoSchedule ) {
			checkSchedule();
			setInterval( checkSchedule, 60000 );
		}

		if ( brandifyLiteDarkMode.useSystemPreference ) {
			checkSystemPreference();
		}

		function initDarkMode() {
			if ( brandifyLiteDarkMode.enabled ) {
				$( 'html' ).addClass( 'brandify-dark-mode' );
			}
		}

		function toggleDarkMode() {
			var isEnabled = $( 'html' ).hasClass( 'brandify-dark-mode' );

			if ( isEnabled ) {
				$( 'html' ).removeClass( 'brandify-dark-mode' );
			} else {
				$( 'html' ).addClass( 'brandify-dark-mode' );
			}

			$.ajax( {
				url: brandifyLiteDarkMode.ajaxurl,
				type: 'POST',
				data: {
					action: 'brandify_lite_toggle_dark_mode',
					nonce: brandifyLiteDarkMode.nonce,
				},
				success: function ( response ) {
					if ( ! response.success ) {
						return;
					}
					var button = $( '#wp-admin-bar-brandify-lite-dark-mode-toggle' );
					var icon = button.find( '.dashicons' );
					var label = button.find( '.ab-label' );

					if ( response.data.enabled ) {
						icon.removeClass( 'dashicons-admin-appearance' ).addClass( 'dashicons-lightbulb' );
						label.text( 'Light Mode' );
					} else {
						icon.removeClass( 'dashicons-lightbulb' ).addClass( 'dashicons-admin-appearance' );
						label.text( 'Dark Mode' );
					}
				},
			} );
		}

		function checkSchedule() {
			var now = new Date();
			var currentTime = now.getHours() * 60 + now.getMinutes();
			var start = parseTime( brandifyLiteDarkMode.scheduleStart );
			var end = parseTime( brandifyLiteDarkMode.scheduleEnd );
			var shouldBeEnabled;

			if ( start > end ) {
				shouldBeEnabled = currentTime >= start || currentTime <= end;
			} else {
				shouldBeEnabled = currentTime >= start && currentTime <= end;
			}

			var isEnabled = $( 'html' ).hasClass( 'brandify-dark-mode' );

			if ( shouldBeEnabled && ! isEnabled ) {
				$( 'html' ).addClass( 'brandify-dark-mode' );
			} else if ( ! shouldBeEnabled && isEnabled ) {
				$( 'html' ).removeClass( 'brandify-dark-mode' );
			}
		}

		function parseTime( timeStr ) {
			var parts = timeStr.split( ':' );
			return parseInt( parts[ 0 ], 10 ) * 60 + parseInt( parts[ 1 ], 10 );
		}

		function checkSystemPreference() {
			if ( ! window.matchMedia ) {
				return;
			}

			var darkQuery = window.matchMedia( '(prefers-color-scheme: dark)' );

			if ( darkQuery.matches ) {
				$( 'html' ).addClass( 'brandify-dark-mode' );
				savePreference( true );
			}

			darkQuery.addEventListener( 'change', function ( e ) {
				if ( e.matches ) {
					$( 'html' ).addClass( 'brandify-dark-mode' );
				} else {
					$( 'html' ).removeClass( 'brandify-dark-mode' );
				}
				savePreference( e.matches );
			} );
		}

		function savePreference( enabled ) {
			$.ajax( {
				url: brandifyLiteDarkMode.ajaxurl,
				type: 'POST',
				data: {
					action: 'brandify_lite_save_dark_mode_preference',
					nonce: brandifyLiteDarkMode.nonce,
					enabled: enabled ? 1 : 0,
				},
			} );
		}
	} );
} )( jQuery );