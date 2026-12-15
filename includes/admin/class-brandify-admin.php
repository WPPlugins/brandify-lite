<?php
/**
 * Admin menu + asset enqueue (v2 compliance baseline).
 *
 * @package Brandify_Lite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Settings shell until v1 modules are ported.
 */
class Brandify_Lite_Admin {

	/**
	 * Dark mode settings UI.
	 *
	 * @var Brandify_Lite_Settings_Dark_Mode
	 */
	private $dark_mode_settings;

	/**
	 * @var Brandify_Lite_Settings_White_Label
	 */
	private $white_label_settings;

	/**
	 * @var Brandify_Lite_Settings_Login
	 */
	private $login_settings;

	/**
	 * @var Brandify_Lite_Settings_Menu
	 */
	private $menu_settings;

	/**
	 * @var Brandify_Lite_Settings_Registry
	 */
	private $settings_registry;

	/**
	 * @var Brandify_Lite_Settings_Tools
	 */
	private $settings_tools;

	/**
	 * Hook admin.
	 */
	public function init() {
		$this->settings_registry = new Brandify_Lite_Settings_Registry();
		$this->settings_registry->init();

		$this->settings_tools = new Brandify_Lite_Settings_Tools();
		$this->settings_tools->init();

		$this->dark_mode_settings = new Brandify_Lite_Settings_Dark_Mode();
		$this->dark_mode_settings->init();

		$this->white_label_settings = new Brandify_Lite_Settings_White_Label();
		$this->white_label_settings->init();

		$this->login_settings = new Brandify_Lite_Settings_Login();
		$this->login_settings->init();

		$this->menu_settings = new Brandify_Lite_Settings_Menu();
		$this->menu_settings->init();

		add_action( 'admin_menu', array( $this, 'register_menu' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_assets' ) );
	}

	/**
	 * Top-level settings page.
	 */
	public function register_menu() {
		add_menu_page(
			__( 'Brandify', 'brandify-lite' ),
			__( 'Brandify', 'brandify-lite' ),
			'manage_options',
			'brandify-lite',
			array( $this, 'render_dashboard' ),
			'dashicons-art',
			3
		);

		add_submenu_page(
			'brandify-lite',
			__( 'Dark Mode', 'brandify-lite' ),
			__( 'Dark Mode', 'brandify-lite' ),
			'manage_options',
			'brandify-lite-dark-mode',
			array( $this, 'render_dark_mode_settings' )
		);

		add_submenu_page(
			'brandify-lite',
			__( 'White Labeling', 'brandify-lite' ),
			__( 'White Labeling', 'brandify-lite' ),
			'manage_options',
			'brandify-lite-white-label',
			array( $this, 'render_white_label_settings' )
		);

		add_submenu_page(
			'brandify-lite',
			__( 'Login', 'brandify-lite' ),
			__( 'Login', 'brandify-lite' ),
			'manage_options',
			'brandify-lite-login',
			array( $this, 'render_login_settings' )
		);

		add_submenu_page(
			'brandify-lite',
			__( 'Menus', 'brandify-lite' ),
			__( 'Menus', 'brandify-lite' ),
			'manage_options',
			'brandify-lite-menus',
			array( $this, 'render_menu_settings' )
		);

		add_submenu_page(
			'brandify-lite',
			__( 'Tools', 'brandify-lite' ),
			__( 'Tools', 'brandify-lite' ),
			'manage_options',
			'brandify-lite-tools',
			array( $this, 'render_tools' )
		);
	}

	/**
	 * Enqueue admin CSS only on Brandify screens.
	 *
	 * @param string $hook_suffix Current admin page hook.
	 */
	public function enqueue_assets( $hook_suffix ) {
		if ( false === strpos( (string) $hook_suffix, 'brandify-lite' ) ) {
			return;
		}

		wp_enqueue_style(
			'brandify-lite-admin',
			BRANDIFY_LITE_PLUGIN_URL . 'assets/css/admin.css',
			array(),
			BRANDIFY_LITE_VERSION
		);
	}

	/**
	 * Scaffold dashboard — module ports tracked in docs/V1-PORT-MAP.md.
	 */
	public function render_dashboard() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		?>
		<div class="wrap brandify-lite-wrap">
			<h1><?php echo esc_html__( 'Brandify Lite', 'brandify-lite' ); ?></h1>
			<p><?php echo esc_html__( 'WebPress Agency admin branding kit (Lite). Dark mode, white label, login styling, menu editor, and settings tools are live.', 'brandify-lite' ); ?></p>
			<ul class="brandify-lite-status">
				<li><?php echo esc_html__( 'Tools — export / import JSON or reset all options (agency handoffs).', 'brandify-lite' ); ?></li>
				<li><?php echo esc_html__( 'Menus — Brandify → Menus (reorder, rename, hide, roles).', 'brandify-lite' ); ?></li>
				<li><?php echo esc_html__( 'White labeling — Brandify → White Labeling (colors, logo, footer).', 'brandify-lite' ); ?></li>
				<li><?php echo esc_html__( 'Dark mode — Brandify → Dark Mode, then toggle from the admin bar.', 'brandify-lite' ); ?></li>
				<li><?php echo esc_html__( 'Enqueue-only assets (no inline CSS in views).', 'brandify-lite' ); ?></li>
				<li><?php echo esc_html__( 'No Elementor admin builder in this zip (Pro lane).', 'brandify-lite' ); ?></li>
				<li><?php echo esc_html__( 'No custom login URL / security pack in this zip (Pro lane).', 'brandify-lite' ); ?></li>
			</ul>
		</div>
		<?php
	}

	/**
	 * Dark mode settings screen.
	 */
	public function render_dark_mode_settings() {
		$this->dark_mode_settings->render();
	}

	/**
	 * White label settings screen.
	 */
	public function render_white_label_settings() {
		$this->white_label_settings->render();
	}

	/**
	 * Login settings screen.
	 */
	public function render_login_settings() {
		$this->login_settings->render();
	}

	/**
	 * Menu editor screen.
	 */
	public function render_menu_settings() {
		$this->menu_settings->render();
	}

	/**
	 * Export / import / reset tools.
	 */
	public function render_tools() {
		$this->settings_tools->render();
	}
}