<?php
/**
 * MyHormonz Theme Functions and Definitions
 *
 * Basic, clean WordPress setup with menu locations, asset enqueuing,
 * Customizer support, and menu class styling.
 *
 * @package myhormonz
 * @author  Faiz Alam (https://faizalam.in)
 * @link    https://myhormonz.com/
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'MYHORMONZ_VERSION', '1.2.0' );
define( 'MYHORMONZ_DIR', get_template_directory() );
define( 'MYHORMONZ_URI', get_template_directory_uri() );

/**
 * Sets up theme defaults and registers support for WordPress features & menus.
 */
function myhormonz_setup() {
	load_theme_textdomain( 'myhormonz', MYHORMONZ_DIR . '/languages' );

	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 80,
			'width'       => 80,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	register_nav_menus(
		array(
			'primary'         => esc_html__( 'Primary Header Menu', 'myhormonz' ),
			'footer_discover' => esc_html__( 'Footer Discover Menu', 'myhormonz' ),
			'footer_legal'    => esc_html__( 'Footer Legal Menu', 'myhormonz' ),
		)
	);
}
add_action( 'after_setup_theme', 'myhormonz_setup' );

/**
 * Enqueue theme fonts, stylesheets, and scripts.
 */
function myhormonz_scripts() {
	// Google Fonts: Figtree & Playfair Display.
	wp_enqueue_style(
		'myhormonz-fonts',
		'https://fonts.googleapis.com/css2?family=Figtree:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,300;1,400&family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500;1,600;1,700&display=swap',
		array(),
		null
	);

	// WordPress theme style.css (metadata).
	wp_enqueue_style(
		'myhormonz-style',
		get_stylesheet_uri(),
		array( 'myhormonz-fonts' ),
		MYHORMONZ_VERSION
	);

	// Main compiled theme stylesheet.
	wp_enqueue_style(
		'myhormonz-theme',
		MYHORMONZ_URI . '/assets/css/theme.css',
		array( 'myhormonz-style' ),
		MYHORMONZ_VERSION
	);

	// Main vanilla JS interactions.
	wp_enqueue_script(
		'myhormonz-script',
		MYHORMONZ_URI . '/assets/js/theme.js',
		array(),
		MYHORMONZ_VERSION,
		true
	);

	$default_script_url = 'https://script.google.com/macros/s/AKfycbw9MqjPPA-2MSzVPXbxMxi104D13pgJqM1f1Q0cqrSeJhxcXx8uz16ZXJMbKjUk4LPF/exec';
	$script_url         = get_theme_mod( 'myhormonz_waitlist_endpoint', $default_script_url );

	wp_localize_script(
		'myhormonz-script',
		'myhormonzConfig',
		array(
			'waitlistEndpoint' => esc_url_raw( $script_url ),
			'cookieKey'        => 'mh_cookie_consent',
			'cookieEnabled'    => (bool) get_theme_mod( 'myhormonz_cookie_enabled', true ),
			'messages'         => array(
				'emptyEmail'   => __( 'Please enter your email address.', 'myhormonz' ),
				'invalidEmail' => __( 'Please enter a valid email address.', 'myhormonz' ),
				'success'      => __( "You're on the list!", 'myhormonz' ),
				'duplicate'    => __( "You're already on the list!", 'myhormonz' ),
				'genericError' => __( 'Something went wrong. Please try again.', 'myhormonz' ),
			),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'myhormonz_scripts' );

/**
 * Clean <li> classes on registered WordPress menus so layout matches theme spacing.
 */
function myhormonz_nav_menu_li_classes( $classes, $item, $args ) {
	if ( isset( $args->theme_location ) && in_array( $args->theme_location, array( 'primary', 'footer_discover', 'footer_legal' ), true ) ) {
		$classes[] = 'm-0';
		$classes[] = 'p-0';
		$classes[] = 'list-none';
	}
	return $classes;
}
add_filter( 'nav_menu_css_class', 'myhormonz_nav_menu_li_classes', 10, 3 );

/**
 * Apply exact theme link classes to menu items created in WP Dashboard -> Appearance -> Menus.
 */
function myhormonz_nav_link_attributes( $atts, $item, $args ) {
	if ( isset( $args->theme_location ) && 'primary' === $args->theme_location ) {
		$is_mobile = ! empty( $args->myhormonz_mobile );
		$is_active = in_array( 'current-menu-item', (array) $item->classes, true )
			|| in_array( 'current_page_item', (array) $item->classes, true )
			|| in_array( 'current-menu-ancestor', (array) $item->classes, true );

		$is_waitlist_cta = in_array( 'waitlist-btn', (array) $item->classes, true )
			|| ( isset( $atts['href'] ) && '#waitlist' === $atts['href'] );

		if ( $is_waitlist_cta ) {
			$atts['data-open-waitlist'] = $is_mobile ? 'navbar-mobile' : 'navbar-desktop';
			$atts['class']              = $is_mobile
				? 'inline-block self-start bg-primary text-white font-figtree font-semibold text-[14px] px-6 py-2 rounded-full shadow-card no-underline'
				: 'mh-btn-hover inline-block bg-primary text-white font-figtree font-semibold text-[14px] px-6 py-2.5 rounded-full shadow-card transition-shadow duration-200 no-underline';
			return $atts;
		}

		$base_classes = $is_mobile
			? 'font-figtree text-[18px] transition-colors no-underline block'
			: 'font-figtree text-[16px] transition-colors duration-200 no-underline whitespace-nowrap';

		$state_classes = $is_active
			? ' text-primary font-medium'
			: ' text-[#1f2937] hover:text-primary';

		$existing      = isset( $atts['class'] ) ? $atts['class'] . ' ' : '';
		$atts['class'] = trim( $existing . $base_classes . $state_classes );
	} elseif ( isset( $args->theme_location ) && in_array( $args->theme_location, array( 'footer_discover', 'footer_legal' ), true ) ) {
		$existing      = isset( $atts['class'] ) ? $atts['class'] . ' ' : '';
		$atts['class'] = trim( $existing . 'font-figtree text-[14px] text-[#6b7280] hover:text-primary transition-colors duration-200 leading-[20px] no-underline' );
	}
	return $atts;
}
add_filter( 'nav_menu_link_attributes', 'myhormonz_nav_link_attributes', 10, 3 );

/**
 * Include theme template helpers and Customizer settings.
 */
require_once MYHORMONZ_DIR . '/inc/template-tags.php';
require_once MYHORMONZ_DIR . '/inc/customizer.php';
