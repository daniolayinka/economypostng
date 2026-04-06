<?php
/**
 * Template Name: Banking and Finance Category Page
 * Template Post Type: page
 *
 * @package EconomyPost
 */

get_header();
while ( have_posts() ) :
	the_post();
	get_template_part( 'template-parts/category/banking-and-finance/page' );
endwhile;
get_footer();
