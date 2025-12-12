<?php
/**
 * The header for our theme
 *
 * @package Notes_Landing
 * @since 0.0.1
 */

// Prevent direct file access.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<link rel="profile" href="https://gmpg.org/xfn/11">

	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<!-- ***** Preloader Start ***** -->
<div id="js-preloader" class="js-preloader">
	<div class="preloader-inner">
		<span class="dot"></span>
		<div class="dots">
			<span></span>
			<span></span>
			<span></span>
		</div>
	</div>
</div>
<!-- ***** Preloader End ***** -->

<!-- ***** Header Area Start ***** -->
<header class="header-area header-sticky" role="banner">
	<div class="container">
		<div class="row">
			<div class="col-12">
				<nav class="main-nav" role="navigation" aria-label="<?php esc_attr_e( 'Primary Navigation', 'notes-landing' ); ?>">
					<!-- ***** Logo Start ***** -->
					<?php if ( has_custom_logo() ) : ?>
						<div class="logo">
							<?php the_custom_logo(); ?>
						</div>
					<?php else : ?>
						<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="logo" rel="home">
							<h1><?php bloginfo( 'name' ); ?></h1>
						</a>
					<?php endif; ?>
					<!-- ***** Logo End ***** -->

					<!-- ***** Menu Start ***** -->
					<div class="nav-wrapper">
						<!-- Sign Up Button (Leftmost) -->
						<?php
						$signup_url  = get_theme_mod( 'notes_landing_signup_url', '#contact' );
						$signup_text = get_theme_mod( 'notes_landing_signup_text', __( 'Sign Up', 'notes-landing' ) );
						?>
						<div class="signup-button-wrapper">
							<a href="<?php echo esc_url( $signup_url ); ?>" class="btn-signup" aria-label="<?php echo esc_attr( $signup_text ); ?>">
								<?php echo esc_html( $signup_text ); ?>
							</a>
						</div>

						<!-- Primary Navigation Menu -->
						<?php
						if ( has_nav_menu( 'primary' ) ) {
							wp_nav_menu(
								array(
									'theme_location'  => 'primary',
									'container'       => false,
									'menu_class'      => 'nav',
									'fallback_cb'     => 'notes_landing_primary_menu_fallback',
									'items_wrap'      => '<ul id="%1$s" class="%2$s" role="menubar">%3$s</ul>',
									'walker'          => new Notes_Landing_Nav_Walker(),
									'depth'           => 2,
								)
							);
						} else {
							notes_landing_primary_menu_fallback();
						}
						?>
					</div>

					<!-- Mobile Menu Trigger -->
					<a class="menu-trigger" href="#" aria-label="<?php esc_attr_e( 'Toggle Menu', 'notes-landing' ); ?>" aria-expanded="false" aria-controls="mobile-menu">
						<span><?php esc_html_e( 'Menu', 'notes-landing' ); ?></span>
					</a>
					<!-- ***** Menu End ***** -->
				</nav>
			</div>
		</div>
	</div>
</header>
<!-- ***** Header Area End ***** -->

<main id="main" class="site-main" role="main">
