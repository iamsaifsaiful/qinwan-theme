<?php
/**
 * Enquiry / reservation form.
 * Every enquiry is e-mailed to the sales address AND saved under
 * Dashboard → Enquiries, so no lead is lost if the server's mail fails.
 *
 * @package qinwan
 */

defined( 'ABSPATH' ) || exit;

add_action( 'init', function () {
	register_post_type( 'qw_enquiry', array(
		'labels'          => array(
			'name'          => __( 'Enquiries', 'qinwan' ),
			'singular_name' => __( 'Enquiry', 'qinwan' ),
		),
		'public'          => false,
		'show_ui'         => true,
		'show_in_menu'    => true,
		'menu_icon'       => 'dashicons-email-alt',
		'menu_position'   => 25,
		'supports'        => array( 'title', 'editor' ),
		'capability_type' => 'post',
		'capabilities'    => array( 'create_posts' => 'do_not_allow' ),
		'map_meta_cap'    => true,
	) );
} );

function qw_residence_options() {
	return array( 'Studio – 50 m²', '1 Bedroom – 70 m²', '2 Bedroom – 100 m²', '3 Bedroom – 125 m²', 'Penthouse – 130 m²', 'Not sure yet' );
}

function qw_handle_enquiry() {
	$back = wp_get_referer() ? wp_get_referer() : qw_url( 'contact' );
	$back = remove_query_arg( array( 'sent', 'err' ), $back );
	$back = strtok( $back, '#' );

	if ( ! isset( $_POST['qw_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['qw_nonce'] ) ), 'qw_enquiry' ) ) {
		wp_safe_redirect( add_query_arg( 'err', 'expired', $back ) . '#reserve' );
		exit;
	}
	// Honeypot: real visitors never fill this field.
	if ( ! empty( $_POST['website_url'] ) ) {
		wp_safe_redirect( add_query_arg( 'sent', '1', $back ) . '#reserve' );
		exit;
	}

	$f = array(
		'name'      => sanitize_text_field( wp_unslash( $_POST['name'] ?? '' ) ),
		'email'     => sanitize_email( wp_unslash( $_POST['email'] ?? '' ) ),
		'phone'     => sanitize_text_field( wp_unslash( $_POST['phone'] ?? '' ) ),
		'country'   => sanitize_text_field( wp_unslash( $_POST['country'] ?? '' ) ),
		'residence' => sanitize_text_field( wp_unslash( $_POST['residence'] ?? '' ) ),
		'message'   => sanitize_textarea_field( wp_unslash( $_POST['message'] ?? '' ) ),
	);
	if ( ! $f['name'] || ! is_email( $f['email'] ) || empty( $_POST['consent'] ) ) {
		wp_safe_redirect( add_query_arg( 'err', 'fields', $back ) . '#reserve' );
		exit;
	}

	$body  = "New enquiry from the Qinwan website\n\n";
	$body .= "Name: {$f['name']}\nE-mail: {$f['email']}\nPhone: {$f['phone']}\nCountry of residence: {$f['country']}\nResidence of interest: {$f['residence']}\n\nMessage:\n{$f['message']}\n";

	wp_insert_post( array(
		'post_type'    => 'qw_enquiry',
		'post_status'  => 'private',
		'post_title'   => $f['name'] . ' – ' . ( $f['residence'] ? $f['residence'] : 'General enquiry' ),
		'post_content' => $body,
	) );

	wp_mail(
		qw_email(),
		'Qinwan website enquiry: ' . $f['name'],
		$body,
		array( 'Reply-To: ' . $f['name'] . ' <' . $f['email'] . '>' )
	);

	wp_safe_redirect( add_query_arg( 'sent', '1', $back ) . '#reserve' );
	exit;
}
add_action( 'admin_post_nopriv_qw_enquiry', 'qw_handle_enquiry' );
add_action( 'admin_post_qw_enquiry', 'qw_handle_enquiry' );
