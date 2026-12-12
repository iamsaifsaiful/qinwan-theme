<?php
/**
 * Default page template – used by pages added in phase 2 until they get their own design.
 *
 * @package qinwan
 */

defined( 'ABSPATH' ) || exit;
get_header();
?>
<main id="main" class="section">
	<div class="wrap wrap--narrow">
		<?php while ( have_posts() ) : the_post(); ?>
			<nav class="crumbs" aria-label="Breadcrumb"><ol><li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a></li><li aria-current="page"><?php the_title(); ?></li></ol></nav>
			<h1 class="title"><?php the_title(); ?></h1>
			<div class="entry" style="margin-top:34px"><?php the_content(); ?></div>
		<?php endwhile; ?>
	</div>
</main>
<?php
get_footer();
