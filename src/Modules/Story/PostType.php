<?php

namespace Storix\Modules\Story;

final class PostType
{
    public function register(): void
    {
        register_post_type(
            'storix_story',
            [
                'labels' => [
                    'name'                  => __('Stories', 'storix'),
                    'singular_name'         => __('Story', 'storix'),
                    'menu_name'             => __('Stories', 'storix'),
                    'name_admin_bar'        => __('Story', 'storix'),
                    'add_new'               => __('Add New', 'storix'),
                    'add_new_item'          => __('Add New Story', 'storix'),
                    'new_item'              => __('New Story', 'storix'),
                    'edit_item'             => __('Edit Story', 'storix'),
                    'view_item'             => __('View Story', 'storix'),
                    'all_items'             => __('Stories', 'storix'),
                    'search_items'          => __('Search Stories', 'storix'),
                    'parent_item_colon'     => __('Parent Stories:', 'storix'),
                    'not_found'             => __('No stories found.', 'storix'),
                    'not_found_in_trash'    => __('No stories found in Trash.', 'storix'),
                    'featured_image'        => __('Story Cover Image', 'storix'),
                    'set_featured_image'    => __('Set story cover image', 'storix'),
                    'remove_featured_image' => __('Remove story cover image', 'storix'),
                    'use_featured_image'    => __('Use as story cover image', 'storix'),
                    'archives'              => __('Story Archives', 'storix'),
                    'insert_into_item'      => __('Insert into story', 'storix'),
                    'uploaded_to_this_item' => __('Uploaded to this story', 'storix'),
                    'filter_items_list'     => __('Filter stories list', 'storix'),
                    'items_list_navigation' => __('Stories list navigation', 'storix'),
                    'items_list'            => __('Stories list', 'storix'),
                ],
                'public'              => true,
                'show_ui'             => true,
                'show_in_menu'        => true,
                'show_in_admin_bar'   => true,
                'show_in_nav_menus'   => true,
                'show_in_rest'        => true,
                'has_archive'         => true,
                'rewrite'             => ['slug' => 'stories'],
                'supports'            => ['title', 'editor', 'thumbnail'],
                'menu_icon'           => 'dashicons-format-status',
                'menu_position'       => 3,
                'capability_type'     => 'post',
                'map_meta_cap'        => true,
            ]
        );
    }
}