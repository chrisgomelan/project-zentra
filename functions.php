<?php
// Exit if accessed directly outside of WordPress
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
//Enqueue parent and child theme styles
function zentra_child_enqueue_styles()
{
	// Load Google Fonts (Inter and Poppins)
	wp_enqueue_style('google-fonts', 'https://fonts.googleapis.com/css2?' . esc_attr('family=Inter:wght@300;400;500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap'), array(), null);

	// Load Bootstrap CSS
	wp_enqueue_style('bootstrap-css', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css', array(), '5.3.3');
	// Load Bootstrap JS
	wp_enqueue_script('bootstrap-js', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js', array(), '5.3.3', true);

	// Load FontAwesome
	wp_enqueue_style('font-awesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css', array(), '6.5.1');

	//Load parent theme styles
	wp_enqueue_style('parent-style', get_template_directory_uri() . '/style.css');
	//Load child theme styles
	wp_enqueue_style('child-style', get_stylesheet_directory_uri() . '/style.css', array('parent-style', 'bootstrap-css', 'google-fonts'), wp_get_theme()->get('Version'));
	// Load Header specific assets
	wp_enqueue_style('zentra-header-css', get_stylesheet_directory_uri() . '/assets/css/header.css', array('child-style'), '1.0.0');
	wp_enqueue_script('zentra-header-js', get_stylesheet_directory_uri() . '/assets/js/header.js', array(), '1.0.0', true);

	// Load Scroll Reveal assets
	wp_enqueue_style('zentra-reveal-css', get_stylesheet_directory_uri() . '/assets/css/scroll-reveal.css', array('child-style'), '1.0.0');
	wp_enqueue_script('zentra-reveal-js', get_stylesheet_directory_uri() . '/assets/js/scroll-reveal.js', array(), '1.0.0', true);

	// Load Footer specific assets
	wp_enqueue_style('zentra-footer-css', get_stylesheet_directory_uri() . '/assets/css/footer.css', array('child-style'), '1.0.0');

	// Load Preloader assets
	wp_enqueue_style('zentra-preloader-css', get_stylesheet_directory_uri() . '/assets/css/preloader.css', array(), '1.0.0');
	wp_enqueue_script('zentra-preloader-js', get_stylesheet_directory_uri() . '/assets/js/preloader.js', array(), '1.0.0', true);

	// Load Scroll to Top assets
	wp_enqueue_style('zentra-scroll-top-css', get_stylesheet_directory_uri() . '/assets/css/scroll-top.css', array(), '1.0.0');
	wp_enqueue_script('zentra-scroll-top-js', get_stylesheet_directory_uri() . '/assets/js/scroll-top.js', array(), '1.0.0', true);

	// Assets for blocks are handled via block.json
}
add_action('wp_enqueue_scripts', 'zentra_child_enqueue_styles');

function zentra_register_blocks()
{
	register_block_type(__DIR__ . '/blocks/hero');
	register_block_type(__DIR__ . '/blocks/neobank-section');
	register_block_type(__DIR__ . '/blocks/scroll-reveal');
	register_block_type(__DIR__ . '/blocks/zentra-footer');
	register_block_type(__DIR__ . '/blocks/testimonials');
	register_block_type(__DIR__ . '/blocks/effortless-banking');
	register_block_type(__DIR__ . '/blocks/banking-fits-life');
	register_block_type(__DIR__ . '/blocks/modern-banking-cta');
	register_block_type(__DIR__ . '/blocks/about-banner');
	register_block_type(__DIR__ . '/blocks/info-box');
	register_block_type(__DIR__ . '/blocks/why-choose');
	register_block_type(__DIR__ . '/blocks/core-values');
	register_block_type(__DIR__ . '/blocks/contact-section');
	register_block_type(__DIR__ . '/blocks/office-address');
	register_block_type(__DIR__ . '/blocks/stay-safe');
	register_block_type(__DIR__ . '/blocks/coming-soon');
}
add_action('init', 'zentra_register_blocks');



/**
 * Force Relative URLs for scripts and styles to fix Local Live Link issues
 * but ONLY for local assets.
 */
function zentra_make_link_relative($src)
{
	if (is_admin() || !$src || !is_string($src)) {
		return $src;
	}

	// If it's an external URL (CDN), don't make it relative
	// Use get_option('home') to avoid the home_url filter (which returns '/' on Live Links)
	$site_host = parse_url(get_option('home'), PHP_URL_HOST);
	if (preg_match('/^(https?:)?\/\//i', $src) && strpos($src, $site_host) === false) {
		return $src;
	}

	return wp_make_link_relative($src);
}

// Fix Google Fonts tag to restore full multi-family URL and handle FontAwesome crossorigin
add_filter('style_loader_tag', function ($tag, $handle, $src) {
	if ($handle === 'google-fonts') {
		$correct_url = 'https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap';
		$tag = preg_replace('/href=[\'"][^\'"]+[\'"]/', 'href=\'' . esc_attr($correct_url) . '\'', $tag);
	}
	if ($handle === 'font-awesome') {
		$tag = str_replace(" href=", " crossorigin='anonymous' href=", $tag);
	}
	return $tag;
}, 10, 3);

add_filter('script_loader_src', 'zentra_make_link_relative', 99);
add_filter('style_loader_src', 'zentra_make_link_relative', 99);

/**
 * Strip the localhost port from all front-end URLs so Live Links work.
 * Converts absolute local URLs to relative paths (e.g. /contact-us/).
 * Only active when accessed through a Live Link (different host than DB).
 */
function zentra_is_live_link()
{
	$db_host = parse_url(get_option('home'), PHP_URL_HOST);
	$current_host = isset($_SERVER['HTTP_HOST']) ? explode(':', $_SERVER['HTTP_HOST'])[0] : '';
	return $current_host !== $db_host;
}

function zentra_make_content_link_relative($url)
{
	if (is_admin() || !$url || !is_string($url)) {
		return $url;
	}

	if (!zentra_is_live_link()) {
		return $url;
	}

	// Use get_option to avoid infinite recursion (home_url() would re-trigger this filter)
	$site_host = parse_url(get_option('home'), PHP_URL_HOST);

	// Only process URLs pointing to this site
	if (strpos($url, $site_host) !== false) {
		return wp_make_link_relative($url);
	}

	return $url;
}

add_filter('home_url', 'zentra_make_content_link_relative', 99);
add_filter('site_url', 'zentra_make_content_link_relative', 99);
add_filter('post_link', 'zentra_make_content_link_relative', 99);
add_filter('page_link', 'zentra_make_content_link_relative', 99);
add_filter('stylesheet_directory_uri', 'zentra_make_content_link_relative', 99);
add_filter('template_directory_uri', 'zentra_make_content_link_relative', 99);
add_filter('wp_get_attachment_url', 'zentra_make_content_link_relative', 99);
add_filter('wp_nav_menu_items', function ($items) {
	if (!zentra_is_live_link()) {
		return $items;
	}
	return preg_replace('/https?:\/\/[^\/]+?(\/[^"\']*)/i', '$1', $items);
}, 99);
?>