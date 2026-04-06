<?php
/**
 * Government and Policy landing page scaffold.
 *
 * @package EconomyPost
 */
?>

<main class="content-frame">
	<div class="page-shell scaffold-shell">
		<section class="scaffold-surface scaffold-hero">
			<div data-aos="fade-up">
				<p class="eyebrow" style="color: var(--color-primary);"><span class="material-symbols-outlined" aria-hidden="true">account_balance_wallet</span><?php esc_html_e( 'Government and Policy Category Page', 'economypost' ); ?></p>
				<h1 class="scaffold-hero__title"><?php the_title(); ?></h1>
				<p class="scaffold-hero__summary"><?php esc_html_e( 'Unique landing-page scaffold for Government and Policy with its own dedicated files.', 'economypost' ); ?></p>
			</div>
			<aside class="scaffold-panel" data-aos="fade-left">
				<div><strong><?php esc_html_e( 'Folder', 'economypost' ); ?>:</strong> template-parts/category/government-and-policy</div>
				<div><strong><?php esc_html_e( 'Page File', 'economypost' ); ?>:</strong> page.php</div>
				<div><strong><?php esc_html_e( 'Use', 'economypost' ); ?>:</strong> <?php esc_html_e( 'Government and Policy landing page design only.', 'economypost' ); ?></div>
			</aside>
		</section>
		<section class="scaffold-grid">
			<article class="scaffold-card"><p class="scaffold-card__kicker"><?php esc_html_e( 'Lead', 'economypost' ); ?></p><h2 class="scaffold-card__title"><?php esc_html_e( 'Policy headline and budget watch', 'economypost' ); ?></h2><p class="scaffold-card__copy"><?php esc_html_e( 'Use for the dominant governance or policy module.', 'economypost' ); ?></p></article>
			<article class="scaffold-card"><p class="scaffold-card__kicker"><?php esc_html_e( 'Coverage', 'economypost' ); ?></p><h2 class="scaffold-card__title"><?php esc_html_e( 'Agencies and reforms', 'economypost' ); ?></h2><p class="scaffold-card__copy"><?php esc_html_e( 'Space for ministries, reforms, and policy analysis blocks.', 'economypost' ); ?></p></article>
			<article class="scaffold-card"><p class="scaffold-card__kicker"><?php esc_html_e( 'Rail', 'economypost' ); ?></p><h2 class="scaffold-card__title"><?php esc_html_e( 'Legislation and data rail', 'economypost' ); ?></h2><p class="scaffold-card__copy"><?php esc_html_e( 'Reserve for policy snapshots, bill trackers, and contextual data.', 'economypost' ); ?></p></article>
		</section>
		<?php if ( trim( (string) get_the_content() ) ) : ?><section class="scaffold-surface scaffold-page-content prose"><?php the_content(); ?></section><?php endif; ?>
	</div>
</main>

