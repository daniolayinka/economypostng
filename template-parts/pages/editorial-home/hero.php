<?php
/**
 * Editorial home hero.
 *
 * @package EconomyPost
 */
?>

<section class="hero-investigation">
	<div class="hero-investigation__grid">
		<div data-aos="fade-up">
			<p class="eyebrow">
				<span class="material-symbols-outlined" aria-hidden="true">campaign</span>
				<?php esc_html_e( 'Homepage Template', 'economypost' ); ?>
			</p>
			<h1 class="hero-title"><?php the_title(); ?></h1>
			<div class="hero-summary">
				<p>
					<?php esc_html_e( 'Use this template for a designed landing page. Replace this hero with your custom interface sections, data blocks, and editorial modules.', 'economypost' ); ?>
				</p>
			</div>
		</div>

		<aside class="hero-meta" data-aos="fade-left">
			<div>
				<strong><?php esc_html_e( 'Template', 'economypost' ); ?></strong>
				<span><?php esc_html_e( 'Editorial Home', 'economypost' ); ?></span>
			</div>
			<div>
				<strong><?php esc_html_e( 'Best Use', 'economypost' ); ?></strong>
				<span><?php esc_html_e( 'Designed homepage or special landing page', 'economypost' ); ?></span>
			</div>
			<div>
				<strong><?php esc_html_e( 'Build Method', 'economypost' ); ?></strong>
				<span><?php esc_html_e( 'Assemble sections from template-parts', 'economypost' ); ?></span>
			</div>
		</aside>
	</div>
</section>

