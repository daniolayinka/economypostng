<?php
/**
 * Static page scaffold.
 *
 * @package EconomyPost
 */

$economypost_args          = wp_parse_args(
	$args ?? array(),
	array(
		'eyebrow'     => __( 'Static Page', 'economypost' ),
		'summary'     => __( 'Use this scaffold to wire the final interface design for this page.', 'economypost' ),
		'module_one'  => __( 'Hero section', 'economypost' ),
		'module_two'  => __( 'Content grid', 'economypost' ),
		'module_three'=> __( 'CTA or footer block', 'economypost' ),
	)
);

while ( have_posts() ) :
	the_post();
	?>
	<main class="content-frame">
		<div class="page-shell scaffold-shell">
			<section class="scaffold-surface scaffold-hero">
				<div data-aos="fade-up">
					<p class="eyebrow" style="color: var(--color-primary);">
						<span class="material-symbols-outlined" aria-hidden="true">web</span>
						<?php echo esc_html( $economypost_args['eyebrow'] ); ?>
					</p>
					<h1 class="scaffold-hero__title"><?php the_title(); ?></h1>
					<p class="scaffold-hero__summary"><?php echo esc_html( $economypost_args['summary'] ); ?></p>
				</div>

				<aside class="scaffold-panel" data-aos="fade-left">
					<div><strong><?php esc_html_e( 'Template Type', 'economypost' ); ?>:</strong> <?php esc_html_e( 'Selectable Page Template', 'economypost' ); ?></div>
					<div><strong><?php esc_html_e( 'Use For', 'economypost' ); ?>:</strong> <?php echo esc_html( get_the_title() ); ?></div>
					<div><strong><?php esc_html_e( 'Build Later', 'economypost' ); ?>:</strong> <?php esc_html_e( 'Replace the scaffold sections with final interface modules.', 'economypost' ); ?></div>
				</aside>
			</section>

			<section class="scaffold-grid">
				<article class="scaffold-card" data-aos="fade-up">
					<p class="scaffold-card__kicker"><?php esc_html_e( 'Module', 'economypost' ); ?> 01</p>
					<h2 class="scaffold-card__title"><?php echo esc_html( $economypost_args['module_one'] ); ?></h2>
					<p class="scaffold-card__copy"><?php esc_html_e( 'Good place for the first major design block.', 'economypost' ); ?></p>
				</article>

				<article class="scaffold-card" data-aos="fade-up" data-aos-delay="80">
					<p class="scaffold-card__kicker"><?php esc_html_e( 'Module', 'economypost' ); ?> 02</p>
					<h2 class="scaffold-card__title"><?php echo esc_html( $economypost_args['module_two'] ); ?></h2>
					<p class="scaffold-card__copy"><?php esc_html_e( 'Use this area for body layout, cards, or editorial content blocks.', 'economypost' ); ?></p>
				</article>

				<article class="scaffold-card" data-aos="fade-up" data-aos-delay="160">
					<p class="scaffold-card__kicker"><?php esc_html_e( 'Module', 'economypost' ); ?> 03</p>
					<h2 class="scaffold-card__title"><?php echo esc_html( $economypost_args['module_three'] ); ?></h2>
					<p class="scaffold-card__copy"><?php esc_html_e( 'Reserve this block for forms, contact details, legal copy, or actions.', 'economypost' ); ?></p>
				</article>
			</section>

			<?php if ( trim( (string) get_the_content() ) ) : ?>
				<section class="scaffold-surface scaffold-page-content prose" data-aos="fade-up">
					<?php the_content(); ?>
				</section>
			<?php endif; ?>
		</div>
	</main>
	<?php
endwhile;

