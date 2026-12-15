<?php
/**
 * Central Settings API registration + bundle export/import.
 *
 * @package Brandify_Lite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * All Lite options in one place (wp.org friendly).
 */
class Brandify_Lite_Settings_Registry {

	const EXPORT_SCHEMA = 'brandify-lite-settings';
	const EXPORT_VERSION  = '2.0.0';

	/**
	 * @return array<string,string> option_name => sanitize callable class::method
	 */
	public static function option_sanitizers() {
		return array(
			Brandify_Lite_Dark_Mode::OPTION_KEY       => array( 'Brandify_Lite_Dark_Mode', 'sanitize_settings' ),
			Brandify_Lite_White_Labeling::OPTION_KEY  => array( 'Brandify_Lite_White_Labeling', 'sanitize_settings' ),
			Brandify_Lite_Login_Customizer::OPTION_KEY => array( 'Brandify_Lite_Login_Customizer', 'sanitize_settings' ),
			Brandify_Lite_Menu_Editor::OPTION_KEY     => array( 'Brandify_Lite_Menu_Editor', 'sanitize_option_bundle' ),
		);
	}

	/**
	 * @return array<string,string> Settings API group slug by option name.
	 */
	public static function option_groups() {
		return array(
			Brandify_Lite_Dark_Mode::OPTION_KEY        => 'brandify_lite_dark_mode_group',
			Brandify_Lite_White_Labeling::OPTION_KEY     => 'brandify_lite_white_label_group',
			Brandify_Lite_Login_Customizer::OPTION_KEY   => 'brandify_lite_login_group',
			Brandify_Lite_Menu_Editor::OPTION_KEY      => 'brandify_lite_menu_group',
		);
	}

	/**
	 * Register every Lite option with Settings API.
	 */
	public function init() {
		add_action( 'admin_init', array( $this, 'register_settings' ) );
	}

	/**
	 * Register options + sanitizers.
	 */
	public function register_settings() {
		foreach ( self::option_sanitizers() as $option_name => $callback ) {
			$groups = self::option_groups();
			$group  = isset( $groups[ $option_name ] ) ? $groups[ $option_name ] : 'brandify_lite_options_group';

			register_setting(
				$group,
				$option_name,
				array(
					'type'              => 'array',
					'sanitize_callback' => $callback,
					'default'           => array(),
				)
			);
		}
	}

	/**
	 * Exportable bundle for Tools screen.
	 *
	 * @return array<string,mixed>
	 */
	public static function export_bundle() {
		$options = array();
		foreach ( array_keys( self::option_sanitizers() ) as $option_name ) {
			$value = get_option( $option_name, array() );
			$options[ $option_name ] = is_array( $value ) ? $value : array();
		}

		return array(
			'schema'   => self::EXPORT_SCHEMA,
			'version'  => self::EXPORT_VERSION,
			'exported' => gmdate( 'c' ),
			'options'  => $options,
		);
	}

	/**
	 * Import bundle with per-module sanitization.
	 *
	 * @param array<string,mixed> $bundle Parsed JSON.
	 * @return true|WP_Error
	 */
	public static function import_bundle( $bundle ) {
		if ( ! is_array( $bundle ) ) {
			return new WP_Error( 'invalid', __( 'Invalid settings file.', 'brandify-lite' ) );
		}

		if ( empty( $bundle['schema'] ) || self::EXPORT_SCHEMA !== $bundle['schema'] ) {
			return new WP_Error( 'schema', __( 'Unrecognized settings file format.', 'brandify-lite' ) );
		}

		if ( empty( $bundle['options'] ) || ! is_array( $bundle['options'] ) ) {
			return new WP_Error( 'empty', __( 'No options found in file.', 'brandify-lite' ) );
		}

		$sanitizers = self::option_sanitizers();
		$allowed    = array_keys( $sanitizers );

		foreach ( $bundle['options'] as $option_name => $raw ) {
			if ( ! in_array( $option_name, $allowed, true ) ) {
				continue;
			}
			if ( ! is_array( $raw ) ) {
				continue;
			}
			$callback = $sanitizers[ $option_name ];
			if ( ! is_callable( $callback ) ) {
				continue;
			}
			$clean = call_user_func( $callback, $raw );
			if ( ! is_array( $clean ) ) {
				continue;
			}
			update_option( $option_name, $clean, false );
		}

		return true;
	}

	/**
	 * Delete all Lite options (module defaults apply on next read).
	 */
	public static function reset_all() {
		foreach ( array_keys( self::option_sanitizers() ) as $option_name ) {
			delete_option( $option_name );
		}
	}
}