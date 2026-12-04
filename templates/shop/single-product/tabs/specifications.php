<?php
/**
 * Product specifications tab.
 *
 * @package electro-child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

global $product;

$product_id                            = electro_wc_get_product_id( $product );
$specifications                        = get_post_meta( $product_id, '_specifications', true );
$specifications_display_attributes     = get_post_meta( $product_id, '_specifications_display_attributes', true );

if ( 'yes' === $specifications_display_attributes && ( $product->has_attributes() || ( apply_filters( 'wc_product_enable_dimensions_display', true ) && ( $product->has_dimensions() || $product->has_weight() ) ) ) ) {
	$attributes_title = get_post_meta( $product_id, '_specifications_attributes_title', true );
	if ( $attributes_title ) {
		echo wp_kses_post( '<h2>' . $attributes_title . '</h2>' );
	}

	wc_display_product_attributes( $product );
}

if ( ! empty( $specifications ) ) {
	if ( function_exists( 'is_elementor_activated' ) && is_elementor_activated() ) {
		$content = \Elementor\Plugin::$instance->frontend->remove_content_filter();
		echo apply_filters( 'the_content', wp_kses_post( $specifications ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		$content = \Elementor\Plugin::$instance->frontend->add_content_filter();
	} else {
		echo apply_filters( 'the_content', wp_kses_post( $specifications ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
}

echo '<p class="electro-child-spec-origin"><strong>' . esc_html__( 'Xuất xứ:', 'electro-child' ) . '</strong> ' . esc_html__( 'Trung Quốc', 'electro-child' ) . '</p>';
