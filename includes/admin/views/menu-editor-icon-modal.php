<?php
/**
 * Dashicon picker modal for menu editor.
 *
 * @package Brandify_Lite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$brandify_lite_dashicons = Brandify_Lite_Menu_Editor::dashicon_choices();
?>
<div id="brandify-lite-icon-picker-modal" class="brandify-lite-modal">
	<div class="brandify-lite-modal-overlay"></div>
	<div class="brandify-lite-modal-content">
		<div class="brandify-lite-modal-header">
			<h2><?php esc_html_e( 'Choose an Icon', 'brandify-lite' ); ?></h2>
			<button type="button" class="brandify-lite-modal-close">
				<span class="dashicons dashicons-no-alt"></span>
			</button>
		</div>
		<div class="brandify-lite-modal-body">
			<div class="brandify-lite-icon-search-wrapper">
				<input type="search" id="brandify-lite-icon-search" placeholder="<?php esc_attr_e( 'Search icons…', 'brandify-lite' ); ?>" />
			</div>
			<div class="brandify-lite-icon-grid">
				<?php foreach ( $brandify_lite_dashicons as $brandify_lite_icon_class => $brandify_lite_icon_label ) : ?>
					<button type="button" class="brandify-lite-icon-option" data-icon="<?php echo esc_attr( $brandify_lite_icon_class ); ?>" title="<?php echo esc_attr( $brandify_lite_icon_label ); ?>">
						<span class="dashicons <?php echo esc_attr( $brandify_lite_icon_class ); ?>"></span>
					</button>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
</div>