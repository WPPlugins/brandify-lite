/**
 * Serialize menu editor DOM into hidden JSON field before form POST.
 *
 * @package Brandify_Lite
 */
/* global jQuery */
window.menuConfig = window.menuConfig || {};

function saveMenuConfiguration( includeMenuConfig ) {
	if ( ! includeMenuConfig ) {
		document.getElementById( 'brandify-lite-menu-config-data' ).value = '';
		return true;
	}

	var config = {};
	var $ = jQuery;

	$( '#brandify-lite-menu-list > .brandify-lite-menu-item' ).each( function ( index ) {
		var menuId = $( this ).data( 'menu-id' );
		var title = $( this ).find( '.brandify-lite-menu-title' ).first().text().trim();
		var isVisible = ! $( this ).hasClass( 'hidden' );

		config[ menuId ] = {
			order: index,
			visible: isVisible,
			title: title,
		};

		if ( window.menuConfig && window.menuConfig[ menuId ] && window.menuConfig[ menuId ].icon ) {
			config[ menuId ].icon = window.menuConfig[ menuId ].icon;
		}

		var roles = [];
		$( this )
			.find( '.brandify-lite-role-checkbox' )
			.each( function () {
				var $checkbox = $( this );
				if ( $checkbox.is( ':checked' ) && $checkbox.data( 'menu-id' ) === menuId ) {
					roles.push( $checkbox.val() );
				}
			} );
		if ( roles.length ) {
			config[ menuId ].roles = roles;
		}
	} );

	$( '.brandify-lite-submenu-item' ).each( function () {
		var parentId = $( this ).data( 'parent-id' );
		var submenuId = $( this ).data( 'submenu-id' );
		var configKey = parentId + '||' + submenuId;
		var title = $( this ).find( '.brandify-lite-submenu-title' ).first().text().trim();
		var isVisible = ! $( this ).hasClass( 'hidden' );
		var positionInParent = $( this ).parent().children( '.brandify-lite-submenu-item' ).index( this );

		config[ configKey ] = {
			order: positionInParent,
			visible: isVisible,
			title: title,
		};

		var roles = [];
		$( this )
			.find( '.brandify-lite-submenu-role-checkbox' )
			.each( function () {
				var $checkbox = $( this );
				if ( $checkbox.is( ':checked' ) && $checkbox.data( 'submenu-id' ) === submenuId ) {
					roles.push( $checkbox.val() );
				}
			} );
		if ( roles.length ) {
			config[ configKey ].roles = roles;
		}
	} );

	if ( ! Object.keys( config ).length ) {
		window.alert( 'No menu items found. Please refresh the page and try again.' );
		return false;
	}

	document.getElementById( 'brandify-lite-menu-config-data' ).value = JSON.stringify( config );
	return true;
}