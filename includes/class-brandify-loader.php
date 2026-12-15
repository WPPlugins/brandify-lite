<?php
/**
 * Lazy module loader — one hook surface per module.
 *
 * @package Brandify_Lite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registers callables and invokes them on admin_init / init as needed.
 */
class Brandify_Lite_Loader {

	/**
	 * Module factories.
	 *
	 * @var array<string,callable>
	 */
	private $modules = array();

	/**
	 * Register a module factory.
	 *
	 * @param string   $id      Module id.
	 * @param callable $factory Returns module instance.
	 */
	public function register_module( $id, $factory ) {
		$this->modules[ $id ] = $factory;
	}

	/**
	 * Boot registered modules.
	 */
	public function boot() {
		foreach ( $this->modules as $id => $factory ) {
			if ( ! is_callable( $factory ) ) {
				continue;
			}
			$module = call_user_func( $factory );
			if ( is_object( $module ) && method_exists( $module, 'init' ) ) {
				$module->init();
			}
		}
	}
}