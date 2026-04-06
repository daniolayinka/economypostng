<?php
/**
 * Big Investigations landing page scaffold.
 *
 * @package EconomyPost
 */
?>

<main class="content-frame">
	<div class="page-shell scaffold-shell">
		<section class="scaffold-surface scaffold-hero">
			<div data-aos="fade-up">
				<p class="eyebrow" style="color: var(--color-primary);"><span class="material-symbols-outlined" aria-hidden="true">policy_alert</span><?php esc_html_e( 'Big Investigations Category Page', 'economypost' ); ?></p>
				<h1 class="scaffold-hero__title"><?php the_title(); ?></h1>
				<p class="scaffold-hero__summary"><?php esc_html_e( 'Unique landing-page scaffold for Big Investigations with its own dedicated file structure.', 'economypost' ); ?></p>
			</div>
			<aside class="scaffold-panel" data-aos="fade-left">
				<div><strong><?php esc_html_e( 'Folder', 'economypost' ); ?>:</strong> template-parts/category/big-investigations</div>
				<div><strong><?php esc_html_e( 'Page File', 'economypost' ); ?>:</strong> page.php</div>
				<div><strong><?php esc_html_e( 'Use', 'economypost' ); ?>:</strong> <?php esc_html_e( 'Long-form investigations landing page design only.', 'economypost' ); ?></div>
			</aside>
		</section>
		<section class="scaffold-grid">
			<article class="scaffold-card"><p class="scaffold-card__kicker"><?php esc_html_e( 'Lead', 'economypost' ); ?></p><h2 class="scaffold-card__title"><?php esc_html_e( 'Signature investigation hero', 'economypost' ); ?></h2><p class="scaffold-card__copy"><?php esc_html_e( 'Use for your flagship investigation treatment.', 'economypost' ); ?></p></article>
			<article class="scaffold-card"><p class="scaffold-card__kicker"><?php esc_html_e( 'Stories', 'economypost' ); ?></p><h2 class="scaffold-card__title"><?php esc_html_e( 'Deep-dive modules', 'economypost' ); ?></h2><p class="scaffold-card__copy"><?php esc_html_e( 'Ideal for chapters, series entries, or special package cards.', 'economypost' ); ?></p></article>
			<article class="scaffold-card"><p class="scaffold-card__kicker"><?php esc_html_e( 'Context', 'economypost' ); ?></p><h2 class="scaffold-card__title"><?php esc_html_e( 'Supporting material', 'economypost' ); ?></h2><p class="scaffold-card__copy"><?php esc_html_e( 'Documents, timelines, or methodology blocks fit here.', 'economypost' ); ?></p></article>
		</section>
		<?php if ( trim( (string) get_the_content() ) ) : ?><section class="scaffold-surface scaffold-page-content prose"><?php the_content(); ?></section><?php endif; ?>
	</div>
</main>

