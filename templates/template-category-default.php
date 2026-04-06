<?php
/**
 * Template Name: Category Page Default
 * Template Post Type: page
 *
 * @package EconomyPost
 */

get_header();
while ( have_posts() ) :
	the_post();
	get_template_part( 'template-parts/category/default/page' );
endwhile;
get_footer();
