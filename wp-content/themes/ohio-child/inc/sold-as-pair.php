<?php
/**
 * DirtShack — "Sold as a pair" product note.
 *
 * Some products (e.g. grips, footpegs) are sold as a pair, and customers can't
 * tell from the price alone whether it covers one piece or two. An admin ticks
 * a checkbox on the product and a small highlighted line appears:
 *
 *  - single product page: right under the price ("Sold as a pair · Price is for both")
 *  - shop / category grid: a compact note next to the price
 *  - cart, checkout, order emails, My Account and the packing slip:
 *    "Sold as: Pair" under the item name
 *
 * Same shape as inc/made-to-order.php: native WooCommerce product-data hook +
 * post meta, CSS inline at wp_head 9999 (style.css can be edge-cached stale).
 *
 * @package ohio-child
 */

defined( 'ABSPATH' ) || exit;

/** Post-meta key holding the sold-as-pair flag ('yes' when on). */
const DIRTSHACK_PAIR_META = '_ds_sold_as_pair';

/** Customer-facing copy, edited in one place. */
const DIRTSHACK_PAIR_LABEL      = 'Sold as a pair';
const DIRTSHACK_PAIR_NOTE       = 'Price is for both';
const DIRTSHACK_PAIR_ITEM_KEY   = 'Sold as';
const DIRTSHACK_PAIR_ITEM_VALUE = 'Pair';

// ─── Admin: flag a product ───────────────────────────────────────────────────

add_action( 'woocommerce_product_options_inventory_product_data', 'dirtshack_pair_product_field' );
function dirtshack_pair_product_field() {
	echo '<div class="options_group">';
	woocommerce_wp_checkbox(
		array(
			'id'          => DIRTSHACK_PAIR_META,
			'label'       => __( 'Sold as a pair', 'ohio-child' ),
			'description' => __( 'The price covers two pieces. Shows "Sold as a pair" under the price on the product page and shop grid, and "Sold as: Pair" in the cart, orders and packing slip.', 'ohio-child' ),
		)
	);
	echo '</div>';
}

add_action( 'woocommerce_process_product_meta', 'dirtshack_pair_save_product_field' );
function dirtshack_pair_save_product_field( $post_id ) {
	// Nonce and capability are checked by WooCommerce before this hook fires.
	$is_pair = isset( $_POST[ DIRTSHACK_PAIR_META ] ) ? 'yes' : ''; // phpcs:ignore WordPress.Security.NonceVerification.Missing

	$product = wc_get_product( $post_id );
	if ( $product ) {
		$product->update_meta_data( DIRTSHACK_PAIR_META, $is_pair );
		$product->save();
	} else {
		update_post_meta( $post_id, DIRTSHACK_PAIR_META, $is_pair );
	}
}

// ─── Helper ──────────────────────────────────────────────────────────────────

/**
 * Is the product sold as a pair? Variations inherit the parent's flag, since the
 * checkbox lives on the parent product.
 *
 * @param WC_Product|int|null $product Product object, ID, or null for the global.
 * @return bool
 */
function dirtshack_is_sold_as_pair( $product = null ) {
	if ( null === $product ) {
		$product = $GLOBALS['product'] ?? null;
	}
	if ( is_numeric( $product ) ) {
		$product = wc_get_product( $product );
	}
	if ( ! $product instanceof WC_Product ) {
		return false;
	}
	if ( $product->is_type( 'variation' ) ) {
		$product = wc_get_product( $product->get_parent_id() );
		if ( ! $product ) {
			return false;
		}
	}

	return 'yes' === $product->get_meta( DIRTSHACK_PAIR_META );
}

// ─── Single product page: under the price ────────────────────────────────────
// Ohio re-hooks the price at woocommerce_single_product_summary 10 and the meta
// at 15, so 11 lands directly under the price.

add_action( 'woocommerce_single_product_summary', 'dirtshack_pair_single_note', 11 );
function dirtshack_pair_single_note() {
	if ( ! dirtshack_is_sold_as_pair() ) {
		return;
	}
	printf(
		'<p class="ds-pair"><span class="ds-pair__chip" aria-hidden="true">&times;2</span><strong class="ds-pair__label">%1$s</strong><span class="ds-pair__note">%2$s</span></p>',
		esc_html( DIRTSHACK_PAIR_LABEL ),
		esc_html( DIRTSHACK_PAIR_NOTE )
	);
}

// ─── Shop / category grid: next to the price ─────────────────────────────────
// Ohio fires woocommerce_after_shop_loop_item_title inside .woo-price; the price
// is at 10, so 12 follows it (Made to Order's screen-reader label is at 15).

add_action( 'woocommerce_after_shop_loop_item_title', 'dirtshack_pair_loop_note', 12 );
function dirtshack_pair_loop_note() {
	if ( dirtshack_is_sold_as_pair() ) {
		printf( '<span class="ds-pair-loop">%s</span>', esc_html( DIRTSHACK_PAIR_LABEL ) );
	}
}

// ─── Cart, checkout and orders ───────────────────────────────────────────────

// Cart, mini-cart and checkout review: "Sold as: Pair" under the item name.
add_filter( 'woocommerce_get_item_data', 'dirtshack_pair_cart_item_data', 10, 2 );
function dirtshack_pair_cart_item_data( $item_data, $cart_item ) {
	if ( ! empty( $cart_item['data'] ) && dirtshack_is_sold_as_pair( $cart_item['data'] ) ) {
		$item_data[] = array(
			'key'   => DIRTSHACK_PAIR_ITEM_KEY,
			'value' => DIRTSHACK_PAIR_ITEM_VALUE,
		);
	}
	return $item_data;
}

// Copy it onto the order line item so it appears in order emails, My Account,
// the admin order screen and the packing slip — and stays correct even if the
// product's flag is changed later.
add_action( 'woocommerce_checkout_create_order_line_item', 'dirtshack_pair_order_item_meta', 10, 3 );
function dirtshack_pair_order_item_meta( $item, $cart_item_key, $values ) {
	if ( ! empty( $values['data'] ) && dirtshack_is_sold_as_pair( $values['data'] ) ) {
		$item->add_meta_data( DIRTSHACK_PAIR_ITEM_KEY, DIRTSHACK_PAIR_ITEM_VALUE, true );
	}
}

// ─── Styles ──────────────────────────────────────────────────────────────────

add_action( 'wp_head', 'dirtshack_pair_css', 9999 );
function dirtshack_pair_css() {
	if ( ! ( function_exists( 'is_woocommerce' ) && ( is_woocommerce() || is_shop() || is_product_taxonomy() || is_product() ) ) ) {
		return;
	}
	?>
	<style id="ds-sold-as-pair-css">
	/* Single product: highlighted line under the price. */
	.ds-pair{display:inline-flex;align-items:center;flex-wrap:wrap;gap:.25em .55em;
		margin:.35rem 0 .9rem;padding:.4rem .75rem .4rem .4rem;
		border-radius:10px;background:rgba(196,224,0,.16);
		border:1px solid rgba(196,224,0,.55);
		color:var(--ds-dark,#111);font-size:.92rem;line-height:1.25}
	.ds-pair__chip{display:inline-flex;align-items:center;justify-content:center;
		min-width:1.9em;height:1.9em;padding:0 .35em;border-radius:7px;
		background:var(--ds-yellow,#C4E000);color:var(--ds-dark,#111);
		font-weight:800;font-size:.85em;letter-spacing:.02em}
	.ds-pair__label{font-weight:800}
	.ds-pair__note{opacity:.75;font-weight:600}
	.ds-pair__note::before{content:"·";margin-right:.55em;opacity:.6}

	/* Shop grid: compact note after the price. */
	.woo-price .ds-pair-loop{display:inline-block;margin-left:.5em;padding:.18rem .45rem;
		border-radius:6px;background:rgba(196,224,0,.22);color:var(--ds-dark,#111);
		font-size:.68rem;font-weight:800;letter-spacing:.03em;text-transform:uppercase;
		line-height:1.2;vertical-align:middle;white-space:nowrap}
	</style>
	<?php
}
