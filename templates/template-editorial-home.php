<?php
/**
 * Template Name: Editorial Home
 * Template Post Type: page
 *
 * @package EconomyPost
 */

get_header();
?>

<main>
	<?php get_template_part( 'template-parts/pages/editorial-home/hero' ); ?>

	<section class="content-frame">
		<div class="page-shell editorial-stack">
			<?php get_template_part( 'template-parts/pages/editorial-home/lead-grid' ); ?>
			<?php get_template_part( 'template-parts/pages/editorial-home/data-band' ); ?>
		</div>
	</section>
</main>

<?php
get_footer();

