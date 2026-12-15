<?php
/**
 * Brandify Lite bootstrap.
 *
 * @package Brandify_Lite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once BRANDIFY_LITE_PLUGIN_DIR . 'includes/class-brandify-loader.php';
require_once BRANDIFY_LITE_PLUGIN_DIR . 'includes/class-brandify-lite-google-fonts.php';
require_once BRANDIFY_LITE_PLUGIN_DIR . 'includes/modules/class-dark-mode.php';
require_once BRANDIFY_LITE_PLUGIN_DIR . 'includes/modules/class-white-labeling.php';
require_once BRANDIFY_LITE_PLUGIN_DIR . 'includes/admin/class-brandify-settings-white-label.php';
require_once BRANDIFY_LITE_PLUGIN_DIR . 'includes/modules/class-login-customizer.php';
require_once BRANDIFY_LITE_PLUGIN_DIR . 'includes/admin/class-brandify-settings-login.php';
require_once BRANDIFY_LITE_PLUGIN_DIR . 'includes/modules/class-menu-editor.php';
require_once BRANDIFY_LITE_PLUGIN_DIR . 'includes/admin/class-brandify-settings-menu.php';
require_once BRANDIFY_LITE_PLUGIN_DIR . 'includes/admin/class-brandify-lite-settings-registry.php';
require_once BRANDIFY_LITE_PLUGIN_DIR . 'includes/admin/class-brandify-settings-tools.php';
require_once BRANDIFY_LITE_PLUGIN_DIR . 'includes/admin/class-brandify-admin.php';
require_once BRANDIFY_LITE_PLUGIN_DIR . 'includes/admin/class-brandify-settings-dark-mode.php';

/**
 * Main plugin singleton.
 */
final class Brandify_Lite {

	/**
	 * Instance.
	 *
	 * @var Brandify_Lite|null
	 */
	private static $instance = null;

	/**
	 * Module loader.
	 *
	 * @var Brandify_Lite_Loader
	 */
	private $loader;

	/**
	 * Get instance.
	 */
	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Constructor.
	 */
	private function __construct() {
		$this->loader = new Brandify_Lite_Loader();
		$this->loader->register_module(
			'admin',
			function () {
				return new Brandify_Lite_Admin();
			}
		);
		$this->loader->register_module(
			'dark_mode',
			function () {
				return new Brandify_Lite_Dark_Mode();
			}
		);
		$this->loader->register_module(
			'dark_mode_settings',
			function () {
				return new Brandify_Lite_Settings_Dark_Mode();
			}
		);
		$this->loader->register_module(
			'white_label',
			function () {
				return new Brandify_Lite_White_Labeling();
			}
		);
		$this->loader->register_module(
			'login',
			function () {
				return new Brandify_Lite_Login_Customizer();
			}
		);
		$this->loader->register_module(
			'menu_editor',
			function () {
				return new Brandify_Lite_Menu_Editor();
			}
		);
		$this->loader->boot();
	}
}