<?php
/**
 * Contact Us & Reserve – brochure page 44.
 *
 * @package qinwan
 */

defined( 'ABSPATH' ) || exit;
get_header();
$sent = isset( $_GET['sent'] ); // phpcs:ignore
$err  = isset( $_GET['err'] ) ? sanitize_key( wp_unslash( $_GET['err'] ) ) : ''; // phpcs:ignore
$want = isset( $_GET['residence'] ) ? sanitize_text_field( wp_unslash( $_GET['residence'] ) ) : ''; // phpcs:ignore
?>
<main id="main">

	<section class="page-hero" aria-labelledby="contact-title">
		<div class="wrap contact-grid" style="align-items:end">
			<div class="reveal in">
				<nav class="crumbs" aria-label="Breadcrumb"><ol><li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a></li><li aria-current="page">Contact Us</li></ol></nav>
				<span class="eyebrow eyebrow--rule">Contact us</span>
				<h1 class="title title--xl" id="contact-title">Your Place in Madinah<em>Is Closer Than You Think.</em></h1>
				<p class="lead" style="margin-top:22px">Choose the residence that speaks to you. Explore a clear payment plan. Take the first step toward making Madinah part of your family’s future. Our team is here to guide you from selection to handover.</p>
				<dl class="info">
					<div><dt>Write</dt><dd><a href="mailto:<?php echo esc_attr( qw_email() ); ?>"><?php echo esc_html( qw_email() ); ?></a></dd></div>
					<div><dt>Visit</dt><dd><?php echo esc_html( qw_default( 'visit' ) ); ?></dd></div>
					<div><dt>Website</dt><dd><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo esc_html( qw_default( 'website' ) ); ?></a></dd></div>
					<div><dt>Delivery</dt><dd><?php echo esc_html( qw_default( 'delivery' ) ); ?></dd></div>
					<?php if ( get_theme_mod( 'qw_phone' ) ) : ?>
						<div><dt>Call</dt><dd><a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', get_theme_mod( 'qw_phone' ) ) ); ?>"><?php echo esc_html( get_theme_mod( 'qw_phone' ) ); ?></a></dd></div>
					<?php endif; ?>
				</dl>
			</div>
			<div class="media arch" style="aspect-ratio:4/5"><?php echo qw_img( 'qinwan-palm-shadow-wall', 'Palm frond shadows falling across a warm plaster wall at Qinwan', qw_page_data( 'hero_sizes' ), true, '50% 25%' ); // phpcs:ignore ?></div>
		</div>
	</section>

	<section class="section" id="reserve" aria-labelledby="reserve-title">
		<div class="wrap contact-grid">
			<div class="reveal">
				<span class="eyebrow eyebrow--rule">Reserve now</span>
				<h2 class="title">Select your home.<em>Secure your place.</em></h2>
				<ol class="steps">
					<li><div><b>Select your home</b><span>Studio, 1, 2 or 3 bedrooms, or the penthouse — 50 to 130 m².</span></div></li>
					<li><div><b>Secure your place</b><span>Our team confirms availability and walks you through a clear, milestone-based payment plan.</span></div></li>
					<li><div><b>Begin your legacy</b><span>We guide you from selection to handover, with delivery planned for 2030.</span></div></li>
				</ol>
				<div class="media ratio-land" style="margin-top:44px"><?php echo qw_img( 'qinwan-family-living-room', 'Three generations of a family sharing coffee and dates in a Qinwan living room', '(min-width:1080px) 40vw, 100vw' ); // phpcs:ignore ?></div>
			</div>

			<form class="form" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post" aria-labelledby="form-title">
				<span class="eyebrow">Enquiry &amp; reservation</span>
				<h2 id="form-title">Speak with our team</h2>
				<p class="small">We reply within one working day. Fields marked * are required.</p>
				<?php if ( $sent ) : ?>
					<p class="alert" role="status">Thank you — your enquiry has reached the Qinwan team. We will be in touch shortly.</p>
				<?php elseif ( $err ) : ?>
					<p class="alert alert--err" role="alert"><?php echo 'expired' === $err ? 'The form expired. Please send it again.' : 'Please add your name, a valid e-mail and your consent.'; ?></p>
				<?php endif; ?>
				<input type="hidden" name="action" value="qw_enquiry">
				<?php wp_nonce_field( 'qw_enquiry', 'qw_nonce' ); ?>
				<div class="hp" aria-hidden="true"><label>Website <input type="text" name="website_url" tabindex="-1" autocomplete="off"></label></div>
				<div class="form-grid">
					<div class="field"><label for="f-name">Full name *</label><input id="f-name" name="name" type="text" autocomplete="name" required></div>
					<div class="field"><label for="f-email">E-mail *</label><input id="f-email" name="email" type="email" autocomplete="email" required></div>
					<div class="field"><label for="f-phone">Phone / WhatsApp</label><input id="f-phone" name="phone" type="tel" autocomplete="tel" inputmode="tel"></div>
					<div class="field"><label for="f-country">Country of residence</label><input id="f-country" name="country" type="text" autocomplete="country-name"></div>
					<div class="field full"><label for="f-res">Residence of interest</label>
						<select id="f-res" name="residence">
							<option value="">Choose a residence</option>
							<?php foreach ( qw_residence_options() as $o ) : ?>
								<option<?php selected( $want, $o ); ?>><?php echo esc_html( $o ); ?></option>
							<?php endforeach; ?>
						</select>
					</div>
					<div class="field full"><label for="f-msg">Message</label><textarea id="f-msg" name="message" rows="4"></textarea></div>
					<label class="check full"><input type="checkbox" name="consent" value="1" required> I agree to be contacted by the Qinwan team about my enquiry.</label>
					<div class="full"><button class="btn" type="submit" style="width:100%;cursor:pointer">Send enquiry</button></div>
				</div>
			</form>
		</div>
	</section>

</main>
<?php
get_footer();
