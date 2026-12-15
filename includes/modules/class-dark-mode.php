<?php
/**
 * Dark mode for wp-admin (Lite v2 — enqueue only).
 *
 * @package Brandify_Lite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Admin dark mode toggle, schedule, and per-user preference.
 */
class Brandify_Lite_Dark_Mode {

	/**
	 * Option name for module settings.
	 */
	const OPTION_KEY = 'brandify_lite_dark_mode';

	/**
	 * User meta for per-user override.
	 */
	const USER_META_KEY = 'brandify_lite_dark_mode';

	/**
	 * Module settings.
	 *
	 * @var array<string,mixed>
	 */
	private $settings = array();

	/**
	 * Register hooks.
	 */
	public function init() {
		$this->settings = $this->get_settings();

		add_action( 'wp_ajax_brandify_lite_toggle_dark_mode', array( $this, 'toggle_dark_mode_ajax' ) );
		add_action( 'wp_ajax_brandify_lite_save_dark_mode_preference', array( $this, 'save_preference_ajax' ) );

		if ( empty( $this->settings['enabled'] ) ) {
			return;
		}

		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_assets' ), 5 );
		add_action( 'admin_bar_menu', array( $this, 'add_admin_bar_toggle' ), 999 );
	}

	/**
	 * Default + stored settings.
	 *
	 * @return array<string,mixed>
	 */
	public function get_settings() {
		$defaults = array(
			'enabled'               => false,
			'auto_schedule'         => false,
			'schedule_start'        => '18:00',
			'schedule_end'          => '06:00',
			'use_system_preference' => false,
		);

		$stored = get_option( self::OPTION_KEY, array() );
		if ( ! is_array( $stored ) ) {
			$stored = array();
		}

		return array_merge( $defaults, $stored );
	}

	/**
	 * Sanitize settings before save.
	 *
	 * @param array<string,mixed> $input Raw input.
	 * @return array<string,mixed>
	 */
	public static function sanitize_settings( $input ) {
		if ( ! is_array( $input ) ) {
			return array();
		}

		$start = isset( $input['schedule_start'] ) ? sanitize_text_field( wp_unslash( $input['schedule_start'] ) ) : '18:00';
		$end   = isset( $input['schedule_end'] ) ? sanitize_text_field( wp_unslash( $input['schedule_end'] ) ) : '06:00';

		if ( ! preg_match( '/^\d{2}:\d{2}$/', $start ) ) {
			$start = '18:00';
		}
		if ( ! preg_match( '/^\d{2}:\d{2}$/', $end ) ) {
			$end = '06:00';
		}

		return array(
			'enabled'               => ! empty( $input['enabled'] ),
			'auto_schedule'         => ! empty( $input['auto_schedule'] ),
			'schedule_start'        => $start,
			'schedule_end'          => $end,
			'use_system_preference' => ! empty( $input['use_system_preference'] ),
		);
	}

	/**
	 * Enqueue dark mode styles/scripts (no admin_head echo).
	 *
	 * @param string $hook_suffix Current admin hook.
	 */
	public function enqueue_assets( $hook_suffix ) {
		unset( $hook_suffix );

		$active = $this->is_dark_mode_active();

		wp_register_script( 'brandify-lite-dark-mode-boot', '', array(), BRANDIFY_LITE_VERSION, false );
		wp_enqueue_script( 'brandify-lite-dark-mode-boot' );
		wp_add_inline_script(
			'brandify-lite-dark-mode-boot',
			$active ? 'document.documentElement.classList.add("brandify-dark-mode");' : '',
			'before'
		);

		wp_enqueue_style(
			'brandify-lite-dark-mode',
			BRANDIFY_LITE_PLUGIN_URL . 'assets/css/dark-mode.css',
			array(),
			BRANDIFY_LITE_VERSION
		);

		wp_enqueue_script(
			'brandify-lite-dark-mode',
			BRANDIFY_LITE_PLUGIN_URL . 'assets/js/dark-mode.js',
			array( 'jquery' ),
			BRANDIFY_LITE_VERSION,
			true
		);

		wp_localize_script(
			'brandify-lite-dark-mode',
			'brandifyLiteDarkMode',
			array(
				'ajaxurl'             => admin_url( 'admin-ajax.php' ),
				'nonce'               => wp_create_nonce( 'brandify_lite_admin' ),
				'enabled'             => $active,
				'autoSchedule'        => ! empty( $this->settings['auto_schedule'] ),
				'useSystemPreference' => ! empty( $this->settings['use_system_preference'] ),
				'scheduleStart'       => $this->settings['schedule_start'],
				'scheduleEnd'         => $this->settings['schedule_end'],
			)
		);
	}

	/**
	 * Admin bar toggle node.
	 *
	 * @param WP_Admin_Bar $wp_admin_bar Admin bar instance.
	 */
	public function add_admin_bar_toggle( $wp_admin_bar ) {
		if ( ! is_admin_bar_showing() ) {
			return;
		}

		$is_dark = $this->is_dark_mode_active();
		$icon    = $is_dark ? 'dashicons-lightbulb' : 'dashicons-admin-appearance';
		$label   = $is_dark ? __( 'Light Mode', 'brandify-lite' ) : __( 'Dark Mode', 'brandify-lite' );

		$title = sprintf(
			'<span class="ab-icon dashicons %1$s"></span><span class="ab-label">%2$s</span>',
			esc_attr( $icon ),
			esc_html( $label )
		);

		$wp_admin_bar->add_node(
			array(
				'id'    => 'brandify-lite-dark-mode-toggle',
				'title' => $title,
				'href'  => '#',
				'meta'  => array(
					'class' => 'brandify-lite-dark-mode-toggle',
					'title' => esc_attr__( 'Toggle Dark Mode', 'brandify-lite' ),
				),
			)
		);
	}

	/**
	 * Whether dark mode is active for the current user.
	 *
	 * @return bool
	 */
	private function is_dark_mode_active() {
		$user_id = get_current_user_id();
		if ( ! $user_id ) {
			return false;
		}

		if ( metadata_exists( 'user', $user_id, self::USER_META_KEY ) ) {
			return (bool) get_user_meta( $user_id, self::USER_META_KEY, true );
		}

		if ( ! empty( $this->settings['auto_schedule'] ) ) {
			return $this->is_in_scheduled_time();
		}

		if ( ! empty( $this->settings['use_system_preference'] ) ) {
			return false;
		}

		// Module enabled, no explicit user choice yet: default dark on (settings save = lights off).
		return true;
	}

	/**
	 * Scheduled dark hours.
	 *
	 * @return bool
	 */
	private function is_in_scheduled_time() {
		$start_time = $this->settings['schedule_start'] ?? '';
		$end_time   = $this->settings['schedule_end'] ?? '';
		if ( '' === $start_time || '' === $end_time ) {
			return false;
		}

		$current_time = current_time( 'H:i' );
		if ( $start_time > $end_time ) {
			return $current_time >= $start_time || $current_time <= $end_time;
		}

		return $current_time >= $start_time && $current_time <= $end_time;
	}

	/**
	 * Toggle dark mode for current user.
	 */
	public function toggle_dark_mode_ajax() {
		check_ajax_referer( 'brandify_lite_admin', 'nonce' );

		$user_id = get_current_user_id();
		if ( ! $user_id ) {
			wp_send_json_error( array( 'message' => __( 'Not signed in.', 'brandify-lite' ) ), 403 );
		}

		$currently_active = $this->is_dark_mode_active();
		$new_value        = ! $currently_active;

		update_user_meta( $user_id, self::USER_META_KEY, $new_value ? 1 : 0 );

		wp_send_json_success(
			array(
				'enabled' => $new_value,
				'message' => $new_value ? __( 'Dark mode enabled', 'brandify-lite' ) : __( 'Light mode enabled', 'brandify-lite' ),
			)
		);
	}

	/**
	 * Save explicit preference (system preference handler).
	 */
	public function save_preference_ajax() {
		check_ajax_referer( 'brandify_lite_admin', 'nonce' );

		$user_id = get_current_user_id();
		if ( ! $user_id ) {
			wp_send_json_error( array( 'message' => __( 'Not signed in.', 'brandify-lite' ) ), 403 );
		}

		$enabled = isset( $_POST['enabled'] ) ? filter_var( wp_unslash( $_POST['enabled'] ), FILTER_VALIDATE_BOOLEAN ) : false;

		update_user_meta( $user_id, self::USER_META_KEY, $enabled ? 1 : 0 );

		wp_send_json_success( array( 'message' => __( 'Preference saved', 'brandify-lite' ) ) );
	}
}