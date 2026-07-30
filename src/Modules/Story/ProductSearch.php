<?php

declare(strict_types=1);

namespace Storix\Modules\Story;

use WP_Query;

/**
 * Handles WooCommerce AJAX product search for stories.
 */
final class ProductSearch
{
    /**
     * Register AJAX action handlers.
     */
    public function register(): void
    {
        add_action( 'wp_ajax_storix_search_products', [ $this, 'search_products' ] );
    }

    /**
     * AJAX handler to search WooCommerce products by keyword or SKU.
     */
    public function search_products(): void
    {
        if ( ! current_user_can( 'edit_posts' ) ) {
            wp_send_json_error( [ 'message' => __( 'Permission denied.', 'storix' ) ], 403 );
        }

        check_ajax_referer( 'storix_search_products', 'nonce' );

        $keyword = isset( $_POST['keyword'] ) ? sanitize_text_field( wp_unslash( $_POST['keyword'] ) ) : '';

        if ( mb_strlen( $keyword ) < 2 ) {
            wp_send_json_success( [] );
        }

        if ( ! class_exists( 'WooCommerce' ) || ! post_type_exists( 'product' ) ) {
            wp_send_json_error( [ 'message' => __( 'WooCommerce is not active.', 'storix' ) ] );
        }

        $query = new WP_Query(
            [
                'post_type'           => 'product',
                'post_status'         => 'publish',
                'posts_per_page'      => 10,
                'ignore_sticky_posts' => true,
                'no_found_rows'       => true,
                's'                   => $keyword,
            ]
        );

        $results = [];

        if ( $query->have_posts() ) {
            foreach ( $query->posts as $product_post ) {
                $sku = (string) get_post_meta( $product_post->ID, '_sku', true );

                $results[] = [
                    'id'    => (int) $product_post->ID,
                    'title' => get_the_title( $product_post->ID ),
                    'sku'   => $sku,
                ];
            }
            wp_reset_postdata();
        }

        wp_send_json_success( $results );
    }
}