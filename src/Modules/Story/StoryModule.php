<?php

namespace Storix\Modules\Story;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class StoryModule {
	public function register(): void {
		$post_type = new PostType();

		add_action( 'init', [ $post_type, 'register_post_type' ] );
	}
}