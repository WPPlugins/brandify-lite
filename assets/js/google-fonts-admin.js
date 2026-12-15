/**
 * Google Font dropdown preview (batched fonts.googleapis.com load).
 *
 * @package Brandify_Lite
 */
( function ( $ ) {
	'use strict';

	var config = window.brandifyLiteGoogleFonts || {};
	var families = config.families || [];
	var batchSize = parseInt( config.batchSize, 10 ) || 10;
	var cssBase = config.cssBase || 'https://fonts.googleapis.com/css2';
	var loadedBatches = {};

	function familyQueryParam( name ) {
		return 'family=' + encodeURIComponent( name ) + ':wght@400';
	}

	function loadBatch( start ) {
		var key = 'batch-' + start;
		if ( loadedBatches[ key ] ) {
			return;
		}
		loadedBatches[ key ] = true;

		var slice = families.slice( start, start + batchSize );
		if ( ! slice.length ) {
			return;
		}

		var href = cssBase + '?' + slice.map( familyQueryParam ).join( '&' ) + '&display=swap';
		var link = document.createElement( 'link' );
		link.rel = 'stylesheet';
		link.href = href;
		document.head.appendChild( link );
	}

	function loadBatchForFamily( family ) {
		var idx = families.indexOf( family );
		if ( idx < 0 ) {
			loadBatch( 0 );
			return;
		}
		loadBatch( Math.floor( idx / batchSize ) * batchSize );
	}

	function loadAllBatches() {
		var i;
		for ( i = 0; i < families.length; i += batchSize ) {
			loadBatch( i );
		}
	}

	function fontFamilyCss( name ) {
		return '"' + name.replace( /"/g, '' ) + '", sans-serif';
	}

	function setFontFamilyImportant( el, family ) {
		if ( ! el ) {
			return;
		}
		el.style.setProperty( 'font-family', fontFamilyCss( family ), 'important' );
	}

	function whenFamilyReady( family, done ) {
		loadBatchForFamily( family );
		if ( ! document.fonts || ! document.fonts.load ) {
			window.setTimeout( done, 300 );
			return;
		}
		document.fonts.load( '400 18px ' + fontFamilyCss( family ) ).then( done ).catch( done );
	}

	function applySelectPreview( $select ) {
		var current = $select.val();

		if ( ! current ) {
			return;
		}

		whenFamilyReady( current, function () {
			setFontFamilyImportant( $select[ 0 ], current );

			$select.find( 'option' ).each( function () {
				var family = $( this ).val();
				if ( family ) {
					this.style.setProperty( 'font-family', fontFamilyCss( family ), 'important' );
				}
			} );
		} );
	}

	function bindSelect( $select ) {
		applySelectPreview( $select );

		$select.on( 'change', function () {
			applySelectPreview( $select );
		} );

		$select.on( 'mousedown focus', function () {
			loadAllBatches();
		} );
	}

	$( function () {
		$( '.brandify-lite-google-font-select' ).each( function () {
			bindSelect( $( this ) );
		} );

		window.setTimeout( loadAllBatches, 400 );
	} );
} )( jQuery );