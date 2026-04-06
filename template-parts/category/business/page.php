<?php
/**
 * Business landing page scaffold.
 *
 * @package EconomyPost
 */
?>

<main class="content-frame">
	<div class="page-shell scaffold-shell">
		<section class="scaffold-surface scaffold-hero">
			<div data-aos="fade-up">
				<p class="eyebrow" style="color: var(--color-primary);">
					<span class="material-symbols-outlined" aria-hidden="true">business_center</span>
					<?php esc_html_e( 'Business Category Page', 'economypost' ); ?>
				</p>
				<h1 class="scaffold-hero__title"><?php the_title(); ?></h1>
				<p class="scaffold-hero__summary"><?php esc_html_e( 'Unique landing-page scaffold for the Business section. Replace each block with the final Business page design later.', 'economypost' ); ?></p>
			</div>
			<aside class="scaffold-panel" data-aos="fade-left">
				<div><strong><?php esc_html_e( 'Folder', 'economypost' ); ?>:</strong> template-parts/category/business</div>
				<div><strong><?php esc_html_e( 'Page File', 'economypost' ); ?>:</strong> page.php</div>
				<div><strong><?php esc_html_e( 'Use', 'economypost' ); ?>:</strong> <?php esc_html_e( 'Business landing page design only.', 'economypost' ); ?></div>
			</aside>
		</section>

		<section class="scaffold-grid">
			<article class="scaffold-card"><p class="scaffold-card__kicker"><?php esc_html_e( 'Hero', 'economypost' ); ?></p><h2 class="scaffold-card__title"><?php esc_html_e( 'Business lead story', 'economypost' ); ?></h2><p class="scaffold-card__copy"><?php esc_html_e( 'Top business headline, image, or featured market story.', 'economypost' ); ?></p></article>
			<article class="scaffold-card"><p class="scaffold-card__kicker"><?php esc_html_e( 'Grid', 'economypost' ); ?></p><h2 class="scaffold-card__title"><?php esc_html_e( 'Sector blocks', 'economypost' ); ?></h2><p class="scaffold-card__copy"><?php esc_html_e( 'Manufacturing, trade, SMEs, corporate actions, and related modules.', 'economypost' ); ?></p></article>
			<article class="scaffold-card"><p class="scaffold-card__kicker"><?php esc_html_e( 'Rail', 'economypost' ); ?></p><h2 class="scaffold-card__title"><?php esc_html_e( 'Business indicators', 'economypost' ); ?></h2><p class="scaffold-card__copy"><?php esc_html_e( 'Quick stats, tickers, or supporting context.', 'economypost' ); ?></p></article>
		</section>

		<?php if ( trim( (string) get_the_content() ) ) : ?>
			<section class="scaffold-surface scaffold-page-content prose"><?php the_content(); ?></section>
		<?php endif; ?>
	</div>
</main>

