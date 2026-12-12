<?php
/**
 * Small helpers used by the templates.
 *
 * @package qinwan
 */

defined( 'ABSPATH' ) || exit;

/** Default values (all editable in Appearance → Customize → Qinwan links & contact). */
function qw_default( $key ) {
	$d = array(
		'brochure' => 'https://docs.google.com/presentation/d/1EcGrer2BsT-1-zAjkU2YgmV2zqXtuaqog8wiGzue_g4/export/pdf',
		'email'    => 'sales@qinwan.sa',
		'website'  => 'qinwan.sa',
		'visit'    => 'Aqarmap Experience Center',
		'delivery' => '2030',
	);
	return isset( $d[ $key ] ) ? $d[ $key ] : '';
}

function qw_brochure_url() {
	return get_theme_mod( 'qw_brochure_url', qw_default( 'brochure' ) );
}

function qw_email() {
	$e = get_theme_mod( 'qw_sales_email', qw_default( 'email' ) );
	return $e ? $e : qw_default( 'email' );
}

/**
 * URL for a site section. When a page with that slug exists it is used;
 * otherwise the section's chapter on the homepage (phase 1 has Home, Madinah and Contact pages).
 */
function qw_url( $slug ) {
	if ( 'home' === $slug ) {
		return home_url( '/' );
	}
	$page = get_page_by_path( $slug );
	if ( $page && 'publish' === $page->post_status ) {
		return get_permalink( $page );
	}
	return home_url( '/#' . $slug );
}

function qw_reserve_url() {
	return qw_url( 'contact' ) . '#reserve';
}

/** Which of our templates is showing. */
function qw_page_key() {
	if ( is_front_page() ) {
		return 'home';
	}
	if ( is_page( 'madinah' ) ) {
		return 'madinah';
	}
	if ( is_page( 'contact' ) ) {
		return 'contact';
	}
	return 'other';
}

/** Navigation, in the order the brief asks for. */
function qw_nav_items() {
	return array(
		'home'      => array( 'Home', '' ),
		'madinah'   => array( 'Madinah', '01' ),
		'qinwan'    => array( 'Qinwan', '02' ),
		'serenity'  => array( 'Serenity', '03' ),
		'units'     => array( 'Units', '04' ),
		'location'  => array( 'Location', '05' ),
		'ownership' => array( 'Ownership', '06' ),
		'contact'   => array( 'Contact Us', '' ),
	);
}

/** Per-page data: SEO title/description, hero image for preloading, share image. */
function qw_page_data( $field, $key = null ) {
	$key  = $key ? $key : qw_page_key();
	$data = array(
		'home'    => array(
			'title'       => 'Qinwan | Signature Heritage Residences in Madinah',
			'description' => 'Qinwan is a collection of signature heritage residences in Madinah, a five-minute walk from the Haramain High-Speed Railway Station. Studios to penthouses, delivery 2030.',
			'hero'        => 'qinwan-residence-view-masjid-nabawi',
			'hero_sizes'  => '(min-width:1080px) 52vw, 92vw',
			'share'       => 'share-home.jpg',
		),
		'madinah' => array(
			'title'       => 'Madinah, a City Unlike Any Other | Qinwan',
			'description' => 'Discover Madinah through Qinwan: its serenity and blessings, historic pathways, black basalt, the ancient oasis of Yathrib, palm groves and wells, Mount Uhud and a city that welcomes the heart.',
			'hero'        => 'madinah-dawn-mountains',
			'hero_sizes'  => '100vw',
			'share'       => 'share-madinah.jpg',
		),
		'contact' => array(
			'title'       => 'Contact Us & Reserve Your Residence | Qinwan Madinah',
			'description' => 'Reserve a Qinwan residence in Madinah. Write to sales@qinwan.sa or visit the Aqarmap Experience Center. Our team guides you from selection to handover. Delivery 2030.',
			'hero'        => 'qinwan-palm-shadow-wall',
			'hero_sizes'  => '(min-width:1080px) 40vw, 92vw',
			'share'       => 'share-contact.jpg',
		),
	);
	return isset( $data[ $key ][ $field ] ) ? $data[ $key ][ $field ] : '';
}

/* ---------- images ---------- */

function qw_images() {
	static $map = null;
	if ( null === $map ) {
		$map = require QW_DIR . '/inc/images.php';
	}
	return $map;
}

function qw_image_meta( $name ) {
	$m = qw_images();
	return isset( $m[ $name ] ) ? $m[ $name ] : null;
}

/** URL of the closest available width at or above $want. */
function qw_image_url( $name, $want = 960 ) {
	$meta = qw_image_meta( $name );
	if ( ! $meta ) {
		return '';
	}
	$pick = end( $meta[2] );
	foreach ( $meta[2] as $w ) {
		if ( $w >= $want ) {
			$pick = $w;
			break;
		}
	}
	return QW_URI . '/assets/img/' . $name . '-' . $pick . '.webp';
}

function qw_srcset( $name ) {
	$meta = qw_image_meta( $name );
	if ( ! $meta ) {
		return '';
	}
	$out = array();
	foreach ( $meta[2] as $w ) {
		$out[] = QW_URI . '/assets/img/' . $name . '-' . $w . '.webp ' . $w . 'w';
	}
	return implode( ', ', $out );
}

/**
 * Responsive, lazy <img> with width/height to avoid layout shift.
 *
 * @param string $name  Image name in inc/images.php.
 * @param string $alt   Alt text (describes the photo; important for SEO and accessibility).
 * @param string $sizes sizes attribute.
 * @param bool   $eager True for the above-the-fold image.
 * @param string $pos   Optional object-position.
 */
function qw_img( $name, $alt, $sizes = '100vw', $eager = false, $pos = '' ) {
	$meta = qw_image_meta( $name );
	if ( ! $meta ) {
		return '';
	}
	return sprintf(
		'<img src="%1$s" srcset="%2$s" sizes="%3$s" width="%4$d" height="%5$d" alt="%6$s" %7$s decoding="async"%8$s>',
		esc_url( qw_image_url( $name, 960 ) ),
		esc_attr( qw_srcset( $name ) ),
		esc_attr( $sizes ),
		(int) $meta[0],
		(int) $meta[1],
		esc_attr( $alt ),
		$eager ? 'fetchpriority="high" loading="eager"' : 'loading="lazy"',
		$pos ? ' style="object-position:' . esc_attr( $pos ) . '"' : ''
	);
}

function qw_asset( $path ) {
	return QW_URI . '/assets/' . ltrim( $path, '/' );
}

/**
 * Link to a section's own page when it exists (phase 2); until then to the brochure.
 */
function qw_section_link( $slug, $label ) {
	$page = get_page_by_path( $slug );
	if ( $page && 'publish' === $page->post_status ) {
		return sprintf( '<a class="link" href="%s">%s</a>', esc_url( get_permalink( $page ) ), esc_html( $label ) );
	}
	return sprintf( '<a class="link" href="%s" target="_blank" rel="noopener">%s</a>', esc_url( qw_brochure_url() ), esc_html( $label ) );
}
