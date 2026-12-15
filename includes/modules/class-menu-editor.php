<?php
/**
 * Admin menu editor (Lite).
 *
 * @package Brandify_Lite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Rename, reorder, hide, and role-scope wp-admin menu items.
 */
class Brandify_Lite_Menu_Editor {

	const OPTION_KEY = 'brandify_lite_menu_editor';

	/**
	 * @var array<string,mixed>
	 */
	private $settings = array();

	/**
	 * Boot hooks.
	 */
	public function init() {
		$this->settings = self::get_settings();

		if ( ! empty( $this->settings['enabled'] ) ) {
			add_action( 'admin_menu', array( $this, 'customize_admin_menu' ), 99999 );
			add_action( 'admin_menu', array( $this, 'remove_restricted_menus' ), 999999 );
		}

		add_action( 'wp_ajax_brandify_lite_export_menu_config', array( $this, 'export_menu_config' ) );
		add_action( 'wp_ajax_brandify_lite_import_menu_config', array( $this, 'import_menu_config' ) );
	}

	/**
	 * @return array<string,mixed>
	 */
	public static function get_settings() {
		$defaults = array(
			'enabled'     => false,
			'menu_config' => array(),
		);

		$stored = get_option( self::OPTION_KEY, array() );
		if ( ! is_array( $stored ) ) {
			$stored = array();
		}

		return array_merge( $defaults, $stored );
	}

	/**
	 * Settings API sanitize (enable flag only from options.php).
	 *
	 * @param mixed $input Raw option.
	 * @return array<string,mixed>
	 */
	public static function sanitize_settings( $input ) {
		$current = self::get_settings();

		if ( ! is_array( $input ) ) {
			return $current;
		}

		$current['enabled'] = ! empty( $input['enabled'] );

		return $current;
	}

	/**
	 * Settings API / import sanitizer (preserve menu_config when omitted).
	 *
	 * @param mixed $input Raw option.
	 * @return array<string,mixed>
	 */
	public static function sanitize_option_bundle( $input ) {
		$current = self::get_settings();
		if ( ! is_array( $input ) ) {
			return $current;
		}

		$out = self::sanitize_settings( $input );

		if ( isset( $input['menu_config'] ) && is_array( $input['menu_config'] ) ) {
			$out['menu_config'] = self::sanitize_menu_config( $input['menu_config'] );
		} else {
			$out['menu_config'] = $current['menu_config'];
		}

		return $out;
	}

	/**
	 * @param array<string,mixed> $config Raw menu config.
	 * @return array<string,mixed>
	 */
	public static function sanitize_menu_config( $config ) {
		if ( ! is_array( $config ) ) {
			return array();
		}

		$sanitized = array();

		foreach ( $config as $menu_id => $settings ) {
			$menu_id = sanitize_text_field( (string) $menu_id );
			if ( '' === $menu_id || ! is_array( $settings ) ) {
				continue;
			}

			$entry = array();

			if ( isset( $settings['title'] ) ) {
				$entry['title'] = sanitize_text_field( $settings['title'] );
			}

			if ( isset( $settings['order'] ) ) {
				$entry['order'] = (int) $settings['order'];
			}

			if ( isset( $settings['visible'] ) ) {
				$entry['visible'] = (bool) $settings['visible'];
			}

			if ( isset( $settings['icon'] ) ) {
				$icon = sanitize_text_field( $settings['icon'] );
				if ( 0 === strpos( $icon, 'dashicons-' ) || 0 === strpos( $icon, 'dashicons ' ) ) {
					$entry['icon'] = preg_replace( '/^dashicons\s+/', 'dashicons-', $icon );
				} elseif ( preg_match( '#^[a-zA-Z0-9._/-]+$#', $icon ) ) {
					$entry['icon'] = $icon;
				}
			}

			if ( isset( $settings['roles'] ) && is_array( $settings['roles'] ) ) {
				$roles = array();
				foreach ( $settings['roles'] as $role ) {
					$clean = sanitize_key( $role );
					if ( '' !== $clean ) {
						$roles[] = $clean;
					}
				}
				$roles = array_values( array_unique( $roles ) );
				if ( ! empty( $roles ) ) {
					$entry['roles'] = $roles;
				}
			}

			if ( ! empty( $entry ) ) {
				$sanitized[ $menu_id ] = $entry;
			}
		}

		return $sanitized;
	}

	/**
	 * Merge sanitized menu config into stored settings.
	 *
	 * @param array<string,mixed> $menu_config Config.
	 * @return bool
	 */
	public static function save_menu_config( $menu_config ) {
		$settings                  = self::get_settings();
		$settings['menu_config']   = self::sanitize_menu_config( $menu_config );
		return update_option( self::OPTION_KEY, $settings, false );
	}

	/**
	 * @param string $raw_title Menu label HTML.
	 */
	public static function clean_menu_title( $raw_title ) {
		$title = wp_strip_all_tags( (string) $raw_title );
		$title = html_entity_decode( $title, ENT_QUOTES | ENT_HTML5, 'UTF-8' );
		$title = preg_replace( '/\s*\d+\s*.*$/', '', $title );
		$title = preg_replace( '/[^\p{L}\p{N}\s\-&]/u', '', $title );
		$title = preg_replace( '/\s+/', ' ', $title );
		return trim( $title );
	}

	/**
	 * @param string $hook_suffix Current admin page.
	 */
	public function is_menu_editor_screen( $hook_suffix ) {
		return false !== strpos( (string) $hook_suffix, 'brandify-lite-menus' );
	}

	/**
	 * Customize admin menu from config.
	 */
	public function customize_admin_menu() {
		global $menu, $submenu;

		$menu_config = $this->settings['menu_config'] ?? array();
		if ( empty( $menu_config ) || ! is_array( $menu ) ) {
			return;
		}

		foreach ( $menu as $key => $item ) {
			if ( ! isset( $item[2] ) ) {
				continue;
			}

			$menu_id = $item[2];
			if ( ! isset( $menu_config[ $menu_id ] ) ) {
				continue;
			}

			$config = $menu_config[ $menu_id ];

			if ( ! empty( $config['title'] ) ) {
				$menu[ $key ][0] = $config['title'];
			}

			if ( ! empty( $config['icon'] ) ) {
				$menu[ $key ][6] = $config['icon'];
			}

			if ( isset( $config['order'] ) ) {
				$menu[ $key ]['custom_order'] = (int) $config['order'];
			}
		}

		$items_with_order = array();
		foreach ( $menu as $key => $item ) {
			if ( isset( $item['custom_order'] ) ) {
				$items_with_order[] = array(
					'item'  => $item,
					'order' => (int) $item['custom_order'],
				);
			}
		}

		if ( ! empty( $items_with_order ) ) {
			usort(
				$items_with_order,
				function ( $a, $b ) {
					return $a['order'] - $b['order'];
				}
			);

			$new_menu       = array();
			$start_position = 2;

			foreach ( $items_with_order as $item_data ) {
				$new_menu[ $start_position ] = $item_data['item'];
				++$start_position;
			}

			foreach ( $menu as $key => $item ) {
				if ( ! isset( $item['custom_order'] ) ) {
					$new_menu[ $key + 1000 ] = $item;
				}
			}

			$menu = $new_menu;
		}

		if ( empty( $submenu ) || ! is_array( $submenu ) ) {
			return;
		}

		foreach ( $submenu as $parent_id => $subitems ) {
			if ( ! is_array( $subitems ) ) {
				continue;
			}

			foreach ( $subitems as $subkey => $subitem ) {
				if ( ! isset( $subitem[2] ) ) {
					continue;
				}

				$config_key = $parent_id . '||' . $subitem[2];
				if ( ! isset( $menu_config[ $config_key ] ) ) {
					continue;
				}

				$subconfig = $menu_config[ $config_key ];
				if ( ! empty( $subconfig['title'] ) ) {
					$submenu[ $parent_id ][ $subkey ][0] = $subconfig['title'];
				}
				if ( isset( $subconfig['order'] ) ) {
					$submenu[ $parent_id ][ $subkey ]['custom_order'] = (int) $subconfig['order'];
				}
			}

			uasort(
				$submenu[ $parent_id ],
				function ( $a, $b ) {
					$order_a = isset( $a['custom_order'] ) ? (int) $a['custom_order'] : 999;
					$order_b = isset( $b['custom_order'] ) ? (int) $b['custom_order'] : 999;
					return $order_a - $order_b;
				}
			);
		}
	}

	/**
	 * Hide menus by visibility + roles.
	 */
	public function remove_restricted_menus() {
		global $menu, $submenu;

		$menu_config = $this->settings['menu_config'] ?? array();
		if ( empty( $menu_config ) || ! is_array( $menu ) ) {
			return;
		}

		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- screen detection only.
		if ( isset( $_GET['page'] ) && 'brandify-lite-menus' === sanitize_text_field( wp_unslash( $_GET['page'] ) ) ) {
			return;
		}

		$user_roles = wp_get_current_user()->roles;

		foreach ( $menu as $key => $item ) {
			if ( ! isset( $item[2] ) || ! isset( $menu_config[ $item[2] ] ) ) {
				continue;
			}

			$config  = $menu_config[ $item[2] ];
			$menu_id = $item[2];

			if ( ! empty( $config['roles'] ) && ! $this->user_has_role( $user_roles, $config['roles'] ) ) {
				unset( $menu[ $key ] );
				if ( isset( $submenu[ $menu_id ] ) ) {
					unset( $submenu[ $menu_id ] );
				}
				continue;
			}

			if ( isset( $config['visible'] ) && ! $config['visible'] ) {
				unset( $menu[ $key ] );
				if ( isset( $submenu[ $menu_id ] ) ) {
					unset( $submenu[ $menu_id ] );
				}
			}
		}

		if ( empty( $submenu ) ) {
			return;
		}

		foreach ( $submenu as $parent_id => $subitems ) {
			if ( ! is_array( $subitems ) ) {
				continue;
			}

			foreach ( $subitems as $subkey => $subitem ) {
				if ( ! isset( $subitem[2] ) ) {
					continue;
				}

				$config_key = $parent_id . '||' . $subitem[2];
				if ( ! isset( $menu_config[ $config_key ] ) ) {
					continue;
				}

				$subconfig = $menu_config[ $config_key ];

				if ( ! empty( $subconfig['roles'] ) && ! $this->user_has_role( $user_roles, $subconfig['roles'] ) ) {
					unset( $submenu[ $parent_id ][ $subkey ] );
					continue;
				}

				if ( isset( $subconfig['visible'] ) && ! $subconfig['visible'] ) {
					unset( $submenu[ $parent_id ][ $subkey ] );
				}
			}
		}
	}

	/**
	 * @param array<int,string> $user_roles User roles.
	 * @param array<int,string> $allowed    Allowed roles.
	 */
	private function user_has_role( $user_roles, $allowed ) {
		foreach ( $user_roles as $role ) {
			if ( in_array( $role, $allowed, true ) ) {
				return true;
			}
		}
		return false;
	}

	/**
	 * Export JSON via AJAX.
	 */
	public function export_menu_config() {
		check_ajax_referer( 'brandify_lite_menu_editor', 'nonce' );

		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( array( 'message' => __( 'Permission denied.', 'brandify-lite' ) ) );
		}

		$settings = self::get_settings();
		wp_send_json_success( $settings['menu_config'] ?? array() );
	}

	/**
	 * Import JSON via AJAX.
	 */
	public function import_menu_config() {
		check_ajax_referer( 'brandify_lite_menu_editor', 'nonce' );

		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( array( 'message' => __( 'Permission denied.', 'brandify-lite' ) ) );
		}

		// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- sanitized after JSON decode.
		$raw    = isset( $_POST['menu_config'] ) ? wp_unslash( $_POST['menu_config'] ) : '{}';
		$config = json_decode( $raw, true );

		if ( JSON_ERROR_NONE !== json_last_error() || ! is_array( $config ) ) {
			wp_send_json_error( array( 'message' => __( 'Invalid JSON.', 'brandify-lite' ) ) );
		}

		self::save_menu_config( $config );
		wp_send_json_success( array( 'message' => __( 'Menu configuration imported.', 'brandify-lite' ) ) );
	}

	/**
	 * Resolve icon: saved config overrides core menu icon.
	 *
	 * @param string              $menu_id     Menu slug.
	 * @param string              $default_icon From $menu[6].
	 * @param array<string,mixed> $menu_config Saved config.
	 */
	public static function resolve_menu_icon( $menu_id, $default_icon, $menu_config ) {
		if ( isset( $menu_config[ $menu_id ]['icon'] ) && '' !== (string) $menu_config[ $menu_id ]['icon'] ) {
			return (string) $menu_config[ $menu_id ]['icon'];
		}
		return is_string( $default_icon ) ? $default_icon : '';
	}

	/**
	 * Normalize menu icon URL for editor preview (matches wp-admin patterns).
	 *
	 * @param string $icon Raw $menu[6] or saved icon.
	 */
	public static function normalize_menu_icon_src( $icon ) {
		$icon = trim( (string) $icon );
		if ( '' === $icon || 'none' === $icon || 'div' === $icon ) {
			return '';
		}

		if ( 0 === strpos( $icon, 'data:' ) || 0 === strpos( $icon, 'http://' ) || 0 === strpos( $icon, 'https://' ) || 0 === strpos( $icon, '//' ) ) {
			return $icon;
		}

		if ( isset( $icon[0] ) && '/' === $icon[0] ) {
			return site_url( $icon );
		}

		if ( preg_match( '#^wp-content/#i', $icon ) ) {
			return site_url( '/' . ltrim( $icon, '/' ) );
		}

		if ( preg_match( '#\.(svg|png|jpe?g|gif|webp)(\?|$)#i', $icon ) ) {
			return admin_url( $icon );
		}

		return '';
	}

	/**
	 * Whether the icon string is a dashicon (not an image).
	 *
	 * @param string $icon Icon value.
	 */
	public static function is_dashicon_menu_icon( $icon ) {
		$icon = trim( (string) $icon );
		if ( '' === $icon ) {
			return false;
		}
		if ( self::normalize_menu_icon_src( $icon ) ) {
			return false;
		}
		return (bool) preg_match( '/dashicons-/i', $icon ) || ! preg_match( '#\.(svg|png|jpe?g|gif|webp)(\?|$)#i', $icon );
	}

	/**
	 * Dashicon class list for markup.
	 *
	 * @param string $icon Icon value.
	 */
	public static function dashicon_class_list( $icon ) {
		$icon = trim( (string) $icon );
		if ( preg_match( '/(dashicons-[a-z0-9-]+)/i', $icon, $match ) ) {
			return 'dashicons brandify-lite-menu-icon ' . $match[1];
		}
		$slug = sanitize_key( str_replace( array( 'dashicons', ' ' ), array( '', '-' ), $icon ) );
		if ( '' === $slug ) {
			$slug = 'admin-generic';
		}
		if ( 0 !== strpos( $slug, 'dashicons-' ) ) {
			$slug = 'dashicons-' . $slug;
		}
		return 'dashicons brandify-lite-menu-icon ' . $slug;
	}

	/**
	 * Echo preview markup for the menu editor list (dashicon or image URL).
	 *
	 * @param string $icon Icon class or image URL.
	 */
	public static function render_menu_icon_markup( $icon ) {
		$icon = is_string( $icon ) ? trim( $icon ) : '';
		if ( '' === $icon || 'none' === $icon ) {
			echo '<span class="dashicons brandify-lite-menu-icon dashicons-admin-generic" aria-hidden="true"></span>';
			return;
		}

		$src = self::normalize_menu_icon_src( $icon );
		if ( $src ) {
			$safe_src = 0 === strpos( $src, 'data:' ) ? esc_attr( $src ) : esc_url( $src );
			printf(
				'<span class="brandify-lite-menu-icon brandify-lite-menu-icon--img" style="background-image:url(%s);" role="img" aria-hidden="true"></span>',
				$safe_src // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above.
			);
			return;
		}

		printf(
			'<span class="%s" aria-hidden="true"></span>',
			esc_attr( self::dashicon_class_list( $icon ) )
		);
	}

	/**
	 * Popular dashicons for parent menu icon picker.
	 *
	 * @return array<string,string>
	 */
	public static function dashicon_choices() {
		return array(
			'dashicons-admin-appearance'  => 'Appearance',
			'dashicons-admin-comments'    => 'Comments',
			'dashicons-admin-customizer'  => 'Customizer',
			'dashicons-admin-generic'     => 'Generic',
			'dashicons-admin-home'        => 'Home',
			'dashicons-admin-links'       => 'Links',
			'dashicons-admin-media'       => 'Media',
			'dashicons-admin-multisite'   => 'Multisite',
			'dashicons-admin-network'     => 'Network',
			'dashicons-admin-page'        => 'Page',
			'dashicons-admin-plugins'     => 'Plugins',
			'dashicons-admin-post'        => 'Post',
			'dashicons-admin-settings'    => 'Settings',
			'dashicons-admin-site'        => 'Site',
			'dashicons-admin-site-alt'    => 'Site Alt',
			'dashicons-admin-site-alt2'   => 'Site Alt 2',
			'dashicons-admin-site-alt3'   => 'Site Alt 3',
			'dashicons-admin-tools'       => 'Tools',
			'dashicons-admin-users'       => 'Users',
			'dashicons-album'             => 'Album',
			'dashicons-analytics'         => 'Analytics',
			'dashicons-archive'           => 'Archive',
			'dashicons-art'               => 'Art',
			'dashicons-awards'            => 'Awards',
			'dashicons-backup'            => 'Backup',
			'dashicons-book'              => 'Book',
			'dashicons-book-alt'          => 'Book Alt',
			'dashicons-building'          => 'Building',
			'dashicons-calendar'          => 'Calendar',
			'dashicons-calendar-alt'      => 'Calendar Alt',
			'dashicons-camera'            => 'Camera',
			'dashicons-cart'              => 'Cart',
			'dashicons-category'          => 'Category',
			'dashicons-chart-area'        => 'Chart Area',
			'dashicons-chart-bar'         => 'Chart Bar',
			'dashicons-chart-line'        => 'Chart Line',
			'dashicons-chart-pie'         => 'Chart Pie',
			'dashicons-clipboard'         => 'Clipboard',
			'dashicons-clock'             => 'Clock',
			'dashicons-cloud'             => 'Cloud',
			'dashicons-dashboard'         => 'Dashboard',
			'dashicons-email'             => 'Email',
			'dashicons-email-alt'         => 'Email Alt',
			'dashicons-feedback'          => 'Feedback',
			'dashicons-flag'              => 'Flag',
			'dashicons-format-gallery'    => 'Gallery',
			'dashicons-forms'             => 'Forms',
			'dashicons-groups'            => 'Groups',
			'dashicons-hammer'            => 'Hammer',
			'dashicons-heart'             => 'Heart',
			'dashicons-images-alt'        => 'Images',
			'dashicons-info'              => 'Info',
			'dashicons-layout'            => 'Layout',
			'dashicons-lightbulb'           => 'Lightbulb',
			'dashicons-location'          => 'Location',
			'dashicons-lock'              => 'Lock',
			'dashicons-megaphone'           => 'Megaphone',
			'dashicons-menu'              => 'Menu',
			'dashicons-money'             => 'Money',
			'dashicons-performance'       => 'Performance',
			'dashicons-phone'             => 'Phone',
			'dashicons-portfolio'         => 'Portfolio',
			'dashicons-products'          => 'Products',
			'dashicons-rss'               => 'RSS',
			'dashicons-search'            => 'Search',
			'dashicons-shield'            => 'Shield',
			'dashicons-share'             => 'Share',
			'dashicons-smiley'            => 'Smiley',
			'dashicons-star-empty'        => 'Star',
			'dashicons-store'               => 'Store',
			'dashicons-tag'                 => 'Tag',
			'dashicons-testimonial'         => 'Testimonial',
			'dashicons-tickets'             => 'Tickets',
			'dashicons-visibility'          => 'Visibility',
			'dashicons-welcome-view-site'   => 'View Site',
			'dashicons-wordpress'           => 'WordPress',
		);
	}
}