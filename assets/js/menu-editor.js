/**
 * Brandify Menu Editor JavaScript
 *
 * @package Brandify_Lite
 */

(function($) {
    'use strict';
    
    $(document).ready(function() {
        
        // Make menuConfig globally accessible for form submission
        window.menuConfig = window.menuConfig || {};
        
        // Check if jQuery UI Sortable is loaded
        if (typeof $.fn.sortable === 'undefined') {
            console.error('jQuery UI Sortable is not loaded!');
            $('#brandify-lite-menu-list').html('<li style="padding: 20px; color: #d63638;">Error: jQuery UI Sortable is not loaded. The drag-and-drop feature requires jQuery UI.</li>');
            return;
        }
        
        // Check if menu items are present
        var menuItems = $('#brandify-lite-menu-list .brandify-lite-menu-item');
        if (menuItems.length === 0) {
            console.warn('No menu items found on page load. Menu may be empty.');
        } else {
            console.log('Found ' + menuItems.length + ' menu items');
            
            // Load existing menu config from page data
            loadExistingConfig();
            
            // Initialize sortable immediately since menu is already rendered
            initSortable();
        }
        
        /**
         * Load existing configuration from rendered menu items
         */
        function loadExistingConfig() {
            // Load parent menu config
            $('#brandify-lite-menu-list > .brandify-lite-menu-item').each(function(index) {
                var menuId = $(this).data('menu-id');
                var title = $(this).find('.brandify-lite-menu-title').text().trim();
                var isVisible = !$(this).hasClass('hidden');
                
                // Only update if we don't already have this in config, or update order
                if (!window.menuConfig[menuId]) {
                    window.menuConfig[menuId] = {};
                }
                
                window.menuConfig[menuId].order = index;
                window.menuConfig[menuId].visible = isVisible;
                
                // Only set title if it's not empty and different from current config
                if (title && title.length > 0) {
                    if (!window.menuConfig[menuId].title || window.menuConfig[menuId].title === '') {
                        window.menuConfig[menuId].title = title;
                    }
                }
            });
            
            // Load submenu config
            $('.brandify-lite-submenu-item').each(function() {
                var parentId = $(this).data('parent-id');
                var submenuId = $(this).data('submenu-id');
                var configKey = parentId + '||' + submenuId;
                var title = $(this).find('.brandify-lite-submenu-title').text().trim();
                var isVisible = !$(this).hasClass('hidden');
                
                // Get position within parent submenu
                var positionInParent = $(this).parent().children('.brandify-lite-submenu-item').index(this);
                
                // Only update if we don't already have this in config
                if (!window.menuConfig[configKey]) {
                    window.menuConfig[configKey] = {};
                }
                
                window.menuConfig[configKey].order = positionInParent;
                window.menuConfig[configKey].visible = isVisible;
                
                // Only set title if it's not empty
                if (title && title.length > 0) {
                    if (!window.menuConfig[configKey].title || window.menuConfig[configKey].title === '') {
                        window.menuConfig[configKey].title = title;
                    }
                }
            });
            
            console.log('Loaded/updated config:', window.menuConfig);
            console.log('Total items in config:', Object.keys(window.menuConfig).length);
        }
        
        // Make menu sortable
        function initSortable() {
            // Main menu sortable
            $('#brandify-lite-menu-list').sortable({
                handle: '.brandify-lite-menu-handle',
                items: '> .brandify-lite-menu-item',
                placeholder: 'brandify-lite-menu-item ui-sortable-placeholder',
                cursor: 'move',
                update: function(event, ui) {
                    updateMenuOrder();
                }
            });
            
            // Make each submenu sortable
            $('.brandify-lite-submenu-list').each(function() {
                $(this).sortable({
                    handle: '.brandify-lite-submenu-handle',
                    items: '> .brandify-lite-submenu-item',
                    placeholder: 'brandify-lite-submenu-placeholder',
                    cursor: 'move',
                    update: function(event, ui) {
                        updateSubmenuOrder($(this));
                    }
                });
            });
            
            console.log('Sortable initialized for parent and submenu items');
        }
        
        // Toggle submenu visibility
        $(document).on('click', '.brandify-lite-submenu-toggle', function(e) {
            e.stopPropagation();
            var item = $(this).closest('.brandify-lite-menu-item');
            var submenu = item.find('.brandify-lite-submenu-list');
            
            if (submenu.is(':visible')) {
                submenu.slideUp(200);
                $(this).removeClass('dashicons-arrow-up').addClass('dashicons-arrow-down');
            } else {
                submenu.slideDown(200);
                $(this).removeClass('dashicons-arrow-down').addClass('dashicons-arrow-up');
            }
        });
        
        // Toggle menu visibility
        $(document).on('click', '.brandify-lite-toggle-visibility', function(e) {
            e.preventDefault();
            var item = $(this).closest('.brandify-lite-menu-item');
            
            // Just toggle CSS class - don't remove from DOM
            if (item.hasClass('hidden')) {
                item.removeClass('hidden');
                $(this).text('Hide');
            } else {
                item.addClass('hidden');
                $(this).text('Show');
            }
            
            console.log('Toggled visibility');
        });
        
        // Rename menu item
        $(document).on('click', '.brandify-lite-rename-menu', function() {
            var menuId = $(this).data('menu-id');
            var item = $(this).closest('.brandify-lite-menu-item');
            var currentTitle = item.find('.brandify-lite-menu-title').text().trim();
            
            var newTitle = prompt('Enter new menu title:', currentTitle);
            
            if (newTitle && newTitle !== currentTitle) {
                if (!window.menuConfig[menuId]) {
                    window.menuConfig[menuId] = {};
                }
                
                window.menuConfig[menuId].title = newTitle.trim();
                item.find('.brandify-lite-menu-title').text(newTitle.trim());
                
                console.log('Renamed menu', menuId, 'to:', newTitle.trim());
            }
        });
        
        // Change menu icon
        $(document).on('click', '.brandify-lite-change-icon', function() {
            var menuId = $(this).data('menu-id');
            var item = $(this).closest('.brandify-lite-menu-item');
            var currentIcon = item.data('menu-icon') || '';
            if (!currentIcon) {
                var $iconEl = item.find('.brandify-lite-menu-icon').first();
                if ($iconEl.length) {
                    currentIcon = ($iconEl.attr('class') || '').replace(/\bbrandify-lite-menu-icon\b/g, '').replace(/\bdashicons\b/g, '').trim();
                    if (currentIcon.indexOf('dashicons-') !== 0 && currentIcon) {
                        currentIcon = 'dashicons-' + currentIcon.split(/\s+/).pop();
                    }
                }
            }
            
            // Store current context
            $('#brandify-lite-icon-picker-modal').data('menu-id', menuId).data('menu-item', item);
            
            // Highlight current icon
            $('#brandify-lite-icon-picker-modal .brandify-lite-icon-option').removeClass('selected');
            $('#brandify-lite-icon-picker-modal .brandify-lite-icon-option[data-icon="' + currentIcon + '"]').addClass('selected');
            
            // Show modal
            $('#brandify-lite-icon-picker-modal').fadeIn(200);
            $('body').addClass('brandify-lite-modal-open');
        });
        
        // Icon picker - select icon
        $(document).on('click', '.brandify-lite-icon-option', function() {
            var selectedIcon = $(this).data('icon');
            var menuId = $('#brandify-lite-icon-picker-modal').data('menu-id');
            var item = $('#brandify-lite-icon-picker-modal').data('menu-item');
            
            if (!window.menuConfig[menuId]) {
                window.menuConfig[menuId] = {};
            }
            
            window.menuConfig[menuId].icon = selectedIcon;
            item.attr('data-menu-icon', selectedIcon);
            item.find('.brandify-lite-menu-icon--img').remove();
            var $icon = item.find('.brandify-lite-menu-icon').not('.brandify-lite-menu-handle').first();
            if (!$icon.length) {
                item.find('.brandify-lite-menu-item-info .brandify-lite-submenu-toggle').after(
                    $('<span class="dashicons brandify-lite-menu-icon ' + selectedIcon + '" aria-hidden="true"></span>')
                );
            } else {
                $icon.attr('class', 'dashicons brandify-lite-menu-icon ' + selectedIcon);
            }
            
            // Close modal
            $('#brandify-lite-icon-picker-modal').fadeOut(200);
            $('body').removeClass('brandify-lite-modal-open');
            
            console.log('Changed icon for', menuId, 'to:', selectedIcon);
        });
        
        // Close icon picker modal
        $(document).on('click', '.brandify-lite-modal-close, .brandify-lite-modal-overlay', function() {
            $('#brandify-lite-icon-picker-modal').fadeOut(200);
            $('body').removeClass('brandify-lite-modal-open');
        });
        
        // Prevent modal content clicks from closing
        $(document).on('click', '.brandify-lite-modal-content', function(e) {
            e.stopPropagation();
        });
        
        // Icon picker search
        $(document).on('input', '#brandify-lite-icon-search', function() {
            var searchTerm = $(this).val().toLowerCase();
            
            $('.brandify-lite-icon-option').each(function() {
                var iconName = $(this).data('icon').toLowerCase();
                var iconTitle = $(this).attr('title').toLowerCase();
                
                if (iconName.includes(searchTerm) || iconTitle.includes(searchTerm)) {
                    $(this).show();
                } else {
                    $(this).hide();
                }
            });
        });
        
        // Toggle role selector
        $(document).on('click', '.brandify-lite-edit-roles', function(e) {
            e.preventDefault();
            var item = $(this).closest('.brandify-lite-menu-item');
            var roleSelector = item.find('.brandify-lite-role-selector');
            
            // Close other role selectors
            $('.brandify-lite-role-selector').not(roleSelector).slideUp(200);
            
            // Toggle this one
            roleSelector.slideToggle(200);
        });
        
        // Handle role checkbox changes
        $(document).on('change', '.brandify-lite-role-checkbox', function() {
            var menuId = $(this).data('menu-id');
            var roleValue = $(this).val();
            var isChecked = $(this).is(':checked');
            
            if (!window.menuConfig[menuId]) {
                window.menuConfig[menuId] = {};
            }
            
            if (!window.menuConfig[menuId].roles) {
                window.menuConfig[menuId].roles = [];
            }
            
            if (isChecked) {
                // Add role if not already present
                if (window.menuConfig[menuId].roles.indexOf(roleValue) === -1) {
                    window.menuConfig[menuId].roles.push(roleValue);
                }
            } else {
                // Remove role
                var index = window.menuConfig[menuId].roles.indexOf(roleValue);
                if (index > -1) {
                    window.menuConfig[menuId].roles.splice(index, 1);
                }
            }
            
            console.log('Updated roles for', menuId, ':', window.menuConfig[menuId].roles);
        });
        
        // Toggle submenu visibility
        $(document).on('click', '.brandify-lite-toggle-submenu-visibility', function(e) {
            e.preventDefault();
            var item = $(this).closest('.brandify-lite-submenu-item');
            
            // Just toggle CSS class
            if (item.hasClass('hidden')) {
                item.removeClass('hidden');
                $(this).text('Hide');
            } else {
                item.addClass('hidden');
                $(this).text('Show');
            }
            
            console.log('Toggled submenu visibility');
        });
        
        // Rename submenu item
        $(document).on('click', '.brandify-lite-rename-submenu', function() {
            var parentId = $(this).data('parent-id');
            var submenuId = $(this).data('submenu-id');
            var configKey = parentId + '||' + submenuId;
            var item = $(this).closest('.brandify-lite-submenu-item');
            var currentTitle = item.find('.brandify-lite-submenu-title').text().trim();
            
            var newTitle = prompt('Enter new submenu title:', currentTitle);
            
            if (newTitle && newTitle !== currentTitle) {
                if (!window.menuConfig[configKey]) {
                    window.menuConfig[configKey] = {};
                }
                
                window.menuConfig[configKey].title = newTitle.trim();
                item.find('.brandify-lite-submenu-title').text(newTitle.trim());
                console.log('Renamed submenu', configKey, 'to:', newTitle.trim());
            }
        });
        
        // Toggle submenu role selector
        $(document).on('click', '.brandify-lite-edit-submenu-roles', function(e) {
            e.preventDefault();
            var item = $(this).closest('.brandify-lite-submenu-item');
            var roleSelector = item.find('.brandify-lite-submenu-role-selector');
            
            // Close other submenu role selectors
            $('.brandify-lite-submenu-role-selector').not(roleSelector).slideUp(200);
            
            roleSelector.slideToggle(200);
        });
        
        // Handle submenu role checkbox changes
        $(document).on('change', '.brandify-lite-submenu-role-checkbox', function() {
            var parentId = $(this).data('parent-id');
            var submenuId = $(this).data('submenu-id');
            var configKey = parentId + '||' + submenuId;
            var roleValue = $(this).val();
            var isChecked = $(this).is(':checked');
            
            if (!window.menuConfig[configKey]) {
                window.menuConfig[configKey] = {};
            }
            
            if (!window.menuConfig[configKey].roles) {
                window.menuConfig[configKey].roles = [];
            }
            
            if (isChecked) {
                if (window.menuConfig[configKey].roles.indexOf(roleValue) === -1) {
                    window.menuConfig[configKey].roles.push(roleValue);
                }
            } else {
                var index = window.menuConfig[configKey].roles.indexOf(roleValue);
                if (index > -1) {
                    window.menuConfig[configKey].roles.splice(index, 1);
                }
            }
            
            console.log('Updated submenu roles for', configKey, ':', window.menuConfig[configKey].roles);
        });
        
        // Note: Save is now handled by regular form submission
        // No AJAX needed! The saveMenuConfiguration() function in the page
        // populates the hidden field and submits the form normally.
        
        // Export menu configuration
        $('#brandify-lite-export-menu').on('click', function() {
            $.ajax({
                url: brandifyLiteMenuEditor.ajaxurl,
                type: 'POST',
                data: {
                    action: 'brandify_lite_export_menu_config',
                    nonce: brandifyLiteMenuEditor.nonce
                },
                success: function(response) {
                    if (response.success) {
                        var dataStr = JSON.stringify(response.data, null, 2);
                        var dataUri = 'data:application/json;charset=utf-8,' + encodeURIComponent(dataStr);
                        
                        var exportFileDefaultName = 'brandify-lite-menu-' + Date.now() + '.json';
                        
                        var linkElement = document.createElement('a');
                        linkElement.setAttribute('href', dataUri);
                        linkElement.setAttribute('download', exportFileDefaultName);
                        linkElement.click();
                    }
                }
            });
        });
        
        // Import menu configuration
        $('#brandify-lite-import-menu-file').on('change', function(e) {
            var file = e.target.files[0];
            
            if (!file) {
                return;
            }
            
            var reader = new FileReader();
            reader.onload = function(event) {
                try {
                    var config = JSON.parse(event.target.result);
                    
                    $.ajax({
                        url: brandifyLiteMenuEditor.ajaxurl,
                        type: 'POST',
                        data: {
                            action: 'brandify_lite_import_menu_config',
                            nonce: brandifyLiteMenuEditor.nonce,
                            menu_config: JSON.stringify(config)
                        },
                        success: function(response) {
                            if (response.success) {
                                alert('Menu configuration imported!');
                                location.reload();
                            }
                        }
                    });
                } catch (error) {
                    alert('Invalid menu configuration file!');
                }
            };
            reader.readAsText(file);
        });
        
        // Note: Menu is now rendered server-side on page load
        // No need for AJAX loading or renderMenu function
        
        /**
         * Update menu order after sorting
         */
        function updateMenuOrder() {
            $('#brandify-lite-menu-list > .brandify-lite-menu-item').each(function(index) {
                var menuId = $(this).data('menu-id');
                
                if (!window.menuConfig[menuId]) {
                    window.menuConfig[menuId] = {};
                }
                
                window.menuConfig[menuId].order = index;
            });
            console.log('Updated menu order');
        }
        
        /**
         * Update submenu order after sorting
         */
        function updateSubmenuOrder(submenuList) {
            var parentId = submenuList.data('parent-id');
            
            submenuList.find('> .brandify-lite-submenu-item').each(function(index) {
                var submenuId = $(this).data('submenu-id');
                var configKey = parentId + '||' + submenuId;
                
                if (!window.menuConfig[configKey]) {
                    window.menuConfig[configKey] = {};
                }
                
                window.menuConfig[configKey].order = index;
            });
            
            console.log('Updated submenu order for parent:', parentId);
        }
        
    });
    
})(jQuery);


