# Notes Landing WordPress Theme

A modern and responsive WordPress landing page theme for note-taking and productivity applications. Built with Bootstrap 5.3.0, featuring clean design, WooCommerce support, accessibility features, and SEO optimization.

## Version
0.0.1

## Requirements
- WordPress 6.4 or higher
- PHP 8.1 or higher
- Modern web browser

## Features

### Core Features
- ✅ Fully responsive design (mobile, tablet, desktop)
- ✅ Static homepage with hardcoded content sections
- ✅ Bootstrap 5.3.0 framework
- ✅ Custom navigation menus (Primary + Footer)
- ✅ Custom logo support
- ✅ Translation ready (i18n)
- ✅ GPL v2+ licensed

### Design & Layout
- Hero banner with Owl Carousel slider
- Services section
- About Us section with accordion
- Courses/Products showcase with filtering
- Fun facts/statistics counter
- Team members section
- Testimonials carousel
- Upcoming events section
- Contact form section
- Footer with widgets and social links

### WordPress Integration
- Theme Customizer support
  - Social media links (Facebook, Twitter, Instagram, LinkedIn, YouTube)
  - Copyright text customization
  - Sign Up button URL and text
- Widget areas (Sidebar + 3 Footer widgets)
- Custom navigation walker for Bootstrap compatibility
- Post thumbnails support
- HTML5 markup
- Automatic feed links

### E-Commerce & Plugins
- ✅ WooCommerce ready
- ✅ Contact Form 7 compatible
- ✅ WPForms compatible
- ✅ Gravity Forms compatible
- ✅ Yoast SEO / Rank Math compatible

### Security
- All outputs properly escaped
- All inputs sanitized
- Nonce verification for forms
- Direct file access prevention
- Follows WordPress Coding Standards (WPCS)

### SEO Features
- Open Graph meta tags
- Twitter Cards support
- Schema.org JSON-LD structured data
- Semantic HTML5 markup
- Clean permalink structure

### Accessibility (WCAG 2.1)
- Proper heading hierarchy
- ARIA labels throughout
- Skip to content link
- Keyboard navigation support
- Screen reader friendly
- Focus indicators
- Alt text for images

## Installation

1. Download the theme ZIP file or clone this repository
2. Go to WordPress Admin → Appearance → Themes → Add New
3. Click "Upload Theme" and select the ZIP file
4. Click "Install Now"
5. Activate the theme

## Setup Guide

### 1. Set Up Menus
1. Go to **Appearance → Menus**
2. Create a Primary Menu and assign it to "Primary Menu" location
3. Create a Footer Menu and assign it to "Footer Menu" location

### 2. Configure Theme Settings
1. Go to **Appearance → Customize**
2. Configure:
   - **Site Identity**: Set site title, tagline, and logo
   - **Sign Up Button**: Set button URL and text
   - **Social Media Links**: Add your social media URLs
   - **Footer Settings**: Customize copyright text

### 3. Set Homepage
1. Go to **Settings → Reading**
2. Select "A static page" for homepage displays
3. WordPress will automatically use `front-page.php` for your homepage

### 4. Create Legal Pages
1. Go to **Pages → Add New**
2. Create a "Privacy Policy" page (use content from `WellNotes-Privacy-Policy.md`)
3. Create a "Terms of Service" page (use content from `WellNote-Terms-of-Service.md`)
4. Go to **Settings → Privacy** and set your Privacy Policy page

### 5. Set Up Contact Form (Optional)
Choose one of the following form plugins:
- **Contact Form 7**: Install plugin and add shortcode to front-page.php
- **WPForms**: Install plugin and add shortcode to front-page.php
- **Gravity Forms**: Install plugin and add shortcode to front-page.php

### 6. Configure Widgets (Optional)
1. Go to **Appearance → Widgets**
2. Add widgets to:
   - Sidebar
   - Footer Widget Area 1, 2, 3

## File Structure

```
notes-landing/
├── style.css                 # Theme metadata and main stylesheet
├── functions.php             # Theme functions and features
├── header.php                # Header template
├── footer.php                # Footer template
├── front-page.php            # Static homepage template
├── index.php                 # Fallback template
├── page.php                  # Page template
├── single.php                # Single post template
├── sidebar.php               # Sidebar template
├── 404.php                   # 404 error template
├── /inc/                     # Helper functions
│   ├── customizer.php        # Theme customizer settings
│   ├── template-functions.php # Template helper functions
│   ├── woocommerce.php       # WooCommerce integration
│   └── security.php          # Security functions
├── /assets/                  # CSS, JS, images, fonts
│   ├── /css/
│   ├── /js/
│   ├── /images/
│   └── /webfonts/
├── /vendor/                  # Third-party libraries
│   └── /bootstrap/
├── /template-parts/          # Reusable template parts
├── /languages/               # Translation files
└── README.md                 # This file
```

## Customization

### Changing Content
The homepage content is hardcoded in `front-page.php`. To change:
1. Edit `/front-page.php`
2. Modify the arrays for courses, team members, events, etc.
3. All text strings use `esc_html_e()` or `__()` for translation

### Adding Custom CSS
1. Go to **Appearance → Customize → Additional CSS**
2. Add your custom CSS
3. Or create a child theme (recommended for major changes)

### Creating a Child Theme
```
notes-landing-child/
├── style.css
└── functions.php
```

**style.css:**
```css
/*
Theme Name: Notes Landing Child
Template: notes-landing
*/
```

**functions.php:**
```php
<?php
function notes_landing_child_enqueue_styles() {
    wp_enqueue_style( 'parent-style', get_template_directory_uri() . '/style.css' );
}
add_action( 'wp_enqueue_scripts', 'notes_landing_child_enqueue_styles' );
```

## Translation

The theme is translation-ready with text domain `notes-landing`.

### To translate:
1. Use a plugin like Loco Translate or Poedit
2. Generate translations from `/languages/notes-landing.pot`
3. Save translation files to `/languages/` directory

## Browser Support
- Chrome (latest 4 versions)
- Firefox (latest 4 versions)
- Safari (latest 4 versions)
- Edge (latest 4 versions)
- Mobile Safari (iOS)
- Chrome Mobile (Android)

## Performance
- Lazy loading images (WordPress native)
- Minified CSS/JS (production-ready)
- Browser caching headers
- Compatible with caching plugins
- Optimized asset loading

## Changelog

### Version 0.0.1 (2024-12-11)
- Initial release
- Static homepage with hardcoded sections
- WooCommerce support
- Form plugin compatibility
- Full i18n support
- Accessibility features
- SEO optimization
- Security best practices

## Credits

### Original Template
- Based on "Scholar" HTML template by TemplateMo
- Modified and converted to WordPress theme

### Libraries & Frameworks
- Bootstrap 5.3.0
- FontAwesome
- Owl Carousel
- Isotope
- Swiper

## License

This theme is licensed under the GPL v2 or later.

## Author
Your Name
https://yourwebsite.com
