<?php
/**
 * Theme bootstrap.
 *
 * @package EconomyPost
 */

$economypost_includes = array(
	'/inc/theme.php',
	'/inc/assets.php',
	'/inc/category-templates.php',
	'/inc/homepage.php',
	'/inc/theme-settings.php',
	'/inc/carbon-fields.php',
);

foreach ( $economypost_includes as $economypost_file ) {
	$economypost_path = get_template_directory() . $economypost_file;

	if ( file_exists( $economypost_path ) ) {
		require_once $economypost_path;
	}
}
