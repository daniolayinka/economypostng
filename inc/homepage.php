<?php
/**
 * Homepage helpers.
 *
 * @package EconomyPost
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Return the default homepage fallback image.
 */
function economypost_get_default_featured_image_url(): string {
	$economypost_native_image_id = (int) economypost_get_theme_setting( 'default_fallback_image_id', 0 );

	if ( $economypost_native_image_id > 0 ) {
		$economypost_native_image_url = wp_get_attachment_image_url( $economypost_native_image_id, 'full' );

		if ( $economypost_native_image_url ) {
			return $economypost_native_image_url;
		}
	}

	if ( function_exists( 'carbon_get_theme_option' ) ) {
		$economypost_image_id = (int) carbon_get_theme_option( 'economypost_default_fallback_image' );

		if ( $economypost_image_id > 0 ) {
			$economypost_image_url = wp_get_attachment_image_url( $economypost_image_id, 'full' );

			if ( $economypost_image_url ) {
				return $economypost_image_url;
			}
		}
	}

	return 'http://economypost.test/wp-content/uploads/2026/04/economypost-default-image.png';
}

/**
 * Return a post thumbnail URL with a theme-level fallback.
 */
function economypost_get_post_image_url( int $economypost_post_id, string $economypost_size = 'large' ): string {
	$economypost_image_url = get_the_post_thumbnail_url( $economypost_post_id, $economypost_size );

	if ( $economypost_image_url ) {
		return $economypost_image_url;
	}

	return economypost_get_default_featured_image_url();
}

/**
 * Return inline onerror JavaScript for image fallback swapping.
 */
function economypost_get_image_fallback_onerror(): string {
	return "this.onerror=null;this.src='" . esc_url_raw( economypost_get_default_featured_image_url() ) . "';";
}

/**
 * Get a concise post summary.
 */
function economypost_get_post_summary( int $economypost_post_id, int $economypost_words = 24 ): string {
	$economypost_excerpt = get_the_excerpt( $economypost_post_id );

	if ( $economypost_excerpt ) {
		return wp_trim_words( $economypost_excerpt, $economypost_words );
	}

	$economypost_post = get_post( $economypost_post_id );

	if ( ! $economypost_post instanceof WP_Post ) {
		return '';
	}

	return wp_trim_words( wp_strip_all_tags( $economypost_post->post_content ), $economypost_words );
}

/**
 * Resolve the primary category label for a post.
 */
function economypost_get_primary_category_label( int $economypost_post_id ): string {
	$economypost_categories = get_the_category( $economypost_post_id );

	if ( ! empty( $economypost_categories ) && $economypost_categories[0] instanceof WP_Term ) {
		return $economypost_categories[0]->name;
	}

	return __( 'Latest', 'economypost' );
}

/**
 * Resolve the most relevant descendant category term for a post under a parent category.
 */
function economypost_get_post_category_term_for_parent( int $economypost_post_id, int $economypost_parent_term_id ): ?WP_Term {
	$economypost_categories = get_the_category( $economypost_post_id );

	if ( empty( $economypost_categories ) ) {
		return null;
	}

	foreach ( $economypost_categories as $economypost_category ) {
		if ( ! $economypost_category instanceof WP_Term ) {
			continue;
		}

		if ( (int) $economypost_category->term_id === $economypost_parent_term_id ) {
			continue;
		}

		$economypost_ancestors = get_ancestors( $economypost_category->term_id, 'category' );

		if ( in_array( $economypost_parent_term_id, $economypost_ancestors, true ) ) {
			return $economypost_category;
		}
	}

	foreach ( $economypost_categories as $economypost_category ) {
		if ( $economypost_category instanceof WP_Term && (int) $economypost_category->term_id === $economypost_parent_term_id ) {
			return $economypost_category;
		}
	}

	return ! empty( $economypost_categories ) && $economypost_categories[0] instanceof WP_Term ? $economypost_categories[0] : null;
}

/**
 * Resolve the most relevant descendant category label for a post under a parent category.
 */
function economypost_get_post_category_label_for_parent( int $economypost_post_id, int $economypost_parent_term_id ): string {
	$economypost_term = economypost_get_post_category_term_for_parent( $economypost_post_id, $economypost_parent_term_id );

	if ( $economypost_term instanceof WP_Term ) {
		return $economypost_term->name;
	}

	return __( 'Latest', 'economypost' );
}

/**
 * Resolve a category term from candidate slugs.
 */
function economypost_get_category_by_candidate_slugs( array $economypost_slugs ): ?WP_Term {
	foreach ( $economypost_slugs as $economypost_slug ) {
		$economypost_term = get_category_by_slug( $economypost_slug );

		if ( $economypost_term instanceof WP_Term ) {
			return $economypost_term;
		}
	}

	return null;
}

/**
 * Get homepage category desk configuration.
 *
 * @return array<int, array<string, mixed>>
 */
function economypost_get_homepage_sections(): array {
	$economypost_sections = array(
		array(
			'key'    => 'business',
			'label'  => __( 'Business', 'economypost' ),
			'slugs'  => array( 'business' ),
			'icon'   => 'business_center',
			'anchor' => 'desk-business',
		),
		array(
			'key'    => 'education',
			'label'  => __( 'Education', 'economypost' ),
			'slugs'  => array( 'education' ),
			'icon'   => 'school',
			'anchor' => 'desk-education',
		),
		array(
			'key'    => 'government-business',
			'label'  => __( 'Government Business', 'economypost' ),
			'slugs'  => array( 'government-business', 'government-businesses', 'government-business-policy' ),
			'icon'   => 'account_balance',
			'anchor' => 'desk-government-business',
		),
		array(
			'key'    => 'economy',
			'label'  => __( 'Economy', 'economypost' ),
			'slugs'  => array( 'economy' ),
			'icon'   => 'monitoring',
			'anchor' => 'desk-economy',
		),
		array(
			'key'    => 'capital-market',
			'label'  => __( 'Capital Market', 'economypost' ),
			'slugs'  => array( 'capital-market', 'capital-markets' ),
			'icon'   => 'trending_up',
			'anchor' => 'desk-capital-market',
		),
		array(
			'key'    => 'oil-and-gas',
			'label'  => __( 'Oil and Gas', 'economypost' ),
			'slugs'  => array( 'oil-and-gas', 'energy', 'oil-gas' ),
			'icon'   => 'local_gas_station',
			'anchor' => 'desk-oil-and-gas',
		),
		array(
			'key'    => 'big-investigations',
			'label'  => __( 'Big Investigations', 'economypost' ),
			'slugs'  => array( 'big-investigations', 'big-investigation' ),
			'icon'   => 'policy_alert',
			'anchor' => 'desk-big-investigations',
		),
		array(
			'key'    => 'interviews',
			'label'  => __( 'Interviews', 'economypost' ),
			'slugs'  => array( 'interviews', 'interview' ),
			'icon'   => 'mic',
			'anchor' => 'desk-interviews',
		),
	);

	foreach ( $economypost_sections as &$economypost_section ) {
		$economypost_section['term'] = economypost_get_category_by_candidate_slugs( $economypost_section['slugs'] );
	}

	unset( $economypost_section );

	return $economypost_sections;
}

/**
 * Get homepage sections keyed by their internal key.
 *
 * @return array<string, array<string, mixed>>
 */
function economypost_get_homepage_sections_by_key(): array {
	$economypost_sections = economypost_get_homepage_sections();
	$economypost_keyed    = array();

	foreach ( $economypost_sections as $economypost_section ) {
		$economypost_keyed[ $economypost_section['key'] ] = $economypost_section;
	}

	return $economypost_keyed;
}

/**
 * Build a homepage query for a configured section key.
 */
function economypost_get_homepage_section_query( string $economypost_key, int $economypost_posts_per_page, array $economypost_extra_args = array() ): WP_Query {
	$economypost_sections = economypost_get_homepage_sections_by_key();
	$economypost_term     = $economypost_sections[ $economypost_key ]['term'] ?? null;

	$economypost_args = array(
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'posts_per_page'      => $economypost_posts_per_page,
		'ignore_sticky_posts' => true,
		'post__in'            => array( 0 ),
	);

	if ( $economypost_term instanceof WP_Term ) {
		unset( $economypost_args['post__in'] );
		$economypost_args['cat'] = (int) $economypost_term->term_id;
	}

	return new WP_Query( array_merge( $economypost_args, $economypost_extra_args ) );
}

/**
 * Resolve a homepage desk destination URL.
 */
function economypost_get_homepage_section_url( array $economypost_section ): string {
	if ( isset( $economypost_section['term'] ) && $economypost_section['term'] instanceof WP_Term ) {
		$economypost_term_link = get_term_link( $economypost_section['term'] );

		if ( ! is_wp_error( $economypost_term_link ) ) {
			return $economypost_term_link;
		}
	}

	return '#' . ( $economypost_section['anchor'] ?? sanitize_title( $economypost_section['key'] ?? 'desk' ) );
}
