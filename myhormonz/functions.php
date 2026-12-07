<?php
/**
 * MyHormonz Theme Functions and Definitions
 *
 * @package myhormonz
 * @author  Faiz Alam (https://faizalam.in)
 * @link    https://myhormonz.com/
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'MYHORMONZ_VERSION', '1.1.1' );
define( 'MYHORMONZ_DIR', get_template_directory() );
define( 'MYHORMONZ_URI', get_template_directory_uri() );

/**
 * Sets up theme defaults and registers support for various WordPress features.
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
 * Default theme pages definition (slug => meta).
 *
 * @return array
 */
function myhormonz_get_default_pages_config() {
	return array(
		'how-it-works'   => array(
			'title'    => 'How it works',
			'template' => 'page-how-it-works.php',
		),
		'about'          => array(
			'title'    => 'About Nisha',
			'template' => 'page-about.php',
		),
		'privacy-policy' => array(
			'title'    => 'Privacy Policy',
			'template' => 'page-privacy-policy.php',
		),
	);
}

/**
 * Automatically creates required theme pages if they do not exist yet.
 */
function myhormonz_ensure_default_pages() {
	$pages   = myhormonz_get_default_pages_config();
	$created = false;

	foreach ( $pages as $slug => $config ) {
		$existing = get_page_by_path( $slug, OBJECT, 'page' );
		if ( ! $existing instanceof WP_Post ) {
			$page_id = wp_insert_post(
				array(
					'post_title'   => $config['title'],
					'post_name'    => $slug,
					'post_status'  => 'publish',
					'post_type'    => 'page',
					'post_content' => '',
				),
				true
			);
			if ( ! is_wp_error( $page_id ) && $page_id > 0 ) {
				update_post_meta( $page_id, '_wp_page_template', $config['template'] );
				$created = true;
			}
		} elseif ( 'publish' !== $existing->post_status ) {
			wp_update_post(
				array(
					'ID'          => $existing->ID,
					'post_status' => 'publish',
				)
			);
			update_post_meta( $existing->ID, '_wp_page_template', $config['template'] );
			$created = true;
		}
	}

	if ( $created ) {
		flush_rewrite_rules();
	}
}

/**
 * Run page creation and rewrite flush on theme activation.
 */
function myhormonz_on_activate() {
	myhormonz_ensure_default_pages();
	update_option( 'myhormonz_pages_seeded_v1', 1 );
	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'myhormonz_on_activate' );

/**
 * Also seed pages once if theme was updated/uploaded over an already-active theme.
 */
function myhormonz_maybe_seed_pages() {
	if ( ! get_option( 'myhormonz_pages_seeded_v1' ) ) {
		myhormonz_ensure_default_pages();
		update_option( 'myhormonz_pages_seeded_v1', 1 );
	}
}
add_action( 'init', 'myhormonz_maybe_seed_pages', 20 );

/**
 * Detects whether the current request targets one of the built-in theme routes
 * (/how-it-works, /about, /privacy-policy, or ?mh_page=...).
 *
 * @return string Empty string if not matched, otherwise the route slug.
 */
function myhormonz_get_current_route_slug() {
	if ( isset( $_GET['mh_page'] ) ) {
		$q = sanitize_key( wp_unslash( $_GET['mh_page'] ) );
		$pages = myhormonz_get_default_pages_config();
		if ( isset( $pages[ $q ] ) ) {
			return $q;
		}
	}

	$request_uri = isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '';
	$req_path    = trim( (string) wp_parse_url( $request_uri, PHP_URL_PATH ), '/' );
	$home_path   = trim( (string) wp_parse_url( home_url( '/' ), PHP_URL_PATH ), '/' );

	if ( $home_path && 0 === strpos( $req_path, $home_path ) ) {
		$req_path = trim( substr( $req_path, strlen( $home_path ) ), '/' );
	}

	$pages = myhormonz_get_default_pages_config();
	if ( isset( $pages[ $req_path ] ) ) {
		return $req_path;
	}

	return '';
}

/**
 * Fallback router: if /how-it-works, /about, or /privacy-policy hits a 404
 * (e.g. if pages were deleted or permalinks not flushed), serve the matching template with HTTP 200.
 *
 * @param string $template Resolved template path.
 * @return string
 */
function myhormonz_fallback_route_template( $template ) {
	$slug  = myhormonz_get_current_route_slug();
	$pages = myhormonz_get_default_pages_config();

	if ( $slug && isset( $pages[ $slug ] ) && ( is_404() || isset( $_GET['mh_page'] ) ) ) {
		global $wp_query;
		if ( isset( $wp_query ) ) {
			$wp_query->is_404  = false;
			$wp_query->is_page = true;
		}
		status_header( 200 );
		$located = locate_template( $pages[ $slug ]['template'] );
		if ( $located ) {
			return $located;
		}
	}

	return $template;
}
add_filter( 'template_include', 'myhormonz_fallback_route_template', 99 );

/**
 * Provide a clean document title when served via the fallback route.
 *
 * @param array $title_parts Document title parts.
 * @return array
 */
function myhormonz_fallback_document_title( $title_parts ) {
	$slug  = myhormonz_get_current_route_slug();
	$pages = myhormonz_get_default_pages_config();

	if ( $slug && isset( $pages[ $slug ] ) && ( is_404() || isset( $_GET['mh_page'] ) ) ) {
		$title_parts['title'] = $pages[ $slug ]['title'];
	}
	return $title_parts;
}
add_filter( 'document_title_parts', 'myhormonz_fallback_document_title' );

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
 * Add helper classes to navigation menu links so wp_nav_menu matches theme styling.
 */
function myhormonz_nav_link_attributes( $atts, $item, $args ) {
	if ( isset( $args->theme_location ) && 'primary' === $args->theme_location ) {
		$is_mobile = ! empty( $args->myhormonz_mobile );
		$is_active = in_array( 'current-menu-item', (array) $item->classes, true )
			|| in_array( 'current_page_item', (array) $item->classes, true );

		$base_classes = $is_mobile
			? 'font-figtree text-[18px] transition-colors no-underline block py-1'
			: 'font-figtree text-[16px] transition-colors duration-200 no-underline';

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
