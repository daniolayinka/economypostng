<?php
/**
 * Theme setup.
 *
 * @package EconomyPost
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'after_setup_theme', 'economypost_setup_theme' );
add_filter( 'nav_menu_link_attributes', 'economypost_nav_menu_link_attributes', 10, 4 );
add_filter( 'nav_menu_submenu_css_class', 'economypost_nav_menu_submenu_css_class', 10, 3 );

/**
 * Register theme supports and navigation.
 */
function economypost_setup_theme(): void {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );

	register_nav_menus(
		array(
			'top_nav' => __( 'Top Navigation', 'economypost' ),
			'primary' => __( 'Main Navigation', 'economypost' ),
		)
	);
}

/**
 * Return Tailwind classes for the top navigation list.
 *
 * @return string
 */
function economypost_get_top_nav_menu_class(): string {
	return 'flex flex-wrap items-center gap-x-6 gap-y-3 [&>li]:relative [&>li]:shrink-0 [&>li>a]:font-label [&>li>a]:text-[0.76rem] [&>li>a]:font-medium [&>li>a]:uppercase [&>li>a]:tracking-[0.16em] [&>li>a]:text-white/85 [&>li>a]:transition-colors [&>li>a]:duration-200 [&>li>a:hover]:text-white [&>li>a:focus-visible]:text-white';
}

/**
 * Return Tailwind classes for the main navigation list.
 *
 * @return string
 */
function economypost_get_main_nav_menu_class(): string {
	return 'flex min-w-max items-center justify-end gap-x-4 gap-y-3 [&>li]:group [&>li]:relative [&>li]:shrink-0 [&>li>a]:inline-flex [&>li>a]:items-center [&>li>a]:gap-1 [&>li>a]:border-b-2 [&>li>a]:border-transparent [&>li>a]:pb-1 [&>li>a]:pt-1 [&>li>a]:font-boby [&>li>a]:text-sm [&>li>a]:font-bold [&>li>a]:uppercase [&>li>a]:tracking-normal [&>li>a]:text-on-surface [&>li>a]:transition-colors [&>li>a]:duration-200 [&>li.current-menu-item>a]:border-primary [&>li.current-menu-item>a]:text-primary [&>li.current-menu-ancestor>a]:border-primary [&>li.current-menu-ancestor>a]:text-primary [&>li>a:hover]:border-primary [&>li>a:hover]:text-primary [&>li>a:focus-visible]:border-primary [&>li>a:focus-visible]:text-primary';
}

/**
 * Resolve the first matching fallback page URL by path.
 *
 * @param array<int, string> $economypost_paths Candidate page paths.
 * @param string             $economypost_fallback Fallback URL.
 * @return string
 */
function economypost_get_fallback_page_url( array $economypost_paths, string $economypost_fallback = '' ): string {
	foreach ( $economypost_paths as $economypost_path ) {
		$economypost_page = get_page_by_path( $economypost_path );

		if ( $economypost_page instanceof WP_Post ) {
			return (string) get_permalink( $economypost_page );
		}
	}

	return $economypost_fallback ? $economypost_fallback : home_url( '/' );
}

/**
 * Render a minimal fallback top navigation menu.
 */
function economypost_top_nav_menu_fallback(): void {
	$economypost_items = array(
		array(
			'label' => __( 'About Us', 'economypost' ),
			'url'   => economypost_get_fallback_page_url( array( 'about-us', 'about' ) ),
		),
		array(
			'label' => __( 'Contact Us', 'economypost' ),
			'url'   => economypost_get_fallback_page_url( array( 'contact-page', 'contact-us', 'contact' ) ),
		),
		array(
			'label' => __( 'Privacy Policy', 'economypost' ),
			'url'   => economypost_get_fallback_page_url( array( 'privacy-policy' ) ),
		),
		array(
			'label' => __( 'Terms and Conditions', 'economypost' ),
			'url'   => economypost_get_fallback_page_url( array( 'terms-and-conditions', 'terms' ) ),
		),
	);
	?>
	<ul class="<?php echo esc_attr( economypost_get_top_nav_menu_class() ); ?>">
		<?php foreach ( $economypost_items as $economypost_item ) : ?>
			<li>
				<a href="<?php echo esc_url( $economypost_item['url'] ); ?>"><?php echo esc_html( $economypost_item['label'] ); ?></a>
			</li>
		<?php endforeach; ?>
	</ul>
	<?php
}

/**
 * Render a minimal fallback primary menu.
 */
function economypost_primary_menu_fallback(): void {
	$economypost_items = array(
		array(
			'label' => __( 'Home', 'economypost' ),
			'url'   => home_url( '/' ),
		),
		array(
			'label' => __( 'Business', 'economypost' ),
			'url'   => economypost_get_fallback_page_url( array( 'business' ), '#' ),
		),
		array(
			'label' => __( 'Big Investigations', 'economypost' ),
			'url'   => economypost_get_fallback_page_url( array( 'big-investigations', 'big-investigation' ), '#' ),
		),
		array(
			'label' => __( 'Education', 'economypost' ),
			'url'   => economypost_get_fallback_page_url( array( 'education' ), '#' ),
		),
		array(
			'label' => __( 'Environment', 'economypost' ),
			'url'   => economypost_get_fallback_page_url( array( 'environment' ), '#' ),
		),
		array(
			'label' => __( 'Political Economy', 'economypost' ),
			'url'   => economypost_get_fallback_page_url( array( 'political-economy' ), '#' ),
		),
		array(
			'label' => __( 'Government Business', 'economypost' ),
			'url'   => economypost_get_fallback_page_url( array( 'government-business' ), '#' ),
		),
	);
	?>
	<ul class="<?php echo esc_attr( economypost_get_main_nav_menu_class() ); ?>">
		<?php foreach ( $economypost_items as $economypost_item ) : ?>
			<li>
				<a href="<?php echo esc_url( $economypost_item['url'] ); ?>"><?php echo esc_html( $economypost_item['label'] ); ?></a>
			</li>
		<?php endforeach; ?>
	</ul>
	<?php
}

/**
 * Add Tailwind classes to generated nav menu links.
 *
 * @param array<string, string> $economypost_atts Menu link attributes.
 * @param WP_Post               $economypost_item Menu item.
 * @param stdClass              $economypost_args Menu args.
 * @param int                   $economypost_depth Menu depth.
 * @return array<string, string>
 */
function economypost_nav_menu_link_attributes( array $economypost_atts, WP_Post $economypost_item, stdClass $economypost_args, int $economypost_depth ): array {
	if ( 'primary' === $economypost_args->theme_location && $economypost_depth > 0 ) {
		$economypost_atts['class'] = 'block w-full px-3 py-2 font-label text-[0.78rem] font-semibold uppercase tracking-[0.14em] text-on-surface transition-colors duration-200 hover:bg-surface-container-low hover:text-primary focus-visible:bg-surface-container-low focus-visible:text-primary';
	}

	return $economypost_atts;
}

/**
 * Add Tailwind classes to primary submenus.
 *
 * @param string[] $economypost_classes Existing submenu classes.
 * @param stdClass $economypost_args Menu args.
 * @param int      $economypost_depth Menu depth.
 * @return string[]
 */
function economypost_nav_menu_submenu_css_class( array $economypost_classes, stdClass $economypost_args, int $economypost_depth ): array {
	if ( 'primary' !== $economypost_args->theme_location ) {
		return $economypost_classes;
	}

	if ( 0 === $economypost_depth ) {
		return array(
			'invisible',
			'absolute',
			'left-0',
			'top-full',
			'z-20',
			'mt-4',
			'min-w-[14rem]',
			'space-y-1',
			'border',
			'border-outline-variant/40',
			'bg-background/95',
			'p-3',
			'opacity-0',
			'shadow-[0_24px_48px_rgba(27,27,30,0.08)]',
			'backdrop-blur-xl',
			'transition-all',
			'duration-200',
			'group-hover:visible',
			'group-hover:opacity-100',
			'group-focus-within:visible',
			'group-focus-within:opacity-100',
		);
	}

	return array(
		'mt-2',
		'space-y-1',
		'border-l',
		'border-outline-variant/30',
		'pl-3',
	);
}
