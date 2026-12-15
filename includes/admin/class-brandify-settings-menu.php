<?php
/**
 * Menu editor settings screen.
 *
 * @package Brandify_Lite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Menus admin UI + form handling.
 */
class Brandify_Lite_Settings_Menu {

	/**
	 * Register hooks.
	 */
	public function init() {
		add_action( 'admin_init', array( $this, 'maybe_handle_post' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_assets' ) );
	}

	/**
	 * Save enable flag or menu JSON from POST.
	 */
	public function maybe_handle_post() {
		if ( ! is_admin() || ! current_user_can( 'manage_options' ) ) {
			return;
		}

		if ( isset( $_POST['brandify_lite_menu_reset'] ) ) {
			check_admin_referer( 'brandify_lite_menu_editor_reset', 'brandify_lite_reset_nonce' );
			$settings                = Brandify_Lite_Menu_Editor::get_settings();
			$settings['menu_config'] = array();
			update_option( Brandify_Lite_Menu_Editor::OPTION_KEY, $settings, false );
			wp_safe_redirect( admin_url( 'admin.php?page=brandify-lite-menus&brandify_lite_reset=1' ) );
			exit;
		}

		if ( empty( $_POST['brandify_lite_menu_editor_submit'] ) ) {
			return;
		}

		check_admin_referer( 'brandify_lite_menu_editor_save', 'brandify_lite_menu_nonce' );

		$settings = Brandify_Lite_Menu_Editor::get_settings();
		$settings['enabled'] = ! empty( $_POST['option_value']['enabled'] );

		if ( isset( $_POST['brandify_lite_menu_config_data'] ) && '' !== $_POST['brandify_lite_menu_config_data'] ) {
			// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- decoded then sanitized.
			$raw = wp_unslash( $_POST['brandify_lite_menu_config_data'] );
			$config = json_decode( $raw, true );
			if ( JSON_ERROR_NONE === json_last_error() && is_array( $config ) ) {
				$settings['menu_config'] = Brandify_Lite_Menu_Editor::sanitize_menu_config( $config );
			}
		}

		update_option( Brandify_Lite_Menu_Editor::OPTION_KEY, $settings, false );

		add_action(
			'admin_notices',
			static function () {
				echo '<div class="notice notice-success is-dismissible"><p>' . esc_html__( 'Menu settings saved.', 'brandify-lite' ) . '</p></div>';
			}
		);
	}

	/**
	 * @param string $hook_suffix Hook suffix.
	 */
	public function enqueue_assets( $hook_suffix ) {
		$screen  = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
		$on_page = false !== strpos( (string) $hook_suffix, 'brandify-lite-menus' );
		if ( $screen && isset( $screen->id ) ) {
			$on_page = $on_page || ( false !== strpos( $screen->id, 'brandify-lite-menus' ) );
		}
		if ( ! $on_page ) {
			return;
		}

		wp_enqueue_style( 'dashicons' );

		wp_enqueue_script( 'jquery-ui-core' );
		wp_enqueue_script( 'jquery-ui-mouse' );
		wp_enqueue_script( 'jquery-ui-sortable' );

		wp_enqueue_style(
			'brandify-lite-menu-editor-css',
			BRANDIFY_LITE_PLUGIN_URL . 'assets/css/menu-editor.css',
			array( 'brandify-lite-admin' ),
			BRANDIFY_LITE_VERSION
		);

		wp_enqueue_script(
			'brandify-lite-menu-editor-form',
			BRANDIFY_LITE_PLUGIN_URL . 'assets/js/menu-editor-form.js',
			array( 'jquery' ),
			BRANDIFY_LITE_VERSION,
			true
		);

		wp_enqueue_script(
			'brandify-lite-menu-editor',
			BRANDIFY_LITE_PLUGIN_URL . 'assets/js/menu-editor.js',
			array( 'jquery', 'jquery-ui-sortable', 'brandify-lite-menu-editor-form' ),
			BRANDIFY_LITE_VERSION,
			true
		);

		wp_localize_script(
			'brandify-lite-menu-editor',
			'brandifyLiteMenuEditor',
			array(
				'ajaxurl' => admin_url( 'admin-ajax.php' ),
				'nonce'   => wp_create_nonce( 'brandify_lite_menu_editor' ),
			)
		);
	}

	/**
	 * Render screen.
	 */
	public function render() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- notice only.
		if ( isset( $_GET['brandify_lite_reset'] ) && '1' === sanitize_text_field( wp_unslash( $_GET['brandify_lite_reset'] ) ) ) {
			add_action(
				'admin_notices',
				static function () {
					echo '<div class="notice notice-success is-dismissible"><p>' . esc_html__( 'Menu configuration reset to defaults.', 'brandify-lite' ) . '</p></div>';
				}
			);
		}

		$brandify_lite_menu_settings = Brandify_Lite_Menu_Editor::get_settings();
		$brandify_lite_menu_config   = $brandify_lite_menu_settings['menu_config'] ?? array();

		require BRANDIFY_LITE_PLUGIN_DIR . 'includes/admin/views/menu-editor.php';
		require BRANDIFY_LITE_PLUGIN_DIR . 'includes/admin/views/menu-editor-icon-modal.php';
	}
}