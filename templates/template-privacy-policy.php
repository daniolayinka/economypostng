<?php
/**
 * Template Name: Privacy Policy
 * Template Post Type: page
 *
 * @package EconomyPost
 */

get_header();
get_template_part(
	'template-parts/scaffolds/static-page',
	null,
	array(
		'eyebrow'      => __( 'Privacy Policy', 'economypost' ),
		'summary'      => __( 'Scaffold for privacy, data use, cookies, and regulatory disclosures.', 'economypost' ),
		'module_one'   => __( 'Data collection overview', 'economypost' ),
		'module_two'   => __( 'Cookies and third parties', 'economypost' ),
		'module_three' => __( 'Compliance and contact route', 'economypost' ),
	)
);
get_footer();

