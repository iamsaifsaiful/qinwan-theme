<?php
/**
 * Closing call to action – brochure page 44.
 *
 * @package qinwan
 */

defined( 'ABSPATH' ) || exit;
?>
<section class="closing" aria-labelledby="closing-title">
	<div class="media"><?php echo qw_img( 'qinwan-palm-shadow-wall', 'Palm frond shadows on a warm plaster wall at Qinwan', '100vw', false, '50% 30%' ); // phpcs:ignore ?></div>
	<div class="wrap closing-copy">
		<img class="mark" src="<?php echo esc_url( qw_asset( 'img/qinwan-mark-white.webp' ) ); ?>" width="337" height="400" alt="" loading="lazy">
		<span class="eyebrow">Select your home · Secure your place · Begin your legacy</span>
		<h2 class="title" id="closing-title">Your Place in Madinah<em>Is Closer Than You Think.</em></h2>
		<p>Choose the residence that speaks to you. Explore a clear payment plan. Take the first step toward making Madinah part of your family’s future. Our team is here to guide you from selection to handover.</p>
		<div class="actions">
			<a class="btn" href="<?php echo esc_url( qw_reserve_url() ); ?>">Reserve Now</a>
			<a class="btn btn--light" href="<?php echo esc_url( qw_brochure_url() ); ?>" target="_blank" rel="noopener">Download Brochure</a>
		</div>
	</div>
</section>
