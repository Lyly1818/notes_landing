<?php
/**
 * The template for displaying all single posts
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

<div class="single-post-content section">
	<div class="container">
		<div class="row">
			<div class="col-lg-8">
				<?php
				while ( have_posts() ) :
					the_post();
					?>
					<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
						<header class="entry-header">
							<?php
							the_title( '<h1 class="entry-title">', '</h1>' );

							if ( 'post' === get_post_type() ) :
								?>
								<div class="entry-meta">
									<span class="posted-on">
										<i class="fa fa-calendar" aria-hidden="true"></i>
										<time class="entry-date published" datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>">
											<?php echo esc_html( get_the_date() ); ?>
										</time>
									</span>
									<span class="byline">
										<i class="fa fa-user" aria-hidden="true"></i>
										<span class="author vcard">
											<a class="url fn n" href="<?php echo esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ); ?>">
												<?php echo esc_html( get_the_author() ); ?>
											</a>
										</span>
									</span>
									<?php if ( has_category() ) : ?>
										<span class="cat-links">
											<i class="fa fa-folder" aria-hidden="true"></i>
											<?php the_category( ', ' ); ?>
										</span>
									<?php endif; ?>
									<?php if ( comments_open() ) : ?>
										<span class="comments-link">
											<i class="fa fa-comments" aria-hidden="true"></i>
											<a href="<?php echo esc_url( get_comments_link() ); ?>">
												<?php
												printf(
													/* translators: %s: number of comments */
													esc_html( _n( '%s Comment', '%s Comments', get_comments_number(), 'notes-landing' ) ),
													esc_html( number_format_i18n( get_comments_number() ) )
												);
												?>
											</a>
										</span>
									<?php endif; ?>
								</div>
								<?php
							endif;
							?>
						</header>

						<?php if ( has_post_thumbnail() ) : ?>
							<div class="post-thumbnail">
								<?php the_post_thumbnail( 'large', array( 'alt' => the_title_attribute( array( 'echo' => false ) ) ) ); ?>
							</div>
						<?php endif; ?>

						<div class="entry-content">
							<?php
							the_content(
								sprintf(
									wp_kses(
										/* translators: %s: Name of current post. Only visible to screen readers */
										__( 'Continue reading<span class="screen-reader-text"> "%s"</span>', 'notes-landing' ),
										array(
											'span' => array(
												'class' => array(),
											),
										)
									),
									wp_kses_post( get_the_title() )
								)
							);

							wp_link_pages(
								array(
									'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'notes-landing' ),
									'after'  => '</div>',
								)
							);
							?>
						</div>

						<footer class="entry-footer">
							<?php if ( has_tag() ) : ?>
								<div class="tags-links">
									<i class="fa fa-tags" aria-hidden="true"></i>
									<?php the_tags( '', ', ' ); ?>
								</div>
							<?php endif; ?>

							<?php
							edit_post_link(
								sprintf(
									wp_kses(
										/* translators: %s: Name of current post. Only visible to screen readers */
										__( 'Edit <span class="screen-reader-text">%s</span>', 'notes-landing' ),
										array(
											'span' => array(
												'class' => array(),
											),
										)
									),
									wp_kses_post( get_the_title() )
								),
								'<span class="edit-link">',
								'</span>'
							);
							?>
						</footer>
					</article>

					<?php
					// Post navigation.
					the_post_navigation(
						array(
							'prev_text' => '<span class="nav-subtitle">' . esc_html__( 'Previous:', 'notes-landing' ) . '</span> <span class="nav-title">%title</span>',
							'next_text' => '<span class="nav-subtitle">' . esc_html__( 'Next:', 'notes-landing' ) . '</span> <span class="nav-title">%title</span>',
						)
					);

					// If comments are open or we have at least one comment, load up the comment template.
					if ( comments_open() || get_comments_number() ) :
						comments_template();
					endif;

				endwhile; // End of the loop.
				?>
			</div>

			<div class="col-lg-4">
				<?php get_sidebar(); ?>
			</div>
		</div>
	</div>
</div>

<?php
get_footer();
