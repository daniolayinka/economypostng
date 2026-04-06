<?php
/**
 * Theme header.
 *
 * @package EconomyPost
 */
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class( 'antialiased' ); ?>>
<?php wp_body_open(); ?>
<?php
$economypost_header_logo_id    = (int) economypost_get_theme_setting( 'header_logo_id', 0 );
$economypost_header_logo_large = $economypost_header_logo_id
	? wp_get_attachment_image(
		$economypost_header_logo_id,
		'full',
		false,
		array(
			'class' => 'h-auto max-h-8 w-auto md:max-h-12',
			'alt'   => get_bloginfo( 'name' ),
		)
	)
	: '';
$economypost_ticker_items      = array(
	array(
		'label'  => 'NGN/USD',
		'value'  => '1,540.20',
		'change' => '↓ 0.4%',
		'class'  => 'text-red-600',
	),
	array(
		'label'  => 'BRENT CRUDE',
		'value'  => '$82.14',
		'change' => '↑ 1.2%',
		'class'  => 'text-green-600',
	),
	array(
		'label'  => 'NGX INDEX',
		'value'  => '99,240.50',
		'change' => '↑ 0.1%',
		'class'  => 'text-green-600',
	),
	array(
		'label'  => 'INFLATION',
		'value'  => '33.95%',
		'change' => '↑ 1.8%',
		'class'  => 'text-red-600',
	),
	array(
		'label'  => 'MPR',
		'value'  => '26.25%',
		'change' => 'stable',
		'class'  => 'text-on-surface',
	),
);
?>

<header class="border-b border-outline-variant/15 bg-surface-container-lowest">
	<!-- Header: top utility navigation -->
	<div class="bg-[#2f2f31] text-white tracking-tighter">
		<div class="mx-auto flex w-full max-w-7xl items-center justify-between gap-4 px-4 py-3 md:px-8">
			<nav aria-label="<?php esc_attr_e( 'Top navigation', 'economypost' ); ?>" class="min-w-0">
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'top_nav',
						'container'      => false,
						'menu_class'     => economypost_get_top_nav_menu_class(),
						'depth'          => 1,
						'fallback_cb'    => 'economypost_top_nav_menu_fallback',
					)
				);
				?>
			</nav>
		</div>
	</div>

	<!-- Header: centered brand area -->
	<div class="border-b border-outline-variant/20 bg-surface-container-lowest px-4 py-2 md:px-8 md:py-4">
		<div class="mx-auto flex w-full max-w-7xl flex-col items-center justify-center gap-4 text-center">

			<a class="inline-flex items-center justify-center leading-none" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>">
				<?php if ( $economypost_header_logo_large ) : ?>
					<?php echo wp_kses_post( $economypost_header_logo_large ); ?>
				<?php else : ?>
					<span class="font-label text-xl font-black uppercase tracking-[0.16em] text-primary md:text-3xl"><?php bloginfo( 'name' ); ?></span>
				<?php endif; ?>
			</a>
			<?php if ( get_bloginfo( 'description' ) ) : ?>
				<p class="font-headline leading-none tracking-[0.1em] text-xs text-on-surface-variant md:text-lg"><?php bloginfo( 'description' ); ?></p>
			<?php endif; ?>
		</div>
	</div>

	<!-- Header: sticky main navigation and market ticker -->
	<div class="sticky top-0 z-50 border-b border-outline-variant/20 bg-background/95 shadow-[0_10px_24px_rgba(27,27,30,0.05)] backdrop-blur-xl supports-[backdrop-filter]:bg-background/88">
		<div class="border-y border-primary/70">
			<div class="mx-auto flex w-full max-w-7xl items-center gap-4 text-sm font-bold tracking-[.25em] px-4 py-2 md:px-8">
				<div class="min-w-0 flex-1 overflow-x-auto [scrollbar-width:none] [&::-webkit-scrollbar]:hidden">
					<nav aria-label="<?php esc_attr_e( 'Main navigation', 'economypost' ); ?>">
						<?php
						wp_nav_menu(
							array(
								'theme_location' => 'primary',
								'container'      => false,
								'menu_class'     => economypost_get_main_nav_menu_class(),
								'fallback_cb'    => 'economypost_primary_menu_fallback',
							)
						);
						?>
					</nav>
				</div>
			</div>
		</div>

		<!-- Feature: market ticker strip for live indicators and quick financial context -->
		<div class="glass-ticker border-b border-outline-variant/10">
			<div class="mx-auto flex w-full max-w-7xl gap-12 overflow-hidden whitespace-nowrap px-4 py-2 md:px-8">
				<?php for ( $economypost_ticker_loop = 0; $economypost_ticker_loop < 2; $economypost_ticker_loop++ ) : ?>
					<div class="flex min-w-max gap-8 animate-scroll">
						<?php foreach ( $economypost_ticker_items as $economypost_ticker_item ) : ?>
							<span class="font-label text-[11px] font-semibold uppercase tracking-[0.12em]">
								<span class="text-neutral-500"><?php echo esc_html( $economypost_ticker_item['label'] ); ?></span>
								<?php echo esc_html( $economypost_ticker_item['value'] ); ?>
								<span class="<?php echo esc_attr( $economypost_ticker_item['class'] ); ?>"><?php echo esc_html( $economypost_ticker_item['change'] ); ?></span>
							</span>
						<?php endforeach; ?>
					</div>
				<?php endfor; ?>
			</div>
		</div>
	</div>
</header>
