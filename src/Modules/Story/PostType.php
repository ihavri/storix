<?php

namespace Storix\Modules\Story;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class PostType {
	public function register_post_type(): void {
		$labels = [
			'name'               => __( 'Stories', 'storix' ),
			'singular_name'      => __( 'Story', 'storix' ),
			'menu_name'          => __( 'Stories', 'storix' ),
			'name_admin_bar'     => __( 'Story', 'storix' ),
			'add_new'            => __( 'Add New', 'storix' ),
			'add_new_item'       => __( 'Add New Story', 'storix' ),
			'new_item'           => __( 'New Story', 'storix' ),
			'edit_item'          => __( 'Edit Story', 'storix' ),
			'view_item'          => __( 'View Story', 'storix' ),
			'all_items'          => __( 'Stories', 'storix' ),
			'search_items'       => __( 'Search Stories', 'storix' ),
			'parent_item_colon'  => __( 'Parent Stories:', 'storix' ),
			'not_found'          => __( 'No stories found.', 'storix' ),
			'not_found_in_trash' => __( 'No stories found in Trash.', 'storix' ),
		];

		$args = [
			'labels'             => $labels,
			'public'             => true,
			'publicly_queryable' => true,
			'show_ui'            => true,
			'show_in_menu'       => true,
			'show_in_nav_menus'  => true,
			'show_in_admin_bar'  => true,
			'menu_position'      => 6,
			'menu_icon'          => 'dashicons-format-aside',
			'capability_type'    => 'post',
			'hierarchical'       => false,
			'supports'           => [ 'title', 'editor', 'thumbnail', 'excerpt', 'author' ],
			'has_archive'        => true,
			'rewrite'            => [ 'slug' => 'stories' ],
			'show_in_rest'       => true,
		];

		register_post_type( 'storix_story', $args );
	}
}