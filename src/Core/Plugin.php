<?php

namespace Storix\Core;

use Storix\Modules\Story\StoryModule;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Plugin {
	private static ?self $instance = null;

	private function __construct() {
	}

	public static function instance(): self {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}

		return self::$instance;
	}

	public function boot(): void {
		$this->load_textdomain();
		$this->load_modules();
	}

	private function load_textdomain(): void {
		load_plugin_textdomain(
			'storix',
			false,
			dirname( STORIX_BASENAME ) . '/languages'
		);
	}

	private function load_modules(): void {
		( new StoryModule() )->register();
	}
}