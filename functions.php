<?php
/**
 * NØDiE theme functions
 *
 * @package NODIE
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'NODIE_VERSION', '1.0.0' );
define( 'NODIE_DIR', get_template_directory() );
define( 'NODIE_URI', get_template_directory_uri() );

/**
 * Theme setup
 */
function nodie_setup() {
	load_theme_textdomain( 'nodie', NODIE_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'custom-logo', array(
		'height'      => 60,
		'width'       => 200,
		'flex-height' => true,
		'flex-width'  => true,
	) );

	register_nav_menus( array(
		'primary' => __( 'グローバルナビ', 'nodie' ),
	) );

	// Image size for base cards / hero.
	add_image_size( 'nodie-card', 600, 450, true );
	add_image_size( 'nodie-hero', 1400, 800, true );
}
add_action( 'after_setup_theme', 'nodie_setup' );

/**
 * Enqueue styles & scripts
 */
function nodie_assets() {
	wp_enqueue_style(
		'nodie-fonts',
		'https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;1,500&family=Zen+Kaku+Gothic+New:wght@400;500;700&family=Zen+Maru+Gothic:wght@400;500;700&display=swap',
		array(),
		null
	);
	wp_enqueue_style( 'nodie-style', get_stylesheet_uri(), array( 'nodie-fonts' ), NODIE_VERSION );

	wp_enqueue_script( 'nodie-main', NODIE_URI . '/assets/js/main.js', array(), NODIE_VERSION, true );
}
add_action( 'wp_enqueue_scripts', 'nodie_assets' );

/**
 * Includes
 */
require_once NODIE_DIR . '/inc/cpt.php';
require_once NODIE_DIR . '/inc/metaboxes.php';
require_once NODIE_DIR . '/inc/customizer.php';
require_once NODIE_DIR . '/inc/sample-data.php';

/**
 * Helper: theme default image URL (bundled assets).
 */
function nodie_img( $path ) {
	return NODIE_URI . '/assets/img/' . ltrim( $path, '/' );
}

/**
 * Helper: get meta with fallback.
 */
function nodie_meta( $key, $post_id = null, $default = '' ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	$val     = get_post_meta( $post_id, $key, true );
	return ( '' === $val || false === $val ) ? $default : $val;
}

/**
 * Helper: resolve an image url from an attachment ID, falling back to a theme asset.
 *
 * @param int|string $attachment_id Attachment ID.
 * @param string     $fallback      Path under assets/img/ used when no attachment.
 * @param string     $size          Image size.
 * @return string
 */
function nodie_image_url( $attachment_id, $fallback = '', $size = 'large' ) {
	if ( $attachment_id ) {
		$url = wp_get_attachment_image_url( (int) $attachment_id, $size );
		if ( $url ) {
			return $url;
		}
	}
	return $fallback ? nodie_img( $fallback ) : '';
}

/**
 * Helper: render the donation button URL (Customizer).
 */
function nodie_donate_url() {
	return esc_url( get_theme_mod( 'nodie_donate_url', '#' ) );
}

/**
 * Helper: heart SVG used on donation buttons.
 */
function nodie_heart_svg() {
	return '<svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 21s-7.5-4.6-10-9.3C.3 8.4 2 4.8 5.4 4.8c2 0 3.3 1.1 4.1 2.3l2.5 3 2.5-3c.8-1.2 2.1-2.3 4.1-2.3 3.4 0 5.1 3.6 3.4 6.9C19.5 16.4 12 21 12 21z"/></svg>';
}

/**
 * Excerpt tweaks for base cards.
 */
function nodie_excerpt_more( $more ) {
	return '…';
}
add_filter( 'excerpt_more', 'nodie_excerpt_more' );
