<?php
/**
 * Template Functions
 *
 * @package Notes_Landing
 * @since 0.0.1
 */

// Prevent direct file access.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Adds custom classes to the array of body classes.
 *
 * @param array $classes Classes for the body element.
 * @return array Modified classes array.
 */
function notes_landing_body_classes( $classes ) {
	// Adds a class of hfeed to non-singular pages.
	if ( ! is_singular() ) {
		$classes[] = 'hfeed';
	}

	// Adds a class of no-sidebar when there is no sidebar present.
	if ( ! is_active_sidebar( 'sidebar-1' ) ) {
		$classes[] = 'no-sidebar';
	}

	return $classes;
}
add_filter( 'body_class', 'notes_landing_body_classes' );

/**
 * Add a pingback url auto-discovery header for single posts, pages, or attachments.
 */
function notes_landing_pingback_header() {
	if ( is_singular() && pings_open() ) {
		printf( '<link rel="pingback" href="%s">', esc_url( get_bloginfo( 'pingback_url' ) ) );
	}
}
add_action( 'wp_head', 'notes_landing_pingback_header' );

/**
 * Custom navigation walker for Bootstrap compatibility
 */
class Notes_Landing_Nav_Walker extends Walker_Nav_Menu {
	/**
	 * Starts the list before the elements are added.
	 *
	 * @param string   $output Used to append additional content (passed by reference).
	 * @param int      $depth  Depth of menu item. Used for padding.
	 * @param stdClass $args   An object of wp_nav_menu() arguments.
	 */
	public function start_lvl( &$output, $depth = 0, $args = null ) {
		if ( isset( $args->item_spacing ) && 'discard' === $args->item_spacing ) {
			$t = '';
			$n = '';
		} else {
			$t = "\t";
			$n = "\n";
		}
		$indent  = str_repeat( $t, $depth );
		$classes = array( 'sub-menu', 'dropdown-menu' );
		$class_names = implode( ' ', apply_filters( 'nav_menu_submenu_css_class', $classes, $args, $depth ) );
		$class_names = $class_names ? ' class="' . esc_attr( $class_names ) . '"' : '';

		$output .= "{$n}{$indent}<ul{$class_names}>{$n}";
	}

	/**
	 * Starts the element output.
	 *
	 * @param string   $output Used to append additional content (passed by reference).
	 * @param WP_Post  $item   Menu item data object.
	 * @param int      $depth  Depth of menu item. Used for padding.
	 * @param stdClass $args   An object of wp_nav_menu() arguments.
	 * @param int      $id     Current item ID.
	 */
	public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
		if ( isset( $args->item_spacing ) && 'discard' === $args->item_spacing ) {
			$t = '';
			$n = '';
		} else {
			$t = "\t";
			$n = "\n";
		}
		$indent = ( $depth ) ? str_repeat( $t, $depth ) : '';

		$classes   = empty( $item->classes ) ? array() : (array) $item->classes;
		$classes[] = 'menu-item-' . $item->ID;

		if ( $args->walker->has_children ) {
			$classes[] = 'dropdown';
		}

		$class_names = implode( ' ', apply_filters( 'nav_menu_css_class', array_filter( $classes ), $item, $args, $depth ) );
		$class_names = $class_names ? ' class="' . esc_attr( $class_names ) . '"' : '';

		$id = apply_filters( 'nav_menu_item_id', 'menu-item-' . $item->ID, $item, $args, $depth );
		$id = $id ? ' id="' . esc_attr( $id ) . '"' : '';

		$output .= $indent . '<li' . $id . $class_names . '>';

		$atts           = array();
		$atts['title']  = ! empty( $item->attr_title ) ? $item->attr_title : '';
		$atts['target'] = ! empty( $item->target ) ? $item->target : '';
		$atts['rel']    = ! empty( $item->xfn ) ? $item->xfn : '';
		$atts['href']   = ! empty( $item->url ) ? $item->url : '';

		if ( $args->walker->has_children ) {
			$atts['class']         = 'dropdown-toggle';
			$atts['data-toggle']   = 'dropdown';
			$atts['aria-haspopup'] = 'true';
			$atts['aria-expanded'] = 'false';
		}

		$atts = apply_filters( 'nav_menu_link_attributes', $atts, $item, $args, $depth );

		$attributes = '';
		foreach ( $atts as $attr => $value ) {
			if ( ! empty( $value ) ) {
				$value       = ( 'href' === $attr ) ? esc_url( $value ) : esc_attr( $value );
				$attributes .= ' ' . $attr . '="' . $value . '"';
			}
		}

		$title = apply_filters( 'the_title', $item->title, $item->ID );
		$title = apply_filters( 'nav_menu_item_title', $title, $item, $args, $depth );

		$item_output  = $args->before;
		$item_output .= '<a' . $attributes . '>';
		$item_output .= $args->link_before . $title . $args->link_after;
		$item_output .= '</a>';
		$item_output .= $args->after;

		$output .= apply_filters( 'walker_nav_menu_start_el', $item_output, $item, $depth, $args );
	}
}

/**
 * Get social media links from customizer
 *
 * @return array Array of social media links.
 */
function notes_landing_get_social_links() {
	$social_links = array(
		'facebook'  => get_theme_mod( 'notes_landing_facebook_url', '' ),
		'twitter'   => get_theme_mod( 'notes_landing_twitter_url', '' ),
		'instagram' => get_theme_mod( 'notes_landing_instagram_url', '' ),
		'linkedin'  => get_theme_mod( 'notes_landing_linkedin_url', '' ),
		'youtube'   => get_theme_mod( 'notes_landing_youtube_url', '' ),
	);

	return array_filter( $social_links );
}

/**
 * Display social media links
 */
function notes_landing_social_links() {
	$social_links = notes_landing_get_social_links();

	if ( empty( $social_links ) ) {
		return;
	}

	$icons = array(
		'facebook'  => 'fa-facebook-f',
		'twitter'   => 'fa-twitter',
		'instagram' => 'fa-instagram',
		'linkedin'  => 'fa-linkedin-in',
		'youtube'   => 'fa-youtube',
	);

	echo '<ul class="social-icons">';
	foreach ( $social_links as $network => $url ) {
		if ( ! empty( $url ) && isset( $icons[ $network ] ) ) {
			printf(
				'<li><a href="%1$s" target="_blank" rel="noopener noreferrer" aria-label="%2$s"><i class="fab %3$s"></i></a></li>',
				esc_url( $url ),
				/* translators: %s: social network name */
				esc_attr( sprintf( __( 'Follow us on %s', 'notes-landing' ), ucfirst( $network ) ) ),
				esc_attr( $icons[ $network ] )
			);
		}
	}
	echo '</ul>';
}

/**
 * Get copyright text
 *
 * @return string Copyright text.
 */
function notes_landing_get_copyright_text() {
	$default_text = sprintf(
		/* translators: 1: Year, 2: Site name */
		__( 'Copyright &copy; %1$s %2$s. All rights reserved.', 'notes-landing' ),
		date_i18n( 'Y' ),
		get_bloginfo( 'name' )
	);

	return get_theme_mod( 'notes_landing_copyright_text', $default_text );
}
