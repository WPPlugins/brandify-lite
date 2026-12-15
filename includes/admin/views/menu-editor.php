<?php
/**
 * Menu editor screen (template).
 *
 * @package Brandify_Lite
 * @var array<string,mixed> $brandify_lite_menu_settings
 * @var array<string,mixed> $brandify_lite_menu_config
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$brandify_lite_menu_settings = isset( $brandify_lite_menu_settings ) && is_array( $brandify_lite_menu_settings ) ? $brandify_lite_menu_settings : Brandify_Lite_Menu_Editor::get_settings();
$brandify_lite_menu_config = isset( $brandify_lite_menu_config ) && is_array( $brandify_lite_menu_config ) ? $brandify_lite_menu_config : ( $brandify_lite_menu_settings['menu_config'] ?? array() );
$brandify_lite_all_roles   = wp_roles()->get_names();
?><div class="wrap brandify-lite-wrap brandify-lite-menu-editor-wrap">
    <div class="brandify-lite-settings-header">
        <h1><?php esc_html_e( 'Menu Editor', 'brandify-lite' ); ?></h1>
        <p><?php esc_html_e('Customize and reorder the WordPress admin menu.', 'brandify-lite'); ?></p>
    </div>
    
    <div class="brandify-lite-message"></div>
    
    <form id="brandify-lite-menu-editor-form" method="post" action="">
        <input type="hidden" name="brandify_lite_menu_config_data" id="brandify-lite-menu-config-data" value="">
        <input type="hidden" name="brandify_lite_menu_editor_submit" value="1">
        <?php wp_nonce_field('brandify_lite_menu_editor_save', 'brandify_lite_menu_nonce'); ?>
        
        <div class="brandify-lite-tab-content active">
            <div class="brandify-lite-info-box brandify-lite-info-box-lightblue">
                <label class="brandify-lite-toggle">
                    <input type="checkbox" id="brandify-lite-enable-menu-editor" name="option_value[enabled]" value="1" <?php checked(!empty($brandify_lite_menu_settings['enabled'])); ?>>
                    <span class="brandify-lite-toggle-slider"></span>
                </label>
                <label class="brandify-lite-field-label"><?php esc_html_e('Enable Menu Editor', 'brandify-lite'); ?></label>
                <span class="brandify-lite-field-description"><?php esc_html_e('Enable custom menu editing and reordering. This applies your customizations (rename, hide, reorder, role restrictions) to the actual WordPress admin menu.', 'brandify-lite'); ?></span>
                <p style="margin-top: 10px;">
                    <button type="submit" class="button button-primary" onclick="return saveMenuConfiguration(false);"><?php esc_html_e('Save Enable Setting', 'brandify-lite'); ?></button>
                    <span style="margin-left: 10px; color: #646970; font-size: 13px;">
                        <?php esc_html_e('Saves the enable toggle. Click "Save Menu Configuration" below to save menu changes.', 'brandify-lite'); ?>
                    </span>
                </p>
            </div>
            
            <h2><?php esc_html_e('Admin Menu Items', 'brandify-lite'); ?></h2>
            <div class="brandify-lite-menu-editor">
                <div>
                    <h3><?php esc_html_e('Menu Structure', 'brandify-lite'); ?></h3>
                    <ul id="brandify-lite-menu-list" class="brandify-lite-menu-list">
                        <?php
                        // Capture menu on page load instead of via AJAX
                        global $menu, $submenu;
                        
                        if (!empty($menu) && is_array($menu)) {
                            // Apply saved ordering to menu array before rendering
                            if (!empty($brandify_lite_menu_config)) {
                                $brandify_lite_menu_with_order = array();
                                foreach ($menu as $brandify_lite_menu_key => $brandify_lite_menu_item) {
                                    if (isset($brandify_lite_menu_item[2])) {
                                        $brandify_lite_menu_id = $brandify_lite_menu_item[2];
                                        $brandify_lite_menu_item['original_key'] = $brandify_lite_menu_key;
                                        $brandify_lite_menu_item['custom_order'] = isset($brandify_lite_menu_config[$brandify_lite_menu_id]['order']) ? $brandify_lite_menu_config[$brandify_lite_menu_id]['order'] : 999;
                                        $brandify_lite_menu_with_order[] = $brandify_lite_menu_item;
                                    }
                                }
                                
                                // Sort by custom order
                                usort(
                                    $brandify_lite_menu_with_order,
                                    function ( $brandify_lite_sort_a, $brandify_lite_sort_b ) {
                                        return $brandify_lite_sort_a['custom_order'] - $brandify_lite_sort_b['custom_order'];
                                    }
                                );
                                
                                $menu = $brandify_lite_menu_with_order;
                            }
                            
                            foreach ($menu as $brandify_lite_menu_key => $brandify_lite_menu_item) {
                                // Skip if not properly formatted
                                if (!is_array($brandify_lite_menu_item) || !isset($brandify_lite_menu_item[2]) || empty($brandify_lite_menu_item[2])) {
                                    continue;
                                }
                                
                                // Skip separator items
                                if (isset($brandify_lite_menu_item[4]) && strpos($brandify_lite_menu_item[4], 'wp-menu-separator') !== false) {
                                    continue;
                                }
                                
                                $brandify_lite_menu_id = $brandify_lite_menu_item[2];
                                
                                // Clean title - NUCLEAR OPTION - Remove EVERYTHING except letters
                                $brandify_lite_raw_title = isset($brandify_lite_menu_item[0]) ? $brandify_lite_menu_item[0] : '';
                                
                                // First remove ALL HTML tags
                                $brandify_lite_title = wp_strip_all_tags($brandify_lite_raw_title);
                                
                                // Decode ALL entities
                                $brandify_lite_title = html_entity_decode($brandify_lite_title, ENT_QUOTES | ENT_HTML5, 'UTF-8');
                                $brandify_lite_title = html_entity_decode($brandify_lite_title, ENT_QUOTES | ENT_HTML5, 'UTF-8');
                                
                                // Remove EVERYTHING that isn't letters, spaces, or basic punctuation
                                // This will remove: "00", numbers, badges, etc.
                                $brandify_lite_title = preg_replace('/\s*\d+\s*.*$/', '', $brandify_lite_title); // Remove any trailing numbers and everything after
                                $brandify_lite_title = preg_replace('/[^\w\s\-&]/u', '', $brandify_lite_title); // Keep only word chars, spaces, hyphens, ampersand
                                
                                // Normalize whitespace
                                $brandify_lite_title = preg_replace('/\s+/', ' ', $brandify_lite_title);
                                $brandify_lite_title = trim($brandify_lite_title);
                                
                                if (empty($brandify_lite_title)) {
                                    continue;
                                }
                                
                                $brandify_lite_icon = Brandify_Lite_Menu_Editor::resolve_menu_icon(
                                    $brandify_lite_menu_id,
                                    isset( $brandify_lite_menu_item[6] ) ? (string) $brandify_lite_menu_item[6] : '',
                                    $brandify_lite_menu_config
                                );
                                
                                // Get visibility from saved config
                                $brandify_lite_is_visible = true;
                                if (isset($brandify_lite_menu_config[$brandify_lite_menu_id]) && array_key_exists('visible', $brandify_lite_menu_config[$brandify_lite_menu_id])) {
                                    $brandify_lite_is_visible = (bool) $brandify_lite_menu_config[$brandify_lite_menu_id]['visible'];
                                }
                                
                                // Get display title - use custom if exists and not empty
                                $brandify_lite_display_title = $brandify_lite_title; // Default to original cleaned title
                                if (isset($brandify_lite_menu_config[$brandify_lite_menu_id]['title']) && !empty($brandify_lite_menu_config[$brandify_lite_menu_id]['title'])) {
                                    $brandify_lite_display_title = $brandify_lite_menu_config[$brandify_lite_menu_id]['title'];
                                }
                                
                                $brandify_lite_hidden_class = !$brandify_lite_is_visible ? ' hidden' : '';
                                
                                // Check if has submenu
                                $brandify_lite_has_submenu = isset($submenu[$brandify_lite_menu_id]) && is_array($submenu[$brandify_lite_menu_id]) && count($submenu[$brandify_lite_menu_id]) > 0;
                                $brandify_lite_expandable_class = $brandify_lite_has_submenu ? ' has-submenu' : '';
                                
                                ?>
                                <li class="brandify-lite-menu-item<?php echo esc_attr($brandify_lite_hidden_class . $brandify_lite_expandable_class); ?>" data-menu-id="<?php echo esc_attr($brandify_lite_menu_id); ?>" data-menu-icon="<?php echo esc_attr($brandify_lite_icon); ?>">
                                    <div class="brandify-lite-menu-item-info">
                                        <span class="dashicons brandify-lite-menu-handle dashicons-menu"></span>
                                        <?php if ($brandify_lite_has_submenu): ?>
                                            <span class="dashicons brandify-lite-submenu-toggle dashicons-arrow-down"></span>
                                        <?php endif; ?>
                                        <?php Brandify_Lite_Menu_Editor::render_menu_icon_markup( $brandify_lite_icon ); ?>
                                        <span class="brandify-lite-menu-title"><?php echo esc_html($brandify_lite_display_title); ?></span>
                                        <?php if ($brandify_lite_has_submenu): ?>
                                            <span class="brandify-lite-submenu-count">(<?php echo count($submenu[$brandify_lite_menu_id]); ?> <?php esc_html_e('items', 'brandify-lite'); ?>)</span>
                                        <?php endif; ?>
                                    </div>
                                    <div class="brandify-lite-menu-item-actions">
                                        <button type="button" class="button brandify-lite-toggle-visibility" data-menu-id="<?php echo esc_attr($brandify_lite_menu_id); ?>">
                                            <?php echo $brandify_lite_is_visible ? esc_html__('Hide', 'brandify-lite') : esc_html__('Show', 'brandify-lite'); ?>
                                        </button>
                                        <button type="button" class="button brandify-lite-rename-menu" data-menu-id="<?php echo esc_attr($brandify_lite_menu_id); ?>">
                                            <?php esc_html_e('Rename', 'brandify-lite'); ?>
                                        </button>
                                        <button type="button" class="button brandify-lite-change-icon" data-menu-id="<?php echo esc_attr($brandify_lite_menu_id); ?>">
                                            <?php esc_html_e('Change Icon', 'brandify-lite'); ?>
                                        </button>
                                        <button type="button" class="button brandify-lite-edit-roles" data-menu-id="<?php echo esc_attr($brandify_lite_menu_id); ?>">
                                            <?php esc_html_e('Roles', 'brandify-lite'); ?>
                                        </button>
                                    </div>
                                    
                                    <?php 
                                    // Get allowed roles for this menu item from saved config
                                    $brandify_lite_allowed_roles = array();
                                    if (isset($brandify_lite_menu_config[$brandify_lite_menu_id]['roles']) && is_array($brandify_lite_menu_config[$brandify_lite_menu_id]['roles'])) {
                                        $brandify_lite_allowed_roles = $brandify_lite_menu_config[$brandify_lite_menu_id]['roles'];
                                    }
                                    $brandify_lite_all_roles = wp_roles()->get_names();
                                    ?>
                                    <div class="brandify-lite-role-selector" style="display: none; margin-top: 10px; padding: 10px; border-radius: 4px; background: rgba(0,0,0,0.05);">
                                        <p style="margin: 0 0 10px 0; font-weight: 600;"><?php esc_html_e('Visible to these roles:', 'brandify-lite'); ?></p>
                                        <div class="brandify-lite-role-checkboxes">
                                            <?php foreach ($brandify_lite_all_roles as $brandify_lite_role_key => $brandify_lite_role_name): ?>
                                                <label style="display: block; margin: 5px 0;">
                                                    <input type="checkbox" class="brandify-lite-role-checkbox" data-menu-id="<?php echo esc_attr($brandify_lite_menu_id); ?>" value="<?php echo esc_attr($brandify_lite_role_key); ?>" <?php checked(in_array($brandify_lite_role_key, $brandify_lite_allowed_roles)); ?>>
                                                    <?php echo esc_html($brandify_lite_role_name); ?>
                                                </label>
                                            <?php endforeach; ?>
                                        </div>
                                        <p style="margin: 10px 0 0 0;">
                                            <small><?php esc_html_e('If no roles selected, menu item will be visible to all users with menu access.', 'brandify-lite'); ?></small>
                                        </p>
                                    </div>
                                    
                                    <?php if ($brandify_lite_has_submenu): ?>
                                        <ul class="brandify-lite-submenu-list" data-parent-id="<?php echo esc_attr($brandify_lite_menu_id); ?>" style="display: none;">
                                            <?php 
                                            // Apply saved ordering to submenu array
                                            $brandify_lite_submenu_items = $submenu[$brandify_lite_menu_id];
                                            if (!empty($brandify_lite_menu_config)) {
                                                $brandify_lite_submenu_with_order = array();
                                                foreach ($brandify_lite_submenu_items as $brandify_lite_subkey => $brandify_lite_subitem) {
                                                    if (isset($brandify_lite_subitem[2])) {
                                                        $brandify_lite_submenu_id = $brandify_lite_subitem[2];
                                                        $brandify_lite_config_key = $brandify_lite_menu_id . '||' . $brandify_lite_submenu_id;
                                                        $brandify_lite_subitem['custom_order'] = isset($brandify_lite_menu_config[$brandify_lite_config_key]['order']) ? $brandify_lite_menu_config[$brandify_lite_config_key]['order'] : 999;
                                                        $brandify_lite_submenu_with_order[] = $brandify_lite_subitem;
                                                    }
                                                }
                                                
                                                // Sort by custom order
                                                usort(
                                                    $brandify_lite_submenu_with_order,
                                                    function ( $brandify_lite_sort_a, $brandify_lite_sort_b ) {
                                                        return $brandify_lite_sort_a['custom_order'] - $brandify_lite_sort_b['custom_order'];
                                                    }
                                                );
                                                
                                                $brandify_lite_submenu_items = $brandify_lite_submenu_with_order;
                                            }
                                            
                                            foreach ($brandify_lite_submenu_items as $brandify_lite_subkey => $brandify_lite_subitem): ?>
                                                <?php
                                                if (!isset($brandify_lite_subitem[0]) || !isset($brandify_lite_subitem[2])) {
                                                    continue;
                                                }
                                                
                                                $brandify_lite_submenu_id = $brandify_lite_subitem[2];
                                                
                                                // Clean submenu title - same nuclear cleaning
                                                $brandify_lite_submenu_raw = $brandify_lite_subitem[0];
                                                
                                                $brandify_lite_submenu_title = wp_strip_all_tags($brandify_lite_submenu_raw);
                                                $brandify_lite_submenu_title = html_entity_decode($brandify_lite_submenu_title, ENT_QUOTES | ENT_HTML5, 'UTF-8');
                                                $brandify_lite_submenu_title = html_entity_decode($brandify_lite_submenu_title, ENT_QUOTES | ENT_HTML5, 'UTF-8');
                                                $brandify_lite_submenu_title = preg_replace('/\s*\d+\s*.*$/', '', $brandify_lite_submenu_title);
                                                $brandify_lite_submenu_title = preg_replace('/[^\w\s\-&]/u', '', $brandify_lite_submenu_title);
                                                $brandify_lite_submenu_title = preg_replace('/\s+/', ' ', $brandify_lite_submenu_title);
                                                $brandify_lite_submenu_title = trim($brandify_lite_submenu_title);
                                                
                                                if (empty($brandify_lite_submenu_title)) {
                                                    continue;
                                                }
                                                
                                                // Get submenu config
                                                $brandify_lite_submenu_config_key = $brandify_lite_menu_id . '||' . $brandify_lite_submenu_id;
                                                
                                                // Get visibility - default to true
                                                $brandify_lite_submenu_is_visible = true;
                                                if (isset($brandify_lite_menu_config[$brandify_lite_submenu_config_key]['visible'])) {
                                                    $brandify_lite_submenu_is_visible = (bool) $brandify_lite_menu_config[$brandify_lite_submenu_config_key]['visible'];
                                                }
                                                
                                                // Get display title - use custom if exists and not empty
                                                $brandify_lite_submenu_display_title = $brandify_lite_submenu_title; // Default to cleaned title
                                                if (isset($brandify_lite_menu_config[$brandify_lite_submenu_config_key]['title']) && !empty($brandify_lite_menu_config[$brandify_lite_submenu_config_key]['title'])) {
                                                    $brandify_lite_submenu_display_title = $brandify_lite_menu_config[$brandify_lite_submenu_config_key]['title'];
                                                }
                                                
                                                $brandify_lite_submenu_hidden_class = !$brandify_lite_submenu_is_visible ? ' hidden' : '';
                                                
                                                // Get allowed roles for submenu
                                                $brandify_lite_submenu_allowed_roles = isset($brandify_lite_menu_config[$brandify_lite_submenu_config_key]['roles']) ? $brandify_lite_menu_config[$brandify_lite_submenu_config_key]['roles'] : array();
                                                ?>
                                                <li class="brandify-lite-submenu-item<?php echo esc_attr($brandify_lite_submenu_hidden_class); ?>" data-submenu-id="<?php echo esc_attr($brandify_lite_submenu_id); ?>" data-parent-id="<?php echo esc_attr($brandify_lite_menu_id); ?>">
                                                    <div class="brandify-lite-submenu-item-info">
                                                        <span class="dashicons brandify-lite-submenu-handle dashicons-menu"></span>
                                                        <span class="dashicons dashicons-minus"></span>
                                                        <span class="brandify-lite-submenu-title"><?php echo esc_html($brandify_lite_submenu_display_title); ?></span>
                                                    </div>
                                                    <div class="brandify-lite-submenu-item-actions">
                                                        <button type="button" class="button button-small brandify-lite-toggle-submenu-visibility" data-submenu-id="<?php echo esc_attr($brandify_lite_submenu_id); ?>" data-parent-id="<?php echo esc_attr($brandify_lite_menu_id); ?>">
                                                            <?php echo $brandify_lite_submenu_is_visible ? esc_html__('Hide', 'brandify-lite') : esc_html__('Show', 'brandify-lite'); ?>
                                                        </button>
                                                        <button type="button" class="button button-small brandify-lite-rename-submenu" data-submenu-id="<?php echo esc_attr($brandify_lite_submenu_id); ?>" data-parent-id="<?php echo esc_attr($brandify_lite_menu_id); ?>">
                                                            <?php esc_html_e('Rename', 'brandify-lite'); ?>
                                                        </button>
                                                        <button type="button" class="button button-small brandify-lite-edit-submenu-roles" data-submenu-id="<?php echo esc_attr($brandify_lite_submenu_id); ?>" data-parent-id="<?php echo esc_attr($brandify_lite_menu_id); ?>">
                                                            <?php esc_html_e('Roles', 'brandify-lite'); ?>
                                                        </button>
                                                    </div>
                                                    
                                                    <!-- Role selector for submenu -->
                                                    <div class="brandify-lite-submenu-role-selector" style="display: none; margin-top: 8px; padding: 10px; border-radius: 3px; font-size: 12px; background: rgba(0,0,0,0.05);">
                                                        <p style="margin: 0 0 8px 0; font-weight: 600;"><?php esc_html_e('Submenu visible to:', 'brandify-lite'); ?></p>
                                                        <div class="brandify-lite-submenu-role-checkboxes">
                                                            <?php foreach ($brandify_lite_all_roles as $brandify_lite_role_key => $brandify_lite_role_name): ?>
                                                                <label style="display: block; margin: 3px 0;">
                                                                    <input type="checkbox" class="brandify-lite-submenu-role-checkbox" data-submenu-id="<?php echo esc_attr($brandify_lite_submenu_id); ?>" data-parent-id="<?php echo esc_attr($brandify_lite_menu_id); ?>" value="<?php echo esc_attr($brandify_lite_role_key); ?>" <?php checked(in_array($brandify_lite_role_key, $brandify_lite_submenu_allowed_roles)); ?>>
                                                                    <span style="font-size: 11px;"><?php echo esc_html($brandify_lite_role_name); ?></span>
                                                                </label>
                                                            <?php endforeach; ?>
                                                        </div>
                                                    </div>
                                                </li>
                                            <?php endforeach; ?>
                                        </ul>
                                    <?php endif; ?>
                                </li>
                                <?php
                            }
                        } else {
                            ?>
                            <li style="padding: 20px; text-align: center; color: #d63638;">
                                <?php esc_html_e('No menu items found. This may indicate a WordPress core issue.', 'brandify-lite'); ?>
                            </li>
                            <?php
                        }
                        ?>
                    </ul>
                </div>
                <div>
                    <h3><?php esc_html_e('Actions', 'brandify-lite'); ?></h3>
                    <p>
                        <button type="submit" class="button button-primary" onclick="return saveMenuConfiguration(true);"><?php esc_html_e('Save Menu Configuration', 'brandify-lite'); ?></button>
                        <br><small style="color: #646970;"><?php esc_html_e('Saves menu customizations (rename, order, visibility, roles)', 'brandify-lite'); ?></small>
                    </p>
                    
                    </form>
                    
                    <form method="post" action="" style="margin: 0;">
                        <?php wp_nonce_field('brandify_lite_menu_editor_reset', 'brandify_lite_reset_nonce'); ?>
                        <input type="hidden" name="brandify_lite_menu_reset" value="1">
                    <p>
                        <button type="submit" class="button button-secondary" onclick="return confirm('Are you sure you want to reset to defaults? This will remove all customizations.');"><?php esc_html_e('Reset to Defaults', 'brandify-lite'); ?></button>
                        <br><small style="color: #646970;"><?php esc_html_e('Clears all menu customizations', 'brandify-lite'); ?></small>
                    </p>
                    </form>
                    
                    <form id="brandify-lite-menu-editor-form-continue">
                    <p>
                        <button type="button" id="brandify-lite-export-menu" class="button"><?php esc_html_e('Export Menu Config', 'brandify-lite'); ?></button>
                    </p>
                    <p>
                        <label class="button">
                            <?php esc_html_e('Import Menu Config', 'brandify-lite'); ?>
                            <input type="file" id="brandify-lite-import-menu-file" style="display:none;" accept=".json">
                        </label>
                    </p>
                    <div class="brandify-lite-info-box brandify-lite-info-box-grey">
                        <h4><?php esc_html_e('Instructions:', 'brandify-lite'); ?></h4>
                        <ul style="margin-left: 20px;">
                            <li><?php esc_html_e('Drag parent menu items to reorder them (by the ⋮⋮ handle)', 'brandify-lite'); ?></li>
                            <li><?php esc_html_e('Click arrow (▼) to expand/collapse submenus', 'brandify-lite'); ?></li>
                            <li><?php esc_html_e('<strong>NEW:</strong> Drag submenu items to reorder within their parent', 'brandify-lite'); ?></li>
                            <li><?php esc_html_e('Click "Hide" to hide menu/submenu items from admin', 'brandify-lite'); ?></li>
                            <li><?php esc_html_e('Click "Rename" to change menu/submenu titles', 'brandify-lite'); ?></li>
                            <li><?php esc_html_e('Click "Change Icon" to customize parent menu icons', 'brandify-lite'); ?></li>
                            <li><?php esc_html_e('Click "Roles" to restrict visibility by user role (works for both parent and submenu items)', 'brandify-lite'); ?></li>
                            <li><?php esc_html_e('Click "Save Menu Configuration" when done', 'brandify-lite'); ?></li>
                        </ul>
                        <p class="brandify-lite-info-box brandify-lite-info-box-green brandify-lite-menu-editor-note">
                            <strong><?php esc_html_e('✨ Full Submenu Control:', 'brandify-lite'); ?></strong> <?php esc_html_e('You can now hide, rename, reorder, and set role-based visibility for submenu items!', 'brandify-lite'); ?>
                        </p>
                    </div>
                    </form>
                </div>
            </div>
        </div>
</div>
