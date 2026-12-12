<?php
/**
 * Qinwan Heritage theme.
 *
 * @package qinwan
 */

defined( 'ABSPATH' ) || exit;

define( 'QW_VER', '1.0.0' );
define( 'QW_DIR', get_template_directory() );
define( 'QW_URI', get_template_directory_uri() );

require QW_DIR . '/inc/helpers.php';
require QW_DIR . '/inc/setup.php';
require QW_DIR . '/inc/seo.php';
require QW_DIR . '/inc/contact.php';

/**
 * Theme supports.
 */
add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'responsive-embeds' );
	register_nav_menus( array( 'primary' => __( 'Primary navigation', 'qinwan' ) ) );
} );

/**
 * Styles and scripts: one stylesheet, one small deferred script, no jQuery.
 */
add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style( 'qinwan', QW_URI . '/assets/css/main.css', array(), QW_VER );
	wp_enqueue_script( 'qinwan', QW_URI . '/assets/js/main.js', array(), QW_VER, array( 'in_footer' => true, 'strategy' => 'defer' ) );

	// The theme does not use blocks on the front end: drop their CSS for speed.
	if ( ! is_admin() ) {
		wp_dequeue_style( 'wp-block-library' );
		wp_dequeue_style( 'wp-block-library-theme' );
		wp_dequeue_style( 'global-styles' );
		wp_dequeue_style( 'classic-theme-styles' );
	}
}, 20 );

/**
 * Lean <head>.
 */
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );
remove_action( 'wp_head', 'wp_generator' );
remove_action( 'wp_head', 'rsd_link' );
remove_action( 'wp_head', 'wlwmanifest_link' );
remove_action( 'wp_head', 'wp_shortlink_wp_head' );
add_filter( 'emoji_svg_url', '__return_false' );

/**
 * Preload the fonts used above the fold and the page's hero image.
 */
add_action( 'wp_head', function () {
	foreach ( array( 'cormorant-garamond-latin-300-normal', 'cormorant-garamond-latin-300-italic', 'jost-latin-500-normal' ) as $font ) {
		printf( '<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n", esc_url( QW_URI . '/assets/fonts/' . $font . '.woff2' ) );
	}
	$hero = qw_page_data( 'hero' );
	if ( $hero ) {
		$meta = qw_image_meta( $hero );
		if ( $meta ) {
			printf(
				'<link rel="preload" as="image" href="%1$s" imagesrcset="%2$s" imagesizes="%3$s" fetchpriority="high">' . "\n",
				esc_url( qw_image_url( $hero, 960 ) ),
				esc_attr( qw_srcset( $hero ) ),
				esc_attr( qw_page_data( 'hero_sizes' ) ? qw_page_data( 'hero_sizes' ) : '100vw' )
			);
		}
	}
	if ( ! has_site_icon() ) {
		printf( '<link rel="icon" href="%s" sizes="32x32">' . "\n", esc_url( QW_URI . '/assets/img/favicon-32.png' ) );
		printf( '<link rel="apple-touch-icon" href="%s">' . "\n", esc_url( QW_URI . '/assets/img/favicon-180.png' ) );
	}
	echo '<meta name="theme-color" content="#EFEAE4">' . "\n";
}, 2 );

/**
 * Customizer: links and the sales e-mail are editable without code.
 */
add_action( 'customize_register', function ( $wp_customize ) {
	$wp_customize->add_section( 'qinwan_links', array(
		'title'    => __( 'Qinwan links & contact', 'qinwan' ),
		'priority' => 30,
	) );
	$fields = array(
		'qw_brochure_url' => array( __( 'Brochure download URL', 'qinwan' ), 'esc_url_raw', qw_default( 'brochure' ) ),
		'qw_sales_email'  => array( __( 'Sales e-mail (receives enquiries)', 'qinwan' ), 'sanitize_email', qw_default( 'email' ) ),
		'qw_phone'        => array( __( 'Phone / WhatsApp (optional)', 'qinwan' ), 'sanitize_text_field', '' ),
	);
	foreach ( $fields as $id => $f ) {
		$wp_customize->add_setting( $id, array( 'default' => $f[2], 'sanitize_callback' => $f[1] ) );
		$wp_customize->add_control( $id, array( 'label' => $f[0], 'section' => 'qinwan_links', 'type' => 'text' ) );
	}
} );
