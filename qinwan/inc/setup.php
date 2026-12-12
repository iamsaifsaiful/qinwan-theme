<?php
/**
 * One-click setup: activating the theme creates the phase 1 pages,
 * sets the homepage and pretty permalinks. Safe to run more than once.
 *
 * @package qinwan
 */

defined( 'ABSPATH' ) || exit;

function qw_install() {
	$pages = array(
		'home'    => array( 'Home', 'Qinwan – Signature Heritage Residences in Madinah. A Place in Madinah. A Legacy for Generations.' ),
		'madinah' => array( 'Madinah', 'Madinah, a city unlike any other: serenity, blessings, history, the ancient oasis, Mount Uhud and a welcoming city.' ),
		'contact' => array( 'Contact Us', 'Your place in Madinah is closer than you think. Contact the Qinwan sales team or reserve your residence.' ),
	);
	$ids = array();
	foreach ( $pages as $slug => $p ) {
		$existing = get_page_by_path( $slug );
		if ( $existing ) {
			$ids[ $slug ] = $existing->ID;
			if ( 'publish' !== $existing->post_status ) {
				wp_update_post( array( 'ID' => $existing->ID, 'post_status' => 'publish' ) );
			}
			continue;
		}
		$ids[ $slug ] = wp_insert_post( array(
			'post_type'    => 'page',
			'post_status'  => 'publish',
			'post_title'   => $p[0],
			'post_name'    => $slug,
			'post_content' => $p[1],
		) );
	}
	if ( ! empty( $ids['home'] ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', (int) $ids['home'] );
	}
	if ( ! get_option( 'permalink_structure' ) ) {
		update_option( 'permalink_structure', '/%postname%/' );
	}
	update_option( 'blogdescription', 'Signature Heritage Residences in Madinah' );
	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'qw_install' );

/** Plain page template fallback for pages added later (phase 2). */
add_filter( 'body_class', function ( $classes ) {
	$classes[] = 'qw-' . qw_page_key();
	return $classes;
} );
