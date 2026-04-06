<?php
/**
 * Carbon Fields integration and theme data registration.
 *
 * @package EconomyPost
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'after_setup_theme', 'economypost_boot_carbon_fields', 5 );
add_action( 'carbon_fields_register_fields', 'economypost_register_carbon_fields' );

/**
 * Boot Carbon Fields when available.
 */
function economypost_boot_carbon_fields(): void {
	$autoload = get_template_directory() . '/vendor/autoload.php';

	if ( file_exists( $autoload ) ) {
		require_once $autoload;
	}

	if ( class_exists( '\Carbon_Fields\Carbon_Fields' ) ) {
		\Carbon_Fields\Carbon_Fields::boot();
	}
}

/**
 * Register Carbon Fields containers.
 */
function economypost_register_carbon_fields(): void {
	if ( ! class_exists( '\Carbon_Fields\Container' ) || ! class_exists( '\Carbon_Fields\Field' ) ) {
		return;
	}

	\Carbon_Fields\Container::make( 'theme_options', __( 'Theme Settings', 'economypost' ) )
		->add_fields(
			array(
				\Carbon_Fields\Field::make( 'image', 'economypost_default_fallback_image', __( 'Default Fallback Image', 'economypost' ) )
					->set_value_type( 'id' )
					->set_help_text( __( 'Used when a post has no featured image or when an image fails to load.', 'economypost' ) ),
				\Carbon_Fields\Field::make( 'text', 'economypost_contact_email', __( 'Contact Email', 'economypost' ) ),
				\Carbon_Fields\Field::make( 'textarea', 'economypost_footer_note', __( 'Footer Note', 'economypost' ) ),
			)
		);
}
