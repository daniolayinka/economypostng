<?php
/**
 * Template Name: Editorial Policy
 * Template Post Type: page
 *
 * @package EconomyPost
 */

get_header();
get_template_part(
	'template-parts/scaffolds/static-page',
	null,
	array(
		'eyebrow'      => __( 'Editorial Policy', 'economypost' ),
		'summary'      => __( 'Scaffold for editorial standards, corrections, sourcing rules, and newsroom methodology.', 'economypost' ),
		'module_one'   => __( 'Editorial principles', 'economypost' ),
		'module_two'   => __( 'Corrections and sourcing', 'economypost' ),
		'module_three' => __( 'Standards references or contact route', 'economypost' ),
	)
);
get_footer();

