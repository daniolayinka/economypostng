<?php
/**
 * Template Name: Government and Policy Category Page
 * Template Post Type: page
 *
 * @package EconomyPost
 */

get_header();
while ( have_posts() ) :
	the_post();
	get_template_part( 'template-parts/category/government-and-policy/page' );
endwhile;
get_footer();
