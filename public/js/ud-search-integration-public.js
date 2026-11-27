(function ($) {
	'use strict';

	/**
	 * All of the code for your public-facing JavaScript source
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
	// console.log(udsi_options);
	// This code will run when the event is triggered
	// You can add more logic here to perform actions when the event is triggered
	$(document).ready(function () {
		var session_id = udsGetSession('uds_session_id');
		if(!session_id) {
			session_id = window.UdunySearch.user_session;
			udsSetSession('uds_session_id', session_id);
			$.ajax({
				url: udsi_options.ajax_url,
				type: 'POST',
				data: {
					action: 'udsi_store_session_id',
					session_id: session_id
				},
				success: function (response) {
					console.log('New Session ID:', session_id);
				},
				error: function (xhr, status, error) {
					console.error('AJAX Error:', status, error);
				}
			});
		}
	})

	window.udSearchAddToCart = function (product_id, variant_id, combinations) {

		var data = {
			action: 'woocommerce_add_to_cart',
			product_id: product_id,
			quantity: 1,
			product_sku: '',
			variation_id: 0,
			variation: {}
		};

		$(document.body).trigger('added_to_cart', [data]);

		$.post(wc_add_to_cart_params.ajax_url, data, function (response) {
			if (!response) {
				return;
			}

			if (response.error && response.product_url) {
				window.location = response.product_url;
				return;
			}

			// Update fragments
			if (response.fragments) {
				$.each(response.fragments, function (key, value) {
					$(key).replaceWith(value);
				});
			}

			// Trigger events
			$(document.body).trigger('added_to_cart', [response.fragments, response.cart_hash]);
		})
	}
	function udsSetSession(key, value) {
		const data = {
			value: value,
			expiry: new Date().getTime() + 7200000
		};
		sessionStorage.setItem(key, JSON.stringify(data));
	}

	function udsGetSession(key) {
		const data = JSON.parse(sessionStorage.getItem(key));
		if (!data) return null;

		const currentTime = new Date().getTime();
		if (currentTime > data.expiry) {
			sessionStorage.removeItem(key);
			return null;
		}

		return data.value;
	}
})(jQuery);
