<?php

namespace Storix\Core;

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
	}

	private function load_textdomain(): void {
		load_plugin_textdomain(
			'storix',
			false,
			dirname( STORIX_BASENAME ) . '/languages'
		);
	}
}
