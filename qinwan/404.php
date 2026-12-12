<?php
/**
 * Not found.
 *
 * @package qinwan
 */

defined( 'ABSPATH' ) || exit;
get_header();
?>
<main id="main" class="section">
	<div class="wrap wrap--narrow" style="text-align:center">
		<span class="eyebrow">Page not found</span>
		<h1 class="title">This door<em>leads nowhere.</em></h1>
		<div class="actions" style="justify-content:center"><a class="btn" href="<?php echo esc_url( home_url( '/' ) ); ?>">Return home</a></div>
	</div>
</main>
<?php
get_footer();
