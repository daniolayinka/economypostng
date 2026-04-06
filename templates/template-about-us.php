<?php
/**
 * Template Name: About Us
 * Template Post Type: page
 *
 * @package EconomyPost
 */

get_header();
get_template_part(
	'template-parts/scaffolds/static-page',
	null,
	array(
		'eyebrow'      => __( 'About Page', 'economypost' ),
		'summary'      => __( 'Scaffold for the About Us page. Ideal for mission, newsroom values, team story, and institutional credibility.', 'economypost' ),
		'module_one'   => __( 'Mission and positioning', 'economypost' ),
		'module_two'   => __( 'Team or newsroom story', 'economypost' ),
		'module_three' => __( 'Trust signals and CTA', 'economypost' ),
	)
);
get_footer();

