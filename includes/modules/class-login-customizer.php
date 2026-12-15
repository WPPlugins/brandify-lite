<?php
/**
 * Login page styling (visual only — no custom login slug).
 *
 * @package Brandify_Lite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * wp-login.php branding via enqueued CSS.
 */
class Brandify_Lite_Login_Customizer {

	const OPTION_KEY = 'brandify_lite_login';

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

		add_action( 'login_enqueue_scripts', array( $this, 'enqueue_login_styles' ), 20 );
		add_filter( 'login_headerurl', array( $this, 'filter_login_url' ) );
		add_filter( 'login_headertext', array( $this, 'filter_login_title' ) );
	}

	/**
	 * @return array<string,mixed>
	 */
	public function get_settings() {
		$defaults = array(
			'enabled'            => false,
			'logo'               => '',
			'logo_url'           => '',
			'logo_title'         => '',
			'primary_color'      => '#2271b1',
			'background_color'   => '#f0f0f1',
			'background_image'   => '',
			'use_google_fonts'   => false,
			'google_font'        => 'Inter',
			'font_stack'         => 'default',
			'form_border_radius' => 4,
			'form_shadow'        => 'medium',
			'hide_lost_password' => false,
			'hide_back_to_site'  => false,
		);

		$stored = get_option( self::OPTION_KEY, array() );
		if ( ! is_array( $stored ) ) {
			$stored = array();
		}

		return array_merge( $defaults, $stored );
	}

	/**
	 * @param array<string,mixed> $input Raw option.
	 * @return array<string,mixed>
	 */
	public static function sanitize_settings( $input ) {
		if ( ! is_array( $input ) ) {
			return array();
		}

		$fonts = Brandify_Lite_White_Labeling::allowed_google_fonts();
		$font  = isset( $input['google_font'] ) ? sanitize_text_field( wp_unslash( $input['google_font'] ) ) : 'Inter';
		if ( ! isset( $fonts[ $font ] ) ) {
			$font = 'Inter';
		}

		$stack = isset( $input['font_stack'] ) ? sanitize_key( wp_unslash( $input['font_stack'] ) ) : 'default';
		if ( ! isset( Brandify_Lite_White_Labeling::font_stacks()[ $stack ] ) ) {
			$stack = 'default';
		}

		$shadow = isset( $input['form_shadow'] ) ? sanitize_key( wp_unslash( $input['form_shadow'] ) ) : 'medium';
		if ( ! in_array( $shadow, array( 'none', 'small', 'medium', 'large' ), true ) ) {
			$shadow = 'medium';
		}

		$radius = isset( $input['form_border_radius'] ) ? absint( $input['form_border_radius'] ) : 4;
		$radius = min( 24, max( 0, $radius ) );

		$primary = isset( $input['primary_color'] ) ? sanitize_hex_color( wp_unslash( $input['primary_color'] ) ) : '';
		$bg      = isset( $input['background_color'] ) ? sanitize_hex_color( wp_unslash( $input['background_color'] ) ) : '';

		return array(
			'enabled'            => ! empty( $input['enabled'] ),
			'logo'               => isset( $input['logo'] ) ? esc_url_raw( wp_unslash( $input['logo'] ) ) : '',
			'logo_url'           => isset( $input['logo_url'] ) ? esc_url_raw( wp_unslash( $input['logo_url'] ) ) : '',
			'logo_title'         => isset( $input['logo_title'] ) ? sanitize_text_field( wp_unslash( $input['logo_title'] ) ) : '',
			'primary_color'      => $primary ? $primary : '#2271b1',
			'background_color'   => $bg ? $bg : '#f0f0f1',
			'background_image'   => isset( $input['background_image'] ) ? esc_url_raw( wp_unslash( $input['background_image'] ) ) : '',
			'use_google_fonts'   => ! empty( $input['use_google_fonts'] ),
			'google_font'        => $font,
			'font_stack'         => $stack,
			'form_border_radius' => $radius,
			'form_shadow'        => $shadow,
			'hide_lost_password' => ! empty( $input['hide_lost_password'] ),
			'hide_back_to_site'  => ! empty( $input['hide_back_to_site'] ),
		);
	}

	/**
	 * Login screen assets.
	 */
	public function enqueue_login_styles() {
		if ( ! empty( $this->settings['use_google_fonts'] ) && ! empty( $this->settings['google_font'] ) ) {
			$font_url = Brandify_Lite_Google_Fonts::stylesheet_url( $this->settings['google_font'] );
			if ( $font_url ) {
				wp_enqueue_style(
					'brandify-lite-login-google-fonts',
					$font_url,
					array(),
					BRANDIFY_LITE_VERSION
				);
			}
		}

		wp_enqueue_style(
			'brandify-lite-login',
			BRANDIFY_LITE_PLUGIN_URL . 'assets/css/login.css',
			array(),
			BRANDIFY_LITE_VERSION
		);

		$css = $this->build_css();
		if ( '' !== $css ) {
			wp_add_inline_style( 'brandify-lite-login', $css );
		}
	}

	/**
	 * Generate login CSS.
	 */
	private function build_css() {
		$css = '';

		$font_family = '';
		if ( ! empty( $this->settings['use_google_fonts'] ) && ! empty( $this->settings['google_font'] ) ) {
			$font_family = "'" . esc_attr( $this->settings['google_font'] ) . "', sans-serif";
		} elseif ( ! empty( $this->settings['font_stack'] ) && 'default' !== $this->settings['font_stack'] ) {
			$stacks      = Brandify_Lite_White_Labeling::font_stacks();
			$font_family = $stacks[ $this->settings['font_stack'] ] ?? '';
		}

		if ( '' !== $font_family ) {
			$css .= 'body.login,.login form,.login label,.login input{font-family:' . $font_family . ' !important;}';
		}

		if ( ! empty( $this->settings['background_image'] ) ) {
			$img = esc_url( $this->settings['background_image'] );
			$css .= 'body.login{background-image:url("' . $img . '") !important;background-size:cover !important;background-position:center !important;background-repeat:no-repeat !important;}';
		} elseif ( ! empty( $this->settings['background_color'] ) ) {
			$bg = esc_attr( $this->settings['background_color'] );
			$css .= 'body.login{background:' . $bg . ' !important;}';
		}

		$primary = sanitize_hex_color( $this->settings['primary_color'] ?? '' );
		if ( $primary ) {
			$light    = Brandify_Lite_Colors::lighten( $primary, 10 );
			$dark     = Brandify_Lite_Colors::darken( $primary, 15 );
			$hover    = Brandify_Lite_Colors::darken( $primary, 10 );
			$contrast = esc_attr( Brandify_Lite_Colors::contrast_text( $primary ) );

			$css .= ':root{--brandify-login-primary:' . esc_attr( $primary ) . ';--brandify-login-primary-dark:' . esc_attr( $dark ) . ';--brandify-login-primary-hover:' . esc_attr( $hover ) . ';--brandify-login-primary-light:' . esc_attr( $light ) . ';}';
			$css .= '.wp-core-ui .button-primary{background:var(--brandify-login-primary) !important;border-color:var(--brandify-login-primary-dark) !important;color:' . $contrast . ' !important;text-shadow:none !important;}';
			$css .= '.wp-core-ui .button-primary:hover,.wp-core-ui .button-primary:focus{background:var(--brandify-login-primary-hover) !important;}';
			$css .= '.login a,.login #backtoblog a,.login #nav a{color:var(--brandify-login-primary) !important;}';
			$css .= 'input[type=text]:focus,input[type=password]:focus,input[type=email]:focus{border-color:var(--brandify-login-primary) !important;box-shadow:0 0 0 1px var(--brandify-login-primary) !important;}';

			$rgb         = Brandify_Lite_Colors::hex_to_rgb( $primary );
			$brightness  = ( $rgb['r'] * 299 + $rgb['g'] * 587 + $rgb['b'] * 114 ) / 1000;
			$form_bg     = $brightness < 128 ? '#fafafa' : '#2a2a2a';
			$form_text   = $brightness < 128 ? '#333333' : '#ffffff';
			$form_bg_esc = esc_attr( $form_bg );
			$form_tx_esc = esc_attr( $form_text );

			$shadows = array(
				'none'   => 'none',
				'small'  => '0 2px 5px rgba(0,0,0,0.1)',
				'medium' => '0 4px 10px rgba(0,0,0,0.2)',
				'large'  => '0 8px 20px rgba(0,0,0,0.3)',
			);
			$shadow_key = $this->settings['form_shadow'] ?? 'medium';
			$shadow     = $shadows[ $shadow_key ] ?? $shadows['medium'];

			$radius = absint( $this->settings['form_border_radius'] ?? 4 );
			$css   .= '#loginform,#registerform,#lostpasswordform{background:' . $form_bg_esc . ' !important;color:' . $form_tx_esc . ' !important;box-shadow:' . $shadow . ' !important;border-radius:' . $radius . 'px !important;}';
			$css   .= '#loginform label,#registerform label,#lostpasswordform label{color:' . $form_tx_esc . ' !important;}';
			if ( $radius > 0 ) {
				$inner = max( 0, (int) floor( $radius / 2 ) );
				$css  .= '#loginform input,#registerform input,#lostpasswordform input{border-radius:' . $inner . 'px !important;}';
			}
		}

		if ( ! empty( $this->settings['logo'] ) ) {
			$logo = esc_url( $this->settings['logo'] );
			$css .= '#login h1 a{background-image:url("' . $logo . '") !important;background-size:contain !important;width:100% !important;height:100px !important;}';
		}

		if ( ! empty( $this->settings['hide_lost_password'] ) ) {
			$css .= '#nav{display:none !important;}';
		}
		if ( ! empty( $this->settings['hide_back_to_site'] ) ) {
			$css .= '#backtoblog{display:none !important;}';
		}

		return $css;
	}

	/**
	 * @param string $url Default login logo URL.
	 */
	public function filter_login_url( $url ) {
		if ( ! empty( $this->settings['logo_url'] ) ) {
			return esc_url( $this->settings['logo_url'] );
		}
		return home_url( '/' );
	}

	/**
	 * @param string $title Default login logo title.
	 */
	public function filter_login_title( $title ) {
		if ( ! empty( $this->settings['logo_title'] ) ) {
			return esc_attr( $this->settings['logo_title'] );
		}
		return get_bloginfo( 'name' );
	}
}