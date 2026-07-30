<?php

declare(strict_types=1);

namespace Storix\Core;

use Storix\Modules\Story\StoryModule;
use LogicException;

/**
 * Main plugin bootstrap class.
 */
final class Plugin
{
    /**
     * Singleton instance.
     */
    private static ?Plugin $instance = null;

    /**
     * Get singleton instance.
     */
    public static function instance(): Plugin
    {
        if ( null === self::$instance ) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Bootstraps the plugin services and modules.
     */
    public function boot(): void
    {
        add_action( 'plugins_loaded', [ $this, 'load_textdomain' ] );
        $this->register_modules();
    }

    /**
     * Loads plugin text domain for translation.
     */
    public function load_textdomain(): void
    {
        load_plugin_textdomain(
            'storix',
            false,
            dirname( plugin_basename( STORIX_FILE ) ) . '/languages'
        );
    }

    /**
     * Register active modules.
     */
    private function register_modules(): void
    {
        ( new StoryModule() )->register();
    }

    private function __construct() {}

    /**
     * Prevent cloning of the instance.
     *
     * @throws LogicException
     */
    public function __clone()
    {
        throw new LogicException( 'Unserializing instances of this class is forbidden.' );
    }

    /**
     * Prevent unserializing of the instance.
     *
     * @throws LogicException
     */
    public function __wakeup()
    {
        throw new LogicException( 'Unserializing instances of this class is forbidden.' );
    }
}