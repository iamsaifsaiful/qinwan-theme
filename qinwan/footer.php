<?php
/**
 * Site footer.
 *
 * @package qinwan
 */

defined( 'ABSPATH' ) || exit;
$qw_phone = get_theme_mod( 'qw_phone', '' );
?>
<footer class="site-footer">
	<div class="wrap">
		<div class="footer-grid">
			<div class="footer-brand">
				<img src="<?php echo esc_url( qw_asset( 'img/qinwan-logo-white.webp' ) ); ?>" width="265" height="360" alt="Qinwan" loading="lazy">
				<p>A Place in Madinah.<br>A Legacy for Generations.</p>
			</div>
			<div>
				<h3>Explore</h3>
				<ul>
					<?php foreach ( qw_nav_items() as $slug => $item ) : ?>
						<?php if ( 'contact' === $slug ) { continue; } ?>
						<li><a href="<?php echo esc_url( qw_url( $slug ) ); ?>"><?php echo esc_html( $item[0] ); ?></a></li>
					<?php endforeach; ?>
				</ul>
			</div>
			<div>
				<h3>Contact</h3>
				<ul>
					<li><a href="mailto:<?php echo esc_attr( qw_email() ); ?>"><?php echo esc_html( qw_email() ); ?></a></li>
					<?php if ( $qw_phone ) : ?><li><a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $qw_phone ) ); ?>"><?php echo esc_html( $qw_phone ); ?></a></li><?php endif; ?>
					<li><?php echo esc_html( qw_default( 'visit' ) ); ?></li>
					<li><a href="<?php echo esc_url( qw_url( 'contact' ) ); ?>">Contact Us</a></li>
				</ul>
			</div>
			<div>
				<h3>Qinwan</h3>
				<ul>
					<li><a href="<?php echo esc_url( qw_reserve_url() ); ?>">Reserve Now</a></li>
					<li><a href="<?php echo esc_url( qw_brochure_url() ); ?>" target="_blank" rel="noopener">Download Brochure</a></li>
					<li>Delivery <?php echo esc_html( qw_default( 'delivery' ) ); ?></li>
				</ul>
			</div>
		</div>
		<div class="footer-bottom">
			<span>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> Qinwan. Signature Heritage Residences, Madinah.</span>
			<span>Plans, sizes, times and visuals are indicative.</span>
		</div>
	</div>
</footer>

<nav class="mobile-bar" aria-label="<?php esc_attr_e( 'Quick actions', 'qinwan' ); ?>">
	<a href="<?php echo esc_url( qw_brochure_url() ); ?>" target="_blank" rel="noopener">Brochure</a>
	<a href="<?php echo esc_url( qw_reserve_url() ); ?>">Reserve Now</a>
</nav>

<?php wp_footer(); ?>
</body>
</html>
