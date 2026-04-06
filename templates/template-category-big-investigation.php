<?php
/**
 * Template Name: Big Investigation Category Page
 * Template Post Type: page
 *
 * @package EconomyPost
 */

get_header();
while ( have_posts() ) :
	the_post();
	get_template_part( 'template-parts/category/big-investigations/page' );
endwhile;
get_footer();
