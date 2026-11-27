(function ($) {
	'use strict';

	/**
	 * All of the code for your admin-facing JavaScript source
	 * should reside in this file.
	 *
	 * Note: It has been assumed you will write jQuery code here, so the
	 * $ function reference has been prepared for usage within the scope
	 * of this function.
	 *
	 * This enables you to define handlers, for when the DOM is ready:
	 *
	 * $(function() {
	 *
	 * });
	 *
	 * When the window is loaded:
	 *
	 * $( window ).load(function() {
	 *
	 * });
	 *
	 * ...and/or other possibilities.
	 *
	 * Ideally, it is not considered best practise to attach more than a
	 * single DOM-ready or window-load handler for a particular page.
	 * Although scripts in the WordPress core, Plugins and Themes may be
	 * practising this, we should strive to set a better example in our own work.
	 */
	// Example: Attach a click event to a button
	$(document).ready(function () {
		$('.udsi-multiselect').select2();
		$('#udsi-post-type-selector').select2();
		$(document).on('change', '#udsi-select-group-post-type', function () {
			var value = $(this).val();
			$('.udsi-group-post-type-settings').hide();
			$('.udsi-group-' + value + '-settings').show();
		});

		$(document).on('change', '#udsi-source-type-selector', function() {
			var type = $(this).val();
			if (type === 'post') {
				$('#udsi-post-source-container').show();
				$('#udsi-taxonomy-source-container').hide();
				$('#udsi-post-type-selector').attr('required', true);
				$('#udsi-taxonomy-source-selector').removeAttr('required');
			} else {
				$('#udsi-post-source-container').hide();
				$('#udsi-taxonomy-source-container').show();
				$('#udsi-post-type-selector').removeAttr('required');
				$('#udsi-taxonomy-source-selector').attr('required', true);
				$('#udsi-custom-taxonomies-container').hide();
			}
			$("#udsi-taxonomy-source-selector").select2();
		});
		$('.udsi-multiselect').select2();
		$(document).on('change', '#udsi-post-type-selector', function () {
			var post_type = $(this).val();
			if (post_type) {
				$.ajax({
					url: ajaxurl,
					data: {
						action: 'udsi_fetch_taxonomies',
						post_type: post_type
					},
					success: function (response) {
						if (response.success) {
							var selector = $('#udsi-taxonomies-selector');
							var cat_selector = $('#udsi-taxonomy-category-selector');
							var tag_selector = $('#udsi-taxonomy-tag-selector');
							selector.empty();
							cat_selector.empty();
							tag_selector.empty();

							cat_selector.append('<option value="">' + 'Default (category)' + '</option>');
							tag_selector.append('<option value="">' + 'Default (post_tag)' + '</option>');

							response.data.forEach(function (tax) {
								selector.append('<option value="' + tax.slug + '">' + tax.name + '</option>');
								cat_selector.append('<option value="' + tax.slug + '">' + tax.name + '</option>');
								tag_selector.append('<option value="' + tax.slug + '">' + tax.name + '</option>');
							});
							$('#udsi-taxonomies-container').show();
							if (post_type !== 'product') {
								$('#udsi-custom-taxonomies-container').show();
							} else {
								$('#udsi-custom-taxonomies-container').hide();
							}
							selector.select2();
							cat_selector.select2();
							tag_selector.select2();
						}
					}
				});
			} else {
				$('#udsi-taxonomies-container').hide();
				$('#udsi-custom-taxonomies-container').hide();
			}
		});
		$(document).on('change', '#udsi-translation-type-selector', function() {
			var type = $(this).val();
			var langSelector = $('#udsi-translation-lang-selector');
			var optionsDiv = $('#udsi-language-options');
			
			if (type === 'wpml' || type === 'polylang' || type === 'gtranslate') {
				var languages = optionsDiv.data(type);
				langSelector.empty();
				langSelector.append('<option value="">' + 'All Languages' + '</option>');
				
				if (languages) {
					$.each(languages, function(code, name) {
						langSelector.append('<option value="' + code + '">' + name + '</option>');
					});
				}
				
				$('#udsi-translation-language-container').show();
				langSelector.select2();
			} else {
				$('#udsi-translation-language-container').hide();
			}
		});

		$(document).on('click', '.udsi-copy-url', function () {
			var url = $(this).data('url');
			var translationType = $(this).data('translationType');
			var translationLang = $(this).data('translationLang');
			var gtranslateLangs = $(this).data('gtranslateLangs');
			var copyText = url;

			if (translationType === 'gtranslate') {
				var urlObject;
				try {
					urlObject = new URL(url);
				} catch (e) {
					urlObject = null;
				}

				if (urlObject) {
					var buildPrefixedUrl = function(langSlug) {
						if (!langSlug) {
							return '';
						}
						var normalizedPath = urlObject.pathname.replace(/^\/+/, '');
						return urlObject.origin + '/' + langSlug + '/' + normalizedPath;
					};

					if (translationLang) {
						copyText = buildPrefixedUrl(translationLang) || url;
					} else if (Array.isArray(gtranslateLangs) && gtranslateLangs.length) {
						var prefixedUrls = [];
						$.each(gtranslateLangs, function(_, langSlug) {
							var prefixedUrl = buildPrefixedUrl(langSlug);
							if (prefixedUrl) {
								prefixedUrls.push(prefixedUrl);
							}
						});

						if (prefixedUrls.length) {
							copyText = prefixedUrls.join('\n');
						}
					}
				}
			}

			navigator.clipboard.writeText(copyText)
				.then(function () {
					alert('URL copied to clipboard');
				})
				.catch(function (err) {
					console.error('Error copying to clipboard: ', err);
				});
		});
	});

})(jQuery);
