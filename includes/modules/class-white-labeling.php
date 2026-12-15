<?php
/**
 * White labeling (Lite) — logos, colors, footer, fonts.
 *
 * @package Brandify_Lite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once BRANDIFY_LITE_PLUGIN_DIR . 'includes/class-brandify-lite-colors.php';

/**
 * Admin white label styling via wp_enqueue_style + inline CSS only.
 */
class Brandify_Lite_White_Labeling {

	const OPTION_KEY = 'brandify_lite_white_label';

	/**
	 * @var array<string,mixed>
	 */
	private $settings = array();

	/**
	 * Register hooks.
	 */
	public function init() {
		$this->settings = $this->get_settings();

		if ( empty( $this->settings['enabled'] ) ) {
			return;
		}

		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_admin_styles' ), 20 );
		add_action( 'login_enqueue_scripts', array( $this, 'enqueue_login_styles' ), 20 );
		add_filter( 'admin_footer_text', array( $this, 'filter_admin_footer' ) );
		add_filter( 'login_headerurl', array( $this, 'filter_login_url' ) );
		add_filter( 'login_headertext', array( $this, 'filter_login_title' ) );

		if ( ! empty( $this->settings['remove_wp_logo'] ) && empty( $this->settings['admin_logo'] ) ) {
			add_action( 'admin_bar_menu', array( $this, 'remove_wp_logo' ), 999 );
		}

		if ( ! empty( $this->settings['background_color'] ) ) {
			add_filter( 'admin_body_class', array( $this, 'add_admin_body_class' ) );
		}
	}

	/**
	 * Body class for content background color.
	 *
	 * @param string $classes Space-separated classes.
	 */
	public function add_admin_body_class( $classes ) {
		return $classes . ' brandify-lite-admin-bg';
	}

	/**
	 * @return array<string,mixed>
	 */
	public function get_settings() {
		$defaults = array(
			'enabled'          => false,
			'primary_color'    => '#2271b1',
			'admin_logo'       => '',
			'admin_footer_text'=> '',
			'remove_wp_logo'   => false,
			'font_stack'       => 'default',
			'use_google_fonts' => false,
			'google_font'      => 'Inter',
			'background_color' => '',
		);

		$stored = get_option( self::OPTION_KEY, array() );
		if ( ! is_array( $stored ) ) {
			$stored = array();
		}

		return array_merge( $defaults, $stored );
	}

	/**
	 * Curated web fonts (no API key).
	 *
	 * @return array<string,string>
	 */
	public static function allowed_google_fonts() {
		return Brandify_Lite_Google_Fonts::catalog();
	}

	/**
	 * System font stacks (no remote).
	 *
	 * @return array<string,string>
	 */
	public static function font_stacks() {
		return array(
			'default'  => '',
			'system'   => '-apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Oxygen-Sans, Ubuntu, Cantarell, "Helvetica Neue", sans-serif',
			'serif'    => 'Georgia, "Times New Roman", Times, serif',
			'mono'     => 'ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace',
		);
	}

	/**
	 * @param array<string,mixed> $input Raw option.
	 * @return array<string,mixed>
	 */
	public static function sanitize_settings( $input ) {
		if ( ! is_array( $input ) ) {
			return array();
		}

		$fonts = self::allowed_google_fonts();
		$font  = isset( $input['google_font'] ) ? sanitize_text_field( wp_unslash( $input['google_font'] ) ) : 'Inter';
		if ( ! isset( $fonts[ $font ] ) ) {
			$font = 'Inter';
		}

		$stack = isset( $input['font_stack'] ) ? sanitize_key( wp_unslash( $input['font_stack'] ) ) : 'default';
		if ( ! isset( self::font_stacks()[ $stack ] ) ) {
			$stack = 'default';
		}

		$primary = isset( $input['primary_color'] ) ? sanitize_hex_color( wp_unslash( $input['primary_color'] ) ) : '';
		$bg      = isset( $input['background_color'] ) ? sanitize_hex_color( wp_unslash( $input['background_color'] ) ) : '';

		return array(
			'enabled'           => ! empty( $input['enabled'] ),
			'primary_color'     => $primary ? $primary : '#2271b1',
			'admin_logo'        => isset( $input['admin_logo'] ) ? esc_url_raw( wp_unslash( $input['admin_logo'] ) ) : '',
			'admin_footer_text' => isset( $input['admin_footer_text'] ) ? wp_kses_post( wp_unslash( $input['admin_footer_text'] ) ) : '',
			'remove_wp_logo'    => ! empty( $input['remove_wp_logo'] ),
			'font_stack'        => $stack,
			'use_google_fonts'  => ! empty( $input['use_google_fonts'] ),
			'google_font'       => $font,
			'background_color'  => $bg ? $bg : '',
		);
	}

	/**
	 * Admin styles.
	 */
	public function enqueue_admin_styles() {
		$this->enqueue_branding_assets( 'brandify-lite-white-label-admin' );
	}

	/**
	 * Login screen (logo color only in Lite).
	 */
	public function enqueue_login_styles() {
		$this->enqueue_branding_assets( 'brandify-lite-white-label-login' );
	}

	/**
	 * @param string $handle Style handle.
	 */
	private function enqueue_branding_assets( $handle ) {
		if ( ! empty( $this->settings['use_google_fonts'] ) && ! empty( $this->settings['google_font'] ) ) {
			$font_url = Brandify_Lite_Google_Fonts::stylesheet_url( $this->settings['google_font'] );
			if ( $font_url ) {
				wp_enqueue_style( 'brandify-lite-google-fonts', $font_url, array(), BRANDIFY_LITE_VERSION );
			}
		}

		wp_enqueue_style(
			$handle,
			BRANDIFY_LITE_PLUGIN_URL . 'assets/css/white-label.css',
			array(),
			BRANDIFY_LITE_VERSION
		);

		$css = $this->build_css();
		if ( '' !== $css ) {
			wp_add_inline_style( $handle, $css );
		}
	}

	/**
	 * Build sanitized inline CSS.
	 */
	private function build_css() {
		$css = '';

		$font_family = '';
		if ( ! empty( $this->settings['use_google_fonts'] ) && ! empty( $this->settings['google_font'] ) ) {
			$font_family = "'" . esc_attr( $this->settings['google_font'] ) . "', sans-serif";
		} elseif ( ! empty( $this->settings['font_stack'] ) && 'default' !== $this->settings['font_stack'] ) {
			$stacks = self::font_stacks();
			$font_family = $stacks[ $this->settings['font_stack'] ] ?? '';
		}

		if ( '' !== $font_family ) {
			$css .= 'body,#wpadminbar,#adminmenu,.wrap,input,textarea,select:not(.brandify-lite-google-font-select),button{font-family:' . $font_family . ' !important;}';
		}

		if ( ! empty( $this->settings['background_color'] ) ) {
			$bg = esc_attr( $this->settings['background_color'] );
			$css .= 'body.brandify-lite-admin-bg #wpcontent,body.brandify-lite-admin-bg #wpbody-content{background:' . $bg . ' !important;}';
		}

		$primary = $this->settings['primary_color'] ?? '';
		if ( $primary && sanitize_hex_color( $primary ) ) {
			$primary       = sanitize_hex_color( $primary );
			$primary_light = Brandify_Lite_Colors::lighten( $primary, 10 );
			$primary_dark  = Brandify_Lite_Colors::darken( $primary, 15 );
			$primary_hover = Brandify_Lite_Colors::darken( $primary, 10 );
			$contrast      = esc_attr( Brandify_Lite_Colors::contrast_text( $primary ) );
			$rgb           = Brandify_Lite_Colors::hex_to_rgb( $primary );

			$css .= ':root{--brandify-primary:' . esc_attr( $primary ) . ';--brandify-primary-light:' . esc_attr( $primary_light ) . ';--brandify-primary-dark:' . esc_attr( $primary_dark ) . ';--brandify-primary-hover:' . esc_attr( $primary_hover ) . ';--brandify-primary-rgb:' . (int) $rgb['r'] . ',' . (int) $rgb['g'] . ',' . (int) $rgb['b'] . ';}';
			$css .= '#wpadminbar,#adminmenu,#adminmenu .wp-submenu,#adminmenuback,#adminmenuwrap{background:var(--brandify-primary)!important;}';
			$css .= '#adminmenu .wp-has-current-submenu a.wp-has-current-submenu,#adminmenu li.current a.menu-top{background:var(--brandify-primary-dark)!important;}';
			$css .= '.wp-core-ui .button-primary{background:var(--brandify-primary)!important;border-color:var(--brandify-primary-dark)!important;color:' . $contrast . '!important;text-shadow:none!important;}';
			$css .= '.wp-core-ui .button-primary:hover,.wp-core-ui .button-primary:focus{background:var(--brandify-primary-hover)!important;color:' . $contrast . '!important;}';
		}

		if ( ! empty( $this->settings['admin_logo'] ) ) {
			$logo = esc_url( $this->settings['admin_logo'] );
			$css .= '#wpadminbar #wp-admin-bar-wp-logo>.ab-item .ab-icon:before{content:""!important;background-image:url("' . $logo . '")!important;background-size:contain!important;background-repeat:no-repeat!important;background-position:center!important;width:20px!important;height:20px!important;display:inline-block!important;}';
		}

		return $css;
	}

	/**
	 * @param string $text Default footer.
	 */
	public function filter_admin_footer( $text ) {
		if ( ! empty( $this->settings['admin_footer_text'] ) ) {
			return wp_kses_post( $this->settings['admin_footer_text'] );
		}
		return $text;
	}

	/**
	 * @param string $url Login logo link.
	 */
	public function filter_login_url( $url ) {
		return home_url( '/' );
	}

	/**
	 * @param string $title Login logo title.
	 */
	public function filter_login_title( $title ) {
		return get_bloginfo( 'name' );
	}

	/**
	 * @param WP_Admin_Bar $wp_admin_bar Admin bar.
	 */
	public function remove_wp_logo( $wp_admin_bar ) {
		$wp_admin_bar->remove_node( 'wp-logo' );
	}
}