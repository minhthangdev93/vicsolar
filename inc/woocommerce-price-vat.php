<?php
/**
 * Append VAT note after single-product prices.
 *
 * @package electro-child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Add "(Đã bao gồm VAT)" after the main product price on single product pages.
 *
 * @param string     $price_html Price HTML.
 * @param WC_Product $product    Product object.
 * @return string
 */
function electro_child_price_html_vat_suffix( $price_html, $product ) {
	if ( '' === $price_html || ! is_product() || ! is_a( $product, 'WC_Product' ) ) {
		return $price_html;
	}

	$queried_id = (int) get_queried_object_id();
	$product_id = (int) $product->get_id();
	$parent_id  = (int) $product->get_parent_id();

	// Only the product being viewed (or its selected variation).
	if ( $product_id !== $queried_id && $parent_id !== $queried_id ) {
		return $price_html;
	}

	if ( false !== strpos( $price_html, 'electro-child-price-vat' ) ) {
		return $price_html;
	}

	return $price_html . ' <span class="electro-child-price-vat">(Đã bao gồm VAT)</span>';
}
add_filter( 'woocommerce_get_price_html', 'electro_child_price_html_vat_suffix', 100, 2 );

/**
 * Show product origin under the title and above the short description.
 */
function electro_child_single_product_origin() {
	if ( ! is_product() ) {
		return;
	}

	echo '<p class="electro-child-product-origin">' . esc_html__( 'Xuất xứ: Trung Quốc', 'electro-child' ) . '</p>';
}
add_action( 'woocommerce_single_product_summary', 'electro_child_single_product_origin', 6 );

/**
 * Always show the specifications tab so origin can appear on every product.
 *
 * @param array $tabs Product tabs.
 * @return array
 */
function electro_child_force_specification_tab( $tabs ) {
	if ( isset( $tabs['specification'] ) ) {
		return $tabs;
	}

	$tabs['specification'] = array(
		'title'    => esc_html__( 'Thông số kỹ thuật', 'electro-child' ),
		'priority' => 20,
		'callback' => 'electro_product_specification_tab',
	);

	return $tabs;
}
add_filter( 'woocommerce_product_tabs', 'electro_child_force_specification_tab', 99 );
