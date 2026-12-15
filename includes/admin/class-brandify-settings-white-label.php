<?php
/**
 * White label settings screen.
 *
 * @package Brandify_Lite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * White labeling options.
 */
class Brandify_Lite_Settings_White_Label {

	/**
	 * Register option.
	 */
	public function init() {
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_settings_assets' ) );
	}

	/**
	 * @param string $hook_suffix Hook suffix.
	 */
	public function enqueue_settings_assets( $hook_suffix ) {
		$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
		$on_page = false !== strpos( (string) $hook_suffix, 'brandify-lite-white-label' );
		if ( $screen && isset( $screen->id ) ) {
			$on_page = $on_page || ( false !== strpos( $screen->id, 'brandify-lite-white-label' ) );
		}
		if ( ! $on_page ) {
			return;
		}

		wp_enqueue_style( 'wp-color-picker' );
		wp_enqueue_script( 'wp-color-picker' );
		wp_enqueue_media();

		Brandify_Lite_Google_Fonts::enqueue_admin_preview();

		wp_enqueue_script(
			'brandify-lite-white-label-admin',
			BRANDIFY_LITE_PLUGIN_URL . 'assets/js/white-label-admin.js',
			array( 'jquery', 'wp-color-picker', 'brandify-lite-google-fonts-admin' ),
			BRANDIFY_LITE_VERSION,
			true
		);

		wp_localize_script(
			'brandify-lite-white-label-admin',
			'brandifyLiteWhiteLabel',
			array(
				'i18nChooseLogo' => __( 'Choose admin bar logo', 'brandify-lite' ),
				'i18nUseLogo'    => __( 'Use this image', 'brandify-lite' ),
			)
		);
	}

	/**
	 * Render settings form.
	 */
	public function render() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		$brandify_lite_wl = ( new Brandify_Lite_White_Labeling() )->get_settings();
		$font_stacks      = Brandify_Lite_White_Labeling::font_stacks();
		$option_key       = Brandify_Lite_White_Labeling::OPTION_KEY;
		?>
		<div class="wrap brandify-lite-wrap">
			<h1><?php echo esc_html__( 'White Labeling', 'brandify-lite' ); ?></h1>

			<form method="post" action="options.php">
				<?php settings_fields( 'brandify_lite_white_label_group' ); ?>

				<table class="form-table" role="presentation">
					<tr>
						<th scope="row"><?php echo esc_html__( 'Enable', 'brandify-lite' ); ?></th>
						<td>
							<label for="brandify_lite_wl_enabled">
								<input type="checkbox" id="brandify_lite_wl_enabled" name="<?php echo esc_attr( $option_key ); ?>[enabled]" value="1" <?php checked( ! empty( $brandify_lite_wl['enabled'] ) ); ?> />
								<?php echo esc_html__( 'Apply white label styles in wp-admin', 'brandify-lite' ); ?>
							</label>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="brandify_lite_wl_primary"><?php echo esc_html__( 'Primary color', 'brandify-lite' ); ?></label></th>
						<td>
							<input type="text" class="brandify-lite-color-field" id="brandify_lite_wl_primary" name="<?php echo esc_attr( $option_key ); ?>[primary_color]" value="<?php echo esc_attr( $brandify_lite_wl['primary_color'] ); ?>" data-default-color="#2271b1" />
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="brandify_lite_wl_bg"><?php echo esc_html__( 'Content background', 'brandify-lite' ); ?></label></th>
						<td>
							<input type="text" class="brandify-lite-color-field" id="brandify_lite_wl_bg" name="<?php echo esc_attr( $option_key ); ?>[background_color]" value="<?php echo esc_attr( $brandify_lite_wl['background_color'] ); ?>" data-default-color="#f0f0f1" />
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="brandify_lite_wl_logo"><?php echo esc_html__( 'Admin bar logo', 'brandify-lite' ); ?></label></th>
						<td>
							<input type="url" class="regular-text brandify-lite-logo-url" id="brandify_lite_wl_logo" name="<?php echo esc_attr( $option_key ); ?>[admin_logo]" value="<?php echo esc_url( $brandify_lite_wl['admin_logo'] ); ?>" placeholder="https://" />
							<button type="button" class="button brandify-lite-upload-logo"><?php echo esc_html__( 'Select image', 'brandify-lite' ); ?></button>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="brandify_lite_wl_footer"><?php echo esc_html__( 'Admin footer', 'brandify-lite' ); ?></label></th>
						<td>
							<textarea class="large-text" rows="3" id="brandify_lite_wl_footer" name="<?php echo esc_attr( $option_key ); ?>[admin_footer_text]"><?php echo esc_textarea( $brandify_lite_wl['admin_footer_text'] ); ?></textarea>
						</td>
					</tr>
					<tr>
						<th scope="row"><?php echo esc_html__( 'WordPress logo', 'brandify-lite' ); ?></th>
						<td>
							<label for="brandify_lite_wl_remove_wp">
								<input type="checkbox" id="brandify_lite_wl_remove_wp" name="<?php echo esc_attr( $option_key ); ?>[remove_wp_logo]" value="1" <?php checked( ! empty( $brandify_lite_wl['remove_wp_logo'] ) ); ?> />
								<?php echo esc_html__( 'Remove W logo from admin bar (custom logo still shows if set)', 'brandify-lite' ); ?>
							</label>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="brandify_lite_wl_stack"><?php echo esc_html__( 'Font stack', 'brandify-lite' ); ?></label></th>
						<td>
							<select id="brandify_lite_wl_stack" name="<?php echo esc_attr( $option_key ); ?>[font_stack]">
								<option value="default" <?php selected( $brandify_lite_wl['font_stack'], 'default' ); ?>><?php echo esc_html__( 'WordPress default', 'brandify-lite' ); ?></option>
								<option value="system" <?php selected( $brandify_lite_wl['font_stack'], 'system' ); ?>><?php echo esc_html__( 'System UI', 'brandify-lite' ); ?></option>
								<option value="serif" <?php selected( $brandify_lite_wl['font_stack'], 'serif' ); ?>><?php echo esc_html__( 'Serif', 'brandify-lite' ); ?></option>
								<option value="mono" <?php selected( $brandify_lite_wl['font_stack'], 'mono' ); ?>><?php echo esc_html__( 'Monospace', 'brandify-lite' ); ?></option>
							</select>
						</td>
					</tr>
					<tr>
						<th scope="row"><?php echo esc_html__( 'Google Fonts', 'brandify-lite' ); ?></th>
						<td>
							<label for="brandify_lite_wl_google_on">
								<input type="checkbox" id="brandify_lite_wl_google_on" name="<?php echo esc_attr( $option_key ); ?>[use_google_fonts]" value="1" <?php checked( ! empty( $brandify_lite_wl['use_google_fonts'] ) ); ?> />
								<?php echo esc_html__( 'Load a Google Font in admin (fonts.googleapis.com)', 'brandify-lite' ); ?>
							</label>
							<p class="brandify-lite-google-font-field">
								<?php
								Brandify_Lite_Google_Fonts::render_select(
									array(
										'name'     => $option_key . '[google_font]',
										'id'       => 'brandify_lite_wl_google_font',
										'selected' => $brandify_lite_wl['google_font'],
									)
								);
								?>
							</p>
							<p class="description"><?php echo esc_html__( 'Each option is shown in its typeface after fonts load (fonts.googleapis.com).', 'brandify-lite' ); ?></p>
						</td>
					</tr>
				</table>

				<?php submit_button(); ?>
			</form>
		</div>
		<?php
	}
}