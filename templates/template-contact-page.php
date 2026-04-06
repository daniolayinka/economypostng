<?php
/**
 * Template Name: Contact Page
 * Template Post Type: page
 *
 * @package EconomyPost
 */

get_header();
get_template_part(
	'template-parts/scaffolds/static-page',
	null,
	array(
		'eyebrow'      => __( 'Contact Page', 'economypost' ),
		'summary'      => __( 'Scaffold for contact methods, office details, newsroom channels, and public-facing forms.', 'economypost' ),
		'module_one'   => __( 'Primary contact details', 'economypost' ),
		'module_two'   => __( 'Department or newsroom contacts', 'economypost' ),
		'module_three' => __( 'Contact form or address map', 'economypost' ),
	)
);
get_footer();

