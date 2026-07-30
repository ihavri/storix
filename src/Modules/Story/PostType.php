<?php

declare(strict_types=1);

namespace Storix\Modules\Story;

use WP_Post;
use DateTimeImmutable;
use DateTimeZone;

/**
 * Custom Post Type registration and admin interface management for Stories.
 */
final class PostType
{
    public const POST_TYPE = 'storix_story';

    /**
     * Register post type and associated admin hooks.
     */
    public function register(): void
    {
        add_action( 'init', [ $this, 'register_post_type' ] );

        if ( is_admin() ) {
            $this->register_admin_hooks();
        }
    }

    /**
     * Register admin-specific actions and filters.
     */
    private function register_admin_hooks(): void
    {
        add_action( 'add_meta_boxes', [ $this, 'register_meta_boxes' ] );
        add_action( 'save_post_' . self::POST_TYPE, [ $this, 'save_meta_boxes' ], 10, 2 );
        add_action( 'admin_enqueue_scripts', [ $this, 'enqueue_admin_assets' ] );

        add_filter( 'manage_' . self::POST_TYPE . '_posts_columns', [ $this, 'get_admin_columns' ] );
        add_action( 'manage_' . self::POST_TYPE . '_posts_custom_column', [ $this, 'render_admin_column' ], 10, 2 );

        add_filter( 'use_block_editor_for_post_type', [ $this, 'disable_block_editor' ], 10, 2 );
        add_filter( 'get_sample_permalink_html', [ $this, 'hide_permalink_html' ], 10, 5 );
        add_filter( 'post_type_link', [ $this, 'disable_post_type_link' ], 10, 2 );
        add_filter( 'preview_post_link', [ $this, 'disable_preview_link' ], 10, 2 );
    }

    /**
     * Register Story Custom Post Type.
     */
    public function register_post_type(): void
    {
        register_post_type(
            self::POST_TYPE,
            [
                'labels' => [
                    'name'                  => __( 'Stories', 'storix' ),
                    'singular_name'         => __( 'Story', 'storix' ),
                    'menu_name'             => __( 'Stories', 'storix' ),
                    'name_admin_bar'        => __( 'Story', 'storix' ),
                    'add_new'               => __( 'Add New', 'storix' ),
                    'add_new_item'          => __( 'Add New Story', 'storix' ),
                    'new_item'              => __( 'New Story', 'storix' ),
                    'edit_item'             => __( 'Edit Story', 'storix' ),
                    'view_item'             => __( 'View Story', 'storix' ),
                    'all_items'             => __( 'Stories', 'storix' ),
                    'search_items'          => __( 'Search Stories', 'storix' ),
                    'parent_item_colon'     => __( 'Parent Stories:', 'storix' ),
                    'not_found'             => __( 'No stories found.', 'storix' ),
                    'not_found_in_trash'    => __( 'No stories found in Trash.', 'storix' ),
                    'featured_image'        => __( 'Story Cover Image', 'storix' ),
                    'set_featured_image'    => __( 'Set story cover image', 'storix' ),
                    'remove_featured_image' => __( 'Remove story cover image', 'storix' ),
                    'use_featured_image'    => __( 'Use as story cover image', 'storix' ),
                ],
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
                'supports'            => [ 'title', 'author' ],
                'menu_icon'           => 'dashicons-format-status',
                'menu_position'       => 3,
                'capability_type'     => 'post',
                'map_meta_cap'        => true,
            ]
        );
    }

    /**
     * Disable Gutenberg editor for stories.
     */
    public function disable_block_editor( bool $use_block_editor, string $post_type ): bool
    {
        return self::POST_TYPE === $post_type ? false : $use_block_editor;
    }

    /**
     * Remove permalink section in edit screen.
     */
    public function hide_permalink_html( string $return, int $post_id, string $new_title, string $new_slug, WP_Post $post ): string
    {
        return self::POST_TYPE === $post->post_type ? '' : $return;
    }

    /**
     * Disable public post link.
     */
    public function disable_post_type_link( string $post_link, WP_Post $post ): string
    {
        return self::POST_TYPE === $post->post_type ? '' : $post_link;
    }

    /**
     * Disable preview link.
     */
    public function disable_preview_link( string $preview_link, WP_Post $post ): string
    {
        return self::POST_TYPE === $post->post_type ? '' : $preview_link;
    }

    /**
     * Register meta boxes for story editor.
     */
    public function register_meta_boxes(): void
    {
        add_meta_box(
            'storix_story_editor',
            __( 'Story Configuration', 'storix' ),
            [ $this, 'render_editor_meta_box' ],
            self::POST_TYPE,
            'normal',
            'high'
        );
    }

    /**
     * Enqueue styles and scripts for post editor.
     */
    public function enqueue_admin_assets( string $hook ): void
    {
        global $post_type;

        if ( ! in_array( $hook, [ 'post-new.php', 'post.php' ], true ) || self::POST_TYPE !== $post_type ) {
            return;
        }

        wp_enqueue_media();

        wp_add_inline_style(
            'wp-admin',
            '
            #poststuff #post-body.columns-2 { margin-right: 320px; }
            #poststuff #postbox-container-1 { width: 300px; }
            #poststuff #postbox-container-2 { width: auto; float:none; }

            .storix-editor-wrap {
                display: grid;
                grid-template-columns: 380px 1fr;
                gap: 20px;
                align-items: start;
            }
            @media (max-width: 1200px) {
                .storix-editor-wrap { grid-template-columns: 1fr; }
            }

            .storix-preview-phone {
                background: #0f0f12;
                border-radius: 22px;
                overflow: hidden;
                position: sticky;
                top: 32px;
                min-height: 600px;
                box-shadow: 0 10px 30px rgba(0,0,0,.15);
                border: 1px solid rgba(255,255,255,.06);
            }
            .storix-preview-header {
                height: 52px;
                padding: 12px 14px;
                display: flex;
                align-items: center;
                justify-content: space-between;
                color: #fff;
                font-weight: 600;
                font-size: 13px;
            }
            .storix-preview-media {
                position: relative;
                background: #121217;
                min-height: 480px;
            }
            .storix-preview-media img,
            .storix-preview-media video {
                width: 100%;
                height: auto;
                display: block;
            }
            .storix-preview-footer {
                position: absolute;
                left: 0;
                right: 0;
                bottom: 0;
                padding: 12px;
                background: linear-gradient(180deg, rgba(0,0,0,0) 0%, rgba(0,0,0,.75) 100%);
                color: #fff;
            }
            .storix-preview-button {
                display: inline-flex;
                align-items: center;
                gap: 8px;
                background: #fff;
                color: #111;
                padding: 8px 16px;
                border-radius: 999px;
                text-decoration: none;
                font-size: 12px;
                font-weight: 700;
            }

            .storix-form {
                background: #fff;
                border: 1px solid #e5e7eb;
                border-radius: 12px;
                padding: 20px;
            }
            .storix-row { margin-bottom: 16px; }
            .storix-row label { display: block; font-weight: 600; margin-bottom: 6px; }
            .storix-row .widefat { border-radius: 8px; }
            .storix-inline { display: flex; gap: 12px; align-items: center; flex-wrap: wrap; }
            .storix-media-preview img { max-width: 180px; height: auto; display: block; margin-top: 10px; border-radius: 8px; border: 1px solid #e5e7eb; }
            .storix-divider { height: 1px; background: #e5e7eb; margin: 20px 0; }

            .storix-product-search-results {
                margin-top: 8px;
                border: 1px solid #e5e7eb;
                border-radius: 8px;
                max-height: 200px;
                overflow-y: auto;
                background: #fff;
            }
            .storix-product-search-item {
                padding: 10px 12px;
                border-bottom: 1px solid #f1f5f9;
                cursor: pointer;
            }
            .storix-product-search-item:last-child { border-bottom: none; }
            .storix-product-search-item:hover { background: #f8fafc; }
            .storix-selected-product {
                margin-top: 10px;
                padding: 10px 12px;
                border: 1px solid #e5e7eb;
                border-radius: 8px;
                background: #f9fafb;
                font-weight: 500;
            }
            '
        );

        wp_add_inline_script(
            'jquery-core',
            '
            jQuery(function($){
                let mediaFrames = {};

                function storixBindMedia(buttonClass, inputField, previewContainer, imageOnly) {
                    $(document).on("click", buttonClass, function(e){
                        e.preventDefault();

                        if (mediaFrames[buttonClass]) {
                            mediaFrames[buttonClass].open();
                            return;
                        }

                        mediaFrames[buttonClass] = wp.media({
                            title: "' . esc_js( __( 'Select Media', 'storix' ) ) . '",
                            button: { text: "' . esc_js( __( 'Use this media', 'storix' ) ) . '" },
                            multiple: false,
                            library: imageOnly ? { type: "image" } : {}
                        });

                        mediaFrames[buttonClass].on("select", function(){
                            const attachment = mediaFrames[buttonClass].state().get("selection").first().toJSON();
                            $(inputField).val(attachment.id).trigger("change");

                            if (attachment.url) {
                                $(previewContainer).html("<img src=\\"" + attachment.url + "\\" alt=\\"\\" />");
                                storixUpdatePreview();
                            }
                        });

                        mediaFrames[buttonClass].open();
                    });
                }

                function storixToggleStoryType() {
                    const type = $("input[name=\\"storix_story_type\\"]:checked").val();
                    if (type === "image") {
                        $(".storix-type-image").show();
                        $(".storix-type-video").hide();
                    } else {
                        $(".storix-type-image").hide();
                        $(".storix-type-video").show();
                    }
                }

                function storixUpdatePreview() {
                    const title = $("#title").val() || "";
                    const buttonText = $("#storix_button_text").val() || "";
                    const buttonUrl = $("#storix_button_url").val() || "#";
                    const type = $("input[name=\\"storix_story_type\\"]:checked").val();

                    $("#storix-preview-title").text(title);

                    if (buttonText.length) {
                        $("#storix-preview-button").text(buttonText).attr("href", buttonUrl).show();
                    } else {
                        $("#storix-preview-button").hide();
                    }

                    const videoUrl = $("#storix_story_video_url").val() || "";
                    const coverImg = $("#storix-cover-preview img").attr("src") || "";
                    const storyImg = $("#storix-story-image-preview img").attr("src") || "";

                    if (coverImg.length) {
                        $("#storix-preview-avatar").attr("src", coverImg).show();
                    } else {
                        $("#storix-preview-avatar").hide();
                    }

                    if (type === "image") {
                        if (storyImg.length) {
                            $("#storix-preview-media").html("<img src=\\"" + storyImg + "\\" alt=\\"\\" />");
                        } else {
                            $("#storix-preview-media").empty();
                        }
                    } else {
                        if (videoUrl.length) {
                            $("#storix-preview-media").html("<video controls muted playsinline src=\\"" + videoUrl + "\\"></video>");
                        } else {
                            $("#storix-preview-media").empty();
                        }
                    }
                }

                storixBindMedia(".storix-select-cover", "#storix_cover_id", "#storix-cover-preview", true);
                storixBindMedia(".storix-select-image", "#storix_story_image_id", "#storix-story-image-preview", true);

                $(document).on("change", "input[name=\\"storix_story_type\\"]", function(){
                    storixToggleStoryType();
                    storixUpdatePreview();
                });

                $(document).on("input change", "#title, #storix_button_text, #storix_button_url, #storix_story_video_url", function(){
                    storixUpdatePreview();
                });

                let searchTimer = null;
                $(document).on("input", "#storix_product_search", function(){
                    clearTimeout(searchTimer);
                    const keyword = $(this).val();

                    if (keyword.length < 2) {
                        $("#storix-product-search-results").empty();
                        return;
                    }

                    searchTimer = setTimeout(function(){
                        $.ajax({
                            url: ajaxurl,
                            method: "POST",
                            dataType: "json",
                            data: {
                                action: "storix_search_products",
                                keyword: keyword,
                                nonce: $("#storix_product_search_nonce").val()
                            },
                            success: function(response) {
                                const $container = $("#storix-product-search-results").empty();
                                if (response.success && response.data.length) {
                                    response.data.forEach(function(item){
                                        const label = item.sku ? item.title + " (SKU: " + item.sku + ")" : item.title;
                                        $container.append(
                                            $("<div>")
                                                .addClass("storix-product-search-item")
                                                .attr("data-id", item.id)
                                                .text(label)
                                        );
                                    });
                                } else {
                                    $container.append(
                                        $("<div>")
                                            .addClass("storix-product-search-item")
                                            .text(response.data.message || "' . esc_js( __( 'No products found.', 'storix' ) ) . '")
                                    );
                                }
                            }
                        });
                    }, 300);
                });

                $(document).on("click", ".storix-product-search-item", function(){
                    const id = $(this).data("id");
                    if (!id) return;

                    $("#storix_product_id").val(id);
                    $("#storix-selected-product").text($(this).text()).show();
                    $("#storix-product-search-results").empty();
                    storixUpdatePreview();
                });

                storixToggleStoryType();
                storixUpdatePreview();
            });
            '
        );
    }

    /**
     * Render the metabox UI for editing stories.
     */
    public function render_editor_meta_box( WP_Post $post ): void
    {
        if ( self::POST_TYPE !== $post->post_type ) {
            return;
        }

        wp_nonce_field( 'storix_story_save_meta', 'storix_story_meta_nonce' );

        $cover_id        = (int) get_post_meta( $post->ID, '_storix_cover_id', true );
        $story_type      = (string) get_post_meta( $post->ID, '_storix_story_type', true );
        $story_type      = in_array( $story_type, [ 'image', 'video' ], true ) ? $story_type : 'image';
        $story_image_id  = (int) get_post_meta( $post->ID, '_storix_story_image_id', true );
        $story_video_url = (string) get_post_meta( $post->ID, '_storix_story_video_url', true );
        $expires_at      = get_post_meta( $post->ID, '_storix_expires_at', true );

        $button_text = (string) get_post_meta( $post->ID, '_storix_button_text', true );
        $button_url  = (string) get_post_meta( $post->ID, '_storix_button_url', true );
        $product_id  = (int) get_post_meta( $post->ID, '_storix_product_id', true );

        $cover_url = $cover_id ? wp_get_attachment_image_url( $cover_id, 'medium' ) : '';
        $image_url = $story_image_id ? wp_get_attachment_image_url( $story_image_id, 'medium' ) : '';

        $expires_value = '';
        if ( ! empty( $expires_at ) && is_numeric( $expires_at ) ) {
            $expires_value = wp_date( 'Y-m-d\TH:i', (int) $expires_at );
        }

        $product_label = '';
        if ( $product_id && function_exists( 'wc_get_product' ) ) {
            $product = wc_get_product( $product_id );
            if ( $product ) {
                $product_label = sprintf( '%s (#%d)', $product->get_name(), $product->get_id() );
            }
        }

        $title = get_the_title( $post );
        ?>
        <div class="storix-editor-wrap">
            <div class="storix-preview-phone">
                <div class="storix-preview-header">
                    <span id="storix-preview-title"><?php echo esc_html( $title ); ?></span>
                    <img id="storix-preview-avatar" src="<?php echo esc_url( $cover_url ); ?>" style="<?php echo $cover_url ? '' : 'display:none;'; ?>width:28px;height:28px;border-radius:999px;object-fit:cover;" alt="">
                </div>
                <div class="storix-preview-media" id="storix-preview-media"></div>
                <div class="storix-preview-footer">
                    <a id="storix-preview-button" class="storix-preview-button" href="#" <?php echo $button_text ? '' : 'style="display:none;"'; ?>>
                        <?php echo esc_html( $button_text ); ?>
                    </a>
                </div>
            </div>

            <div class="storix-form">
                <div class="storix-row">
                    <label><?php echo esc_html__( 'Title', 'storix' ); ?></label>
                    <div class="storix-inline">
                        <span class="description"><?php echo esc_html__( 'Use standard post title input above.', 'storix' ); ?></span>
                    </div>
                </div>

                <div class="storix-row">
                    <label for="storix_cover_id"><?php echo esc_html__( 'Cover Image', 'storix' ); ?> <span style="color:#dc2626">*</span></label>
                    <input type="hidden" id="storix_cover_id" name="storix_cover_id" value="<?php echo esc_attr( (string) $cover_id ); ?>">
                    <button type="button" class="button storix-select-cover"><?php echo esc_html__( 'Select Media', 'storix' ); ?></button>
                    <div id="storix-cover-preview" class="storix-media-preview">
                        <?php if ( $cover_url ) : ?>
                            <img src="<?php echo esc_url( $cover_url ); ?>" alt="">
                        <?php endif; ?>
                    </div>
                </div>

                <div class="storix-row">
                    <label><?php echo esc_html__( 'Story Type', 'storix' ); ?> <span style="color:#dc2626">*</span></label>
                    <div class="storix-inline">
                        <label><input type="radio" name="storix_story_type" value="image" <?php checked( $story_type, 'image' ); ?>> <?php echo esc_html__( 'Image', 'storix' ); ?></label>
                        <label><input type="radio" name="storix_story_type" value="video" <?php checked( $story_type, 'video' ); ?>> <?php echo esc_html__( 'Video', 'storix' ); ?></label>
                    </div>
                </div>

                <div class="storix-row storix-type-video">
                    <label for="storix_story_video_url"><?php echo esc_html__( 'Direct Video URL', 'storix' ); ?> <span style="color:#dc2626">*</span></label>
                    <input type="url" id="storix_story_video_url" name="storix_story_video_url" class="widefat" value="<?php echo esc_url( $story_video_url ); ?>" placeholder="https://example.com/video.mp4">
                </div>

                <div class="storix-row storix-type-image">
                    <label for="storix_story_image_id"><?php echo esc_html__( 'Story Image', 'storix' ); ?> <span style="color:#dc2626">*</span></label>
                    <input type="hidden" id="storix_story_image_id" name="storix_story_image_id" value="<?php echo esc_attr( (string) $story_image_id ); ?>">
                    <button type="button" class="button storix-select-image"><?php echo esc_html__( 'Select Media', 'storix' ); ?></button>
                    <div id="storix-story-image-preview" class="storix-media-preview">
                        <?php if ( $image_url ) : ?>
                            <img src="<?php echo esc_url( $image_url ); ?>" alt="">
                        <?php endif; ?>
                    </div>
                </div>

                <div class="storix-row">
                    <label for="storix_expires_at"><?php echo esc_html__( 'Expiration Date', 'storix' ); ?> <span style="color:#dc2626">*</span></label>
                    <input type="datetime-local" id="storix_expires_at" name="storix_expires_at" class="widefat" value="<?php echo esc_attr( $expires_value ); ?>">
                </div>

                <div class="storix-divider"></div>

                <div class="storix-row">
                    <label for="storix_button_text"><?php echo esc_html__( 'Button Text', 'storix' ); ?></label>
                    <input type="text" id="storix_button_text" name="storix_button_text" class="widefat" value="<?php echo esc_attr( $button_text ); ?>">
                </div>

                <div class="storix-row">
                    <label for="storix_button_url"><?php echo esc_html__( 'Button Link URL', 'storix' ); ?></label>
                    <input type="url" id="storix_button_url" name="storix_button_url" class="widefat" value="<?php echo esc_url( $button_url ); ?>" placeholder="https://example.com/landing">
                </div>

                <div class="storix-row">
                    <label for="storix_product_search"><?php echo esc_html__( 'Link WooCommerce Product', 'storix' ); ?></label>
                    <input type="hidden" id="storix_product_id" name="storix_product_id" value="<?php echo esc_attr( (string) $product_id ); ?>">
                    <input type="hidden" id="storix_product_search_nonce" name="storix_product_search_nonce" value="<?php echo esc_attr( wp_create_nonce( 'storix_search_products' ) ); ?>">
                    <input type="text" id="storix_product_search" class="widefat" placeholder="<?php echo esc_attr__( 'Search product name or SKU...', 'storix' ); ?>">
                    <div id="storix-product-search-results" class="storix-product-search-results"></div>
                    <div id="storix-selected-product" class="storix-selected-product" <?php echo $product_label ? '' : 'style="display:none;"'; ?>>
                        <?php echo esc_html( $product_label ); ?>
                    </div>
                </div>
            </div>
        </div>
        <?php
    }

    /**
     * Save story custom post meta data.
     */
    public function save_meta_boxes( int $post_id, WP_Post $post ): void
    {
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

        if ( ! current_user_can( 'edit_post', $post_id ) ) {
            return;
        }

        $cover_id        = isset( $_POST['storix_cover_id'] ) ? absint( $_POST['storix_cover_id'] ) : 0;
        $story_type      = isset( $_POST['storix_story_type'] ) ? sanitize_key( wp_unslash( $_POST['storix_story_type'] ) ) : 'image';
        $story_image_id  = isset( $_POST['storix_story_image_id'] ) ? absint( $_POST['storix_story_image_id'] ) : 0;
        $story_video_url = isset( $_POST['storix_story_video_url'] ) ? esc_url_raw( wp_unslash( $_POST['storix_story_video_url'] ) ) : '';
        $button_text     = isset( $_POST['storix_button_text'] ) ? sanitize_text_field( wp_unslash( $_POST['storix_button_text'] ) ) : '';
        $button_url      = isset( $_POST['storix_button_url'] ) ? esc_url_raw( wp_unslash( $_POST['storix_button_url'] ) ) : '';
        $product_id      = isset( $_POST['storix_product_id'] ) ? absint( $_POST['storix_product_id'] ) : 0;
        $expires_at_raw  = isset( $_POST['storix_expires_at'] ) ? sanitize_text_field( wp_unslash( $_POST['storix_expires_at'] ) ) : '';

        $story_type = in_array( $story_type, [ 'image', 'video' ], true ) ? $story_type : 'image';

        $timestamp = null;
        if ( '' !== $expires_at_raw ) {
            try {
                $timezone = wp_timezone();
                $date     = new DateTimeImmutable( $expires_at_raw, $timezone );
                $timestamp = $date->getTimestamp();
            } catch ( \Exception $e ) {
                $timestamp = null;
            }
        }

        if ( $cover_id > 0 ) {
            update_post_meta( $post_id, '_storix_cover_id', $cover_id );
        } else {
            delete_post_meta( $post_id, '_storix_cover_id' );
        }

        update_post_meta( $post_id, '_storix_story_type', $story_type );

        if ( 'image' === $story_type ) {
            if ( $story_image_id > 0 ) {
                update_post_meta( $post_id, '_storix_story_image_id', $story_image_id );
            } else {
                delete_post_meta( $post_id, '_storix_story_image_id' );
            }
            delete_post_meta( $post_id, '_storix_story_video_url' );
        } else {
            if ( ! empty( $story_video_url ) ) {
                update_post_meta( $post_id, '_storix_story_video_url', $story_video_url );
            } else {
                delete_post_meta( $post_id, '_storix_story_video_url' );
            }
            delete_post_meta( $post_id, '_storix_story_image_id' );
        }

        if ( ! empty( $button_text ) ) {
            update_post_meta( $post_id, '_storix_button_text', $button_text );
        } else {
            delete_post_meta( $post_id, '_storix_button_text' );
        }

        if ( ! empty( $button_url ) ) {
            update_post_meta( $post_id, '_storix_button_url', $button_url );
        } else {
            delete_post_meta( $post_id, '_storix_button_url' );
        }

        if ( $product_id > 0 ) {
            update_post_meta( $post_id, '_storix_product_id', $product_id );
        } else {
            delete_post_meta( $post_id, '_storix_product_id' );
        }

        if ( null !== $timestamp ) {
            update_post_meta( $post_id, '_storix_expires_at', $timestamp );
        } else {
            delete_post_meta( $post_id, '_storix_expires_at' );
        }
    }

    /**
     * Define custom admin list table columns.
     */
    public function get_admin_columns( array $columns ): array
    {
        return [
            'cb'         => $columns['cb'] ?? '',
            'title'      => __( 'Story Title', 'storix' ),
            'author'     => __( 'Author', 'storix' ),
            'status'     => __( 'Status', 'storix' ),
            'created_at' => __( 'Created Date', 'storix' ),
            'expires_at' => __( 'Expiration Date', 'storix' ),
            'edit'       => __( 'Edit', 'storix' ),
        ];
    }

    /**
     * Render data for custom admin table columns.
     */
    public function render_admin_column( string $column, int $post_id ): void
    {
        $date_format = get_option( 'date_format' ) . ' ' . get_option( 'time_format' );

        switch ( $column ) {
            case 'status':
                $status = get_post_status( $post_id );
                $object = $status ? get_post_status_object( $status ) : null;
                echo esc_html( $object ? $object->label : __( 'Unknown', 'storix' ) );
                break;

            case 'created_at':
                echo esc_html( get_the_date( $date_format, $post_id ) );
                break;

            case 'expires_at':
                $expires_at = get_post_meta( $post_id, '_storix_expires_at', true );
                if ( ! empty( $expires_at ) && is_numeric( $expires_at ) ) {
                    echo esc_html( wp_date( $date_format, (int) $expires_at ) );
                } else {
                    echo '&mdash;';
                }
                break;

            case 'edit':
                $edit_link = get_edit_post_link( $post_id );
                if ( $edit_link ) {
                    printf(
                        '<a class="button button-small" href="%s">%s</a>',
                        esc_url( $edit_link ),
                        esc_html__( 'Edit', 'storix' )
                    );
                } else {
                    echo '&mdash;';
                }
                break;
        }
    }
}