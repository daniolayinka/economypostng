<?php
/**
 * Asset loading.
 *
 * @package EconomyPost
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'wp_enqueue_scripts', 'economypost_enqueue_assets' );

/**
 * Enqueue theme assets.
 */
function economypost_enqueue_assets(): void {
	$theme      = wp_get_theme();
	$theme_uri  = get_template_directory_uri();
	$theme_path = get_template_directory();

	wp_enqueue_style( 'economypost-theme', get_stylesheet_uri(), array(), $theme->get( 'Version' ) );
	wp_enqueue_style(
		'economypost-fonts',
		'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Newsreader:opsz,wght@6..72,400;6..72,500;6..72,600;6..72,700;6..72,800&family=Public+Sans:wght@400;500;600;700;800&family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,500,0,0&display=swap',
		array(),
		null
	);

	$manifest_path = $theme_path . '/dist/.vite/manifest.json';

	if ( ! file_exists( $manifest_path ) ) {
		return;
	}

	$manifest = json_decode( (string) file_get_contents( $manifest_path ), true );

	if ( ! is_array( $manifest ) || empty( $manifest['assets/js/app.js'] ) ) {
		return;
	}

	$entry = $manifest['assets/js/app.js'];

	if ( ! empty( $entry['css'] ) && is_array( $entry['css'] ) ) {
		foreach ( $entry['css'] as $index => $css_file ) {
			$asset_path = $theme_path . '/dist/' . $css_file;
			$version    = file_exists( $asset_path ) ? (string) filemtime( $asset_path ) : $theme->get( 'Version' );

			wp_enqueue_style(
				'economypost-app-' . $index,
				$theme_uri . '/dist/' . $css_file,
				array( 'economypost-theme' ),
				$version
			);
		}
	}

	if ( empty( $entry['file'] ) ) {
		return;
	}

	$script_path = $theme_path . '/dist/' . $entry['file'];
	$script_ver  = file_exists( $script_path ) ? (string) filemtime( $script_path ) : $theme->get( 'Version' );

	wp_enqueue_script(
		'economypost-app',
		$theme_uri . '/dist/' . $entry['file'],
		array(),
		$script_ver,
		true
	);
}
