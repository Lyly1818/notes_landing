<?php
/**
 * The template for displaying 404 pages (not found)
 *
 * @package Notes_Landing
 * @since 0.0.1
 */

// Prevent direct file access.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<section class="error-404 not-found section">
	<div class="container">
		<div class="row">
			<div class="col-lg-12 text-center">
				<div class="error-content">
					<h1 class="error-code">404</h1>
					<h2 class="error-title"><?php esc_html_e( 'Oops! Page Not Found', 'notes-landing' ); ?></h2>
					<p class="error-description">
						<?php esc_html_e( 'The page you are looking for might have been removed, had its name changed, or is temporarily unavailable.', 'notes-landing' ); ?>
					</p>

					<!-- Search Form -->
					<div class="error-search">
						<p><?php esc_html_e( 'Try searching for what you need:', 'notes-landing' ); ?></p>
						<?php get_search_form(); ?>
					</div>

					<!-- Helpful Links -->
					<div class="error-links">
						<p><?php esc_html_e( 'Or you can:', 'notes-landing' ); ?></p>
						<ul class="helpful-links">
							<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Go to Homepage', 'notes-landing' ); ?></a></li>
							<li><a href="javascript:history.back()"><?php esc_html_e( 'Go Back', 'notes-landing' ); ?></a></li>
							<li><a href="<?php echo esc_url( home_url( '/#contact' ) ); ?>"><?php esc_html_e( 'Contact Us', 'notes-landing' ); ?></a></li>
						</ul>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

<?php
get_footer();
