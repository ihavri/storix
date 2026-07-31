(function ($) {
	'use strict';

	$(function () {
		var mediaFrames = {};
		var config = window.storixAdminData || {};
		var i18n = config.i18n || {};
		var ajaxUrl = config.ajaxUrl || window.ajaxurl || '';

		function text(key, fallback) {
			return i18n[key] || fallback;
		}

		function getStoryType() {
			return $('input[name="storix_story_type"]:checked').val() || 'image';
		}

		function toggleStoryTypeFields() {
			var type = getStoryType();

			if (type === 'image') {
				$('.storix-type-image-row').show();
				$('.storix-type-video-row').hide();
			} else {
				$('.storix-type-image-row').hide();
				$('.storix-type-video-row').show();
			}
		}

		function getAttachmentUrlById(id, callback) {
			if (!id) {
				callback('');
				return;
			}

			var attachment = wp.media.attachment(id);

			attachment.fetch().then(function () {
				var data = attachment.toJSON();
				callback(data && data.url ? data.url : '');
			}).catch(function () {
				callback('');
			});
		}

		function setPreviewImage(previewSelector, wrapSelector, url) {
			var $preview = $(previewSelector);
			var $wrap = $(wrapSelector);

			if (url) {
				$preview.attr('src', url);
				$wrap.prop('hidden', false);
			} else {
				$preview.attr('src', '');
				$wrap.prop('hidden', true);
			}
		}

		function updateExpirationDisplay() {
			var raw = $('#storix_expires_at').val();
			var $display = $('#storix-expiration-display');
			var $previewText = $('#storix-preview-expires-text');

			if (!raw) {
				$display.text(text('noExpiration', 'No expiration date set'));
				$previewText.text(text('noExpiration', 'No expiration date set'));
				return;
			}

			var formatted = raw.replace('T', ' ');
			$display.text(formatted);
			$previewText.text(formatted);
		}

		function updatePreviewMedia() {
			var type = getStoryType();
			var imageId = parseInt($('#storix_story_image_id').val() || '0', 10);
			var videoUrl = $('#storix_story_video_url').val() || '';
			var $media = $('#storix-preview-media');

			if (type === 'image') {
				getAttachmentUrlById(imageId, function (url) {
					if (url) {
						$media.html('<img src="' + url + '" alt="">');
					} else {
						$media.html('<div class="storix-preview-placeholder">' + text('previewUnavailable', 'Preview unavailable') + '</div>');
					}
				});
			} else {
				if (videoUrl) {
					$media.html('<video controls muted playsinline src="' + videoUrl + '"></video>');
				} else {
					$media.html('<div class="storix-preview-placeholder">' + text('previewUnavailable', 'Preview unavailable') + '</div>');
				}
			}
		}

		function updatePreviewHeader() {
			var title = $('#title').val() || '';
			var coverId = parseInt($('#storix_cover_id').val() || '0', 10);

			$('#storix-preview-title').text(title);

			getAttachmentUrlById(coverId, function (url) {
				var $avatar = $('#storix-preview-avatar');

				if (url) {
					$avatar.attr('src', url).prop('hidden', false);
				} else {
					$avatar.attr('src', '').prop('hidden', true);
				}

				setPreviewImage('#storix-cover-preview', '.storix-inline-preview', url);
			});
		}

		function updatePreviewButton() {
			var buttonText = $('#storix_button_text').val() || '';
			var buttonUrl = $('#storix_button_url').val() || '#';
			var $button = $('#storix-preview-button');

			if (buttonText) {
				$button.text(buttonText).attr('href', buttonUrl).prop('hidden', false);
			} else {
				$button.text('').attr('href', '#').prop('hidden', true);
			}
		}

		function updateAllPreview() {
			toggleStoryTypeFields();
			updatePreviewHeader();
			updatePreviewMedia();
			updatePreviewButton();
			updateExpirationDisplay();

			getAttachmentUrlById(parseInt($('#storix_story_image_id').val() || '0', 10), function (url) {
				setPreviewImage('#storix-story-image-preview', '.storix-story-image-preview-wrap', url);
			});
		}

		function bindMedia(buttonSelector, inputSelector, options) {
			options = options || {};

			$(document).on('click', buttonSelector, function (event) {
				event.preventDefault();

				if (mediaFrames[buttonSelector]) {
					mediaFrames[buttonSelector].open();
					return;
				}

				mediaFrames[buttonSelector] = wp.media({
					title: text('selectMedia', 'Select Media'),
					button: {
						text: text('useMedia', 'Use this media')
					},
					multiple: false,
					library: options.library || {}
				});

				mediaFrames[buttonSelector].on('select', function () {
					var attachment = mediaFrames[buttonSelector].state().get('selection').first().toJSON();
					$(inputSelector).val(attachment.id).trigger('change');
					updateAllPreview();

					if (buttonSelector === '.storix-select-cover') {
						$('.storix-remove-cover').prop('disabled', false);
					}

					if (buttonSelector === '.storix-select-image') {
						$('.storix-remove-image').prop('disabled', false);
					}
				});

				mediaFrames[buttonSelector].open();
			});
		}

		bindMedia('.storix-select-cover', '#storix_cover_id', {
			library: { type: 'image' }
		});

		bindMedia('.storix-select-image', '#storix_story_image_id', {
			library: { type: 'image' }
		});

		$(document).on('click', '.storix-remove-cover', function (event) {
			event.preventDefault();
			$('#storix_cover_id').val('');
			$(this).prop('disabled', true);
			updateAllPreview();
		});

		$(document).on('click', '.storix-remove-image', function (event) {
			event.preventDefault();
			$('#storix_story_image_id').val('');
			$(this).prop('disabled', true);
			updateAllPreview();
		});

		$(document).on('change', 'input[name="storix_story_type"]', updateAllPreview);
		$(document).on('input change', '#title, #storix_story_video_url, #storix_button_text, #storix_button_url, #storix_expires_at', updateAllPreview);
		$(document).on('change', '#storix_cover_id, #storix_story_image_id', updateAllPreview);

		var searchTimer = null;

		function hideSearchResults() {
			$('#storix-product-search-results').empty().prop('hidden', true);
		}

		function renderProductResults(items) {
			var $results = $('#storix-product-search-results');
			$results.empty();

			if (!items.length) {
				$results
					.append('<div class="storix-product-search-item"><span class="storix-product-search-title">' + text('noProductsFound', 'No products found.') + '</span></div>')
					.prop('hidden', false);
				return;
			}

			items.forEach(function (item) {
				var skuText = item.sku ? 'SKU: ' + item.sku : '';
				var html =
					'<button type="button" class="storix-product-search-item" data-product-id="' + item.id + '" data-product-title="' + $('<div>').text(item.title).html() + '">' +
						'<span class="storix-product-search-title">' + $('<div>').text(item.title).html() + '</span>' +
						'<span class="storix-product-search-sku">' + $('<div>').text(skuText).html() + '</span>' +
					'</button>';

				$results.append(html);
			});

			$results.prop('hidden', false);
		}

		$(document).on('input', '#storix_product_search', function () {
			var keyword = $(this).val().trim();
			var nonce = $('#storix_product_search_nonce').val();

			clearTimeout(searchTimer);

			if (keyword.length < 2) {
				hideSearchResults();
				return;
			}

			searchTimer = setTimeout(function () {
				$('#storix-product-search-results')
					.html('<div class="storix-product-search-item"><span class="storix-product-search-title">' + text('searching', 'Searching...') + '</span></div>')
					.prop('hidden', false);

				$.post(ajaxUrl, {
					action: 'storix_search_products',
					nonce: nonce,
					keyword: keyword
				}).done(function (response) {
					if (response && response.success && response.data && response.data.items) {
						renderProductResults(response.data.items);
					} else {
						renderProductResults([]);
					}
				}).fail(function () {
					renderProductResults([]);
				});
			}, 250);
		});

		$(document).on('click', '.storix-product-search-item[data-product-id]', function () {
			var productId = $(this).data('product-id');
			var productTitle = $(this).data('product-title');

			$('#storix_product_id').val(productId);
			$('#storix-selected-product .storix-selected-product-name').text(productTitle);
			$('#storix-selected-product').prop('hidden', false);
			$('#storix_product_search').val('');
			hideSearchResults();
		});

		$(document).on('click', '.storix-clear-product', function (event) {
			event.preventDefault();
			$('#storix_product_id').val('');
			$('#storix-selected-product .storix-selected-product-name').text('');
			$('#storix-selected-product').prop('hidden', true);
		});

		$(document).on('click', function (event) {
			if (!$(event.target).closest('#storix_product_search, #storix-product-search-results').length) {
				hideSearchResults();
			}
		});

		updateAllPreview();
	});
})(jQuery);