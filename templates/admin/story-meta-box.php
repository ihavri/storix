<?php
/**
 * Story editor meta box template.
 *
 * @var WP_Post $post
 * @var int     $cover_id
 * @var string  $story_type
 * @var int     $story_image_id
 * @var string  $story_video_url
 * @var string  $expires_value
 * @var string  $expires_display
 * @var string  $created_display
 * @var string  $button_text
 * @var string  $button_url
 * @var int     $product_id
 * @var string  $selected_product_name
 * @var string  $title
 * @var string  $cover_preview_url
 * @var string  $story_image_preview
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

wp_nonce_field( 'storix_story_save_meta', 'storix_story_meta_nonce' );
?>

<div class="storix-editor-wrap">
	<div class="storix-editor-main">
		<table class="form-table storix-form-table" role="presentation">
			<tbody>
				<tr>
					<th scope="row">
						<label for="storix_cover_id"><?php esc_html_e( 'Cover Image', 'storix' ); ?></label>
					</th>
					<td>
						<input type="hidden" id="storix_cover_id" name="storix_cover_id" value="<?php echo esc_attr( (string) $cover_id ); ?>">
						<div class="storix-media-control">
							<button type="button" class="button storix-select-cover">
								<?php esc_html_e( 'Select Media', 'storix' ); ?>
							</button>
							<button type="button" class="button button-link-delete storix-remove-cover" <?php disabled( 0 === $cover_id ); ?>>
								<?php esc_html_e( 'Remove', 'storix' ); ?>
							</button>
						</div>
						<?php if ( $cover_preview_url ) : ?>
							<div class="storix-inline-preview">
								<img id="storix-cover-preview" src="<?php echo esc_url( $cover_preview_url ); ?>" alt="">
							</div>
						<?php else : ?>
							<div class="storix-inline-preview" hidden>
								<img id="storix-cover-preview" src="" alt="">
							</div>
						<?php endif; ?>
						<p class="description">
							<?php esc_html_e( 'Used as the story cover and preview avatar.', 'storix' ); ?>
						</p>
					</td>
				</tr>

				<tr>
					<th scope="row"><?php esc_html_e( 'Story Type', 'storix' ); ?></th>
					<td>
						<fieldset>
							<label>
								<input type="radio" name="storix_story_type" value="image" <?php checked( $story_type, 'image' ); ?>>
								<?php esc_html_e( 'Image', 'storix' ); ?>
							</label>
							&nbsp;&nbsp;
							<label>
								<input type="radio" name="storix_story_type" value="video" <?php checked( $story_type, 'video' ); ?>>
								<?php esc_html_e( 'Video', 'storix' ); ?>
							</label>
						</fieldset>
					</td>
				</tr>

				<tr class="storix-type-row storix-type-image-row">
					<th scope="row">
						<label for="storix_story_image_id"><?php esc_html_e( 'Story Image', 'storix' ); ?></label>
					</th>
					<td>
						<input type="hidden" id="storix_story_image_id" name="storix_story_image_id" value="<?php echo esc_attr( (string) $story_image_id ); ?>">
						<div class="storix-media-control">
							<button type="button" class="button storix-select-image">
								<?php esc_html_e( 'Select Media', 'storix' ); ?>
							</button>
							<button type="button" class="button button-link-delete storix-remove-image" <?php disabled( 0 === $story_image_id ); ?>>
								<?php esc_html_e( 'Remove', 'storix' ); ?>
							</button>
						</div>
						<?php if ( $story_image_preview ) : ?>
							<div class="storix-inline-preview storix-story-image-preview-wrap">
								<img id="storix-story-image-preview" src="<?php echo esc_url( $story_image_preview ); ?>" alt="">
							</div>
						<?php else : ?>
							<div class="storix-inline-preview storix-story-image-preview-wrap" hidden>
								<img id="storix-story-image-preview" src="" alt="">
							</div>
						<?php endif; ?>
					</td>
				</tr>

				<tr class="storix-type-row storix-type-video-row">
					<th scope="row">
						<label for="storix_story_video_url"><?php esc_html_e( 'Direct Video URL', 'storix' ); ?></label>
					</th>
					<td>
						<input
							type="url"
							id="storix_story_video_url"
							name="storix_story_video_url"
							class="regular-text code"
							value="<?php echo esc_attr( $story_video_url ); ?>"
							placeholder="https://example.com/video.mp4"
						>
						<p class="description">
							<?php esc_html_e( 'Enter a direct video file URL such as MP4.', 'storix' ); ?>
						</p>
					</td>
				</tr>

				<tr>
					<th scope="row">
						<label for="storix_expires_at"><?php esc_html_e( 'Expiration Date', 'storix' ); ?></label>
					</th>
					<td>
						<input
							type="datetime-local"
							id="storix_expires_at"
							name="storix_expires_at"
							class="regular-text"
							value="<?php echo esc_attr( $expires_value ); ?>"
						>
						<?php if ( $expires_display ) : ?>
							<p class="description" id="storix-expiration-display">
								<?php
								printf(
									/* translators: %s: Jalali date */
									esc_html__( 'Jalali display: %s', 'storix' ),
									esc_html( $expires_display )
								);
								?>
							</p>
						<?php else : ?>
							<p class="description" id="storix-expiration-display">
								<?php esc_html_e( 'No expiration date set', 'storix' ); ?>
							</p>
						<?php endif; ?>
					</td>
				</tr>

				<tr>
					<th scope="row">
						<label for="storix_button_text"><?php esc_html_e( 'Button Text', 'storix' ); ?></label>
					</th>
					<td>
						<input
							type="text"
							id="storix_button_text"
							name="storix_button_text"
							class="regular-text"
							value="<?php echo esc_attr( $button_text ); ?>"
						>
					</td>
				</tr>

				<tr>
					<th scope="row">
						<label for="storix_button_url"><?php esc_html_e( 'Button Link URL', 'storix' ); ?></label>
					</th>
					<td>
						<input
							type="url"
							id="storix_button_url"
							name="storix_button_url"
							class="regular-text code"
							value="<?php echo esc_attr( $button_url ); ?>"
							placeholder="https://example.com/landing"
						>
					</td>
				</tr>

				<tr>
					<th scope="row">
						<label for="storix_product_search"><?php esc_html_e( 'WooCommerce Product', 'storix' ); ?></label>
					</th>
					<td>
						<input type="hidden" id="storix_product_id" name="storix_product_id" value="<?php echo esc_attr( (string) $product_id ); ?>">
						<input type="hidden" id="storix_product_search_nonce" value="<?php echo esc_attr( wp_create_nonce( 'storix_search_products' ) ); ?>">

						<input
							type="search"
							id="storix_product_search"
							class="regular-text"
							placeholder="<?php echo esc_attr__( 'Search product name or SKU...', 'storix' ); ?>"
							autocomplete="off"
						>

						<div id="storix-product-search-results" class="storix-product-search-results" hidden></div>

						<div id="storix-selected-product" class="storix-selected-product" <?php echo $selected_product_name ? '' : 'hidden'; ?>>
							<span class="storix-selected-product-label"><?php esc_html_e( 'Selected product:', 'storix' ); ?></span>
							<span class="storix-selected-product-name"><?php echo esc_html( $selected_product_name ); ?></span>
							<button type="button" class="button-link-delete storix-clear-product">
								<?php esc_html_e( 'Remove', 'storix' ); ?>
							</button>
						</div>

						<p class="description">
							<?php esc_html_e( 'Search by product name or SKU.', 'storix' ); ?>
						</p>
					</td>
				</tr>
			</tbody>
		</table>
	</div>

	<aside class="storix-editor-preview">
		<div class="postbox storix-preview-box">
			<div class="postbox-header">
				<h2 class="hndle"><?php esc_html_e( 'Story Preview', 'storix' ); ?></h2>
			</div>

			<div class="inside">
				<ul class="storix-preview-meta">
					<li>
						<strong><?php esc_html_e( 'Created:', 'storix' ); ?></strong>
						<span><?php echo $created_display ? esc_html( $created_display ) : '&mdash;'; ?></span>
					</li>
					<li>
						<strong><?php esc_html_e( 'Expires:', 'storix' ); ?></strong>
						<span id="storix-preview-expires-text"><?php echo $expires_display ? esc_html( $expires_display ) : esc_html__( 'No expiration date set', 'storix' ); ?></span>
					</li>
				</ul>

				<div class="storix-preview-device">
					<div class="storix-preview-screen">
						<div class="storix-preview-header">
							<div class="storix-preview-header-main">
								<img
									id="storix-preview-avatar"
									class="storix-preview-avatar"
									src="<?php echo esc_url( $cover_preview_url ); ?>"
									alt=""
									<?php echo $cover_preview_url ? '' : 'hidden'; ?>
								>
								<span id="storix-preview-title"><?php echo esc_html( $title ); ?></span>
							</div>
						</div>

						<div class="storix-preview-media" id="storix-preview-media">
							<?php if ( 'image' === $story_type && $story_image_preview ) : ?>
								<img src="<?php echo esc_url( $story_image_preview ); ?>" alt="">
							<?php elseif ( 'video' === $story_type && $story_video_url ) : ?>
								<video controls muted playsinline src="<?php echo esc_url( $story_video_url ); ?>"></video>
							<?php else : ?>
								<div class="storix-preview-placeholder">
									<?php esc_html_e( 'Preview unavailable', 'storix' ); ?>
								</div>
							<?php endif; ?>
						</div>

						<div class="storix-preview-footer">
							<a
								id="storix-preview-button"
								class="button button-primary storix-preview-button"
								href="<?php echo $button_url ? esc_url( $button_url ) : '#'; ?>"
								<?php echo $button_text ? '' : 'hidden'; ?>
							>
								<?php echo esc_html( $button_text ); ?>
							</a>
						</div>
					</div>
				</div>
			</div>
		</div>
	</aside>
</div>