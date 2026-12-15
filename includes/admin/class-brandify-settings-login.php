<?php
/**
 * Login customizer settings.
 *
 * @package Brandify_Lite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Login options screen.
 */
class Brandify_Lite_Settings_Login {

	/**
	 * Register settings.
	 */
	public function init() {
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_settings_assets' ) );
	}

	/**
	 * @param string $hook_suffix Hook suffix.
	 */
	public function enqueue_settings_assets( $hook_suffix ) {
		$screen  = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
		$on_page = false !== strpos( (string) $hook_suffix, 'brandify-lite-login' );
		if ( $screen && isset( $screen->id ) ) {
			$on_page = $on_page || ( false !== strpos( $screen->id, 'brandify-lite-login' ) );
		}
		if ( ! $on_page ) {
			return;
		}

		wp_enqueue_style( 'wp-color-picker' );
		wp_enqueue_script( 'wp-color-picker' );
		wp_enqueue_media();

		Brandify_Lite_Google_Fonts::enqueue_admin_preview();

		wp_enqueue_script(
			'brandify-lite-login-settings',
			BRANDIFY_LITE_PLUGIN_URL . 'assets/js/login-settings.js',
			array( 'jquery', 'wp-color-picker', 'brandify-lite-google-fonts-admin' ),
			BRANDIFY_LITE_VERSION,
			true
		);

		wp_localize_script(
			'brandify-lite-login-settings',
			'brandifyLiteLogin',
			array(
				'i18nChooseLogo' => __( 'Choose login logo', 'brandify-lite' ),
				'i18nUseImage'   => __( 'Use this image', 'brandify-lite' ),
				'i18nChooseBg'   => __( 'Choose background image', 'brandify-lite' ),
			)
		);
	}

	/**
	 * Render form.
	 */
	public function render() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		$brandify_lite_login = ( new Brandify_Lite_Login_Customizer() )->get_settings();
		$option_key          = Brandify_Lite_Login_Customizer::OPTION_KEY;
		?>
		<div class="wrap brandify-lite-wrap">
			<h1><?php echo esc_html__( 'Login Customizer', 'brandify-lite' ); ?></h1>

			<form method="post" action="options.php">
				<?php settings_fields( 'brandify_lite_login_group' ); ?>

				<table class="form-table" role="presentation">
					<tr>
						<th scope="row"><?php echo esc_html__( 'Enable', 'brandify-lite' ); ?></th>
						<td>
							<label for="brandify_lite_login_enabled">
								<input type="checkbox" id="brandify_lite_login_enabled" name="<?php echo esc_attr( $option_key ); ?>[enabled]" value="1" <?php checked( ! empty( $brandify_lite_login['enabled'] ) ); ?> />
								<?php echo esc_html__( 'Style wp-login.php', 'brandify-lite' ); ?>
							</label>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="brandify_lite_login_logo"><?php echo esc_html__( 'Logo', 'brandify-lite' ); ?></label></th>
						<td>
							<input type="url" class="regular-text brandify-lite-logo-url" id="brandify_lite_login_logo" name="<?php echo esc_attr( $option_key ); ?>[logo]" value="<?php echo esc_url( $brandify_lite_login['logo'] ); ?>" />
							<button type="button" class="button brandify-lite-upload-logo" data-target="brandify_lite_login_logo"><?php echo esc_html__( 'Select image', 'brandify-lite' ); ?></button>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="brandify_lite_login_logo_url"><?php echo esc_html__( 'Logo link URL', 'brandify-lite' ); ?></label></th>
						<td>
							<input type="url" class="regular-text" id="brandify_lite_login_logo_url" name="<?php echo esc_attr( $option_key ); ?>[logo_url]" value="<?php echo esc_url( $brandify_lite_login['logo_url'] ); ?>" placeholder="<?php echo esc_attr( home_url( '/' ) ); ?>" />
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="brandify_lite_login_logo_title"><?php echo esc_html__( 'Logo title', 'brandify-lite' ); ?></label></th>
						<td>
							<input type="text" class="regular-text" id="brandify_lite_login_logo_title" name="<?php echo esc_attr( $option_key ); ?>[logo_title]" value="<?php echo esc_attr( $brandify_lite_login['logo_title'] ); ?>" />
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="brandify_lite_login_primary"><?php echo esc_html__( 'Primary color', 'brandify-lite' ); ?></label></th>
						<td>
							<input type="text" class="brandify-lite-color-field" id="brandify_lite_login_primary" name="<?php echo esc_attr( $option_key ); ?>[primary_color]" value="<?php echo esc_attr( $brandify_lite_login['primary_color'] ); ?>" data-default-color="#2271b1" />
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="brandify_lite_login_bg"><?php echo esc_html__( 'Background color', 'brandify-lite' ); ?></label></th>
						<td>
							<input type="text" class="brandify-lite-color-field" id="brandify_lite_login_bg" name="<?php echo esc_attr( $option_key ); ?>[background_color]" value="<?php echo esc_attr( $brandify_lite_login['background_color'] ); ?>" data-default-color="#f0f0f1" />
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="brandify_lite_login_bg_img"><?php echo esc_html__( 'Background image', 'brandify-lite' ); ?></label></th>
						<td>
							<input type="url" class="regular-text brandify-lite-bg-url" id="brandify_lite_login_bg_img" name="<?php echo esc_attr( $option_key ); ?>[background_image]" value="<?php echo esc_url( $brandify_lite_login['background_image'] ); ?>" />
							<button type="button" class="button brandify-lite-upload-bg" data-target="brandify_lite_login_bg_img"><?php echo esc_html__( 'Select image', 'brandify-lite' ); ?></button>
							<p class="description"><?php echo esc_html__( 'Image overrides background color when set.', 'brandify-lite' ); ?></p>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="brandify_lite_login_radius"><?php echo esc_html__( 'Form radius', 'brandify-lite' ); ?></label></th>
						<td>
							<input type="number" min="0" max="24" id="brandify_lite_login_radius" name="<?php echo esc_attr( $option_key ); ?>[form_border_radius]" value="<?php echo esc_attr( (string) $brandify_lite_login['form_border_radius'] ); ?>" />
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="brandify_lite_login_shadow"><?php echo esc_html__( 'Form shadow', 'brandify-lite' ); ?></label></th>
						<td>
							<select id="brandify_lite_login_shadow" name="<?php echo esc_attr( $option_key ); ?>[form_shadow]">
								<option value="none" <?php selected( $brandify_lite_login['form_shadow'], 'none' ); ?>><?php echo esc_html__( 'None', 'brandify-lite' ); ?></option>
								<option value="small" <?php selected( $brandify_lite_login['form_shadow'], 'small' ); ?>><?php echo esc_html__( 'Small', 'brandify-lite' ); ?></option>
								<option value="medium" <?php selected( $brandify_lite_login['form_shadow'], 'medium' ); ?>><?php echo esc_html__( 'Medium', 'brandify-lite' ); ?></option>
								<option value="large" <?php selected( $brandify_lite_login['form_shadow'], 'large' ); ?>><?php echo esc_html__( 'Large', 'brandify-lite' ); ?></option>
							</select>
						</td>
					</tr>
					<tr>
						<th scope="row"><?php echo esc_html__( 'Typography', 'brandify-lite' ); ?></th>
						<td>
							<select name="<?php echo esc_attr( $option_key ); ?>[font_stack]">
								<option value="default" <?php selected( $brandify_lite_login['font_stack'], 'default' ); ?>><?php echo esc_html__( 'WordPress default', 'brandify-lite' ); ?></option>
								<option value="system" <?php selected( $brandify_lite_login['font_stack'], 'system' ); ?>><?php echo esc_html__( 'System UI', 'brandify-lite' ); ?></option>
								<option value="serif" <?php selected( $brandify_lite_login['font_stack'], 'serif' ); ?>><?php echo esc_html__( 'Serif', 'brandify-lite' ); ?></option>
							</select>
							<p>
								<label>
									<input type="checkbox" name="<?php echo esc_attr( $option_key ); ?>[use_google_fonts]" value="1" <?php checked( ! empty( $brandify_lite_login['use_google_fonts'] ) ); ?> />
									<?php echo esc_html__( 'Google Font (fonts.googleapis.com)', 'brandify-lite' ); ?>
								</label>
							</p>
							<p class="brandify-lite-google-font-field">
								<?php
								Brandify_Lite_Google_Fonts::render_select(
									array(
										'name'     => $option_key . '[google_font]',
										'id'       => 'brandify_lite_login_google_font',
										'selected' => $brandify_lite_login['google_font'],
									)
								);
								?>
							</p>
							<p class="description"><?php echo esc_html__( 'Each option is shown in its typeface after fonts load (fonts.googleapis.com).', 'brandify-lite' ); ?></p>
						</td>
					</tr>
					<tr>
						<th scope="row"><?php echo esc_html__( 'Hide links', 'brandify-lite' ); ?></th>
						<td>
							<label for="brandify_lite_login_hide_nav">
								<input type="checkbox" id="brandify_lite_login_hide_nav" name="<?php echo esc_attr( $option_key ); ?>[hide_lost_password]" value="1" <?php checked( ! empty( $brandify_lite_login['hide_lost_password'] ) ); ?> />
								<?php echo esc_html__( 'Hide lost password / register links', 'brandify-lite' ); ?>
							</label>
							<br />
							<label for="brandify_lite_login_hide_back">
								<input type="checkbox" id="brandify_lite_login_hide_back" name="<?php echo esc_attr( $option_key ); ?>[hide_back_to_site]" value="1" <?php checked( ! empty( $brandify_lite_login['hide_back_to_site'] ) ); ?> />
								<?php echo esc_html__( 'Hide “Back to site”', 'brandify-lite' ); ?>
							</label>
						</td>
					</tr>
				</table>

				<?php submit_button(); ?>
			</form>
			<p>
				<a class="button" href="<?php echo esc_url( wp_login_url() ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html__( 'Preview login page', 'brandify-lite' ); ?></a>
			</p>
		</div>
		<?php
	}
}