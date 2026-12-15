<?php
/**
 * Export / import / reset all Brandify Lite settings.
 *
 * @package Brandify_Lite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Tools screen + admin_post handlers.
 */
class Brandify_Lite_Settings_Tools {

	const NOTICE_TRANSIENT = 'brandify_lite_tools_admin_notice';

	/**
	 * Hook handlers.
	 */
	public function init() {
		add_action( 'admin_post_brandify_lite_export_settings', array( $this, 'handle_export' ) );
		add_action( 'admin_post_brandify_lite_import_settings', array( $this, 'handle_import' ) );
		add_action( 'admin_post_brandify_lite_reset_settings', array( $this, 'handle_reset' ) );
	}

	/**
	 * Download JSON export.
	 */
	public function handle_export() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Permission denied.', 'brandify-lite' ) );
		}

		check_admin_referer( 'brandify_lite_export_settings' );

		$bundle = Brandify_Lite_Settings_Registry::export_bundle();
		$json   = wp_json_encode( $bundle, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES );
		if ( false === $json ) {
			wp_die( esc_html__( 'Could not encode settings.', 'brandify-lite' ) );
		}

		$filename = 'brandify-lite-settings-' . gmdate( 'Y-m-d' ) . '.json';

		header( 'Content-Type: application/json; charset=utf-8' );
		header( 'Content-Disposition: attachment; filename="' . $filename . '"' );
		header( 'Content-Length: ' . strlen( $json ) );
		echo $json; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		exit;
	}

	/**
	 * Upload JSON import.
	 */
	public function handle_import() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Permission denied.', 'brandify-lite' ) );
		}

		check_admin_referer( 'brandify_lite_import_settings' );

		if ( empty( $_FILES['brandify_lite_import_file']['tmp_name'] ) ) {
			$this->set_admin_notice( 'import_missing' );
			wp_safe_redirect( admin_url( 'admin.php?page=brandify-lite-tools' ) );
			exit;
		}

		// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- file read.
		$raw = file_get_contents( wp_unslash( $_FILES['brandify_lite_import_file']['tmp_name'] ) );
		$bundle = json_decode( $raw, true );
		$result = Brandify_Lite_Settings_Registry::import_bundle( $bundle );

		if ( is_wp_error( $result ) ) {
			$this->set_admin_notice( 'import_error', $result->get_error_message() );
			wp_safe_redirect( admin_url( 'admin.php?page=brandify-lite-tools' ) );
			exit;
		}

		$this->set_admin_notice( 'import_success' );
		wp_safe_redirect( admin_url( 'admin.php?page=brandify-lite-tools' ) );
		exit;
	}

	/**
	 * Reset all module options.
	 */
	public function handle_reset() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Permission denied.', 'brandify-lite' ) );
		}

		check_admin_referer( 'brandify_lite_reset_settings' );

		Brandify_Lite_Settings_Registry::reset_all();

		$this->set_admin_notice( 'reset_done' );
		wp_safe_redirect( admin_url( 'admin.php?page=brandify-lite-tools' ) );
		exit;
	}

	/**
	 * Render Tools UI.
	 */
	public function render() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		$this->maybe_show_notices();
		?>
		<div class="wrap brandify-lite-wrap">
			<h1><?php echo esc_html__( 'Brandify Tools', 'brandify-lite' ); ?></h1>
			<p><?php echo esc_html__( 'Export, import, or reset all Brandify Lite settings (dark mode, white label, login, menus).', 'brandify-lite' ); ?></p>

			<div class="brandify-lite-tools-panels">
				<section class="brandify-lite-tools-panel">
					<h2><?php echo esc_html__( 'Export', 'brandify-lite' ); ?></h2>
					<p><?php echo esc_html__( 'Download a JSON file you can move between sites.', 'brandify-lite' ); ?></p>
					<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
						<?php wp_nonce_field( 'brandify_lite_export_settings' ); ?>
						<input type="hidden" name="action" value="brandify_lite_export_settings" />
						<?php submit_button( __( 'Download settings JSON', 'brandify-lite' ), 'secondary', 'submit', false ); ?>
					</form>
				</section>

				<section class="brandify-lite-tools-panel">
					<h2><?php echo esc_html__( 'Import', 'brandify-lite' ); ?></h2>
					<p><?php echo esc_html__( 'Upload a previously exported Brandify Lite JSON file. Options are sanitized per module.', 'brandify-lite' ); ?></p>
					<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" enctype="multipart/form-data">
						<?php wp_nonce_field( 'brandify_lite_import_settings' ); ?>
						<input type="hidden" name="action" value="brandify_lite_import_settings" />
						<input type="file" name="brandify_lite_import_file" accept=".json,application/json" required />
						<?php submit_button( __( 'Import settings', 'brandify-lite' ), 'primary', 'submit', false ); ?>
					</form>
				</section>

				<section class="brandify-lite-tools-panel">
					<h2><?php echo esc_html__( 'Reset', 'brandify-lite' ); ?></h2>
					<p><?php echo esc_html__( 'Deletes all Brandify Lite options. WordPress defaults apply until you save again.', 'brandify-lite' ); ?></p>
					<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" onsubmit="return confirm('<?php echo esc_js( __( 'Reset all Brandify Lite settings?', 'brandify-lite' ) ); ?>');">
						<?php wp_nonce_field( 'brandify_lite_reset_settings' ); ?>
						<input type="hidden" name="action" value="brandify_lite_reset_settings" />
						<?php submit_button( __( 'Reset all settings', 'brandify-lite' ), 'delete', 'submit', false ); ?>
					</form>
				</section>
			</div>

			<h2><?php echo esc_html__( 'Included options', 'brandify-lite' ); ?></h2>
			<ul class="brandify-lite-status">
				<?php foreach ( array_keys( Brandify_Lite_Settings_Registry::option_sanitizers() ) as $option_name ) : ?>
					<li><code><?php echo esc_html( $option_name ); ?></code></li>
				<?php endforeach; ?>
			</ul>
		</div>
		<?php
	}

	/**
	 * Store a one-shot admin notice (per user) after admin_post handlers.
	 *
	 * @param string $code    Notice code.
	 * @param string $message Optional detail (errors).
	 */
	private function set_admin_notice( $code, $message = '' ) {
		$user_id = get_current_user_id();
		if ( $user_id < 1 ) {
			return;
		}

		$payload = array(
			'code'    => sanitize_key( $code ),
			'message' => sanitize_text_field( (string) $message ),
		);

		set_transient( self::NOTICE_TRANSIENT . '_' . $user_id, $payload, 60 );
	}

	/**
	 * Admin notices for import/reset (transient flash, no query vars).
	 */
	private function maybe_show_notices() {
		$user_id = get_current_user_id();
		if ( $user_id < 1 ) {
			return;
		}

		$brandify_lite_tools_notice = get_transient( self::NOTICE_TRANSIENT . '_' . $user_id );
		if ( ! is_array( $brandify_lite_tools_notice ) || empty( $brandify_lite_tools_notice['code'] ) ) {
			return;
		}

		delete_transient( self::NOTICE_TRANSIENT . '_' . $user_id );

		$brandify_lite_notice_code = sanitize_key( (string) $brandify_lite_tools_notice['code'] );
		$brandify_lite_notice_message = isset( $brandify_lite_tools_notice['message'] ) ? (string) $brandify_lite_tools_notice['message'] : '';

		if ( 'import_success' === $brandify_lite_notice_code ) {
			echo '<div class="notice notice-success is-dismissible"><p>' . esc_html__( 'Settings imported.', 'brandify-lite' ) . '</p></div>';
			return;
		}

		if ( 'import_missing' === $brandify_lite_notice_code ) {
			echo '<div class="notice notice-error is-dismissible"><p>' . esc_html__( 'Choose a JSON file to import.', 'brandify-lite' ) . '</p></div>';
			return;
		}

		if ( 'import_error' === $brandify_lite_notice_code ) {
			echo '<div class="notice notice-error is-dismissible"><p>' . esc_html( $brandify_lite_notice_message ? $brandify_lite_notice_message : __( 'Import failed.', 'brandify-lite' ) ) . '</p></div>';
			return;
		}

		if ( 'reset_done' === $brandify_lite_notice_code ) {
			echo '<div class="notice notice-success is-dismissible"><p>' . esc_html__( 'All Brandify Lite settings were reset.', 'brandify-lite' ) . '</p></div>';
		}
	}
}