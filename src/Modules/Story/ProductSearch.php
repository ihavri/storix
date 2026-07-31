<?php

declare(strict_types=1);

namespace Storix\Modules\Story;

use WP_Query;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Handles WooCommerce AJAX product search for stories.
 */
final class ProductSearch {

	/**
	 * Register AJAX handlers.
	 */
	public function register(): void {
		add_action( 'wp_ajax_storix_search_products', array( $this, 'search_products' ) );
	}

	/**
	 * AJAX handler to search WooCommerce products by title or SKU.
	 */
	public function search_products(): void {
		if ( ! current_user_can( 'edit_posts' ) ) {
			wp_send_json_error(
				array(
					'message' => __( 'Permission denied.', 'storix' ),
				),
				403
			);
		}

		check_ajax_referer( 'storix_search_products', 'nonce' );

		if ( ! class_exists( 'WooCommerce' ) || ! post_type_exists( 'product' ) ) {
			wp_send_json_error(
				array(
					'message' => __( 'WooCommerce is not active.', 'storix' ),
				),
				400
			);
		}

		$keyword = isset( $_POST['keyword'] ) ? sanitize_text_field( wp_unslash( $_POST['keyword'] ) ) : '';

		if ( mb_strlen( $keyword ) < 2 ) {
			wp_send_json_success(
				array(
					'items' => array(),
				)
			);
		}

		$product_ids = $this->find_product_ids( $keyword );
		$results     = array();

		foreach ( $product_ids as $product_id ) {
			$product = function_exists( 'wc_get_product' ) ? wc_get_product( $product_id ) : false;

			if ( ! $product ) {
				continue;
			}

			$results[] = array(
				'id'    => (int) $product->get_id(),
				'title' => html_entity_decode( wp_strip_all_tags( $product->get_name() ), ENT_QUOTES, get_bloginfo( 'charset' ) ),
				'sku'   => (string) $product->get_sku(),
			);
		}

		wp_send_json_success(
			array(
				'items' => $results,
			)
		);
	}

	/**
	 * Find matching WooCommerce product IDs by title or SKU.
	 *
	 * @return int[]
	 */
	private function find_product_ids( string $keyword ): array {
		$keyword = trim( $keyword );

		if ( '' === $keyword ) {
			return array();
		}

		$title_query = new WP_Query(
			array(
				'post_type'              => 'product',
				'post_status'            => 'publish',
				'posts_per_page'         => 10,
				'ignore_sticky_posts'    => true,
				'no_found_rows'          => true,
				'fields'                 => 'ids',
				's'                      => $keyword,
				'orderby'                => 'date',
				'order'                  => 'DESC',
				'update_post_meta_cache' => false,
				'update_post_term_cache' => false,
			)
		);

		$sku_query = new WP_Query(
			array(
				'post_type'              => 'product',
				'post_status'            => 'publish',
				'posts_per_page'         => 10,
				'ignore_sticky_posts'    => true,
				'no_found_rows'          => true,
				'fields'                 => 'ids',
				'orderby'                => 'date',
				'order'                  => 'DESC',
				'update_post_meta_cache' => false,
				'update_post_term_cache' => false,
				'meta_query'             => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
					array(
						'key'     => '_sku',
						'value'   => $keyword,
						'compare' => 'LIKE',
					),
				),
			)
		);

		$ids = array_unique(
			array_map(
				'absint',
				array_merge(
					$title_query->posts,
					$sku_query->posts
				)
			)
		);

		return array_slice( array_values( array_filter( $ids ) ), 0, 10 );
	}
}