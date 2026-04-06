<?php
/**
 * Editorial home data band.
 *
 * @package EconomyPost
 */
?>

<section class="editorial-band" data-aos="fade-up">
	<div class="editorial-band__intro">
		<p class="eyebrow" style="color: var(--color-primary);">
			<span class="material-symbols-outlined" aria-hidden="true">analytics</span>
			<?php esc_html_e( 'Section Pattern', 'economypost' ); ?>
		</p>
		<h2 class="section-heading__title"><?php esc_html_e( 'Build each interface area as its own template part.', 'economypost' ); ?></h2>
	</div>

	<div class="editorial-band__cards">
		<article class="story-card">
			<div class="story-card__meta">
				<span><?php esc_html_e( 'template-parts', 'economypost' ); ?></span>
			</div>
			<h3 class="story-card__title"><?php esc_html_e( 'hero.php', 'economypost' ); ?></h3>
			<div class="story-card__excerpt prose">
				<p><?php esc_html_e( 'Top headline area, image treatment, or intro statement.', 'economypost' ); ?></p>
			</div>
		</article>

		<article class="story-card">
			<div class="story-card__meta">
				<span><?php esc_html_e( 'template-parts', 'economypost' ); ?></span>
			</div>
			<h3 class="story-card__title"><?php esc_html_e( 'lead-grid.php', 'economypost' ); ?></h3>
			<div class="story-card__excerpt prose">
				<p><?php esc_html_e( 'Main content split, featured cards, or investigation promos.', 'economypost' ); ?></p>
			</div>
		</article>

		<article class="story-card">
			<div class="story-card__meta">
				<span><?php esc_html_e( 'template-parts', 'economypost' ); ?></span>
			</div>
			<h3 class="story-card__title"><?php esc_html_e( 'data-band.php', 'economypost' ); ?></h3>
			<div class="story-card__excerpt prose">
				<p><?php esc_html_e( 'Reusable strip for KPIs, logos, sponsor blocks, or live indicators.', 'economypost' ); ?></p>
			</div>
		</article>
	</div>
</section>

