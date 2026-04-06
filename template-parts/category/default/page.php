<?php
/**
 * Default category landing page scaffold.
 *
 * @package EconomyPost
 */
?>

<main class="content-frame">
	<div class="page-shell scaffold-shell">
		<section class="scaffold-surface scaffold-hero">
			<div data-aos="fade-up">
				<p class="eyebrow" style="color: var(--color-primary);"><span class="material-symbols-outlined" aria-hidden="true">view_module</span><?php esc_html_e( 'Default Category Page', 'economypost' ); ?></p>
				<h1 class="scaffold-hero__title"><?php the_title(); ?></h1>
				<p class="scaffold-hero__summary"><?php esc_html_e( 'Generic fallback landing-page scaffold for any category that does not yet have a custom design.', 'economypost' ); ?></p>
			</div>
			<aside class="scaffold-panel" data-aos="fade-left">
				<div><strong><?php esc_html_e( 'Folder', 'economypost' ); ?>:</strong> template-parts/category/default</div>
				<div><strong><?php esc_html_e( 'Page File', 'economypost' ); ?>:</strong> page.php</div>
				<div><strong><?php esc_html_e( 'Use', 'economypost' ); ?>:</strong> <?php esc_html_e( 'Fallback category landing page.', 'economypost' ); ?></div>
			</aside>
		</section>
		<section class="scaffold-grid">
			<article class="scaffold-card"><p class="scaffold-card__kicker"><?php esc_html_e( 'Hero', 'economypost' ); ?></p><h2 class="scaffold-card__title"><?php esc_html_e( 'Default category intro', 'economypost' ); ?></h2><p class="scaffold-card__copy"><?php esc_html_e( 'Replace with a category-specific design when needed.', 'economypost' ); ?></p></article>
			<article class="scaffold-card"><p class="scaffold-card__kicker"><?php esc_html_e( 'Feed', 'economypost' ); ?></p><h2 class="scaffold-card__title"><?php esc_html_e( 'Default story block', 'economypost' ); ?></h2><p class="scaffold-card__copy"><?php esc_html_e( 'Good for generic cards or category summaries.', 'economypost' ); ?></p></article>
			<article class="scaffold-card"><p class="scaffold-card__kicker"><?php esc_html_e( 'Rail', 'economypost' ); ?></p><h2 class="scaffold-card__title"><?php esc_html_e( 'Fallback support module', 'economypost' ); ?></h2><p class="scaffold-card__copy"><?php esc_html_e( 'Reserve for a sidebar, context block, or CTA.', 'economypost' ); ?></p></article>
		</section>
		<?php if ( trim( (string) get_the_content() ) ) : ?><section class="scaffold-surface scaffold-page-content prose"><?php the_content(); ?></section><?php endif; ?>
	</div>
</main>

