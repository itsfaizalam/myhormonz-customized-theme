<?php
/**
 * Custom template tags and helpers for MyHormonz theme.
 *
 * @package myhormonz
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Returns the full URI for an image/SVG inside assets/images/.
 *
 * @param string $filename Asset filename (e.g. 'logo-icon.png').
 * @return string
 */
function myhormonz_asset( $filename ) {
	return esc_url( MYHORMONZ_URI . '/assets/images/' . ltrim( $filename, '/' ) );
}

/**
 * Resolves the permalink for a page slug if it exists in WordPress,
 * or falls back cleanly whether Pretty Permalinks are enabled or Plain.
 *
 * @param string $slug Page slug (e.g. 'about', 'how-it-works', 'privacy-policy').
 * @return string
 */
function myhormonz_get_page_url( $slug ) {
	$slug = trim( $slug, '/' );
	$page = get_page_by_path( $slug, OBJECT, 'page' );
	if ( $page instanceof WP_Post && 'publish' === $page->post_status ) {
		return get_permalink( $page );
	}

	if ( '' === get_option( 'permalink_structure' ) ) {
		return add_query_arg( 'mh_page', $slug, home_url( '/' ) );
	}

	return home_url( '/' . $slug . '/' );
}

/**
 * Checks whether the current request matches a page slug, page template, or fallback route.
 *
 * @param string $slug Page slug.
 * @return bool
 */
function myhormonz_is_page_slug( $slug ) {
	return is_page( $slug )
		|| is_page_template( 'page-' . $slug . '.php' )
		|| ( function_exists( 'myhormonz_get_current_route_slug' ) && myhormonz_get_current_route_slug() === $slug );
}

/**
 * Renders the uppercase pink section label badge.
 *
 * @param string $text Label text.
 * @param string $extra_classes Additional Tailwind classes.
 */
function myhormonz_section_label( $text, $extra_classes = 'tracking-[1.2px]' ) {
	printf(
		'<span class="font-figtree font-bold text-[12px] text-[#e91e63] uppercase %s">%s</span>',
		esc_attr( $extra_classes ),
		esc_html( $text )
	);
}

/**
 * Renders the reusable WaitlistForm partial.
 *
 * @param array $args {
 *     Optional arguments.
 *     @type string $variant    'light' or 'dark'. Default 'light'.
 *     @type bool   $compact    Whether to omit heading/subtitle/social proof. Default false.
 *     @type string $source     Attribution source string. Default 'website'.
 *     @type bool   $auto_focus Whether to focus input when modal opens. Default false.
 * }
 */
function myhormonz_render_waitlist_form( $args = array() ) {
	$defaults  = array(
		'variant'    => 'light',
		'compact'    => false,
		'source'     => 'website',
		'auto_focus' => false,
	);
	$form_args = wp_parse_args( $args, $defaults );
	set_query_var( 'mh_waitlist_args', $form_args );
	get_template_part( 'template-parts/waitlist-form' );
}

/**
 * Renders the reusable cookie-gated YouTube embed partial.
 *
 * @param array $args {
 *     Optional arguments.
 *     @type string $video_id YouTube video ID. Default 'ag4fqJR9Xrc'.
 *     @type string $title    Iframe title.
 *     @type string $class    Extra classes on container/iframe.
 * }
 */
function myhormonz_render_youtube_embed( $args = array() ) {
	$defaults   = array(
		'video_id' => 'ag4fqJR9Xrc',
		'title'    => 'Dr. Nisha Jackson-Woods video',
		'class'    => 'aspect-video',
	);
	$embed_args = wp_parse_args( $args, $defaults );
	set_query_var( 'mh_youtube_args', $embed_args );
	get_template_part( 'template-parts/youtube-embed' );
}

/**
 * Extracts a YouTube video ID from an embed URL, watch URL, or plain ID.
 *
 * @param string $url_or_id URL or ID.
 * @return string
 */
function myhormonz_extract_youtube_id( $url_or_id ) {
	$value = trim( (string) $url_or_id );
	if ( preg_match( '~(?:youtube\.com/(?:embed/|watch\?v=)|youtu\.be/)([a-zA-Z0-9_-]{6,})~', $value, $m ) ) {
		return $m[1];
	}
	return $value ? $value : 'ag4fqJR9Xrc';
}
