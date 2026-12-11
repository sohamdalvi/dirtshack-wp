/**
 * DirtShack cart-page enhancements (loaded only on /cart/).
 *
 * Fixes two gaps in Ohio's cart behaviour:
 *  1. Ohio builds the qty +/- buttons (.quantity-nav) with JS, and it does so
 *     again on every "updated_cart_totals". Each time it adds a new set of
 *     buttons and binds click handlers to all of them, so after a few cart
 *     updates one click steps the quantity several times. We make this script
 *     the only owner of the +/- buttons on the cart page: after every cart
 *     re-render we remove all .quantity-nav blocks (which drops Ohio's
 *     handlers with them), build exactly one set, and handle clicks with a
 *     single delegated listener.
 *  2. Changing the quantity only changes the number; nothing recalculates the
 *     totals. We auto-trigger WooCommerce's "Update cart" (debounced) on change.
 *
 * Rebuilds are deferred with setTimeout(0) so they run after Ohio's handlers
 * for the same event have finished re-adding its buttons.
 */
(function ($) {
	'use strict';

	var QNAV =
		'<div class="quantity-nav">' +
			'<div tabindex="0" class="quantity-button button -flat quantity-down">' +
				'<svg width="14" height="2" viewBox="0 0 14 2" xmlns="http://www.w3.org/2000/svg"><path d="M14 2H0V0H14V2Z"/></svg>' +
			'</div>' +
			'<div tabindex="0" class="quantity-button button -flat quantity-up">' +
				'<svg width="14" height="14" viewBox="0 0 14 14" xmlns="http://www.w3.org/2000/svg"><path d="M14 8H8V14H6V8H0V6H6V0H8V6H14V8Z"/></svg>' +
			'</div>' +
		'</div>';

	function step($input, dir) {
		var val = parseFloat($input.val());
		if (isNaN(val)) { val = 0; }
		var min = parseFloat($input.attr('min'));
		if (isNaN(min)) { min = 0; }
		var maxAttr = $input.attr('max');
		var max = (maxAttr === '' || maxAttr == null) ? Infinity : parseFloat(maxAttr);
		if (dir > 0) { if (val < max) { val++; } }
		else { if (val > min) { val--; } }
		$input.val(val).trigger('change');
	}

	// Exactly one +/- set per quantity input in the cart form.
	function rebuildQtyNav() {
		$('.woocommerce-cart-form .quantity').each(function () {
			var $q = $(this);
			var $input = $q.find('input[type="number"], input[type="text"]').first();
			if (!$input.length) { return; }
			$q.find('.quantity-nav').remove();
			$(QNAV).insertAfter($input);
		});
	}

	// Run after the current event's handlers (including Ohio's) have finished.
	function scheduleRebuild() {
		setTimeout(rebuildQtyNav, 0);
	}

	$(function () {
		if (!$('.woocommerce-cart-form').length) { return; }

		// One delegated click handler for all +/- buttons on the cart page.
		$(document.body).on('click', '.woocommerce-cart-form .quantity-nav .quantity-up', function () {
			step($(this).closest('.quantity').find('input[type="number"], input[type="text"]').first(), 1);
		});
		$(document.body).on('click', '.woocommerce-cart-form .quantity-nav .quantity-down', function () {
			step($(this).closest('.quantity').find('input[type="number"], input[type="text"]').first(), -1);
		});

		// Auto-update the cart (debounced) whenever a quantity changes — works for
		// the +/- buttons and manual typing.
		var timer = null;
		$(document.body).on('change input', '.woocommerce-cart-form input.qty', function () {
			clearTimeout(timer);
			timer = setTimeout(function () {
				var $btn = $('.woocommerce-cart-form :input[name="update_cart"]');
				if ($btn.length) { $btn.prop('disabled', false).trigger('click'); }
			}, 600);
		});

		// Rebuild after every cart re-render.
		$(document.body).on(
			'cart_page_refreshed updated_wc_div updated_cart_totals wc_fragments_refreshed wc_cart_emptied',
			scheduleRebuild
		);

		// Ohio may build its buttons after DOM ready, so tidy up once the page has loaded too.
		$(window).on('load', scheduleRebuild);
		scheduleRebuild();
	});
})(jQuery);
