<?php
/**
 * SEO and AI-discovery layer:
 * titles, meta descriptions, Open Graph, JSON-LD (Organization, WebSite,
 * ApartmentComplex, FAQPage, BreadcrumbList, ContactPage), robots.txt rules
 * for search and AI crawlers, and /llms.txt.
 *
 * If Yoast, Rank Math, SEOPress or AIOSEO is installed, the meta tags step
 * aside for the plugin; the specialised schema stays.
 *
 * @package qinwan
 */

defined( 'ABSPATH' ) || exit;

function qw_seo_plugin_active() {
	return defined( 'WPSEO_VERSION' ) || class_exists( 'RankMath' ) || defined( 'SEOPRESS_VERSION' ) || defined( 'AIOSEO_VERSION' );
}

/** Frequently asked questions: shown on the homepage and marked up as FAQPage. Facts are taken from the brochure. */
function qw_faqs() {
	return array(
		array(
			'What is Qinwan?',
			'Qinwan is a collection of signature heritage residences in Madinah, Saudi Arabia. It is a mixed-use community of residences, offices and shops, set around landscaped courtyards, gardens and shared spaces, with architecture inspired by Madinah’s arches, courtyards, black basalt and woven palm.',
		),
		array(
			'Where is Qinwan located?',
			'Qinwan is in Madinah, a five-minute walk from the Haramain High-Speed Railway Station and beside the Islamic World District. Al-Masjid an-Nabawi is about 15 minutes by car, or about 7 minutes by BRT bus from the station. Madinah Airport is about 12 minutes by car.',
		),
		array(
			'When will Qinwan be delivered?',
			'Delivery of Qinwan is planned for 2030.',
		),
		array(
			'What types of residences are available at Qinwan?',
			'Five residence types, with indicative sizes: Studio (50 m²), 1 Bedroom (70 m²), 2 Bedroom with majlis (100 m²), 3 Bedroom with majlis (125 m²) and a Penthouse with majlis and its own terrace (130 m²). Final layouts may change.',
		),
		array(
			'Can Muslims living outside Saudi Arabia buy a home in Madinah?',
			'Yes. Saudi Arabia’s new ownership framework allows Muslim individuals, living in Saudi Arabia or abroad, to own a home in Madinah inside a REGA-approved zone. Buyers need a Saudi digital ID (which can be issued from abroad), a bank account and a mobile number. Ownership is freehold, with the title deed in the buyer’s name; a 5% real estate transaction tax (RETT) applies at delivery.',
		),
		array(
			'What amenities does Qinwan offer?',
			'Men’s and women’s prayer halls, a bus to Al-Masjid an-Nabawi, Quran and Arabic classrooms, an Islamic library, men’s and women’s gyms, a kids’ play area, an oasis garden, a traditional majlis, water features, mist cooling, shaded pathways, smart home systems, 24/7 security and underground parking.',
		),
		array(
			'How do I reserve a residence at Qinwan?',
			'Send an enquiry through the Qinwan website, write to sales@qinwan.sa or visit the Aqarmap Experience Center. The Qinwan team guides buyers from selection to handover with a clear, milestone-based payment plan.',
		),
	);
}

/* ---------- title & meta ---------- */

add_filter( 'pre_get_document_title', function ( $title ) {
	if ( qw_seo_plugin_active() ) {
		return $title;
	}
	$t = qw_page_data( 'title' );
	return $t ? $t : $title;
} );

add_action( 'wp_head', function () {
	if ( qw_seo_plugin_active() ) {
		return;
	}
	$key = qw_page_key();
	$desc = qw_page_data( 'description' );
	if ( ! $desc && is_singular() ) {
		$desc = wp_trim_words( wp_strip_all_tags( get_the_excerpt() ), 30 );
	}
	$title = qw_page_data( 'title' ) ? qw_page_data( 'title' ) : wp_get_document_title();
	$url   = is_front_page() ? home_url( '/' ) : ( is_singular() ? get_permalink() : home_url( add_query_arg( array() ) ) );
	$img   = qw_asset( 'img/' . ( qw_page_data( 'share' ) ? qw_page_data( 'share' ) : 'share-home.jpg' ) );

	if ( $desc ) {
		printf( '<meta name="description" content="%s">' . "\n", esc_attr( $desc ) );
	}
	if ( is_front_page() ) {
		printf( '<link rel="canonical" href="%s">' . "\n", esc_url( home_url( '/' ) ) );
	}
	$og = array(
		'og:type'        => 'home' === $key ? 'website' : 'article',
		'og:site_name'   => 'Qinwan',
		'og:locale'      => 'en_US',
		'og:title'       => $title,
		'og:description' => $desc,
		'og:url'         => $url,
		'og:image'       => $img,
		'og:image:width'  => '1200',
		'og:image:height' => '630',
		'og:image:alt'   => 'Qinwan – Signature Heritage Residences in Madinah',
	);
	foreach ( $og as $p => $v ) {
		if ( $v ) {
			printf( '<meta property="%s" content="%s">' . "\n", esc_attr( $p ), esc_attr( $v ) );
		}
	}
	echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
	printf( '<meta name="twitter:title" content="%s">' . "\n", esc_attr( $title ) );
	if ( $desc ) {
		printf( '<meta name="twitter:description" content="%s">' . "\n", esc_attr( $desc ) );
	}
	printf( '<meta name="twitter:image" content="%s">' . "\n", esc_url( $img ) );
}, 3 );

/* Front page: WordPress prints its own canonical on singular pages; avoid a duplicate on the static front page. */
add_action( 'wp', function () {
	if ( is_front_page() && ! qw_seo_plugin_active() ) {
		remove_action( 'wp_head', 'rel_canonical' );
	}
} );

/* ---------- JSON-LD ---------- */

add_action( 'wp_head', function () {
	$home  = home_url( '/' );
	$key   = qw_page_key();
	$org   = $home . '#organization';
	$res   = $home . '#residences';
	$graph = array();

	if ( ! qw_seo_plugin_active() ) {
		$graph[] = array(
			'@type'         => 'Organization',
			'@id'           => $org,
			'name'          => 'Qinwan',
			'alternateName' => 'قنوان',
			'url'           => $home,
			'logo'          => QW_URI . '/assets/img/qinwan-logo-gold.png',
			'email'         => qw_email(),
			'slogan'        => 'A Place in Madinah. A Legacy for Generations.',
			'description'   => 'Qinwan – Signature Heritage Residences in Madinah, Saudi Arabia.',
			'contactPoint'  => array(
				'@type'             => 'ContactPoint',
				'contactType'       => 'sales',
				'email'             => qw_email(),
				'availableLanguage' => array( 'English', 'Arabic' ),
			),
		);
		$graph[] = array(
			'@type'      => 'WebSite',
			'@id'        => $home . '#website',
			'url'        => $home,
			'name'       => 'Qinwan',
			'inLanguage' => 'en',
			'publisher'  => array( '@id' => $org ),
		);
	}

	// The development itself – the core entity for search and AI answers.
	$units = array(
		array( 'Studio', 'Kitchen, bath, balcony', 50 ),
		array( '1 Bedroom', 'Living, kitchen, bath, balcony', 70 ),
		array( '2 Bedroom', 'Majlis, kitchen, 2 baths, balcony', 100 ),
		array( '3 Bedroom', 'Majlis, kitchen, 3 baths, balcony', 125 ),
		array( 'Penthouse', 'Majlis, living, 2.5 baths, terrace', 130 ),
	);
	$contains = array();
	foreach ( $units as $u ) {
		$contains[] = array(
			'@type'       => 'Apartment',
			'name'        => 'Qinwan ' . $u[0],
			'description' => $u[1] . ' (indicative).',
			'floorSize'   => array( '@type' => 'QuantitativeValue', 'value' => $u[2], 'unitCode' => 'MTK' ),
		);
	}
	$amen = array( 'Men’s and women’s prayer halls', 'Bus to Al-Masjid an-Nabawi', 'Quran and Arabic classrooms', 'Islamic library', 'Men’s and women’s gyms', 'Kids’ play area', 'Oasis garden', 'Traditional majlis', 'Mist cooling and water features', 'Shaded pathways', 'Smart home', '24/7 security', 'Underground parking' );
	$features = array();
	foreach ( $amen as $a ) {
		$features[] = array( '@type' => 'LocationFeatureSpecification', 'name' => $a, 'value' => true );
	}
	$graph[] = array(
		'@type'            => 'ApartmentComplex',
		'@id'              => $res,
		'name'             => 'Qinwan – Signature Heritage Residences',
		'alternateName'    => 'قنوان',
		'url'              => $home,
		'description'      => 'A mixed-use community of signature heritage residences, offices and shops in Madinah, a five-minute walk from the Haramain High-Speed Railway Station. Studios to penthouses, 50–130 m². Delivery 2030.',
		'image'            => qw_image_url( 'qinwan-residences-exterior', 1200 ),
		'address'          => array(
			'@type'           => 'PostalAddress',
			'addressLocality' => 'Madinah',
			'addressRegion'   => 'Al Madinah Province',
			'addressCountry'  => 'SA',
		),
		'containedInPlace' => array( '@type' => 'City', 'name' => 'Madinah', 'sameAs' => 'https://en.wikipedia.org/wiki/Medina' ),
		'amenityFeature'   => $features,
		'containsPlace'    => $contains,
		'brand'            => array( '@id' => $org ),
	);

	$titles = array( 'home' => 'Home', 'madinah' => 'Madinah', 'contact' => 'Contact Us' );
	if ( isset( $titles[ $key ] ) ) {
		$url  = 'home' === $key ? $home : get_permalink();
		$page = array(
			'@type'              => 'contact' === $key ? 'ContactPage' : 'WebPage',
			'@id'                => $url . '#webpage',
			'url'                => $url,
			'name'               => qw_page_data( 'title' ),
			'description'        => qw_page_data( 'description' ),
			'inLanguage'         => 'en',
			'isPartOf'           => array( '@id' => $home . '#website' ),
			'about'              => array( '@id' => $res ),
			'primaryImageOfPage' => array( '@type' => 'ImageObject', 'url' => qw_image_url( qw_page_data( 'hero' ), 1200 ) ),
		);
		if ( 'home' !== $key ) {
			$page['breadcrumb'] = array(
				'@type'           => 'BreadcrumbList',
				'itemListElement' => array(
					array( '@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => $home ),
					array( '@type' => 'ListItem', 'position' => 2, 'name' => $titles[ $key ], 'item' => $url ),
				),
			);
		}
		if ( 'madinah' === $key ) {
			$page['about']    = array( '@type' => 'City', 'name' => 'Madinah', 'alternateName' => array( 'Medina', 'Yathrib', 'Taybah' ), 'sameAs' => 'https://en.wikipedia.org/wiki/Medina' );
			$page['mentions'] = array(
				array( '@type' => 'Place', 'name' => 'Al-Masjid an-Nabawi', 'sameAs' => 'https://en.wikipedia.org/wiki/Al-Masjid_an-Nabawi' ),
				array( '@type' => 'Place', 'name' => 'Mount Uhud', 'sameAs' => 'https://en.wikipedia.org/wiki/Mount_Uhud' ),
				array( '@type' => 'Place', 'name' => 'Quba Mosque', 'sameAs' => 'https://en.wikipedia.org/wiki/Quba_Mosque' ),
				array( '@type' => 'Place', 'name' => 'Hejaz Railway Station, Madinah' ),
				array( '@type' => 'Place', 'name' => 'Well of Rumah (Uthman’s Well)' ),
				array( '@id' => $res ),
			);
		}
		$graph[] = $page;
	}

	if ( 'home' === $key ) {
		$qa = array();
		foreach ( qw_faqs() as $f ) {
			$qa[] = array(
				'@type'          => 'Question',
				'name'           => $f[0],
				'acceptedAnswer' => array( '@type' => 'Answer', 'text' => $f[1] ),
			);
		}
		$graph[] = array( '@type' => 'FAQPage', '@id' => $home . '#faq', 'mainEntity' => $qa );
	}

	echo '<script type="application/ld+json">' . wp_json_encode( array( '@context' => 'https://schema.org', '@graph' => $graph ), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . "</script>\n";
}, 5 );

/* ---------- robots.txt: welcome search and AI crawlers, point to the sitemap and llms.txt ---------- */

add_filter( 'robots_txt', function ( $output, $public ) {
	if ( ! $public ) {
		return $output;
	}
	$bots = array( 'Googlebot', 'Bingbot', 'GPTBot', 'OAI-SearchBot', 'ChatGPT-User', 'ClaudeBot', 'Claude-SearchBot', 'PerplexityBot', 'Google-Extended', 'Applebot-Extended' );
	$out  = "User-agent: *\nDisallow: /wp-admin/\nAllow: /wp-admin/admin-ajax.php\n\n";
	foreach ( $bots as $b ) {
		$out .= "User-agent: {$b}\nAllow: /\n\n";
	}
	$out .= 'Sitemap: ' . home_url( '/wp-sitemap.xml' ) . "\n";
	$out .= '# AI summary: ' . home_url( '/llms.txt' ) . "\n";
	return $out;
}, 20, 2 );

/* ---------- /llms.txt : a plain-language brief for AI assistants ---------- */

add_action( 'init', function () {
	$path = wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '', PHP_URL_PATH ); // phpcs:ignore
	$base = rtrim( (string) wp_parse_url( home_url( '/' ), PHP_URL_PATH ), '/' );
	if ( $path !== $base . '/llms.txt' ) {
		return;
	}
	header( 'Content-Type: text/plain; charset=utf-8' );
	header( 'X-Robots-Tag: noindex' );
	echo qw_llms_txt(); // phpcs:ignore
	exit;
}, 0 );

function qw_llms_txt() {
	$t  = "# Qinwan – Signature Heritage Residences in Madinah\n\n";
	$t .= "> Qinwan (Arabic: قنوان) is a mixed-use community of signature heritage residences, offices and shops in Madinah, Saudi Arabia, a five-minute walk from the Haramain High-Speed Railway Station. Residences range from a 50 m² studio to a 130 m² penthouse. Delivery is planned for 2030.\n\n";
	$t .= "The name comes from the Quran (Surah Al-An'am, 6:99): \"clusters of dates hanging low within reach\", a symbol of abundance, generosity and life in Madinah.\n\n";
	$t .= "## Key pages\n\n";
	$t .= '- [Home](' . home_url( '/' ) . "): overview, residences, location, ownership and FAQ\n";
	$t .= '- [Madinah](' . qw_url( 'madinah' ) . "): the city – serenity, blessings, history, black basalt, the oasis of Yathrib, palm groves and wells, Mount Uhud\n";
	$t .= '- [Contact & reservations](' . qw_url( 'contact' ) . "): enquiry form, sales e-mail and experience center\n";
	$t .= '- [Brochure (PDF)](' . qw_brochure_url() . ")\n\n";
	$t .= "## Facts\n\n";
	$t .= "- Location: Madinah, Saudi Arabia; 5 minutes' walk from the Haramain High-Speed Railway Station, beside the Islamic World District\n";
	$t .= "- Al-Masjid an-Nabawi: about 15 minutes by car, or about 7 minutes by BRT bus from the station\n";
	$t .= "- Madinah Airport: about 12 minutes by car; Makkah: about 2 h 45 by Haramain High-Speed Railway\n";
	$t .= "- Residences (indicative): Studio 50 m², 1 Bedroom 70 m², 2 Bedroom 100 m², 3 Bedroom 125 m², Penthouse 130 m² with terrace\n";
	$t .= "- Amenities: prayer halls, bus to Al-Masjid an-Nabawi, Quran and Arabic classrooms, Islamic library, gyms, kids' play area, oasis garden, majlis, mist cooling, smart home, 24/7 security, underground parking\n";
	$t .= "- Ownership: Muslim individuals living in Saudi Arabia or abroad can own freehold in a REGA-approved zone; 5% RETT at delivery\n";
	$t .= "- Delivery: 2030\n";
	$t .= '- Contact: ' . qw_email() . "; Aqarmap Experience Center\n\n";
	$t .= "## FAQ\n\n";
	foreach ( qw_faqs() as $f ) {
		$t .= '### ' . $f[0] . "\n" . $f[1] . "\n\n";
	}
	return $t;
}
