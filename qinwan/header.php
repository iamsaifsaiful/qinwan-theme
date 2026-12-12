<?php
/**
 * Site header.
 *
 * @package qinwan
 */

defined( 'ABSPATH' ) || exit;
$qw_current = qw_page_key();
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip" href="#main"><?php esc_html_e( 'Skip to content', 'qinwan' ); ?></a>

<header class="site-header">
	<div class="wrap header-inner">
		<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="Qinwan – home">
			<img src="<?php echo esc_url( qw_asset( 'img/qinwan-logo-gold.webp' ) ); ?>" width="480" height="214" alt="Qinwan – Signature Heritage Residences">
		</a>

		<nav class="primary-nav" id="primary-nav" aria-label="<?php esc_attr_e( 'Main', 'qinwan' ); ?>">
			<ul class="nav-list">
				<?php foreach ( qw_nav_items() as $slug => $item ) : ?>
					<li><a href="<?php echo esc_url( qw_url( $slug ) ); ?>"<?php echo $slug === $qw_current ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $item[0] ); ?><?php if ( $item[1] ) : ?> <small><?php echo esc_html( $item[1] ); ?></small><?php endif; ?></a></li>
				<?php endforeach; ?>
			</ul>
			<div class="nav-cta">
				<a class="btn" href="<?php echo esc_url( qw_reserve_url() ); ?>"><?php esc_html_e( 'Reserve Now', 'qinwan' ); ?></a>
				<a class="btn btn--ghost" href="<?php echo esc_url( qw_brochure_url() ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Download Brochure', 'qinwan' ); ?></a>
			</div>
		</nav>

		<div class="header-cta">
			<a class="link" href="<?php echo esc_url( qw_brochure_url() ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Download Brochure', 'qinwan' ); ?></a>
			<a class="btn" href="<?php echo esc_url( qw_reserve_url() ); ?>"><?php esc_html_e( 'Reserve Now', 'qinwan' ); ?></a>
		</div>

		<button class="nav-toggle" type="button" aria-controls="primary-nav" aria-expanded="false">
			<span class="label"><?php esc_html_e( 'Menu', 'qinwan' ); ?></span><span class="bars" aria-hidden="true"></span>
		</button>
	</div>
</header>
