<?php
/**
 * Plugin Name: Brandify Lite
 * Plugin URI: https://webpress.agency/brandify
 * Description: WordPress admin white labeling, dark mode, login styling, and a safe menu editor. WebPress Agency wp.org submission scaffold (v2).
 * Version: 2.0.0-alpha.11
 * Requires at least: 6.6
 * Requires PHP: 7.4
 * Author: WebPress Agency
 * Author URI: https://webpress.agency
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: brandify-lite
 *
 * @package Brandify_Lite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'BRANDIFY_LITE_VERSION', '2.0.0-alpha.11' );
define( 'BRANDIFY_LITE_PLUGIN_FILE', __FILE__ );
define( 'BRANDIFY_LITE_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'BRANDIFY_LITE_PLUGIN_URL', plugin_dir_url( __FILE__ ) );

require_once BRANDIFY_LITE_PLUGIN_DIR . 'includes/class-brandify-lite.php';

/**
 * Admin notice when legacy Brandify v1 is active (both can run after Lite class prefixes).
 */
function brandify_lite_legacy_brandify_notice() {
	if ( ! is_admin() || ! current_user_can( 'activate_plugins' ) ) {
		return;
	}
	if ( ! defined( 'BRANDIFY_VERSION' ) ) {
		return;
	}
	echo '<div class="notice notice-warning"><p>';
	echo esc_html__( 'Brandify Lite and legacy Brandify are both active. For wp.org testing, deactivate the old Brandify plugin to avoid duplicate admin menus and dark mode toggles.', 'brandify-lite' );
	echo '</p></div>';
}
add_action( 'admin_notices', 'brandify_lite_legacy_brandify_notice' );

/**
 * Bootstrap Brandify Lite.
 */
function brandify_lite_init() {
	Brandify_Lite::instance();
}
add_action( 'plugins_loaded', 'brandify_lite_init', 5 );