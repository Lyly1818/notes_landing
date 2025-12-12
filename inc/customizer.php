<?php
/**
 * Theme Customizer
 *
 * @package Notes_Landing
 * @since 0.0.1
 */

// Prevent direct file access.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Add postMessage support for site title and description for the Theme Customizer.
 *
 * @param WP_Customize_Manager $wp_customize Theme Customizer object.
 */
function notes_landing_customize_register( $wp_customize ) {
	$wp_customize->get_setting( 'blogname' )->transport         = 'postMessage';
	$wp_customize->get_setting( 'blogdescription' )->transport  = 'postMessage';
	$wp_customize->get_setting( 'header_textcolor' )->transport = 'postMessage';

	if ( isset( $wp_customize->selective_refresh ) ) {
		$wp_customize->selective_refresh->add_partial(
			'blogname',
			array(
				'selector'        => '.logo h1',
				'render_callback' => 'notes_landing_customize_partial_blogname',
			)
		);
		$wp_customize->selective_refresh->add_partial(
			'blogdescription',
			array(
				'selector'        => '.site-description',
				'render_callback' => 'notes_landing_customize_partial_blogdescription',
			)
		);
	}

	// Social Media Section.
	$wp_customize->add_section(
		'notes_landing_social_media',
		array(
			'title'    => __( 'Social Media Links', 'notes-landing' ),
			'priority' => 130,
		)
	);

	// Facebook URL.
	$wp_customize->add_setting(
		'notes_landing_facebook_url',
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_url_raw',
			'transport'         => 'refresh',
		)
	);

	$wp_customize->add_control(
		'notes_landing_facebook_url',
		array(
			'label'       => __( 'Facebook URL', 'notes-landing' ),
			'section'     => 'notes_landing_social_media',
			'type'        => 'url',
			'description' => __( 'Enter your Facebook profile URL', 'notes-landing' ),
		)
	);

	// Twitter URL.
	$wp_customize->add_setting(
		'notes_landing_twitter_url',
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_url_raw',
			'transport'         => 'refresh',
		)
	);

	$wp_customize->add_control(
		'notes_landing_twitter_url',
		array(
			'label'       => __( 'Twitter URL', 'notes-landing' ),
			'section'     => 'notes_landing_social_media',
			'type'        => 'url',
			'description' => __( 'Enter your Twitter profile URL', 'notes-landing' ),
		)
	);

	// Instagram URL.
	$wp_customize->add_setting(
		'notes_landing_instagram_url',
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_url_raw',
			'transport'         => 'refresh',
		)
	);

	$wp_customize->add_control(
		'notes_landing_instagram_url',
		array(
			'label'       => __( 'Instagram URL', 'notes-landing' ),
			'section'     => 'notes_landing_social_media',
			'type'        => 'url',
			'description' => __( 'Enter your Instagram profile URL', 'notes-landing' ),
		)
	);

	// LinkedIn URL.
	$wp_customize->add_setting(
		'notes_landing_linkedin_url',
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_url_raw',
			'transport'         => 'refresh',
		)
	);

	$wp_customize->add_control(
		'notes_landing_linkedin_url',
		array(
			'label'       => __( 'LinkedIn URL', 'notes-landing' ),
			'section'     => 'notes_landing_social_media',
			'type'        => 'url',
			'description' => __( 'Enter your LinkedIn profile URL', 'notes-landing' ),
		)
	);

	// YouTube URL.
	$wp_customize->add_setting(
		'notes_landing_youtube_url',
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_url_raw',
			'transport'         => 'refresh',
		)
	);

	$wp_customize->add_control(
		'notes_landing_youtube_url',
		array(
			'label'       => __( 'YouTube URL', 'notes-landing' ),
			'section'     => 'notes_landing_social_media',
			'type'        => 'url',
			'description' => __( 'Enter your YouTube channel URL', 'notes-landing' ),
		)
	);

	// Footer Section.
	$wp_customize->add_section(
		'notes_landing_footer',
		array(
			'title'    => __( 'Footer Settings', 'notes-landing' ),
			'priority' => 140,
		)
	);

	// Copyright Text.
	$wp_customize->add_setting(
		'notes_landing_copyright_text',
		array(
			'default'           => sprintf(
				/* translators: 1: Year, 2: Site name */
				__( 'Copyright &copy; %1$s %2$s. All rights reserved.', 'notes-landing' ),
				date_i18n( 'Y' ),
				get_bloginfo( 'name' )
			),
			'sanitize_callback' => 'wp_kses_post',
			'transport'         => 'refresh',
		)
	);

	$wp_customize->add_control(
		'notes_landing_copyright_text',
		array(
			'label'       => __( 'Copyright Text', 'notes-landing' ),
			'section'     => 'notes_landing_footer',
			'type'        => 'textarea',
			'description' => __( 'Customize your copyright text', 'notes-landing' ),
		)
	);

	// Sign Up Button Section.
	$wp_customize->add_section(
		'notes_landing_signup_button',
		array(
			'title'    => __( 'Sign Up Button', 'notes-landing' ),
			'priority' => 120,
		)
	);

	// Sign Up Button URL.
	$wp_customize->add_setting(
		'notes_landing_signup_url',
		array(
			'default'           => '#contact',
			'sanitize_callback' => 'esc_url_raw',
			'transport'         => 'refresh',
		)
	);

	$wp_customize->add_control(
		'notes_landing_signup_url',
		array(
			'label'       => __( 'Sign Up Button URL', 'notes-landing' ),
			'section'     => 'notes_landing_signup_button',
			'type'        => 'url',
			'description' => __( 'Enter the URL for the sign up button (e.g., #contact or full URL)', 'notes-landing' ),
		)
	);

	// Sign Up Button Text.
	$wp_customize->add_setting(
		'notes_landing_signup_text',
		array(
			'default'           => __( 'Sign Up', 'notes-landing' ),
			'sanitize_callback' => 'sanitize_text_field',
			'transport'         => 'refresh',
		)
	);

	$wp_customize->add_control(
		'notes_landing_signup_text',
		array(
			'label'       => __( 'Sign Up Button Text', 'notes-landing' ),
			'section'     => 'notes_landing_signup_button',
			'type'        => 'text',
			'description' => __( 'Customize the sign up button text', 'notes-landing' ),
		)
	);
}
add_action( 'customize_register', 'notes_landing_customize_register' );

/**
 * Render the site title for the selective refresh partial.
 *
 * @return void
 */
function notes_landing_customize_partial_blogname() {
	bloginfo( 'name' );
}

/**
 * Render the site tagline for the selective refresh partial.
 *
 * @return void
 */
function notes_landing_customize_partial_blogdescription() {
	bloginfo( 'description' );
}

/**
 * Binds JS handlers to make Theme Customizer preview reload changes asynchronously.
 */
function notes_landing_customize_preview_js() {
	wp_enqueue_script(
		'notes-landing-customizer',
		get_template_directory_uri() . '/assets/js/customizer.js',
		array( 'customize-preview' ),
		'0.0.1',
		true
	);
}
add_action( 'customize_preview_init', 'notes_landing_customize_preview_js' );
