<?php
/**
 * Landing Installment — enqueue, filters, body classes.
 *
 * @package electro-child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Hide Electro page header on the installment landing template.
 *
 * @param bool $show Whether to show page header.
 * @return bool
 */
function electro_child_installment_hide_page_header( $show ) {
	if ( is_page_template( 'template-landing-installment.php' ) ) {
		return false;
	}
	return $show;
}
add_filter( 'electro_show_page_header', 'electro_child_installment_hide_page_header' );

/**
 * Hide Electro breadcrumb on the installment landing template.
 *
 * @param bool $show Whether to show breadcrumb.
 * @return bool
 */
function electro_child_installment_hide_breadcrumb( $show ) {
	if ( is_page_template( 'template-landing-installment.php' ) ) {
		return false;
	}
	return $show;
}
add_filter( 'electro_show_breadcrumb', 'electro_child_installment_hide_breadcrumb' );

/**
 * Enqueue installment landing assets only on its template.
 */
function electro_child_installment_assets() {
	if ( ! is_page_template( 'template-landing-installment.php' ) ) {
		return;
	}

	$theme_dir = get_stylesheet_directory();
	$theme_uri = get_stylesheet_directory_uri();

	$css_file = $theme_dir . '/assets/css/landing-installment.css';
	wp_enqueue_style(
		'electro-child-landing-installment',
		$theme_uri . '/assets/css/landing-installment.css',
		array( 'electro-child-style' ),
		file_exists( $css_file ) ? (string) filemtime( $css_file ) : '1.0.0'
	);

	$js_file = $theme_dir . '/assets/js/landing-installment.js';
	wp_enqueue_script(
		'electro-child-landing-installment',
		$theme_uri . '/assets/js/landing-installment.js',
		array(),
		file_exists( $js_file ) ? (string) filemtime( $js_file ) : '1.0.0',
		true
	);
}
add_action( 'wp_enqueue_scripts', 'electro_child_installment_assets', 30 );

/**
 * Add full-width body classes for the installment landing template.
 *
 * @param string[] $classes Body classes.
 * @return string[]
 */
function electro_child_installment_body_class( $classes ) {
	if ( is_page_template( 'template-landing-installment.php' ) ) {
		$classes[] = 'vs-landing-installment-page';
		$classes[] = 'full-width';
	}
	return $classes;
}
add_filter( 'body_class', 'electro_child_installment_body_class' );
