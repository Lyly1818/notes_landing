<?php
/**
 * Notes Landing Theme Functions
 *
 * @package Notes_Landing
 * @since 0.0.1
 */

// Prevent direct file access.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Define Constants
 */
define( 'NOTES_LANDING_VERSION', '0.0.1' );
define( 'NOTES_LANDING_THEME_DIR', get_template_directory() );
define( 'NOTES_LANDING_THEME_URI', get_template_directory_uri() );

/**
 * Theme Setup
 */
function notes_landing_theme_setup() {
	/*
	 * Make theme available for translation.
	 * Translations can be filed in the /languages/ directory.
	 */
	load_theme_textdomain( 'notes-landing', NOTES_LANDING_THEME_DIR . '/languages' );

	// Add default posts and comments RSS feed links to head.
	add_theme_support( 'automatic-feed-links' );

	/*
	 * Let WordPress manage the document title.
	 * By adding theme support, we declare that this theme does not use a
	 * hard-coded <title> tag in the document head, and expect WordPress to
	 * provide it for us.
	 */
	add_theme_support( 'title-tag' );

	/*
	 * Enable support for Post Thumbnails on posts and pages.
	 *
	 * @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
	 */
	add_theme_support( 'post-thumbnails' );
	set_post_thumbnail_size( 1200, 9999 );

	// This theme uses wp_nav_menu() in two locations.
	register_nav_menus(
		array(
			'primary' => esc_html__( 'Primary Menu', 'notes-landing' ),
			'footer'  => esc_html__( 'Footer Menu', 'notes-landing' ),
		)
	);

	/*
	 * Switch default core markup for search form, comment form, and comments
	 * to output valid HTML5.
	 */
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

	// Add theme support for selective refresh for widgets.
	add_theme_support( 'customize-selective-refresh-widgets' );

	/**
	 * Add support for core custom logo.
	 *
	 * @link https://codex.wordpress.org/Theme_Logo
	 */
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 250,
			'width'       => 250,
			'flex-width'  => true,
			'flex-height' => true,
		)
	);

	// Add support for responsive embedded content.
	add_theme_support( 'responsive-embeds' );

	// Add support for Block Styles.
	add_theme_support( 'wp-block-styles' );

	// Add support for full and wide align images.
	add_theme_support( 'align-wide' );

	// Add support for editor styles.
	add_theme_support( 'editor-styles' );

	// Enqueue editor styles.
	add_editor_style( 'assets/css/editor-style.css' );
}
add_action( 'after_setup_theme', 'notes_landing_theme_setup' );

/**
 * Set the content width in pixels, based on the theme's design and stylesheet.
 *
 * Priority 0 to make it available to lower priority callbacks.
 *
 * @global int $content_width
 */
function notes_landing_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'notes_landing_content_width', 1200 );
}
add_action( 'after_setup_theme', 'notes_landing_content_width', 0 );

/**
 * Register widget area.
 *
 * @link https://developer.wordpress.org/themes/functionality/sidebars/#registering-a-sidebar
 */
function notes_landing_widgets_init() {
	register_sidebar(
		array(
			'name'          => esc_html__( 'Sidebar', 'notes-landing' ),
			'id'            => 'sidebar-1',
			'description'   => esc_html__( 'Add widgets here to appear in your sidebar.', 'notes-landing' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h3 class="widget-title">',
			'after_title'   => '</h3>',
		)
	);

	// Footer widget areas.
	$footer_widget_areas = 3;
	for ( $i = 1; $i <= $footer_widget_areas; $i++ ) {
		register_sidebar(
			array(
				'name'          => sprintf( esc_html__( 'Footer Widget Area %d', 'notes-landing' ), $i ),
				'id'            => 'footer-' . $i,
				'description'   => sprintf( esc_html__( 'Footer widget area %d', 'notes-landing' ), $i ),
				'before_widget' => '<section id="%1$s" class="widget %2$s">',
				'after_widget'  => '</section>',
				'before_title'  => '<h3 class="widget-title">',
				'after_title'   => '</h3>',
			)
		);
	}
}
add_action( 'widgets_init', 'notes_landing_widgets_init' );

/**
 * Enqueue scripts and styles.
 */
function notes_landing_enqueue_scripts() {
	// Google Fonts.
	wp_enqueue_style(
		'notes-landing-google-fonts',
		'https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap',
		array(),
		null
	);

	// Bootstrap CSS.
	wp_enqueue_style(
		'bootstrap',
		NOTES_LANDING_THEME_URI . '/vendor/bootstrap/css/bootstrap.min.css',
		array(),
		'5.3.0'
	);

	// FontAwesome.
	wp_enqueue_style(
		'fontawesome',
		NOTES_LANDING_THEME_URI . '/assets/css/fontawesome.css',
		array(),
		NOTES_LANDING_VERSION
	);

	// Theme main stylesheet.
	wp_enqueue_style(
		'notes-landing-main',
		NOTES_LANDING_THEME_URI . '/assets/css/templatemo-scholar.css',
		array(),
		NOTES_LANDING_VERSION
	);

	// Owl Carousel.
	wp_enqueue_style(
		'owl-carousel',
		NOTES_LANDING_THEME_URI . '/assets/css/owl.css',
		array(),
		NOTES_LANDING_VERSION
	);

	// Animate CSS.
	wp_enqueue_style(
		'animate',
		NOTES_LANDING_THEME_URI . '/assets/css/animate.css',
		array(),
		NOTES_LANDING_VERSION
	);

	// Flex Slider CSS.
	wp_enqueue_style(
		'flex-slider',
		NOTES_LANDING_THEME_URI . '/assets/css/flex-slider.css',
		array(),
		NOTES_LANDING_VERSION
	);

	// Swiper CSS.
	wp_enqueue_style(
		'swiper',
		'https://unpkg.com/swiper@7/swiper-bundle.min.css',
		array(),
		'7.0'
	);

	// Theme stylesheet (required).
	wp_enqueue_style(
		'notes-landing-style',
		get_stylesheet_uri(),
		array(),
		NOTES_LANDING_VERSION
	);

	// JavaScript Files.
	// jQuery (included with WordPress).
	wp_enqueue_script( 'jquery' );

	// Bootstrap JS.
	wp_enqueue_script(
		'bootstrap-js',
		NOTES_LANDING_THEME_URI . '/vendor/bootstrap/js/bootstrap.min.js',
		array( 'jquery' ),
		'5.3.0',
		true
	);

	// Isotope.
	wp_enqueue_script(
		'isotope',
		NOTES_LANDING_THEME_URI . '/assets/js/isotope.min.js',
		array( 'jquery' ),
		NOTES_LANDING_VERSION,
		true
	);

	// Owl Carousel.
	wp_enqueue_script(
		'owl-carousel-js',
		NOTES_LANDING_THEME_URI . '/assets/js/owl-carousel.js',
		array( 'jquery' ),
		NOTES_LANDING_VERSION,
		true
	);

	// Counter.
	wp_enqueue_script(
		'counter',
		NOTES_LANDING_THEME_URI . '/assets/js/counter.js',
		array( 'jquery' ),
		NOTES_LANDING_VERSION,
		true
	);

	// Custom JS.
	wp_enqueue_script(
		'notes-landing-custom',
		NOTES_LANDING_THEME_URI . '/assets/js/custom.js',
		array( 'jquery' ),
		NOTES_LANDING_VERSION,
		true
	);

	// Swiper JS.
	wp_enqueue_script(
		'swiper-js',
		'https://unpkg.com/swiper@7/swiper-bundle.min.js',
		array(),
		'7.0',
		true
	);

	// Comment reply script.
	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'notes_landing_enqueue_scripts' );

/**
 * Load helper functions.
 */
require NOTES_LANDING_THEME_DIR . '/inc/security.php';
require NOTES_LANDING_THEME_DIR . '/inc/template-functions.php';
require NOTES_LANDING_THEME_DIR . '/inc/customizer.php';

/**
 * Load WooCommerce compatibility file if WooCommerce is active.
 */
if ( class_exists( 'WooCommerce' ) ) {
	require NOTES_LANDING_THEME_DIR . '/inc/woocommerce.php';
}

/**
 * Add Skip to Content link for accessibility.
 */
function notes_landing_skip_link() {
	echo '<a class="skip-link screen-reader-text" href="#main">' . esc_html__( 'Skip to content', 'notes-landing' ) . '</a>';
}
add_action( 'wp_body_open', 'notes_landing_skip_link', 5 );

/**
 * Add Open Graph meta tags for SEO.
 */
function notes_landing_add_opengraph() {
	if ( is_singular() ) {
		global $post;
		setup_postdata( $post );

		$og_title       = get_the_title();
		$og_description = has_excerpt() ? get_the_excerpt() : wp_trim_words( get_the_content(), 20 );
		$og_url         = get_permalink();
		$og_image       = has_post_thumbnail() ? get_the_post_thumbnail_url( $post, 'full' ) : '';
		?>
		<meta property="og:title" content="<?php echo esc_attr( $og_title ); ?>" />
		<meta property="og:description" content="<?php echo esc_attr( $og_description ); ?>" />
		<meta property="og:url" content="<?php echo esc_url( $og_url ); ?>" />
		<meta property="og:type" content="article" />
		<?php if ( $og_image ) : ?>
			<meta property="og:image" content="<?php echo esc_url( $og_image ); ?>" />
		<?php endif; ?>
		<meta name="twitter:card" content="summary_large_image" />
		<meta name="twitter:title" content="<?php echo esc_attr( $og_title ); ?>" />
		<meta name="twitter:description" content="<?php echo esc_attr( $og_description ); ?>" />
		<?php if ( $og_image ) : ?>
			<meta name="twitter:image" content="<?php echo esc_url( $og_image ); ?>" />
		<?php endif; ?>
		<?php
		wp_reset_postdata();
	} else {
		?>
		<meta property="og:title" content="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>" />
		<meta property="og:description" content="<?php echo esc_attr( get_bloginfo( 'description' ) ); ?>" />
		<meta property="og:url" content="<?php echo esc_url( home_url( '/' ) ); ?>" />
		<meta property="og:type" content="website" />
		<?php
	}
}
add_action( 'wp_head', 'notes_landing_add_opengraph' );

/**
 * Add Schema.org JSON-LD structured data.
 */
function notes_landing_add_schema() {
	if ( is_singular() ) {
		global $post;
		setup_postdata( $post );

		$schema = array(
			'@context'      => 'https://schema.org',
			'@type'         => 'Article',
			'headline'      => get_the_title(),
			'datePublished' => get_the_date( 'c' ),
			'dateModified'  => get_the_modified_date( 'c' ),
			'author'        => array(
				'@type' => 'Person',
				'name'  => get_the_author(),
			),
			'publisher'     => array(
				'@type' => 'Organization',
				'name'  => get_bloginfo( 'name' ),
				'logo'  => array(
					'@type' => 'ImageObject',
					'url'   => get_site_icon_url(),
				),
			),
		);

		if ( has_post_thumbnail() ) {
			$schema['image'] = get_the_post_thumbnail_url( $post, 'full' );
		}

		echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT ) . '</script>';

		wp_reset_postdata();
	}
}
add_action( 'wp_head', 'notes_landing_add_schema' );

/**
 * Fallback primary menu.
 */
function notes_landing_primary_menu_fallback() {
	echo '<ul class="nav">';
	echo '<li class="scroll-to-section"><a href="' . esc_url( home_url( '/' ) ) . '#top" class="active">' . esc_html__( 'Home', 'notes-landing' ) . '</a></li>';
	echo '<li class="scroll-to-section"><a href="' . esc_url( home_url( '/' ) ) . '#services">' . esc_html__( 'Services', 'notes-landing' ) . '</a></li>';
	echo '<li class="scroll-to-section"><a href="' . esc_url( home_url( '/' ) ) . '#courses">' . esc_html__( 'Courses', 'notes-landing' ) . '</a></li>';
	echo '<li class="scroll-to-section"><a href="' . esc_url( home_url( '/' ) ) . '#team">' . esc_html__( 'Team', 'notes-landing' ) . '</a></li>';
	echo '<li class="scroll-to-section"><a href="' . esc_url( home_url( '/' ) ) . '#events">' . esc_html__( 'Events', 'notes-landing' ) . '</a></li>';
	echo '<li class="scroll-to-section"><a href="' . esc_url( home_url( '/' ) ) . '#contact">' . esc_html__( 'Register Now!', 'notes-landing' ) . '</a></li>';
	echo '</ul>';
}
