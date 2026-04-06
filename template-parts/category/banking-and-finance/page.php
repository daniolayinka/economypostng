<?php
/**
 * Banking and Finance landing page scaffold.
 *
 * @package EconomyPost
 */
?>

<main class="content-frame">
	<div class="page-shell scaffold-shell">
		<section class="scaffold-surface scaffold-hero">
			<div data-aos="fade-up">
				<p class="eyebrow" style="color: var(--color-primary);"><span class="material-symbols-outlined" aria-hidden="true">account_balance</span><?php esc_html_e( 'Banking and Finance Category Page', 'economypost' ); ?></p>
				<h1 class="scaffold-hero__title"><?php the_title(); ?></h1>
				<p class="scaffold-hero__summary"><?php esc_html_e( 'Unique landing-page scaffold for Banking and Finance. Keep this separate so its design can evolve independently.', 'economypost' ); ?></p>
			</div>
			<aside class="scaffold-panel" data-aos="fade-left">
				<div><strong><?php esc_html_e( 'Folder', 'economypost' ); ?>:</strong> template-parts/category/banking-and-finance</div>
				<div><strong><?php esc_html_e( 'Page File', 'economypost' ); ?>:</strong> page.php</div>
				<div><strong><?php esc_html_e( 'Use', 'economypost' ); ?>:</strong> <?php esc_html_e( 'Banking and Finance landing page design only.', 'economypost' ); ?></div>
			</aside>
		</section>
		<section class="scaffold-grid">
			<article class="scaffold-card"><p class="scaffold-card__kicker"><?php esc_html_e( 'Lead', 'economypost' ); ?></p><h2 class="scaffold-card__title"><?php esc_html_e( 'Rates and banking lead', 'economypost' ); ?></h2><p class="scaffold-card__copy"><?php esc_html_e( 'Main interest rate, FX, lending, or banking story block.', 'economypost' ); ?></p></article>
			<article class="scaffold-card"><p class="scaffold-card__kicker"><?php esc_html_e( 'Stories', 'economypost' ); ?></p><h2 class="scaffold-card__title"><?php esc_html_e( 'Banking modules', 'economypost' ); ?></h2><p class="scaffold-card__copy"><?php esc_html_e( 'Use for banks, capital markets, insurance, and finance sections.', 'economypost' ); ?></p></article>
			<article class="scaffold-card"><p class="scaffold-card__kicker"><?php esc_html_e( 'Data', 'economypost' ); ?></p><h2 class="scaffold-card__title"><?php esc_html_e( 'Rates and market rail', 'economypost' ); ?></h2><p class="scaffold-card__copy"><?php esc_html_e( 'Useful for indicators, bond yields, and exchange-rate widgets.', 'economypost' ); ?></p></article>
		</section>
		<?php if ( trim( (string) get_the_content() ) ) : ?><section class="scaffold-surface scaffold-page-content prose"><?php the_content(); ?></section><?php endif; ?>
	</div>
</main>

