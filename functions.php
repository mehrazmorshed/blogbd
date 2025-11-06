<?php
/**
 * BlogBD functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package BlogBD
 * @since 1.0
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Define Constants
 */
define( 'BLOGBD_THEME_VERSION', '1.0' );
define( 'BLOGBD_THEME_SETTINGS', 'blogbd-settings' );
define( 'BLOGBD_THEME_DIR', trailingslashit( get_template_directory() ) );
define( 'BLOGBD_THEME_URI', trailingslashit( esc_url( get_template_directory_uri() ) ) );

/**
 * Register necessary features
 */
if ( ! function_exists( 'blogbd_setup' ) ) :

	function blogbd_setup() {

		load_theme_textdomain( 'blogbd', get_template_directory() . '/languages' );

		add_theme_support( 'automatic-feed-links' );

		add_theme_support( 'title-tag' );

		add_theme_support( 'post-thumbnails' );

		register_nav_menus(
			array(
				'primary' => esc_html__( 'Primary Menu', 'blogbd' ),
			)
		);

		add_theme_support(
			'html5',
			array(
				'search-form',
				'comment-form',
				'comment-list',
				'gallery',
				'caption',
			)
		);

		add_theme_support(
			'custom-background',
			apply_filters(
				'blogbd_custom_background_args',
				array(
					'default-color' => 'dddddd',
					'default-image' => '',
				)
			)
		);

		add_theme_support( 'customize-selective-refresh-widgets' );

		// Support for default block styles
		add_theme_support( 'wp-block-styles' );

		// Support for responsive embeds
		add_theme_support( 'responsive-embeds' );

		// Support for custom logo
		add_theme_support(
			'custom-logo',
			array(
				'height'      => 100,
				'width'       => 400,
				'flex-height' => true,
				'flex-width'  => true,
			)
		);

		// Support for custom header
		add_theme_support(
			'custom-header',
			array(
				'default-image'      => '',
				'default-text-color' => 'dddddd',
				'width'              => 1000,
				'height'             => 250,
				'flex-width'         => true,
				'flex-height'        => true,
				'header-text'        => true,
			)
		);

		// Support for wide alignment
		add_theme_support( 'align-wide' );
	}

endif;

add_action( 'after_setup_theme', 'blogbd_setup' );

/**
 * Define content width
 */
function blogbd_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'blogbd_content_width', 640 );
}

add_action( 'after_setup_theme', 'blogbd_content_width', 0 );

/**
 * Register Sidebar  and Initialize Widgets
 */
function blogbd_widgets_init() {
	register_sidebar(
		array(
			'name'          => esc_html__( 'Sidebar', 'blogbd' ),
			'id'            => 'sidebar-1',
			'description'   => esc_html__( 'Add widgets here.', 'blogbd' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);
}

add_action( 'widgets_init', 'blogbd_widgets_init' );

/**
 * Enqueue css and js files
 */
function blogbd_scripts() {

	// Enqueue Default Theme Style
	wp_enqueue_style( 'blogbd-style', get_stylesheet_uri() );

	// Enqueue Font Awesome
	wp_enqueue_style( 'font-awesome', get_template_directory_uri() . '/assets/css/font-awesome.css', array(), '1.0', 'all' );

	// Enqueue jQuery
	wp_enqueue_script( 'jquery' );

	// Enqueue Custom Navigation
	wp_enqueue_script( 'blogbd-navigation', get_template_directory_uri() . '/assets/js/menu.js', array( 'jquery' ), '1.0', true );

	// Enqueue Submenu Keyboard Navigation
	wp_enqueue_script( 'blogbd-keyboard-navigation', get_template_directory_uri() . '/assets/js/blogbd-keyboard-navigation.js', array( 'jquery' ), null, true );
}

add_action( 'wp_enqueue_scripts', 'blogbd_scripts' );

/**
 * Set default thumbnail size
 */
set_post_thumbnail_size( 1200, 9999 ); // Unlimited height, soft crop

/**
 * Define custom thumbnail sizes
 */
add_image_size( 'blogbd-featured', 800, 400, true ); // 800 pixels wide by 400 pixels tall, hard crop mode

/**
 * Required files
 */
require get_template_directory() . '/inc/customizer.php';
require get_template_directory() . '/inc/template-tags.php';
require get_template_directory() . '/inc/sanitize.php';

/**
 * Register custom block styles
 */
function blogbd_register_block_styles() {
	register_block_style(
		'core/quote',
		array(
			'name'  => 'fancy-quote',
			'label' => __( 'Fancy Quote', 'blogbd' ),
		)
	);
}
add_action( 'init', 'blogbd_register_block_styles' );

/**
 * Add editor styles
 */
function blogbd_add_editor_styles() {
	add_editor_style( 'assets/css/editor-style.css' );
}

add_action( 'admin_init', 'blogbd_add_editor_styles' );

/**
 * Enqueue the comment-reply script
 */
function blogbd_enqueue_comment_reply_script() {
	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}

add_action( 'wp_enqueue_scripts', 'blogbd_enqueue_comment_reply_script' );

function blogbd_custom_excerpt_length( $length ) {
	$custom_excerpt_length = get_theme_mod( 'excerpt_length', 20 );
	return $custom_excerpt_length;
}

add_filter( 'excerpt_length', 'blogbd_custom_excerpt_length', 999 );

function blogbd_excerpt_more( $more ) {
	$read_more_text = get_theme_mod( 'read_more_text', __( 'Read more', 'blogbd' ) );
	return '... <a class="read-more" href="' . get_permalink( get_the_ID() ) . '">' . esc_html( $read_more_text ) . '</a>';
}

add_filter( 'excerpt_more', 'blogbd_excerpt_more' );


/* Since v1.2 */

// Hook to admin_notices to display the messages
add_action( 'admin_notices', 'blogbd_recommended_plugins' );

function blogbd_recommended_plugins() {
	// Include necessary plugin functions
	include_once ABSPATH . 'wp-admin/includes/plugin.php';

	$plugin_file = 'daisy-links/daisy-links.php';

	// Check if the plugin is installed
	$is_installed = file_exists( WP_PLUGIN_DIR . '/' . $plugin_file );

	// Check if the plugin is active
	$is_active = is_plugin_active( $plugin_file );

	// Display "Install Now" notice if the plugin is not installed
	if ( ! $is_installed ) {
		$plugin_slug = 'daisy-links';
		$install_url = wp_nonce_url(
			self_admin_url( 'update.php?action=install-plugin&plugin=' . $plugin_slug ),
			'install-plugin_' . $plugin_slug
		);
		?>
		<div class="notice notice-info is-dismissible">
			<p>
				<?php _e( 'We recommend installing the "Daisy Links" plugin to enhance your theme experience.', 'blogbd' ); ?>
			</p>
			<p>
				<a href="<?php echo esc_url( $install_url ); ?>" class="button button-primary">
					<?php _e( 'Install Now', 'blogbd' ); ?>
				</a>
			</p>
		</div>
		<?php
	}

	// Display "Activate Now" notice if the plugin is installed but not activated
	elseif ( ! $is_active ) {
		$activate_url = wp_nonce_url(
			self_admin_url( 'plugins.php?action=activate&plugin=' . $plugin_file ),
			'activate-plugin_' . $plugin_file
		);
		?>
		<div class="notice notice-warning is-dismissible">
			<p>
				<?php _e( 'The "Daisy Links" plugin is installed but not active. Please activate it to enhance your theme experience.', 'blogbd' ); ?>
			</p>
			<p>
				<a href="<?php echo esc_url( $activate_url ); ?>" class="button button-primary">
					<?php _e( 'Activate Now', 'blogbd' ); ?>
				</a>
			</p>
		</div>
		<?php
	}
}

// Enqueue script to handle plugin installation and activation
add_action( 'admin_enqueue_scripts', 'blogbd_plugins_enqueue_script' );
function blogbd_plugins_enqueue_script() {
	// Include the WordPress plugin installer script
	wp_enqueue_script( 'plugin-install' );
	wp_enqueue_script( 'updates' );
}











/**
 * Register custom block pattern categories and patterns for BlogBD theme
 */

// Helper function to safely get theme image URLs
function blogbd_get_theme_image( $filename ) {
	$path       = get_template_directory_uri() . '/assets/images/' . $filename;
	$local_path = get_template_directory() . '/assets/images/' . $filename;
	return file_exists( $local_path ) ? $path : get_template_directory_uri() . '/assets/images/placeholder.jpg';
}

/**
 * Main function to initialize block patterns
 */
function blogbd_register_block_patterns() {
	// Check if block patterns are supported
	if ( ! function_exists( 'register_block_pattern' ) ) {
		return;
	}

	// Register categories first
	blogbd_register_pattern_categories();

	// Register patterns
	blogbd_register_patterns_content();
}

/**
 * Register block pattern categories
 */
function blogbd_register_pattern_categories() {
	$categories = array(
		'about'          => array( 'label' => __( 'About', 'blogbd' ) ),
		'archive'        => array( 'label' => __( 'Archive', 'blogbd' ) ),
		'banners'        => array( 'label' => __( 'Banners', 'blogbd' ) ),
		'call-to-action' => array( 'label' => __( 'Call to Action', 'blogbd' ) ),
		'footers'        => array( 'label' => __( 'Footers', 'blogbd' ) ),
		'gallery'        => array( 'label' => __( 'Gallery', 'blogbd' ) ),
		'headers'        => array( 'label' => __( 'Headers', 'blogbd' ) ),
		'posts'          => array( 'label' => __( 'Posts', 'blogbd' ) ),
		'text'           => array( 'label' => __( 'Text', 'blogbd' ) ),
	);

	foreach ( $categories as $slug => $args ) {
		if ( class_exists( 'WP_Block_Pattern_Categories_Registry' ) &&
			! WP_Block_Pattern_Categories_Registry::get_instance()->is_registered( $slug ) ) {
			register_block_pattern_category( $slug, $args );
		}
	}
}

/**
 * Register all block patterns
 */
function blogbd_register_patterns_content() {
	// Header Patterns
	blogbd_register_hero_pattern();
	blogbd_register_header_with_navigation();
	blogbd_register_minimal_header();

	// Banner Patterns
	blogbd_register_featured_banner();
	blogbd_register_news_banner();

	// About Patterns
	blogbd_register_about_pattern();
	blogbd_register_team_section();
	blogbd_register_mission_section();

	// Call to Action Patterns
	blogbd_register_cta_pattern();
	blogbd_register_newsletter_cta();
	blogbd_register_download_cta();

	// Footer Patterns
	blogbd_register_footer_simple();
	blogbd_register_footer_columns();
	blogbd_register_footer_with_menu();

	// Gallery Patterns
	blogbd_register_gallery_grid();
	blogbd_register_masonry_gallery();
	blogbd_register_carousel_gallery();

	// Text Patterns
	blogbd_register_text_highlight();
	blogbd_register_quote_section();
	blogbd_register_featured_text();

	// Post Patterns
	blogbd_register_featured_posts();
	blogbd_register_post_grid();
	blogbd_register_recent_posts();

	// Archive Patterns
	blogbd_register_archive_header();
	blogbd_register_category_grid();
}

// ==================== HEADER PATTERNS ====================

function blogbd_register_hero_pattern() {
	register_block_pattern(
		'blogbd/hero-section',
		array(
			'title'       => __( 'Hero Section', 'blogbd' ),
			'description' => __( 'A full-width hero banner with background image and heading.', 'blogbd' ),
			'categories'  => array( 'headers', 'banners' ),
			'content'     =>
				'<!-- wp:cover {"url":"' . esc_url( blogbd_get_theme_image( 'hero.jpg' ) ) . '","dimRatio":50,"focalPoint":{"x":0.5,"y":0.5},"minHeight":80,"minHeightUnit":"vh"} -->
                <div class="wp-block-cover" style="min-height:80vh">
                    <span aria-hidden="true" class="wp-block-cover__background has-background-dim"></span>
                    <div class="wp-block-cover__inner-container">
                        <!-- wp:heading {"textAlign":"center","level":1,"style":{"color":{"text":"#ffffff"}}} -->
                        <h1 class="has-text-align-center has-text-color" style="color:#ffffff">' . esc_html__( 'Welcome to BlogBD', 'blogbd' ) . '</h1>
                        <!-- /wp:heading -->
                        <!-- wp:paragraph {"align":"center","style":{"color":{"text":"#ffffff"}}} -->
                        <p class="has-text-align-center has-text-color" style="color:#ffffff">' . esc_html__( 'Share your stories with the world.', 'blogbd' ) . '</p>
                        <!-- /wp:paragraph -->
                        <!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
                        <div class="wp-block-buttons">
                            <!-- wp:button {"backgroundColor":"primary","textColor":"white"} -->
                            <div class="wp-block-button"><a class="wp-block-button__link has-white-color has-primary-background-color has-text-color has-background">' . esc_html__( 'Start Reading', 'blogbd' ) . '</a></div>
                            <!-- /wp:button -->
                        </div>
                        <!-- /wp:buttons -->
                    </div>
                </div>
                <!-- /wp:cover -->',
		)
	);
}

function blogbd_register_header_with_navigation() {
	register_block_pattern(
		'blogbd/header-with-navigation',
		array(
			'title'       => __( 'Header with Navigation', 'blogbd' ),
			'description' => __( 'A complete header with logo, navigation menu, and search.', 'blogbd' ),
			'categories'  => array( 'headers' ),
			'content'     =>
				'<!-- wp:group {"align":"full","backgroundColor":"background","layout":{"type":"constrained"}} -->
                <div class="wp-block-group alignfull has-background-background-color has-background">
                    <!-- wp:group {"align":"wide","layout":{"type":"flex","justifyContent":"space-between"}} -->
                    <div class="wp-block-group alignwide">
                        <!-- wp:group {"layout":{"type":"flex"}} -->
                        <div class="wp-block-group">
                            <!-- wp:site-logo /-->
                            <!-- wp:site-title {"style":{"elements":{"link":{"color":{"text":"var:preset|color|foreground"}}}}} /-->
                        </div>
                        <!-- /wp:group -->
                        <!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap"}} -->
                        <div class="wp-block-group">
                            <!-- wp:navigation {"layout":{"type":"flex","justifyContent":"right"}} /-->
                            <!-- wp:search {"label":"' . esc_html__( 'Search', 'blogbd' ) . '","showLabel":false,"buttonText":"' . esc_html__( 'Search', 'blogbd' ) . '"} /-->
                        </div>
                        <!-- /wp:group -->
                    </div>
                    <!-- /wp:group -->
                </div>
                <!-- /wp:group -->',
		)
	);
}

function blogbd_register_minimal_header() {
	register_block_pattern(
		'blogbd/minimal-header',
		array(
			'title'       => __( 'Minimal Header', 'blogbd' ),
			'description' => __( 'A clean, minimal header with centered logo and simple navigation.', 'blogbd' ),
			'categories'  => array( 'headers' ),
			'content'     =>
				'<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|30","bottom":"var:preset|spacing|30"}}},"layout":{"type":"constrained"}} -->
                <div class="wp-block-group alignfull">
                    <!-- wp:group {"layout":{"type":"flex","orientation":"vertical","justifyContent":"center"}} -->
                    <div class="wp-block-group">
                        <!-- wp:site-logo /-->
                        <!-- wp:navigation {"layout":{"type":"flex","justifyContent":"center"}} /-->
                    </div>
                    <!-- /wp:group -->
                </div>
                <!-- /wp:group -->',
		)
	);
}

// ==================== BANNER PATTERNS ====================

function blogbd_register_featured_banner() {
	register_block_pattern(
		'blogbd/featured-banner',
		array(
			'title'       => __( 'Featured Post Banner', 'blogbd' ),
			'description' => __( 'A prominent banner showcasing featured content with category badge.', 'blogbd' ),
			'categories'  => array( 'banners' ),
			'content'     =>
				'<!-- wp:group {"align":"full","style":{"color":{"background":"#f8f9fa"}},"layout":{"type":"constrained"}} -->
                <div class="wp-block-group alignfull has-background" style="background-color:#f8f9fa">
                    <!-- wp:columns {"align":"wide"} -->
                    <div class="wp-block-columns alignwide">
                        <!-- wp:column {"width":"60%"} -->
                        <div class="wp-block-column" style="flex-basis:60%">
                            <!-- wp:heading -->
                            <h2>' . esc_html__( 'Featured Story', 'blogbd' ) . '</h2>
                            <!-- /wp:heading -->
                            <!-- wp:post-title {"level":3,"isLink":true} /-->
                            <!-- wp:post-excerpt /-->
                            <!-- wp:read-more /-->
                        </div>
                        <!-- /wp:column -->
                        <!-- wp:column {"width":"40%"} -->
                        <div class="wp-block-column" style="flex-basis:40%">
                            <!-- wp:post-featured-image {"isLink":true} /-->
                        </div>
                        <!-- /wp:column -->
                    </div>
                    <!-- /wp:columns -->
                </div>
                <!-- /wp:group -->',
		)
	);
}

function blogbd_register_news_banner() {
	register_block_pattern(
		'blogbd/news-banner',
		array(
			'title'       => __( 'Breaking News Banner', 'blogbd' ),
			'description' => __( 'An attention-grabbing banner for breaking news or announcements.', 'blogbd' ),
			'categories'  => array( 'banners' ),
			'content'     =>
				'<!-- wp:group {"align":"full","style":{"color":{"background":"#dc3545","text":"#ffffff"},"spacing":{"padding":{"top":"var:preset|spacing|20","bottom":"var:preset|spacing|20"}}},"layout":{"type":"constrained"}} -->
                <div class="wp-block-group alignfull has-text-color has-background" style="color:#ffffff;background-color:#dc3545;padding-top:var(--wp--preset--spacing--20);padding-bottom:var(--wp--preset--spacing--20)">
                    <!-- wp:group {"align":"wide","layout":{"type":"flex","justifyContent":"space-between"}} -->
                    <div class="wp-block-group alignwide">
                        <!-- wp:paragraph -->
                        <p><strong>' . esc_html__( 'Breaking News:', 'blogbd' ) . '</strong> ' . esc_html__( 'Important announcement or latest update goes here.', 'blogbd' ) . '</p>
                        <!-- /wp:paragraph -->
                        <!-- wp:button {"backgroundColor":"white","textColor":"dark"} -->
                        <div class="wp-block-button"><a class="wp-block-button__link has-dark-color has-white-background-color has-text-color has-background">' . esc_html__( 'Learn More', 'blogbd' ) . '</a></div>
                        <!-- /wp:button -->
                    </div>
                    <!-- /wp:group -->
                </div>
                <!-- /wp:group -->',
		)
	);
}

// ==================== ABOUT PATTERNS ====================

function blogbd_register_about_pattern() {
	register_block_pattern(
		'blogbd/about-section',
		array(
			'title'       => __( 'About Section', 'blogbd' ),
			'description' => __( 'An about section with image and text columns.', 'blogbd' ),
			'categories'  => array( 'about' ),
			'content'     =>
				'<!-- wp:columns {"align":"wide"} -->
                <div class="wp-block-columns alignwide">
                    <!-- wp:column -->
                    <div class="wp-block-column">
                        <!-- wp:image {"sizeSlug":"large"} -->
                        <figure class="wp-block-image size-large"><img src="' . esc_url( blogbd_get_theme_image( 'about.jpg' ) ) . '" alt="' . esc_attr__( 'About us', 'blogbd' ) . '"/></figure>
                        <!-- /wp:image -->
                    </div>
                    <!-- /wp:column -->
                    <!-- wp:column -->
                    <div class="wp-block-column">
                        <!-- wp:heading -->
                        <h2>' . esc_html__( 'About Us', 'blogbd' ) . '</h2>
                        <!-- /wp:heading -->
                        <!-- wp:paragraph -->
                        <p>' . esc_html__( 'We\'re passionate about sharing stories, tips, and tutorials that inspire creativity and growth.', 'blogbd' ) . '</p>
                        <!-- /wp:paragraph -->
                        <!-- wp:buttons -->
                        <div class="wp-block-buttons">
                            <!-- wp:button -->
                            <div class="wp-block-button"><a class="wp-block-button__link">' . esc_html__( 'Read More', 'blogbd' ) . '</a></div>
                            <!-- /wp:button -->
                        </div>
                        <!-- /wp:buttons -->
                    </div>
                    <!-- /wp:column -->
                </div>
                <!-- /wp:columns -->',
		)
	);
}

function blogbd_register_team_section() {
	register_block_pattern(
		'blogbd/team-section',
		array(
			'title'       => __( 'Team Section', 'blogbd' ),
			'description' => __( 'Display your team members with photos and descriptions.', 'blogbd' ),
			'categories'  => array( 'about' ),
			'content'     =>
				'<!-- wp:group {"align":"wide"} -->
                <div class="wp-block-group alignwide">
                    <!-- wp:heading {"textAlign":"center"} -->
                    <h2 class="has-text-align-center">' . esc_html__( 'Meet Our Team', 'blogbd' ) . '</h2>
                    <!-- /wp:heading -->
                    <!-- wp:columns -->
                    <div class="wp-block-columns">
                        <!-- wp:column -->
                        <div class="wp-block-column">
                            <!-- wp:image {"width":150,"height":150,"sizeSlug":"large","style":{"border":{"radius":"100px"}}} -->
                            <figure class="wp-block-image size-large is-resized"><img src="' . esc_url( blogbd_get_theme_image( 'team1.jpg' ) ) . '" alt="' . esc_attr__( 'Team member', 'blogbd' ) . '" style="border-radius:100px;width:150px;height:150px"/></figure>
                            <!-- /wp:image -->
                            <!-- wp:heading {"level":3} -->
                            <h3>' . esc_html__( 'John Doe', 'blogbd' ) . '</h3>
                            <!-- /wp:heading -->
                            <!-- wp:paragraph -->
                            <p>' . esc_html__( 'Founder & Editor', 'blogbd' ) . '</p>
                            <!-- /wp:paragraph -->
                        </div>
                        <!-- /wp:column -->
                        <!-- wp:column -->
                        <div class="wp-block-column">
                            <!-- wp:image {"width":150,"height":150,"sizeSlug":"large","style":{"border":{"radius":"100px"}}} -->
                            <figure class="wp-block-image size-large is-resized"><img src="' . esc_url( blogbd_get_theme_image( 'team2.jpg' ) ) . '" alt="' . esc_attr__( 'Team member', 'blogbd' ) . '" style="border-radius:100px;width:150px;height:150px"/></figure>
                            <!-- /wp:image -->
                            <!-- wp:heading {"level":3} -->
                            <h3>' . esc_html__( 'Jane Smith', 'blogbd' ) . '</h3>
                            <!-- /wp:heading -->
                            <!-- wp:paragraph -->
                            <p>' . esc_html__( 'Content Manager', 'blogbd' ) . '</p>
                            <!-- /wp:paragraph -->
                        </div>
                        <!-- /wp:column -->
                    </div>
                    <!-- /wp:columns -->
                </div>
                <!-- /wp:group -->',
		)
	);
}

function blogbd_register_mission_section() {
	register_block_pattern(
		'blogbd/mission-section',
		array(
			'title'       => __( 'Mission & Values', 'blogbd' ),
			'description' => __( 'A section highlighting company mission and core values.', 'blogbd' ),
			'categories'  => array( 'about' ),
			'content'     =>
				'<!-- wp:group {"align":"wide","style":{"color":{"background":"#f8f9fa"}},"layout":{"type":"constrained"}} -->
                <div class="wp-block-group alignwide has-background" style="background-color:#f8f9fa">
                    <!-- wp:heading {"textAlign":"center"} -->
                    <h2 class="has-text-align-center">' . esc_html__( 'Our Mission & Values', 'blogbd' ) . '</h2>
                    <!-- /wp:heading -->
                    <!-- wp:paragraph {"align":"center"} -->
                    <p class="has-text-align-center">' . esc_html__( 'We believe in creating meaningful content that makes a difference.', 'blogbd' ) . '</p>
                    <!-- /wp:paragraph -->
                    <!-- wp:columns -->
                    <div class="wp-block-columns">
                        <!-- wp:column -->
                        <div class="wp-block-column">
                            <!-- wp:heading {"level":3} -->
                            <h3>' . esc_html__( 'Quality', 'blogbd' ) . '</h3>
                            <!-- /wp:heading -->
                            <!-- wp:paragraph -->
                            <p>' . esc_html__( 'We deliver high-quality, well-researched content that our readers can trust.', 'blogbd' ) . '</p>
                            <!-- /wp:paragraph -->
                        </div>
                        <!-- /wp:column -->
                        <!-- wp:column -->
                        <div class="wp-block-column">
                            <!-- wp:heading {"level":3} -->
                            <h3>' . esc_html__( 'Community', 'blogbd' ) . '</h3>
                            <!-- /wp:heading -->
                            <!-- wp:paragraph -->
                            <p>' . esc_html__( 'Building a supportive community where ideas and stories can flourish.', 'blogbd' ) . '</p>
                            <!-- /wp:paragraph -->
                        </div>
                        <!-- /wp:column -->
                        <!-- wp:column -->
                        <div class="wp-block-column">
                            <!-- wp:heading {"level":3} -->
                            <h3>' . esc_html__( 'Innovation', 'blogbd' ) . '</h3>
                            <!-- /wp:heading -->
                            <!-- wp:paragraph -->
                            <p>' . esc_html__( 'Always exploring new ways to tell stories and engage with our audience.', 'blogbd' ) . '</p>
                            <!-- /wp:paragraph -->
                        </div>
                        <!-- /wp:column -->
                    </div>
                    <!-- /wp:columns -->
                </div>
                <!-- /wp:group -->',
		)
	);
}

// ==================== CALL TO ACTION PATTERNS ====================

function blogbd_register_cta_pattern() {
	register_block_pattern(
		'blogbd/cta-section',
		array(
			'title'       => __( 'Call to Action', 'blogbd' ),
			'description' => __( 'A centered call-to-action with button.', 'blogbd' ),
			'categories'  => array( 'call-to-action' ),
			'content'     =>
				'<!-- wp:cover {"overlayColor":"primary","minHeight":300,"isDark":false} -->
                <div class="wp-block-cover" style="min-height:300px">
                    <div class="wp-block-cover__inner-container">
                        <!-- wp:heading {"textAlign":"center"} -->
                        <h2 class="has-text-align-center">' . esc_html__( 'Join Our Community', 'blogbd' ) . '</h2>
                        <!-- /wp:heading -->
                        <!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
                        <div class="wp-block-buttons">
                            <!-- wp:button {"backgroundColor":"secondary","textColor":"background"} -->
                            <div class="wp-block-button"><a class="wp-block-button__link has-background-color has-secondary-background-color has-text-color">' . esc_html__( 'Get Started', 'blogbd' ) . '</a></div>
                            <!-- /wp:button -->
                        </div>
                        <!-- /wp:buttons -->
                    </div>
                </div>
                <!-- /wp:cover -->',
		)
	);
}

function blogbd_register_newsletter_cta() {
	register_block_pattern(
		'blogbd/newsletter-cta',
		array(
			'title'       => __( 'Newsletter Signup', 'blogbd' ),
			'description' => __( 'A newsletter subscription call to action with email input.', 'blogbd' ),
			'categories'  => array( 'call-to-action' ),
			'content'     =>
				'<!-- wp:group {"align":"wide","style":{"color":{"background":"#e9ecef"}},"layout":{"type":"constrained"}} -->
                <div class="wp-block-group alignwide has-background" style="background-color:#e9ecef">
                    <!-- wp:columns -->
                    <div class="wp-block-columns">
                        <!-- wp:column {"width":"60%"} -->
                        <div class="wp-block-column" style="flex-basis:60%">
                            <!-- wp:heading -->
                            <h2>' . esc_html__( 'Stay Updated', 'blogbd' ) . '</h2>
                            <!-- /wp:heading -->
                            <!-- wp:paragraph -->
                            <p>' . esc_html__( 'Subscribe to our newsletter and never miss our latest news and updates.', 'blogbd' ) . '</p>
                            <!-- /wp:paragraph -->
                        </div>
                        <!-- /wp:column -->
                        <!-- wp:column {"width":"40%"} -->
                        <div class="wp-block-column" style="flex-basis:40%">
                            <!-- wp:html -->
                            <form class="wp-block-newsletter-form">
                                <input type="email" placeholder="' . esc_attr__( 'Your email address', 'blogbd' ) . '" style="width:100%;padding:10px;margin-bottom:10px;">
                                <button type="submit" style="width:100%;padding:10px;background:#007cba;color:white;border:none;">' . esc_html__( 'Subscribe', 'blogbd' ) . '</button>
                            </form>
                            <!-- /wp:html -->
                        </div>
                        <!-- /wp:column -->
                    </div>
                    <!-- /wp:columns -->
                </div>
                <!-- /wp:group -->',
		)
	);
}

function blogbd_register_download_cta() {
	register_block_pattern(
		'blogbd/download-cta',
		array(
			'title'       => __( 'Download CTA', 'blogbd' ),
			'description' => __( 'A call to action for downloading resources or content.', 'blogbd' ),
			'categories'  => array( 'call-to-action' ),
			'content'     =>
				'<!-- wp:media-text {"mediaPosition":"right","mediaId":null,"mediaLink":"' . esc_url( blogbd_get_theme_image( 'ebook.jpg' ) ) . '","mediaType":"image","verticalAlignment":"center"} -->
                <div class="wp-block-media-text alignwide has-media-on-the-right is-vertically-aligned-center">
                    <div class="wp-block-media-text__content">
                        <!-- wp:heading -->
                        <h2>' . esc_html__( 'Free E-book Download', 'blogbd' ) . '</h2>
                        <!-- /wp:heading -->
                        <!-- wp:paragraph -->
                        <p>' . esc_html__( 'Get our free guide to starting your own successful blog. Packed with tips and strategies.', 'blogbd' ) . '</p>
                        <!-- /wp:paragraph -->
                        <!-- wp:buttons -->
                        <div class="wp-block-buttons">
                            <!-- wp:button {"backgroundColor":"primary","textColor":"white"} -->
                            <div class="wp-block-button"><a class="wp-block-button__link has-white-color has-primary-background-color has-text-color has-background">' . esc_html__( 'Download Now', 'blogbd' ) . '</a></div>
                            <!-- /wp:button -->
                        </div>
                        <!-- /wp:buttons -->
                    </div>
                    <figure class="wp-block-media-text__media"><img src="' . esc_url( blogbd_get_theme_image( 'ebook.jpg' ) ) . '" alt="' . esc_attr__( 'Free E-book', 'blogbd' ) . '"/></figure>
                </div>
                <!-- /wp:media-text -->',
		)
	);
}

// ==================== FOOTER PATTERNS ====================

function blogbd_register_footer_simple() {
	register_block_pattern(
		'blogbd/footer-simple',
		array(
			'title'       => __( 'Simple Footer', 'blogbd' ),
			'description' => __( 'A simple footer with text and social links.', 'blogbd' ),
			'categories'  => array( 'footers' ),
			'content'     =>
				'<!-- wp:group {"align":"full","style":{"color":{"background":"#333333","text":"#ffffff"},"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40"}}},"layout":{"type":"constrained"}} -->
                <div class="wp-block-group alignfull has-text-color has-background" style="color:#ffffff;background-color:#333333;padding-top:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40)">
                    <!-- wp:group {"align":"wide","layout":{"type":"flex","justifyContent":"space-between"}} -->
                    <div class="wp-block-group alignwide">
                        <!-- wp:paragraph -->
                        <p>© ' . esc_html( date( 'Y' ) ) . ' ' . esc_html__( 'BlogBD. All rights reserved.', 'blogbd' ) . '</p>
                        <!-- /wp:paragraph -->
                        <!-- wp:social-links {"iconColor":"foreground","iconColorValue":"#ffffff"} -->
                        <ul class="wp-block-social-links">
                            <!-- wp:social-link {"service":"facebook"} /-->
                            <!-- wp:social-link {"service":"twitter"} /-->
                            <!-- wp:social-link {"service":"instagram"} /-->
                        </ul>
                        <!-- /wp:social-links -->
                    </div>
                    <!-- /wp:group -->
                </div>
                <!-- /wp:group -->',
		)
	);
}

function blogbd_register_footer_columns() {
	register_block_pattern(
		'blogbd/footer-columns',
		array(
			'title'       => __( 'Footer with Columns', 'blogbd' ),
			'description' => __( 'A multi-column footer with navigation and contact information.', 'blogbd' ),
			'categories'  => array( 'footers' ),
			'content'     =>
				'<!-- wp:group {"align":"full","style":{"color":{"background":"#2c3e50","text":"#ffffff"},"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50"}}},"layout":{"type":"constrained"}} -->
                <div class="wp-block-group alignfull has-text-color has-background" style="color:#ffffff;background-color:#2c3e50;padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50)">
                    <!-- wp:columns {"align":"wide"} -->
                    <div class="wp-block-columns alignwide">
                        <!-- wp:column -->
                        <div class="wp-block-column">
                            <!-- wp:heading {"level":3} -->
                            <h3>' . esc_html__( 'BlogBD', 'blogbd' ) . '</h3>
                            <!-- /wp:heading -->
                            <!-- wp:paragraph -->
                            <p>' . esc_html__( 'Sharing stories that matter. Join our community of readers and writers.', 'blogbd' ) . '</p>
                            <!-- /wp:paragraph -->
                        </div>
                        <!-- /wp:column -->
                        <!-- wp:column -->
                        <div class="wp-block-column">
                            <!-- wp:heading {"level":3} -->
                            <h3>' . esc_html__( 'Quick Links', 'blogbd' ) . '</h3>
                            <!-- /wp:heading -->
                            <!-- wp:navigation {"overlayMenu":"never","layout":{"type":"flex","orientation":"vertical"}} -->
                            <!-- /wp:navigation -->
                        </div>
                        <!-- /wp:column -->
                        <!-- wp:column -->
                        <div class="wp-block-column">
                            <!-- wp:heading {"level":3} -->
                            <h3>' . esc_html__( 'Contact', 'blogbd' ) . '</h3>
                            <!-- /wp:heading -->
                            <!-- wp:paragraph -->
                            <p>email@blogbd.com<br>+1 234 567 890</p>
                            <!-- /wp:paragraph -->
                        </div>
                        <!-- /wp:column -->
                    </div>
                    <!-- /wp:columns -->
                </div>
                <!-- /wp:group -->',
		)
	);
}

function blogbd_register_footer_with_menu() {
	register_block_pattern(
		'blogbd/footer-with-menu',
		array(
			'title'       => __( 'Footer with Menu', 'blogbd' ),
			'description' => __( 'A comprehensive footer with menu links and copyright.', 'blogbd' ),
			'categories'  => array( 'footers' ),
			'content'     =>
				'<!-- wp:group {"align":"full","style":{"color":{"background":"#34495e","text":"#ecf0f1"},"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40"}}},"layout":{"type":"constrained"}} -->
                <div class="wp-block-group alignfull has-text-color has-background" style="color:#ecf0f1;background-color:#34495e;padding-top:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40)">
                    <!-- wp:group {"align":"wide","layout":{"type":"flex","justifyContent":"space-between"}} -->
                    <div class="wp-block-group alignwide">
                        <!-- wp:paragraph -->
                        <p>© ' . esc_html( date( 'Y' ) ) . ' ' . esc_html__( 'BlogBD Theme. Built with WordPress.', 'blogbd' ) . '</p>
                        <!-- /wp:paragraph -->
                        <!-- wp:navigation {"layout":{"type":"flex","justifyContent":"right"}} -->
                        <!-- /wp:navigation -->
                    </div>
                    <!-- /wp:group -->
                </div>
                <!-- /wp:group -->',
		)
	);
}

// ==================== GALLERY PATTERNS ====================

function blogbd_register_gallery_grid() {
	register_block_pattern(
		'blogbd/gallery-grid',
		array(
			'title'       => __( 'Gallery Grid', 'blogbd' ),
			'description' => __( 'A responsive image gallery grid.', 'blogbd' ),
			'categories'  => array( 'gallery' ),
			'content'     =>
				'<!-- wp:gallery {"columns":3,"linkTo":"none"} -->
                <figure class="wp-block-gallery columns-3 is-cropped">
                    <!-- wp:image {"sizeSlug":"medium"} -->
                    <figure class="wp-block-image size-medium"><img src="' . esc_url( blogbd_get_theme_image( 'gallery1.jpg' ) ) . '" alt=""/></figure>
                    <!-- /wp:image -->
                    <!-- wp:image {"sizeSlug":"medium"} -->
                    <figure class="wp-block-image size-medium"><img src="' . esc_url( blogbd_get_theme_image( 'gallery2.jpg' ) ) . '" alt=""/></figure>
                    <!-- /wp:image -->
                    <!-- wp:image {"sizeSlug":"medium"} -->
                    <figure class="wp-block-image size-medium"><img src="' . esc_url( blogbd_get_theme_image( 'gallery3.jpg' ) ) . '" alt=""/></figure>
                </figure>
                <!-- /wp:gallery -->',
		)
	);
}

function blogbd_register_masonry_gallery() {
	register_block_pattern(
		'blogbd/masonry-gallery',
		array(
			'title'       => __( 'Masonry Gallery', 'blogbd' ),
			'description' => __( 'A Pinterest-style masonry layout gallery.', 'blogbd' ),
			'categories'  => array( 'gallery' ),
			'content'     =>
				'<!-- wp:gallery {"columns":0,"linkTo":"none"} -->
                <figure class="wp-block-gallery has-nested-images columns-0 is-cropped">
                    <!-- wp:image {"sizeSlug":"large"} -->
                    <figure class="wp-block-image size-large"><img src="' . esc_url( blogbd_get_theme_image( 'masonry1.jpg' ) ) . '" alt=""/></figure>
                    <!-- /wp:image -->
                    <!-- wp:image {"sizeSlug":"medium"} -->
                    <figure class="wp-block-image size-medium"><img src="' . esc_url( blogbd_get_theme_image( 'masonry2.jpg' ) ) . '" alt=""/></figure>
                    <!-- /wp:image -->
                    <!-- wp:image {"sizeSlug":"large"} -->
                    <figure class="wp-block-image size-large"><img src="' . esc_url( blogbd_get_theme_image( 'masonry3.jpg' ) ) . '" alt=""/></figure>
                    <!-- /wp:image -->
                </figure>
                <!-- /wp:gallery -->',
		)
	);
}

function blogbd_register_carousel_gallery() {
	register_block_pattern(
		'blogbd/carousel-gallery',
		array(
			'title'       => __( 'Image Carousel', 'blogbd' ),
			'description' => __( 'A horizontal scrolling image carousel.', 'blogbd' ),
			'categories'  => array( 'gallery' ),
			'content'     =>
				'<!-- wp:group {"align":"wide"} -->
                <div class="wp-block-group alignwide">
                    <!-- wp:gallery {"linkTo":"none","className":"is-style-carousel"} -->
                    <figure class="wp-block-gallery has-nested-images columns-3 is-cropped is-style-carousel">
                        <!-- wp:image {"sizeSlug":"medium"} -->
                        <figure class="wp-block-image size-medium"><img src="' . esc_url( blogbd_get_theme_image( 'carousel1.jpg' ) ) . '" alt=""/></figure>
                        <!-- /wp:image -->
                        <!-- wp:image {"sizeSlug":"medium"} -->
                        <figure class="wp-block-image size-medium"><img src="' . esc_url( blogbd_get_theme_image( 'carousel2.jpg' ) ) . '" alt=""/></figure>
                        <!-- /wp:image -->
                        <!-- wp:image {"sizeSlug":"medium"} -->
                        <figure class="wp-block-image size-medium"><img src="' . esc_url( blogbd_get_theme_image( 'carousel3.jpg' ) ) . '" alt=""/></figure>
                        <!-- /wp:image -->
                    </figure>
                    <!-- /wp:gallery -->
                </div>
                <!-- /wp:group -->',
		)
	);
}

// ==================== TEXT PATTERNS ====================

function blogbd_register_text_highlight() {
	register_block_pattern(
		'blogbd/text-highlight',
		array(
			'title'       => __( 'Highlighted Text Section', 'blogbd' ),
			'description' => __( 'A centered text section with large typography.', 'blogbd' ),
			'categories'  => array( 'text' ),
			'content'     =>
				'<!-- wp:group {"align":"wide"} -->
                <div class="wp-block-group alignwide">
                    <!-- wp:paragraph {"align":"center","fontSize":"large"} -->
                    <p class="has-text-align-center has-large-font-size"><strong>' . esc_html__( 'Writing that inspires readers to think differently.', 'blogbd' ) . '</strong></p>
                    <!-- /wp:paragraph -->
                </div>
                <!-- /wp:group -->',
		)
	);
}

function blogbd_register_quote_section() {
	register_block_pattern(
		'blogbd/quote-section',
		array(
			'title'       => __( 'Quote Section', 'blogbd' ),
			'description' => __( 'A prominent quote or testimonial section.', 'blogbd' ),
			'categories'  => array( 'text' ),
			'content'     =>
				'<!-- wp:group {"align":"wide","style":{"color":{"background":"#f8f9fa"}},"layout":{"type":"constrained"}} -->
                <div class="wp-block-group alignwide has-background" style="background-color:#f8f9fa">
                    <!-- wp:quote {"align":"center","className":"is-style-large"} -->
                    <blockquote class="wp-block-quote has-text-align-center is-style-large">
                        <p>' . esc_html__( 'The best stories are those that connect us to our shared humanity and inspire positive change in the world.', 'blogbd' ) . '</p>
                        <cite>' . esc_html__( 'BlogBD Community', 'blogbd' ) . '</cite>
                    </blockquote>
                    <!-- /wp:quote -->
                </div>
                <!-- /wp:group -->',
		)
	);
}

function blogbd_register_featured_text() {
	register_block_pattern(
		'blogbd/featured-text',
		array(
			'title'       => __( 'Featured Text with Background', 'blogbd' ),
			'description' => __( 'Text content with colored background for emphasis.', 'blogbd' ),
			'categories'  => array( 'text' ),
			'content'     =>
				'<!-- wp:group {"align":"full","style":{"color":{"background":"#007cba","text":"#ffffff"}},"layout":{"type":"constrained"}} -->
                <div class="wp-block-group alignfull has-text-color has-background" style="color:#ffffff;background-color:#007cba">
                    <!-- wp:group {"align":"wide","layout":{"type":"constrained"}} -->
                    <div class="wp-block-group alignwide">
                        <!-- wp:heading {"textAlign":"center","style":{"color":{"text":"#ffffff"}}} -->
                        <h2 class="has-text-align-center has-text-color" style="color:#ffffff">' . esc_html__( 'Why Stories Matter', 'blogbd' ) . '</h2>
                        <!-- /wp:heading -->
                        <!-- wp:paragraph {"align":"center","style":{"color":{"text":"#ffffff"}}} -->
                        <p class="has-text-align-center has-text-color" style="color:#ffffff">' . esc_html__( 'Stories have the power to transform perspectives, build connections, and create lasting impact. Through shared experiences, we learn, grow, and understand our world better.', 'blogbd' ) . '</p>
                        <!-- /wp:paragraph -->
                    </div>
                    <!-- /wp:group -->
                </div>
                <!-- /wp:group -->',
		)
	);
}

// ==================== POST PATTERNS ====================

function blogbd_register_featured_posts() {
	register_block_pattern(
		'blogbd/featured-posts',
		array(
			'title'       => __( 'Featured Posts Grid', 'blogbd' ),
			'description' => __( 'A grid layout showcasing featured blog posts.', 'blogbd' ),
			'categories'  => array( 'posts' ),
			'content'     =>
				'<!-- wp:group {"align":"wide"} -->
                <div class="wp-block-group alignwide">
                    <!-- wp:heading -->
                    <h2>' . esc_html__( 'Featured Posts', 'blogbd' ) . '</h2>
                    <!-- /wp:heading -->
                    <!-- wp:query {"query":{"perPage":3,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false}} -->
                    <div class="wp-block-query">
                        <!-- wp:post-template -->
                        <!-- wp:columns -->
                        <div class="wp-block-columns">
                            <!-- wp:column {"width":"33.33%"} -->
                            <div class="wp-block-column" style="flex-basis:33.33%">
                                <!-- wp:post-featured-image {"isLink":true} /-->
                            </div>
                            <!-- /wp:column -->
                            <!-- wp:column {"width":"66.66%"} -->
                            <div class="wp-block-column" style="flex-basis:66.66%">
                                <!-- wp:post-title {"isLink":true} /-->
                                <!-- wp:post-excerpt /-->
                                <!-- wp:post-date /-->
                            </div>
                            <!-- /wp:column -->
                        </div>
                        <!-- /wp:columns -->
                        <!-- /wp:post-template -->
                    </div>
                    <!-- /wp:query -->
                </div>
                <!-- /wp:group -->',
		)
	);
}

function blogbd_register_post_grid() {
	register_block_pattern(
		'blogbd/post-grid',
		array(
			'title'       => __( 'Post Grid Layout', 'blogbd' ),
			'description' => __( 'A clean grid layout for displaying blog posts.', 'blogbd' ),
			'categories'  => array( 'posts' ),
			'content'     =>
				'<!-- wp:query {"query":{"perPage":6,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false}} -->
                <div class="wp-block-query">
                    <!-- wp:post-template {"className":"is-style-grid"} -->
                    <!-- wp:group {"style":{"spacing":{"blockGap":"0"}}} -->
                    <div class="wp-block-group">
                        <!-- wp:post-featured-image {"isLink":true} /-->
                        <!-- wp:post-title {"isLink":true,"fontSize":"large"} /-->
                        <!-- wp:post-excerpt /-->
                        <!-- wp:post-date /-->
                    </div>
                    <!-- /wp:group -->
                    <!-- /wp:post-template -->
                </div>
                <!-- /wp:query -->',
		)
	);
}

function blogbd_register_recent_posts() {
	register_block_pattern(
		'blogbd/recent-posts',
		array(
			'title'       => __( 'Recent Posts List', 'blogbd' ),
			'description' => __( 'A simple list of recent blog posts.', 'blogbd' ),
			'categories'  => array( 'posts' ),
			'content'     =>
				'<!-- wp:group {"align":"wide"} -->
                <div class="wp-block-group alignwide">
                    <!-- wp:heading -->
                    <h2>' . esc_html__( 'Recent Posts', 'blogbd' ) . '</h2>
                    <!-- /wp:heading -->
                    <!-- wp:query {"query":{"perPage":5,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false}} -->
                    <div class="wp-block-query">
                        <!-- wp:post-template -->
                        <!-- wp:post-title {"isLink":true} /-->
                        <!-- wp:post-date /-->
                        <!-- wp:separator -->
                        <hr class="wp-block-separator"/>
                        <!-- /wp:separator -->
                        <!-- /wp:post-template -->
                    </div>
                    <!-- /wp:query -->
                </div>
                <!-- /wp:group -->',
		)
	);
}

// ==================== ARCHIVE PATTERNS ====================

function blogbd_register_archive_header() {
	register_block_pattern(
		'blogbd/archive-header',
		array(
			'title'       => __( 'Archive Page Header', 'blogbd' ),
			'description' => __( 'A header section for archive pages with title and description.', 'blogbd' ),
			'categories'  => array( 'archive' ),
			'content'     =>
				'<!-- wp:group {"align":"full","style":{"color":{"background":"#f8f9fa"}},"layout":{"type":"constrained"}} -->
                <div class="wp-block-group alignfull has-background" style="background-color:#f8f9fa">
                    <!-- wp:group {"align":"wide","layout":{"type":"default"}} -->
                    <div class="wp-block-group alignwide">
                        <!-- wp:query-title {"type":"archive","textAlign":"center"} /-->
                        <!-- wp:term-description {"textAlign":"center"} /-->
                    </div>
                    <!-- /wp:group -->
                </div>
                <!-- /wp:group -->',
		)
	);
}

function blogbd_register_category_grid() {
	register_block_pattern(
		'blogbd/category-grid',
		array(
			'title'       => __( 'Category Grid', 'blogbd' ),
			'description' => __( 'A grid layout for displaying post categories.', 'blogbd' ),
			'categories'  => array( 'archive' ),
			'content'     =>
				'<!-- wp:group {"align":"wide"} -->
                <div class="wp-block-group alignwide">
                    <!-- wp:heading -->
                    <h2>' . esc_html__( 'Browse by Category', 'blogbd' ) . '</h2>
                    <!-- /wp:heading -->
                    <!-- wp:categories {"showHierarchy":true,"showPostCounts":true,"showEmpty":false} /-->
                </div>
                <!-- /wp:group -->',
		)
	);
}

// Initialize the block patterns
add_action( 'init', 'blogbd_register_block_patterns' );
