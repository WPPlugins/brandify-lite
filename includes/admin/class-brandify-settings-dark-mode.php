<?php
/**
 * Dark mode settings screen.
 *
 * @package Brandify_Lite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Renders dark mode options (options API).
 */
class Brandify_Lite_Settings_Dark_Mode {

	/**
	 * Hook registration (Settings API is in Brandify_Lite_Settings_Registry).
	 */
	public function init() {
	}

	/**
	 * Output settings form.
	 */
	public function render() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		$brandify_lite_dm_settings = ( new Brandify_Lite_Dark_Mode() )->get_settings();
		?>
		<div class="wrap brandify-lite-wrap">
			<h1><?php echo esc_html__( 'Dark Mode', 'brandify-lite' ); ?></h1>

			<form method="post" action="options.php" class="brandify-lite-form">
				<?php settings_fields( 'brandify_lite_dark_mode_group' ); ?>

				<table class="form-table" role="presentation">
					<tr>
						<th scope="row"><?php echo esc_html__( 'Enable', 'brandify-lite' ); ?></th>
						<td>
							<label for="brandify_lite_dm_enabled">
								<input type="checkbox" id="brandify_lite_dm_enabled" name="<?php echo esc_attr( Brandify_Lite_Dark_Mode::OPTION_KEY ); ?>[enabled]" value="1" <?php checked( ! empty( $brandify_lite_dm_settings['enabled'] ) ); ?> />
								<?php echo esc_html__( 'Turn on dark mode tooling for admin users', 'brandify-lite' ); ?>
							</label>
						</td>
					</tr>
					<tr>
						<th scope="row"><?php echo esc_html__( 'Auto schedule', 'brandify-lite' ); ?></th>
						<td>
							<label for="brandify_lite_dm_auto">
								<input type="checkbox" id="brandify_lite_dm_auto" name="<?php echo esc_attr( Brandify_Lite_Dark_Mode::OPTION_KEY ); ?>[auto_schedule]" value="1" <?php checked( ! empty( $brandify_lite_dm_settings['auto_schedule'] ) ); ?> />
								<?php echo esc_html__( 'Enable dark mode between set hours (until a user toggles manually)', 'brandify-lite' ); ?>
							</label>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="brandify_lite_dm_start"><?php echo esc_html__( 'Schedule start', 'brandify-lite' ); ?></label></th>
						<td>
							<input type="time" class="regular-text" id="brandify_lite_dm_start" name="<?php echo esc_attr( Brandify_Lite_Dark_Mode::OPTION_KEY ); ?>[schedule_start]" value="<?php echo esc_attr( $brandify_lite_dm_settings['schedule_start'] ); ?>" />
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="brandify_lite_dm_end"><?php echo esc_html__( 'Schedule end', 'brandify-lite' ); ?></label></th>
						<td>
							<input type="time" class="regular-text" id="brandify_lite_dm_end" name="<?php echo esc_attr( Brandify_Lite_Dark_Mode::OPTION_KEY ); ?>[schedule_end]" value="<?php echo esc_attr( $brandify_lite_dm_settings['schedule_end'] ); ?>" />
						</td>
					</tr>
					<tr>
						<th scope="row"><?php echo esc_html__( 'System preference', 'brandify-lite' ); ?></th>
						<td>
							<label for="brandify_lite_dm_system">
								<input type="checkbox" id="brandify_lite_dm_system" name="<?php echo esc_attr( Brandify_Lite_Dark_Mode::OPTION_KEY ); ?>[use_system_preference]" value="1" <?php checked( ! empty( $brandify_lite_dm_settings['use_system_preference'] ) ); ?> />
								<?php echo esc_html__( 'Respect prefers-color-scheme on first visit', 'brandify-lite' ); ?>
							</label>
						</td>
					</tr>
				</table>

				<?php submit_button( __( 'Save Changes', 'brandify-lite' ) ); ?>
			</form>
		</div>
		<?php
	}
}