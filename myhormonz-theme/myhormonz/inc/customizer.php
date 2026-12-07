<?php
/**
 * WordPress Customizer Settings for MyHormonz Theme
 *
 * @package myhormonz
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register Customizer panels, sections, settings, and controls.
 *
 * @param WP_Customize_Manager $wp_customize Theme Customizer object.
 */
function myhormonz_customize_register( $wp_customize ) {
	$wp_customize->add_panel(
		'myhormonz_panel',
		array(
			'title'       => __( 'MyHormonz Theme Options', 'myhormonz' ),
			'description' => __( 'Customize MyHormonz waitlist integration, hero copy, videos, social links, and footer.', 'myhormonz' ),
			'priority'    => 30,
		)
	);

	// ── Section 1: Waitlist & Cookie Consent ──────────────────────────────────
	$wp_customize->add_section(
		'myhormonz_waitlist_section',
		array(
			'title' => __( 'Waitlist & Cookie Banner', 'myhormonz' ),
			'panel' => 'myhormonz_panel',
		)
	);

	$wp_customize->add_setting(
		'myhormonz_waitlist_endpoint',
		array(
			'default'           => 'https://script.google.com/macros/s/AKfycbw9MqjPPA-2MSzVPXbxMxi104D13pgJqM1f1Q0cqrSeJhxcXx8uz16ZXJMbKjUk4LPF/exec',
			'sanitize_callback' => 'esc_url_raw',
		)
	);
	$wp_customize->add_control(
		'myhormonz_waitlist_endpoint',
		array(
			'label'       => __( 'Google Apps Script Waitlist URL', 'myhormonz' ),
			'description' => __( 'POST endpoint that receives { email, source } JSON payloads.', 'myhormonz' ),
			'section'     => 'myhormonz_waitlist_section',
			'type'        => 'url',
		)
	);

	$wp_customize->add_setting(
		'myhormonz_waitlist_title',
		array(
			'default'           => 'Join the Waitlist',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'myhormonz_waitlist_title',
		array(
			'label'   => __( 'Waitlist Card Heading', 'myhormonz' ),
			'section' => 'myhormonz_waitlist_section',
			'type'    => 'text',
		)
	);

	$wp_customize->add_setting(
		'myhormonz_waitlist_social_proof',
		array(
			'default'           => 'Join 2,000+ already on the waitlist',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'myhormonz_waitlist_social_proof',
		array(
			'label'   => __( 'Waitlist Social Proof Label', 'myhormonz' ),
			'section' => 'myhormonz_waitlist_section',
			'type'    => 'text',
		)
	);

	$wp_customize->add_setting(
		'myhormonz_cookie_enabled',
		array(
			'default'           => true,
			'sanitize_callback' => 'myhormonz_sanitize_checkbox',
		)
	);
	$wp_customize->add_control(
		'myhormonz_cookie_enabled',
		array(
			'label'   => __( 'Show Cookie Consent Banner', 'myhormonz' ),
			'section' => 'myhormonz_waitlist_section',
			'type'    => 'checkbox',
		)
	);

	$wp_customize->add_setting(
		'myhormonz_cookie_text',
		array(
			'default'           => 'We use cookies to enhance your browsing experience and analyze site traffic. Rejecting will block third-party embeds (e.g. videos).',
			'sanitize_callback' => 'sanitize_textarea_field',
		)
	);
	$wp_customize->add_control(
		'myhormonz_cookie_text',
		array(
			'label'   => __( 'Cookie Consent Message', 'myhormonz' ),
			'section' => 'myhormonz_waitlist_section',
			'type'    => 'textarea',
		)
	);

	// ── Section 2: Header & Footer ────────────────────────────────────────────
	$wp_customize->add_section(
		'myhormonz_header_footer_section',
		array(
			'title' => __( 'Header, Footer & Social', 'myhormonz' ),
			'panel' => 'myhormonz_panel',
		)
	);

	$wp_customize->add_setting(
		'myhormonz_nav_cta_text',
		array(
			'default'           => 'Join Waitlist',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'myhormonz_nav_cta_text',
		array(
			'label'   => __( 'Header CTA Button Label', 'myhormonz' ),
			'section' => 'myhormonz_header_footer_section',
			'type'    => 'text',
		)
	);

	$wp_customize->add_setting(
		'myhormonz_footer_tagline',
		array(
			'default'           => 'Empowering you with the science of yourself.',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'myhormonz_footer_tagline',
		array(
			'label'   => __( 'Footer Brand Tagline', 'myhormonz' ),
			'section' => 'myhormonz_header_footer_section',
			'type'    => 'text',
		)
	);

	$wp_customize->add_setting(
		'myhormonz_instagram_url',
		array(
			'default'           => 'https://www.instagram.com/myhormonz/?utm_source=ig_web_button_share_sheet',
			'sanitize_callback' => 'esc_url_raw',
		)
	);
	$wp_customize->add_control(
		'myhormonz_instagram_url',
		array(
			'label'   => __( 'Instagram URL', 'myhormonz' ),
			'section' => 'myhormonz_header_footer_section',
			'type'    => 'url',
		)
	);

	$wp_customize->add_setting(
		'myhormonz_youtube_channel_url',
		array(
			'default'           => 'https://www.youtube.com/@NishaJackson-mf5yu',
			'sanitize_callback' => 'esc_url_raw',
		)
	);
	$wp_customize->add_control(
		'myhormonz_youtube_channel_url',
		array(
			'label'   => __( 'YouTube Channel URL', 'myhormonz' ),
			'section' => 'myhormonz_header_footer_section',
			'type'    => 'url',
		)
	);

	$wp_customize->add_setting(
		'myhormonz_footer_copyright',
		array(
			'default'           => '© 2026 MyHormonz. All rights reserved.',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'myhormonz_footer_copyright',
		array(
			'label'   => __( 'Footer Copyright Text', 'myhormonz' ),
			'section' => 'myhormonz_header_footer_section',
			'type'    => 'text',
		)
	);

	$wp_customize->add_setting(
		'myhormonz_footer_disclaimer',
		array(
			'default'           => 'Disclaimer: Content is for educational purposes only and does not constitute medical advice.',
			'sanitize_callback' => 'sanitize_textarea_field',
		)
	);
	$wp_customize->add_control(
		'myhormonz_footer_disclaimer',
		array(
			'label'   => __( 'Footer Disclaimer Text', 'myhormonz' ),
			'section' => 'myhormonz_header_footer_section',
			'type'    => 'textarea',
		)
	);

	// ── Section 3: Home Page Content ──────────────────────────────────────────
	$wp_customize->add_section(
		'myhormonz_home_section',
		array(
			'title' => __( 'Home Page Content', 'myhormonz' ),
			'panel' => 'myhormonz_panel',
		)
	);

	$wp_customize->add_setting(
		'myhormonz_hero_badge',
		array(
			'default'           => 'Launching Late 2026',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'myhormonz_hero_badge',
		array(
			'label'   => __( 'Hero Badge Text', 'myhormonz' ),
			'section' => 'myhormonz_home_section',
			'type'    => 'text',
		)
	);

	$wp_customize->add_setting(
		'myhormonz_hero_subtitle',
		array(
			'default'           => 'Track and monitor individual hormones, and receive educational insights based on your inputs — guided by research, science, and functionally trained AI.',
			'sanitize_callback' => 'sanitize_textarea_field',
		)
	);
	$wp_customize->add_control(
		'myhormonz_hero_subtitle',
		array(
			'label'   => __( 'Hero Subtitle', 'myhormonz' ),
			'section' => 'myhormonz_home_section',
			'type'    => 'textarea',
		)
	);

	$wp_customize->add_setting(
		'myhormonz_youtube_embed',
		array(
			'default'           => 'https://www.youtube.com/embed/ag4fqJR9Xrc',
			'sanitize_callback' => 'esc_url_raw',
		)
	);
	$wp_customize->add_control(
		'myhormonz_youtube_embed',
		array(
			'label'   => __( 'YouTube Embed URL', 'myhormonz' ),
			'section' => 'myhormonz_home_section',
			'type'    => 'url',
		)
	);

	$stat_defaults = array(
		1 => array( 'value' => '2,000+', 'label' => 'Early Supporters' ),
		2 => array( 'value' => 'Late 2026', 'label' => 'Target Launch' ),
		3 => array( 'value' => '35+ Years', 'label' => 'of Clinical Experience' ),
	);
	foreach ( $stat_defaults as $idx => $stat ) {
		$wp_customize->add_setting(
			"myhormonz_stat_{$idx}_value",
			array(
				'default'           => $stat['value'],
				'sanitize_callback' => 'sanitize_text_field',
			)
		);
		$wp_customize->add_control(
			"myhormonz_stat_{$idx}_value",
			array(
				'label'   => sprintf( __( 'Stat %d Value', 'myhormonz' ), $idx ),
				'section' => 'myhormonz_home_section',
				'type'    => 'text',
			)
		);

		$wp_customize->add_setting(
			"myhormonz_stat_{$idx}_label",
			array(
				'default'           => $stat['label'],
				'sanitize_callback' => 'sanitize_text_field',
			)
		);
		$wp_customize->add_control(
			"myhormonz_stat_{$idx}_label",
			array(
				'label'   => sprintf( __( 'Stat %d Label', 'myhormonz' ), $idx ),
				'section' => 'myhormonz_home_section',
				'type'    => 'text',
			)
		);
	}
}
add_action( 'customize_register', 'myhormonz_customize_register' );

/**
 * Sanitize checkbox values for Customizer.
 *
 * @param mixed $checked Checkbox value.
 * @return bool
 */
function myhormonz_sanitize_checkbox( $checked ) {
	return ( isset( $checked ) && true === (bool) $checked );
}
