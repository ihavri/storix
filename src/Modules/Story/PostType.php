<?php

declare(strict_types=1);

namespace Storix\Modules\Story;

use DateTimeImmutable;
use Exception;
use Storix\Support\JalaliDate;
use WP_Admin_Bar;
use WP_Post;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Story custom post type and admin controller.
 */
final class PostType {

	public const POST_TYPE = 'storix_story';

	/**
	 * Register hooks.
	 */
	public function register(): void {
		add_action( 'init', array( $this, 'register_post_type' ) );
		add_action( 'admin_bar_menu', array( $this, 'register_admin_bar_menu' ), 90 );

		if ( is_admin() ) {
			$this->register_admin_hooks();
		}
	}

	/**
	 * Register admin hooks.
	 */
	private function register_admin_hooks(): void {
		add_action( 'add_meta_boxes', array( $this, 'register_meta_boxes' ) );
		add_action( 'add_meta_boxes', array( $this, 'remove_default_meta_boxes' ), 99 );
		add_action( 'save_post_' . self::POST_TYPE, array( $this, 'save_meta_boxes' ), 10, 2 );
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_admin_assets' ) );
		add_action( 'admin_head-post.php', array( $this, 'print_admin_screen_css' ) );
		add_action( 'admin_head-post-new.php', array( $this, 'print_admin_screen_css' ) );

		add_filter( 'manage_' . self::POST_TYPE . '_posts_columns', array( $this, 'get_admin_columns' ) );
		add_action( 'manage_' . self::POST_TYPE . '_posts_custom_column', array( $this, 'render_admin_column' ), 10, 2 );

		add_filter( 'post_row_actions', array( $this, 'filter_row_actions' ), 10, 2 );
		add_filter( 'use_block_editor_for_post_type', array( $this, 'disable_block_editor' ), 10, 2 );
		add_filter( 'get_sample_permalink_html', array( $this, 'hide_permalink_html' ), 10, 5 );
		add_filter( 'preview_post_link', array( $this, 'disable_preview_link' ), 10, 2 );
		add_filter( 'admin_body_class', array( $this, 'add_admin_body_class' ) );
	}

	/**
	 * Register Story post type.
	 */
	public function register_post_type(): void {
		register_post_type(
			self::POST_TYPE,
			array(
				'labels' => array(
					'name'                  => __( 'Stories', 'storix' ),
					'singular_name'         => __( 'Story', 'storix' ),
					'menu_name'             => __( 'Stories', 'storix' ),
					'name_admin_bar'        => __( 'Story', 'storix' ),
					'add_new'               => __( 'Add New', 'storix' ),
					'add_new_item'          => __( 'Add New Story', 'storix' ),
					'new_item'              => __( 'New Story', 'storix' ),
					'edit_item'             => __( 'Edit Story', 'storix' ),
					'view_item'             => __( 'View Story', 'storix' ),
					'all_items'             => __( 'All Stories', 'storix' ),
					'search_items'          => __( 'Search Stories', 'storix' ),
					'not_found'             => __( 'No stories found.', 'storix' ),
					'not_found_in_trash'    => __( 'No stories found in Trash.', 'storix' ),
					'featured_image'        => __( 'Story Cover Image', 'storix' ),
					'set_featured_image'    => __( 'Set story cover image', 'storix' ),
					'remove_featured_image' => __( 'Remove story cover image', 'storix' ),
					'use_featured_image'    => __( 'Use as story cover image', 'storix' ),
				),
				'public'              => false,
				'publicly_queryable'  => false,
				'exclude_from_search' => true,
				'show_ui'             => true,
				'show_in_menu'        => true,
				'show_in_admin_bar'   => true,
				'show_in_nav_menus'   => false,
				'show_in_rest'        => false,
				'has_archive'         => false,
				'rewrite'             => false,
				'query_var'           => false,
				'menu_icon'           => 'dashicons-format-status',
				'menu_position'       => 3,
				'supports'            => array( 'title', 'thumbnail' ),
				'capability_type'     => 'post',
				'map_meta_cap'        => true,
			)
		);
	}

	/**
	 * Register Story admin bar menu.
	 */
	public function register_admin_bar_menu( WP_Admin_Bar $admin_bar ): void {
		if ( ! is_admin() || ! current_user_can( 'edit_posts' ) ) {
			return;
		}

		$admin_bar->add_node(
			array(
				'id'    => 'storix_stories',
				'title' => __( 'Stories', 'storix' ),
				'href'  => admin_url( 'edit.php?post_type=' . self::POST_TYPE ),
			)
		);

		$admin_bar->add_node(
			array(
				'id'     => 'storix_stories_all',
				'parent' => 'storix_stories',
				'title'  => __( 'All Stories', 'storix' ),
				'href'   => admin_url( 'edit.php?post_type=' . self::POST_TYPE ),
			)
		);

		$admin_bar->add_node(
			array(
				'id'     => 'storix_stories_new',
				'parent' => 'storix_stories',
				'title'  => __( 'Add New Story', 'storix' ),
				'href'   => admin_url( 'post-new.php?post_type=' . self::POST_TYPE ),
			)
		);
	}

	/**
	 * Disable block editor for story post type.
	 */
	public function disable_block_editor( bool $use_block_editor, string $post_type ): bool {
		return self::POST_TYPE === $post_type ? false : $use_block_editor;
	}

	/**
	 * Remove permalink HTML for stories.
	 */
	public function hide_permalink_html( string $return, int $post_id, string $new_title, string $new_slug, WP_Post $post ): string {
		return self::POST_TYPE === $post->post_type ? '' : $return;
	}

	/**
	 * Disable preview link for stories.
	 */
	public function disable_preview_link( ?string $preview_link, WP_Post $post ): string {
		return self::POST_TYPE === $post->post_type ? '' : (string) $preview_link;
	}

	/**
	 * Add admin body class for targeted UI adjustments.
	 */
	public function add_admin_body_class( string $classes ): string {
		$screen = get_current_screen();

		if ( $screen && self::POST_TYPE === $screen->post_type ) {
			$classes .= ' storix-story-admin';
		}

		return $classes;
	}

	/**
	 * Remove default meta boxes that don't fit Story editor UX.
	 */
	public function remove_default_meta_boxes(): void {
		remove_meta_box( 'slugdiv', self::POST_TYPE, 'normal' );
		remove_meta_box( 'authordiv', self::POST_TYPE, 'normal' );
	}

	/**
	 * Register meta boxes.
	 */
	public function register_meta_boxes(): void {
		add_meta_box(
			'storix_story_editor',
			__( 'Story Configuration', 'storix' ),
			array( $this, 'render_editor_meta_box' ),
			self::POST_TYPE,
			'normal',
			'high'
		);
	}

	/**
	 * Enqueue admin assets only on Story editor screens.
	 */
	public function enqueue_admin_assets( string $hook ): void {
		$screen = get_current_screen();

		if ( ! $screen || self::POST_TYPE !== $screen->post_type || ! in_array( $hook, array( 'post.php', 'post-new.php' ), true ) ) {
			return;
		}

		wp_enqueue_media();

		wp_enqueue_style(
			'storix-admin-story-editor',
			STORIX_URL . 'assets/css/admin-story-editor.css',
			array(),
			STORIX_VERSION
		);

		wp_enqueue_script(
			'storix-admin-story-editor',
			STORIX_URL . 'assets/js/admin-story-editor.js',
			array( 'jquery', 'media-editor' ),
			STORIX_VERSION,
			true
		);

		wp_localize_script(
			'storix-admin-story-editor',
			'storixAdminData',
			array(
				'ajaxUrl' => admin_url( 'admin-ajax.php' ),
				'i18n'    => array(
					'selectMedia'        => __( 'Select Media', 'storix' ),
					'useMedia'           => __( 'Use this media', 'storix' ),
					'removeMedia'        => __( 'Remove media', 'storix' ),
					'searching'          => __( 'Searching...', 'storix' ),
					'noProductsFound'    => __( 'No products found.', 'storix' ),
					'searchPlaceholder'  => __( 'Search product name or SKU...', 'storix' ),
					'selectProduct'      => __( 'Select product', 'storix' ),
					'selectedProduct'    => __( 'Selected product:', 'storix' ),
					'noExpiration'       => __( 'No expiration date set', 'storix' ),
					'previewUnavailable' => __( 'Preview unavailable', 'storix' ),
				),
			)
		);
	}

	/**
	 * Print minimal targeted admin CSS to hide native elements that conflict with Story UX.
	 */
	public function print_admin_screen_css(): void {
		$screen = get_current_screen();

		if ( ! $screen || self::POST_TYPE !== $screen->post_type ) {
			return;
		}
		?>
		<style>
			.storix-story-admin #edit-slug-box,
			.storix-story-admin #preview-action,
			.storix-story-admin .page-title-action + .wp-header-end,
			.storix-story-admin #view-post-btn,
			.storix-story-admin #sample-permalink,
			.storix-story-admin .misc-pub-section.misc-pub-post-status .view-post-link,
			.storix-story-admin .misc-pub-visibility,
			.storix-story-admin .misc-pub-curtime {
				display: none !important;
			}
		</style>
		<?php
	}

	/**
	 * Render Story editor metabox.
	 */
	public function render_editor_meta_box( WP_Post $post ): void {
		if ( self::POST_TYPE !== $post->post_type ) {
			return;
		}

		$cover_id        = (int) get_post_meta( $post->ID, '_storix_cover_id', true );
		$story_type      = (string) get_post_meta( $post->ID, '_storix_story_type', true );
		$story_image_id  = (int) get_post_meta( $post->ID, '_storix_story_image_id', true );
		$story_video_url = (string) get_post_meta( $post->ID, '_storix_story_video_url', true );
		$button_text     = (string) get_post_meta( $post->ID, '_storix_button_text', true );
		$button_url      = (string) get_post_meta( $post->ID, '_storix_button_url', true );
		$product_id      = (int) get_post_meta( $post->ID, '_storix_product_id', true );
		$expires_at      = get_post_meta( $post->ID, '_storix_expires_at', true );

		$story_type = in_array( $story_type, array( 'image', 'video' ), true ) ? $story_type : 'image';

		$expires_value         = '';
		$expires_display       = '';
		$created_display       = '';
		$cover_preview_url     = '';
		$story_image_preview   = '';
		$selected_product_name = '';

		if ( ! empty( $expires_at ) && is_numeric( $expires_at ) ) {
			$expires_value   = wp_date( 'Y-m-d\TH:i', (int) $expires_at );
			$expires_display = JalaliDate::from_timestamp( (int) $expires_at, 'Y/m/d H:i' );
		}

		if ( ! empty( $post->post_date ) && '0000-00-00 00:00:00' !== $post->post_date ) {
			$created_display = JalaliDate::mysql_to_jalali( $post->post_date, 'Y/m/d H:i' );
		}

		if ( $cover_id > 0 ) {
			$cover_preview_url = (string) wp_get_attachment_image_url( $cover_id, 'thumbnail' );
		}

		if ( $story_image_id > 0 ) {
			$story_image_preview = (string) wp_get_attachment_image_url( $story_image_id, 'medium' );
		}

		if ( $product_id > 0 && function_exists( 'wc_get_product' ) ) {
			$product = wc_get_product( $product_id );

			if ( $product ) {
				$selected_product_name = sprintf(
					/* translators: 1: product name, 2: product ID */
					__( '%1$s (#%2$d)', 'storix' ),
					$product->get_name(),
					$product->get_id()
				);
			}
		}

		$title         = get_the_title( $post );
		$template_path = STORIX_PATH . 'templates/admin/story-meta-box.php';

		if ( file_exists( $template_path ) ) {
			include $template_path;
		}
	}

	/**
	 * Save Story meta box values.
	 */
	public function save_meta_boxes( int $post_id, WP_Post $post ): void {
		if ( self::POST_TYPE !== $post->post_type ) {
			return;
		}

		if ( ! isset( $_POST['storix_story_meta_nonce'] ) ) {
			return;
		}

		$nonce = sanitize_text_field( wp_unslash( $_POST['storix_story_meta_nonce'] ) );

		if ( ! wp_verify_nonce( $nonce, 'storix_story_save_meta' ) ) {
			return;
		}

		if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
			return;
		}

		if ( wp_is_post_revision( $post_id ) ) {
			return;
		}

		if ( ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}

		$cover_id        = isset( $_POST['storix_cover_id'] ) ? absint( $_POST['storix_cover_id'] ) : 0;
		$story_type      = isset( $_POST['storix_story_type'] ) ? sanitize_key( wp_unslash( $_POST['storix_story_type'] ) ) : 'image';
		$story_image_id  = isset( $_POST['storix_story_image_id'] ) ? absint( $_POST['storix_story_image_id'] ) : 0;
		$story_video_url = isset( $_POST['storix_story_video_url'] ) ? esc_url_raw( wp_unslash( $_POST['storix_story_video_url'] ) ) : '';
		$expires_raw     = isset( $_POST['storix_expires_at'] ) ? sanitize_text_field( wp_unslash( $_POST['storix_expires_at'] ) ) : '';
		$button_text     = isset( $_POST['storix_button_text'] ) ? sanitize_text_field( wp_unslash( $_POST['storix_button_text'] ) ) : '';
		$button_url      = isset( $_POST['storix_button_url'] ) ? esc_url_raw( wp_unslash( $_POST['storix_button_url'] ) ) : '';
		$product_id      = isset( $_POST['storix_product_id'] ) ? absint( $_POST['storix_product_id'] ) : 0;

		$story_type = in_array( $story_type, array( 'image', 'video' ), true ) ? $story_type : 'image';

		$expires_timestamp = null;

		if ( '' !== $expires_raw ) {
			try {
				$date              = new DateTimeImmutable( $expires_raw, wp_timezone() );
				$expires_timestamp = $date->getTimestamp();
			} catch ( Exception $e ) {
				$expires_timestamp = null;
			}
		}

		$this->update_or_delete_meta( $post_id, '_storix_cover_id', $cover_id > 0 ? $cover_id : '' );
		$this->update_or_delete_meta( $post_id, '_storix_story_type', $story_type );

		if ( 'image' === $story_type ) {
			$this->update_or_delete_meta( $post_id, '_storix_story_image_id', $story_image_id > 0 ? $story_image_id : '' );
			delete_post_meta( $post_id, '_storix_story_video_url' );
		} else {
			$this->update_or_delete_meta( $post_id, '_storix_story_video_url', $story_video_url );
			delete_post_meta( $post_id, '_storix_story_image_id' );
		}

		$this->update_or_delete_meta( $post_id, '_storix_button_text', $button_text );
		$this->update_or_delete_meta( $post_id, '_storix_button_url', $button_url );
		$this->update_or_delete_meta( $post_id, '_storix_product_id', $product_id > 0 ? $product_id : '' );

		if ( null !== $expires_timestamp ) {
			update_post_meta( $post_id, '_storix_expires_at', $expires_timestamp );
		} else {
			delete_post_meta( $post_id, '_storix_expires_at' );
		}
	}

	/**
	 * Update or delete post meta depending on empty value.
	 *
	 * @param int               $post_id Post ID.
	 * @param string            $meta_key Meta key.
	 * @param string|int|float  $value Meta value.
	 */
	private function update_or_delete_meta( int $post_id, string $meta_key, $value ): void {
		if ( '' === $value || null === $value ) {
			delete_post_meta( $post_id, $meta_key );
			return;
		}

		update_post_meta( $post_id, $meta_key, $value );
	}

	/**
	 * Custom columns for Stories admin list.
	 */
	public function get_admin_columns( array $columns ): array {
		return array(
			'cb'         => $columns['cb'] ?? '',
			'title'      => __( 'Title', 'storix' ),
			'author'     => __( 'Author', 'storix' ),
			'status'     => __( 'Status', 'storix' ),
			'created_at' => __( 'Created At', 'storix' ),
			'expires_at' => __( 'Expires At', 'storix' ),
		);
	}

	/**
	 * Render custom column values.
	 */
	public function render_admin_column( string $column, int $post_id ): void {
		switch ( $column ) {
			case 'status':
				$status_object = get_post_status_object( get_post_status( $post_id ) );
				echo esc_html( $status_object ? $status_object->label : __( 'Unknown', 'storix' ) );
				break;

			case 'created_at':
				$post = get_post( $post_id );

				if ( $post && ! empty( $post->post_date ) && '0000-00-00 00:00:00' !== $post->post_date ) {
					$jalali = JalaliDate::mysql_to_jalali( $post->post_date, 'Y/m/d H:i' );
					echo esc_html( '' !== $jalali ? $jalali : get_the_date( get_option( 'date_format' ) . ' ' . get_option( 'time_format' ), $post_id ) );
				} else {
					echo '&mdash;';
				}
				break;

			case 'expires_at':
				$expires_at = get_post_meta( $post_id, '_storix_expires_at', true );

				if ( ! empty( $expires_at ) && is_numeric( $expires_at ) ) {
					$jalali = JalaliDate::from_timestamp( (int) $expires_at, 'Y/m/d H:i' );
					echo esc_html( '' !== $jalali ? $jalali : wp_date( get_option( 'date_format' ) . ' ' . get_option( 'time_format' ), (int) $expires_at ) );
				} else {
					echo '&mdash;';
				}
				break;
		}
	}

	/**
	 * Keep native Edit action and remove irrelevant actions.
	 */
	public function filter_row_actions( array $actions, WP_Post $post ): array {
		if ( self::POST_TYPE !== $post->post_type ) {
			return $actions;
		}

		unset( $actions['view'] );
		unset( $actions['inline hide-if-no-js'] );
		unset( $actions['inline'] );
		unset( $actions['trash'] );
		return $actions;
	}
}