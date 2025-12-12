<?php
/**
 * The front page template file
 *
 * This is the static homepage displaying hardcoded content.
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

<!-- ***** Main Banner Start ***** -->
<div class="main-banner" id="top">
	<div class="container">
		<div class="row">
			<div class="col-lg-12">
				<div class="owl-carousel owl-banner">
					<!-- Banner Slide 1 -->
					<div class="item item-1">
						<div class="header-text">
							<span class="category"><?php esc_html_e( 'Our Courses', 'notes-landing' ); ?></span>
							<h2><?php esc_html_e( 'With Scholar Teachers, Everything Is Easier', 'notes-landing' ); ?></h2>
							<p><?php esc_html_e( 'Scholar is free CSS template designed by TemplateMo for online educational related websites. This layout is based on the famous Bootstrap v5.3.0 framework.', 'notes-landing' ); ?></p>
							<div class="buttons">
								<div class="email-container">
									<input type="email" class="email-input" placeholder="<?php esc_attr_e( 'Enter your email address...', 'notes-landing' ); ?>" aria-label="<?php esc_attr_e( 'Email address', 'notes-landing' ); ?>">
									<button class="start-button"><?php esc_html_e( 'Start Now', 'notes-landing' ); ?></button>
								</div>
								<div class="icon-button">
									<a href="#"><i class="fa fa-play" aria-hidden="true"></i> <?php esc_html_e( "What's Scholar?", 'notes-landing' ); ?></a>
								</div>
							</div>
						</div>
					</div>

					<!-- Banner Slide 2 -->
					<div class="item item-2">
						<div class="header-text">
							<span class="category"><?php esc_html_e( 'Best Result', 'notes-landing' ); ?></span>
							<h2><?php esc_html_e( 'Get the best result out of your effort', 'notes-landing' ); ?></h2>
							<p><?php esc_html_e( 'You are allowed to use this template for any educational or commercial purpose. You are not allowed to re-distribute the template ZIP file on any other website.', 'notes-landing' ); ?></p>
							<div class="buttons">
								<div class="email-container">
									<input type="email" class="email-input" placeholder="<?php esc_attr_e( 'Enter your email address...', 'notes-landing' ); ?>" aria-label="<?php esc_attr_e( 'Email address', 'notes-landing' ); ?>">
									<button class="start-button"><?php esc_html_e( 'Start Now', 'notes-landing' ); ?></button>
								</div>
								<div class="icon-button">
									<a href="#"><i class="fa fa-play" aria-hidden="true"></i> <?php esc_html_e( "What's the best result?", 'notes-landing' ); ?></a>
								</div>
							</div>
						</div>
					</div>

					<!-- Banner Slide 3 -->
					<div class="item item-3">
						<div class="header-text">
							<span class="category"><?php esc_html_e( 'Online Learning', 'notes-landing' ); ?></span>
							<h2><?php esc_html_e( 'Online Learning helps you save the time', 'notes-landing' ); ?></h2>
							<p><?php esc_html_e( 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod temporious incididunt ut labore et dolore magna aliqua suspendisse.', 'notes-landing' ); ?></p>
							<div class="buttons">
								<div class="email-container">
									<input type="email" class="email-input" placeholder="<?php esc_attr_e( 'Enter your email address...', 'notes-landing' ); ?>" aria-label="<?php esc_attr_e( 'Email address', 'notes-landing' ); ?>">
									<button class="start-button"><?php esc_html_e( 'Start Now', 'notes-landing' ); ?></button>
								</div>
								<div class="icon-button">
									<a href="#"><i class="fa fa-play" aria-hidden="true"></i> <?php esc_html_e( "What's Online Course?", 'notes-landing' ); ?></a>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<!-- ***** Main Banner End ***** -->

<!-- ***** Services Section Start ***** -->
<div class="services section" id="services">
	<div class="container">
		<div class="row">
			<div class="col-lg-4 col-md-6">
				<div class="service-item">
					<div class="icon">
						<img src="<?php echo esc_url( NOTES_LANDING_THEME_URI . '/assets/images/service-01.png' ); ?>" alt="<?php esc_attr_e( 'Online degrees', 'notes-landing' ); ?>">
					</div>
					<div class="main-content">
						<h4><?php esc_html_e( 'Online Degrees', 'notes-landing' ); ?></h4>
						<p><?php esc_html_e( 'Whenever you need free templates in HTML CSS, you just remember TemplateMo website.', 'notes-landing' ); ?></p>
						<div class="main-button">
							<a href="#"><?php esc_html_e( 'Read More', 'notes-landing' ); ?></a>
						</div>
					</div>
				</div>
			</div>
			<div class="col-lg-4 col-md-6">
				<div class="service-item">
					<div class="icon">
						<img src="<?php echo esc_url( NOTES_LANDING_THEME_URI . '/assets/images/service-02.png' ); ?>" alt="<?php esc_attr_e( 'Short courses', 'notes-landing' ); ?>">
					</div>
					<div class="main-content">
						<h4><?php esc_html_e( 'Short Courses', 'notes-landing' ); ?></h4>
						<p><?php esc_html_e( 'You can browse free templates based on different tags such as digital marketing, etc.', 'notes-landing' ); ?></p>
						<div class="main-button">
							<a href="#"><?php esc_html_e( 'Read More', 'notes-landing' ); ?></a>
						</div>
					</div>
				</div>
			</div>
			<div class="col-lg-4 col-md-6">
				<div class="service-item">
					<div class="icon">
						<img src="<?php echo esc_url( NOTES_LANDING_THEME_URI . '/assets/images/service-03.png' ); ?>" alt="<?php esc_attr_e( 'Web experts', 'notes-landing' ); ?>">
					</div>
					<div class="main-content">
						<h4><?php esc_html_e( 'Web Experts', 'notes-landing' ); ?></h4>
						<p><?php esc_html_e( 'You can start learning HTML CSS by modifying free templates from our website too.', 'notes-landing' ); ?></p>
						<div class="main-button">
							<a href="#"><?php esc_html_e( 'Read More', 'notes-landing' ); ?></a>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<!-- ***** Services Section End ***** -->

<!-- ***** About Us Section Start ***** -->
<div class="section about-us">
	<div class="container">
		<div class="row">
			<div class="col-lg-6 offset-lg-1">
				<div class="accordion" id="accordionExample">
					<div class="accordion-item">
						<h2 class="accordion-header" id="headingOne">
							<button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
								<?php esc_html_e( 'Where shall we begin?', 'notes-landing' ); ?>
							</button>
						</h2>
						<div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#accordionExample">
							<div class="accordion-body">
								<?php esc_html_e( 'Dolor almesit amet, consectetur adipiscing elit, sed doesn\'t eiusmod tempor incididunt ut labore consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Quis ipsum suspendisse ultrices gravida.', 'notes-landing' ); ?>
							</div>
						</div>
					</div>
					<div class="accordion-item">
						<h2 class="accordion-header" id="headingTwo">
							<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
								<?php esc_html_e( 'How do we work together?', 'notes-landing' ); ?>
							</button>
						</h2>
						<div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
							<div class="accordion-body">
								<?php esc_html_e( 'Dolor almesit amet, consectetur adipiscing elit, sed doesn\'t eiusmod tempor incididunt ut labore consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Quis ipsum suspendisse ultrices gravida.', 'notes-landing' ); ?>
							</div>
						</div>
					</div>
					<div class="accordion-item">
						<h2 class="accordion-header" id="headingThree">
							<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
								<?php esc_html_e( 'Why SCHOLAR is the best?', 'notes-landing' ); ?>
							</button>
						</h2>
						<div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionExample">
							<div class="accordion-body">
								<?php esc_html_e( 'There are more than one hundred responsive HTML templates to choose from TemplateMo website. You can browse by different tags or categories.', 'notes-landing' ); ?>
							</div>
						</div>
					</div>
					<div class="accordion-item">
						<h2 class="accordion-header" id="headingFour">
							<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
								<?php esc_html_e( 'Do we get the best support?', 'notes-landing' ); ?>
							</button>
						</h2>
						<div id="collapseFour" class="accordion-collapse collapse" aria-labelledby="headingFour" data-bs-parent="#accordionExample">
							<div class="accordion-body">
								<?php esc_html_e( 'You can also search on Google with specific keywords such as templatemo business templates, templatemo gallery templates, admin dashboard templatemo, 3-column templatemo, etc.', 'notes-landing' ); ?>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="col-lg-5 align-self-center">
				<div class="section-heading">
					<h6><?php esc_html_e( 'About Us', 'notes-landing' ); ?></h6>
					<h2><?php esc_html_e( 'What make us the best academy online?', 'notes-landing' ); ?></h2>
					<p><?php esc_html_e( 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Quis ipsum suspendisse ultrices gravid risus commodo.', 'notes-landing' ); ?></p>
					<div class="main-button">
						<a href="#"><?php esc_html_e( 'Discover More', 'notes-landing' ); ?></a>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<!-- ***** About Us Section End ***** -->

<!-- ***** Courses Section Start ***** -->
<section class="section courses" id="courses">
	<div class="container">
		<div class="row">
			<div class="col-lg-12 text-center">
				<div class="section-heading">
					<h6><?php esc_html_e( 'Latest Courses', 'notes-landing' ); ?></h6>
					<h2><?php esc_html_e( 'Latest Courses', 'notes-landing' ); ?></h2>
				</div>
			</div>
		</div>
		<ul class="event_filter">
			<li><a class="is_active" href="#!" data-filter="*"><?php esc_html_e( 'Show All', 'notes-landing' ); ?></a></li>
			<li><a href="#!" data-filter=".design"><?php esc_html_e( 'Webdesign', 'notes-landing' ); ?></a></li>
			<li><a href="#!" data-filter=".development"><?php esc_html_e( 'Development', 'notes-landing' ); ?></a></li>
			<li><a href="#!" data-filter=".wordpress"><?php esc_html_e( 'Wordpress', 'notes-landing' ); ?></a></li>
		</ul>
		<div class="row event_box">
			<?php
			$courses = array(
				array(
					'image'    => 'course-01.jpg',
					'category' => __( 'Webdesign', 'notes-landing' ),
					'price'    => 160,
					'author'   => __( 'Stella Blair', 'notes-landing' ),
					'title'    => __( 'Learn Web Design', 'notes-landing' ),
					'filter'   => 'design',
				),
				array(
					'image'    => 'course-02.jpg',
					'category' => __( 'Development', 'notes-landing' ),
					'price'    => 340,
					'author'   => __( 'Cindy Walker', 'notes-landing' ),
					'title'    => __( 'Web Development Tips', 'notes-landing' ),
					'filter'   => 'development',
				),
				array(
					'image'    => 'course-03.jpg',
					'category' => __( 'Wordpress', 'notes-landing' ),
					'price'    => 640,
					'author'   => __( 'David Hutson', 'notes-landing' ),
					'title'    => __( 'Latest Web Trends', 'notes-landing' ),
					'filter'   => 'design wordpress',
				),
				array(
					'image'    => 'course-04.jpg',
					'category' => __( 'Development', 'notes-landing' ),
					'price'    => 450,
					'author'   => __( 'Stella Blair', 'notes-landing' ),
					'title'    => __( 'Online Learning Steps', 'notes-landing' ),
					'filter'   => 'development',
				),
				array(
					'image'    => 'course-05.jpg',
					'category' => __( 'Wordpress', 'notes-landing' ),
					'price'    => 320,
					'author'   => __( 'Sophia Rose', 'notes-landing' ),
					'title'    => __( 'Be a WordPress Master', 'notes-landing' ),
					'filter'   => 'wordpress development',
				),
				array(
					'image'    => 'course-06.jpg',
					'category' => __( 'Webdesign', 'notes-landing' ),
					'price'    => 240,
					'author'   => __( 'David Hutson', 'notes-landing' ),
					'title'    => __( 'Full Stack Developer', 'notes-landing' ),
					'filter'   => 'wordpress design',
				),
			);

			foreach ( $courses as $course ) :
				?>
				<div class="col-lg-4 col-md-6 align-self-center mb-30 event_outer col-md-6 <?php echo esc_attr( $course['filter'] ); ?>">
					<div class="events_item">
						<div class="thumb">
							<a href="#"><img src="<?php echo esc_url( NOTES_LANDING_THEME_URI . '/assets/images/' . $course['image'] ); ?>" alt="<?php echo esc_attr( $course['title'] ); ?>"></a>
							<span class="category"><?php echo esc_html( $course['category'] ); ?></span>
							<span class="price"><h6><em>$</em><?php echo esc_html( $course['price'] ); ?></h6></span>
						</div>
						<div class="down-content">
							<span class="author"><?php echo esc_html( $course['author'] ); ?></span>
							<h4><?php echo esc_html( $course['title'] ); ?></h4>
						</div>
					</div>
				</div>
				<?php
			endforeach;
			?>
		</div>
	</div>
</section>
<!-- ***** Courses Section End ***** -->

<!-- ***** Fun Facts Section Start ***** -->
<div class="section fun-facts">
	<div class="container">
		<div class="row">
			<div class="col-lg-12">
				<div class="wrapper">
					<div class="row">
						<div class="col-lg-3 col-md-6">
							<div class="counter">
								<h2 class="timer count-title count-number" data-to="150" data-speed="1000"></h2>
								<p class="count-text"><?php esc_html_e( 'Happy Students', 'notes-landing' ); ?></p>
							</div>
						</div>
						<div class="col-lg-3 col-md-6">
							<div class="counter">
								<h2 class="timer count-title count-number" data-to="804" data-speed="1000"></h2>
								<p class="count-text"><?php esc_html_e( 'Course Hours', 'notes-landing' ); ?></p>
							</div>
						</div>
						<div class="col-lg-3 col-md-6">
							<div class="counter">
								<h2 class="timer count-title count-number" data-to="50" data-speed="1000"></h2>
								<p class="count-text"><?php esc_html_e( 'Employed Students', 'notes-landing' ); ?></p>
							</div>
						</div>
						<div class="col-lg-3 col-md-6">
							<div class="counter end">
								<h2 class="timer count-title count-number" data-to="15" data-speed="1000"></h2>
								<p class="count-text"><?php esc_html_e( 'Years Experience', 'notes-landing' ); ?></p>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<!-- ***** Fun Facts Section End ***** -->

<!-- ***** Team Section Start ***** -->
<div class="team section" id="team">
	<div class="container">
		<div class="row">
			<?php
			$team_members = array(
				array(
					'image'    => 'member-01.jpg',
					'category' => __( 'UX Teacher', 'notes-landing' ),
					'name'     => __( 'Sophia Rose', 'notes-landing' ),
				),
				array(
					'image'    => 'member-02.jpg',
					'category' => __( 'Graphic Teacher', 'notes-landing' ),
					'name'     => __( 'Cindy Walker', 'notes-landing' ),
				),
				array(
					'image'    => 'member-03.jpg',
					'category' => __( 'Full Stack Master', 'notes-landing' ),
					'name'     => __( 'David Hutson', 'notes-landing' ),
				),
				array(
					'image'    => 'member-04.jpg',
					'category' => __( 'Digital Animator', 'notes-landing' ),
					'name'     => __( 'Stella Blair', 'notes-landing' ),
				),
			);

			foreach ( $team_members as $member ) :
				?>
				<div class="col-lg-3 col-md-6">
					<div class="team-member">
						<div class="main-content">
							<img src="<?php echo esc_url( NOTES_LANDING_THEME_URI . '/assets/images/' . $member['image'] ); ?>" alt="<?php echo esc_attr( $member['name'] ); ?>">
							<span class="category"><?php echo esc_html( $member['category'] ); ?></span>
							<h4><?php echo esc_html( $member['name'] ); ?></h4>
							<?php notes_landing_social_links(); ?>
						</div>
					</div>
				</div>
				<?php
			endforeach;
			?>
		</div>
	</div>
</div>
<!-- ***** Team Section End ***** -->

<!-- ***** Testimonials Section Start ***** -->
<div class="section testimonials">
	<div class="container">
		<div class="row">
			<div class="col-lg-7">
				<div class="owl-carousel owl-testimonials">
					<div class="item">
						<p><?php esc_html_e( '"Please tell your friends or collegues about TemplateMo website. Anyone can access the website to download free templates. Thank you for visiting."', 'notes-landing' ); ?></p>
						<div class="author">
							<img src="<?php echo esc_url( NOTES_LANDING_THEME_URI . '/assets/images/testimonial-author.jpg' ); ?>" alt="<?php esc_attr_e( 'Testimonial author', 'notes-landing' ); ?>">
							<span class="category"><?php esc_html_e( 'Full Stack Master', 'notes-landing' ); ?></span>
							<h4><?php esc_html_e( 'Claude David', 'notes-landing' ); ?></h4>
						</div>
					</div>
					<div class="item">
						<p><?php esc_html_e( '"Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Quis ipsum suspendisse ultrices gravid."', 'notes-landing' ); ?></p>
						<div class="author">
							<img src="<?php echo esc_url( NOTES_LANDING_THEME_URI . '/assets/images/testimonial-author.jpg' ); ?>" alt="<?php esc_attr_e( 'Testimonial author', 'notes-landing' ); ?>">
							<span class="category"><?php esc_html_e( 'UI Expert', 'notes-landing' ); ?></span>
							<h4><?php esc_html_e( 'Thomas Jefferson', 'notes-landing' ); ?></h4>
						</div>
					</div>
					<div class="item">
						<p><?php esc_html_e( '"Scholar is free website template provided by TemplateMo for educational related websites. This CSS layout is based on Bootstrap v5.3.0 framework."', 'notes-landing' ); ?></p>
						<div class="author">
							<img src="<?php echo esc_url( NOTES_LANDING_THEME_URI . '/assets/images/testimonial-author.jpg' ); ?>" alt="<?php esc_attr_e( 'Testimonial author', 'notes-landing' ); ?>">
							<span class="category"><?php esc_html_e( 'Digital Animator', 'notes-landing' ); ?></span>
							<h4><?php esc_html_e( 'Stella Blair', 'notes-landing' ); ?></h4>
						</div>
					</div>
				</div>
			</div>
			<div class="col-lg-5 align-self-center">
				<div class="section-heading">
					<h6><?php esc_html_e( 'TESTIMONIALS', 'notes-landing' ); ?></h6>
					<h2><?php esc_html_e( 'What they say about us?', 'notes-landing' ); ?></h2>
					<p><?php esc_html_e( 'You can search free CSS templates on Google using different keywords such as templatemo portfolio, templatemo gallery, templatemo blue color, etc.', 'notes-landing' ); ?></p>
				</div>
			</div>
		</div>
	</div>
</div>
<!-- ***** Testimonials Section End ***** -->

<!-- ***** Events Section Start ***** -->
<div class="section events" id="events">
	<div class="container">
		<div class="row">
			<div class="col-lg-12 text-center">
				<div class="section-heading">
					<h6><?php esc_html_e( 'Schedule', 'notes-landing' ); ?></h6>
					<h2><?php esc_html_e( 'Upcoming Events', 'notes-landing' ); ?></h2>
				</div>
			</div>
			<?php
			$events = array(
				array(
					'image'    => 'event-01.jpg',
					'category' => __( 'Web Design', 'notes-landing' ),
					'title'    => __( 'UI Best Practices', 'notes-landing' ),
					'date'     => __( '16 Feb 2036', 'notes-landing' ),
					'duration' => __( '22 Hours', 'notes-landing' ),
					'price'    => '$120',
				),
				array(
					'image'    => 'event-02.jpg',
					'category' => __( 'Front End', 'notes-landing' ),
					'title'    => __( 'New Design Trend', 'notes-landing' ),
					'date'     => __( '24 Feb 2036', 'notes-landing' ),
					'duration' => __( '30 Hours', 'notes-landing' ),
					'price'    => '$320',
				),
				array(
					'image'    => 'event-03.jpg',
					'category' => __( 'Full Stack', 'notes-landing' ),
					'title'    => __( 'Web Programming', 'notes-landing' ),
					'date'     => __( '12 Mar 2036', 'notes-landing' ),
					'duration' => __( '48 Hours', 'notes-landing' ),
					'price'    => '$440',
				),
			);

			foreach ( $events as $event ) :
				?>
				<div class="col-lg-12 col-md-6">
					<div class="item">
						<div class="row">
							<div class="col-lg-3">
								<div class="image">
									<img src="<?php echo esc_url( NOTES_LANDING_THEME_URI . '/assets/images/' . $event['image'] ); ?>" alt="<?php echo esc_attr( $event['title'] ); ?>">
								</div>
							</div>
							<div class="col-lg-9">
								<ul>
									<li>
										<span class="category"><?php echo esc_html( $event['category'] ); ?></span>
										<h4><?php echo esc_html( $event['title'] ); ?></h4>
									</li>
									<li>
										<span><?php esc_html_e( 'Date:', 'notes-landing' ); ?></span>
										<h6><?php echo esc_html( $event['date'] ); ?></h6>
									</li>
									<li>
										<span><?php esc_html_e( 'Duration:', 'notes-landing' ); ?></span>
										<h6><?php echo esc_html( $event['duration'] ); ?></h6>
									</li>
									<li>
										<span><?php esc_html_e( 'Price:', 'notes-landing' ); ?></span>
										<h6><?php echo esc_html( $event['price'] ); ?></h6>
									</li>
								</ul>
								<a href="#" aria-label="<?php esc_attr_e( 'View event details', 'notes-landing' ); ?>"><i class="fa fa-angle-right" aria-hidden="true"></i></a>
							</div>
						</div>
					</div>
				</div>
				<?php
			endforeach;
			?>
		</div>
	</div>
</div>
<!-- ***** Events Section End ***** -->

<!-- ***** Contact Section Start ***** -->
<div class="contact-us section" id="contact">
	<div class="container">
		<div class="row">
			<div class="col-lg-6 align-self-center">
				<div class="section-heading">
					<h6><?php esc_html_e( 'Contact Us', 'notes-landing' ); ?></h6>
					<h2><?php esc_html_e( 'Feel free to contact us anytime', 'notes-landing' ); ?></h2>
					<p><?php esc_html_e( 'Thank you for choosing our templates. We provide you best CSS templates at absolutely 100% free of charge. You may support us by sharing our website to your friends.', 'notes-landing' ); ?></p>
					<div class="special-offer">
						<span class="offer"><?php esc_html_e( 'off', 'notes-landing' ); ?><br><em>50%</em></span>
						<h6><?php esc_html_e( 'Valide:', 'notes-landing' ); ?> <em><?php esc_html_e( '24 April 2036', 'notes-landing' ); ?></em></h6>
						<h4><?php esc_html_e( 'Special Offer', 'notes-landing' ); ?> <em>50%</em> <?php esc_html_e( 'OFF!', 'notes-landing' ); ?></h4>
						<a href="#" aria-label="<?php esc_attr_e( 'View special offer', 'notes-landing' ); ?>"><i class="fa fa-angle-right" aria-hidden="true"></i></a>
					</div>
				</div>
			</div>
			<div class="col-lg-6">
				<div class="contact-us-content">
					<!-- Form Plugin Placeholder -->
					<?php
					// Check for Contact Form 7.
					if ( function_exists( 'wpcf7_contact_form' ) ) {
						// Display Contact Form 7 shortcode placeholder.
						echo '<div class="contact-form-placeholder">';
						echo '<p>' . esc_html__( 'Add your Contact Form 7 shortcode here:', 'notes-landing' ) . '</p>';
						echo '<code>[contact-form-7 id="YOUR_FORM_ID" title="Contact form"]</code>';
						echo '</div>';
					} elseif ( function_exists( 'wpforms' ) ) {
						// Display WPForms shortcode placeholder.
						echo '<div class="contact-form-placeholder">';
						echo '<p>' . esc_html__( 'Add your WPForms shortcode here:', 'notes-landing' ) . '</p>';
						echo '<code>[wpforms id="YOUR_FORM_ID"]</code>';
						echo '</div>';
					} elseif ( class_exists( 'GFForms' ) ) {
						// Display Gravity Forms shortcode placeholder.
						echo '<div class="contact-form-placeholder">';
						echo '<p>' . esc_html__( 'Add your Gravity Forms shortcode here:', 'notes-landing' ) . '</p>';
						echo '<code>[gravityform id="YOUR_FORM_ID" title="false" description="false"]</code>';
						echo '</div>';
					} else {
						// Default HTML form.
						?>
						<form id="contact-form" action="" method="post">
							<?php wp_nonce_field( 'contact_form_submit', 'contact_form_nonce' ); ?>
							<div class="row">
								<div class="col-lg-12">
									<fieldset>
										<input type="text" name="name" id="name" placeholder="<?php esc_attr_e( 'Your Name...', 'notes-landing' ); ?>" autocomplete="on" required aria-label="<?php esc_attr_e( 'Your name', 'notes-landing' ); ?>">
									</fieldset>
								</div>
								<div class="col-lg-12">
									<fieldset>
										<input type="email" name="email" id="email" placeholder="<?php esc_attr_e( 'Your E-mail...', 'notes-landing' ); ?>" required aria-label="<?php esc_attr_e( 'Your email', 'notes-landing' ); ?>">
									</fieldset>
								</div>
								<div class="col-lg-12">
									<fieldset>
										<textarea name="message" id="message" placeholder="<?php esc_attr_e( 'Your Message', 'notes-landing' ); ?>" aria-label="<?php esc_attr_e( 'Your message', 'notes-landing' ); ?>"></textarea>
									</fieldset>
								</div>
								<div class="col-lg-12">
									<fieldset>
										<button type="submit" id="form-submit" class="orange-button"><?php esc_html_e( 'Send Message Now', 'notes-landing' ); ?></button>
									</fieldset>
								</div>
							</div>
						</form>
						<?php
					}
					?>
				</div>
			</div>
		</div>
	</div>
</div>
<!-- ***** Contact Section End ***** -->

<?php
get_footer();
