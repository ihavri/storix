<?php

namespace Storix\Core;

use Storix\Modules\Story\PostType;

final class Plugin
{
    private static ?self $instance = null;

    private function __construct()
    {
    }

    public static function instance(): self
    {
        if (null === self::$instance) {
            self::$instance = new self();
        }

        return self::$instance;
    }

    public function boot(): void
    {
        add_action('init', [$this, 'load_textdomain']);
        add_action('init', [$this, 'register_modules']);
    }

    public function load_textdomain(): void
    {
        load_plugin_textdomain(
            'storix',
            false,
            dirname(plugin_basename(STORIX_FILE)) . '/languages'
        );
    }

    public function register_modules(): void
    {
        (new PostType())->register();
    }
}