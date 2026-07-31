<?php

declare(strict_types=1);

namespace Storix\Core;

use LogicException;
use Storix\Modules\Story\StoryModule;

/**
 * Main plugin bootstrap class.
 */
final class Plugin {

	/**
	 * Singleton instance.
	 *
	 * @var Plugin|null
	 */
	private static ?Plugin $instance = null;

	/**
	 * Whether boot has already run.
	 *
	 * @var bool
	 */
	private bool $booted = false;

	/**
	 * Get singleton instance.
	 */
	public static function instance(): Plugin {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}

		return self::$instance;
	}

	/**
	 * Boot plugin.
	 */
	public function boot(): void {
		if ( $this->booted ) {
			return;
		}

		$this->booted = true;

		add_action( 'plugins_loaded', array( $this, 'load_textdomain' ) );

		$this->register_modules();
	}

	/**
	 * Load plugin translations.
	 */
	public function load_textdomain(): void {
		load_plugin_textdomain(
			'storix',
			false,
			dirname( plugin_basename( STORIX_FILE ) ) . '/languages'
		);
	}

	/**
	 * Register plugin modules.
	 */
	private function register_modules(): void {
		( new StoryModule() )->register();
	}

	/**
	 * Constructor.
	 */
	private function __construct() {}

	/**
	 * Prevent cloning.
	 *
	 * @throws LogicException Always.
	 */
	public function __clone() {
		throw new LogicException( 'Cloning this class is forbidden.' );
	}

	/**
	 * Prevent unserialization.
	 *
	 * @throws LogicException Always.
	 */
	public function __wakeup() {
		throw new LogicException( 'Unserializing this class is forbidden.' );
	}
}
