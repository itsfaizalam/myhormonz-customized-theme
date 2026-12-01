<?php
/**
 * MyHormonz Child Theme Functions and Definitions
 *
 * @package myhormonz-child
 * @author  Faiz Alam (https://faizalam.in)
 * @link    https://myhormonz.com/
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'MYHORMONZ_CHILD_VERSION', '1.0.0' );

/**
 * Load child theme textdomain.
 */
function myhormonz_child_setup() {
	load_child_theme_textdomain( 'myhormonz-child', get_stylesheet_directory() . '/languages' );
}
add_action( 'after_setup_theme', 'myhormonz_child_setup' );

/**
 * Enqueue child theme overrides after parent theme styles and scripts.
 */
function myhormonz_child_enqueue_assets() {
	// Enqueue child custom CSS after parent's compiled theme.css.
	wp_enqueue_style(
		'myhormonz-child-custom',
		get_stylesheet_directory_uri() . '/assets/css/custom.css',
		array( 'myhormonz-theme' ),
		MYHORMONZ_CHILD_VERSION
	);

	// Enqueue child custom JS after parent's theme.js.
	wp_enqueue_script(
		'myhormonz-child-script',
		get_stylesheet_directory_uri() . '/assets/js/custom.js',
		array( 'myhormonz-script' ),
		MYHORMONZ_CHILD_VERSION,
		true
	);
}
add_action( 'wp_enqueue_scripts', 'myhormonz_child_enqueue_assets', 20 );
