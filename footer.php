<?php
/**
 * The footer for our theme
 *
 * @package Notes_Landing
 * @since 0.0.1
 */

// Prevent direct file access.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

</main><!-- #main -->

<!-- ***** Footer Start ***** -->
<footer class="site-footer" role="contentinfo">
	<div class="container">
		<div class="row">
			<!-- Footer Widgets -->
			<?php if ( is_active_sidebar( 'footer-1' ) || is_active_sidebar( 'footer-2' ) || is_active_sidebar( 'footer-3' ) ) : ?>
				<div class="col-lg-12">
					<div class="footer-widgets">
						<div class="row">
							<?php if ( is_active_sidebar( 'footer-1' ) ) : ?>
								<div class="col-lg-4 col-md-6">
									<?php dynamic_sidebar( 'footer-1' ); ?>
								</div>
							<?php endif; ?>

							<?php if ( is_active_sidebar( 'footer-2' ) ) : ?>
								<div class="col-lg-4 col-md-6">
									<?php dynamic_sidebar( 'footer-2' ); ?>
								</div>
							<?php endif; ?>

							<?php if ( is_active_sidebar( 'footer-3' ) ) : ?>
								<div class="col-lg-4 col-md-12">
									<?php dynamic_sidebar( 'footer-3' ); ?>
								</div>
							<?php endif; ?>
						</div>
					</div>
				</div>
			<?php endif; ?>

			<!-- Footer Bottom -->
			<div class="col-lg-12">
				<div class="footer-bottom">
					<div class="row align-items-center">
						<!-- Copyright Text -->
						<div class="col-lg-6 col-md-12">
							<div class="copyright-text">
								<p><?php echo wp_kses_post( notes_landing_get_copyright_text() ); ?></p>
							</div>
						</div>

						<!-- Footer Menu & Social Links -->
						<div class="col-lg-6 col-md-12">
							<!-- Footer Menu -->
							<?php if ( has_nav_menu( 'footer' ) ) : ?>
								<nav class="footer-nav" role="navigation" aria-label="<?php esc_attr_e( 'Footer Navigation', 'notes-landing' ); ?>">
									<?php
									wp_nav_menu(
										array(
											'theme_location' => 'footer',
											'container'      => false,
											'menu_class'     => 'footer-menu',
											'depth'          => 1,
											'fallback_cb'    => false,
										)
									);
									?>
								</nav>
							<?php else : ?>
								<!-- Default Footer Menu -->
								<nav class="footer-nav" role="navigation" aria-label="<?php esc_attr_e( 'Footer Navigation', 'notes-landing' ); ?>">
									<ul class="footer-menu">
										<?php
										// Check if Privacy Policy page exists.
										$privacy_page_id = get_option( 'wp_page_for_privacy_policy' );
										if ( $privacy_page_id ) :
											?>
											<li>
												<a href="<?php echo esc_url( get_permalink( $privacy_page_id ) ); ?>">
													<?php esc_html_e( 'Privacy Policy', 'notes-landing' ); ?>
												</a>
											</li>
										<?php endif; ?>

										<?php
										// Check if Terms page exists.
										$terms_page = get_page_by_title( 'Terms of Service' );
										if ( $terms_page ) :
											?>
											<li>
												<a href="<?php echo esc_url( get_permalink( $terms_page->ID ) ); ?>">
													<?php esc_html_e( 'Terms of Service', 'notes-landing' ); ?>
												</a>
											</li>
										<?php endif; ?>
									</ul>
								</nav>
							<?php endif; ?>

							<!-- Social Media Links -->
							<?php if ( notes_landing_get_social_links() ) : ?>
								<div class="footer-social">
									<?php notes_landing_social_links(); ?>
								</div>
							<?php endif; ?>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>

	<!-- Back to Top Button -->
	<button id="back-to-top" class="back-to-top" aria-label="<?php esc_attr_e( 'Back to top', 'notes-landing' ); ?>" title="<?php esc_attr_e( 'Back to top', 'notes-landing' ); ?>">
		<i class="fas fa-arrow-up" aria-hidden="true"></i>
	</button>
</footer>
<!-- ***** Footer End ***** -->

<?php wp_footer(); ?>

</body>
</html>
