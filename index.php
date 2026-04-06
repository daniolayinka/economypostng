<?php
/**
 * Main template file.
 *
 * @package EconomyPost
 */

get_header();
?>

<main>
	<?php if ( have_posts() ) : ?>
		<?php the_post(); ?>
		<section class="hero-investigation">
			<div class="hero-investigation__grid">
				<div data-aos="fade-up">
					<p class="eyebrow">
						<span class="material-symbols-outlined" aria-hidden="true">monitoring</span>
						<?php esc_html_e( 'Lead Investigation', 'economypost' ); ?>
					</p>
					<h1 class="hero-title">
						<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
					</h1>
					<div class="hero-summary">
						<?php the_excerpt(); ?>
					</div>
				</div>

				<aside class="hero-meta" data-aos="fade-left">
					<div>
						<strong><?php esc_html_e( 'Published', 'economypost' ); ?></strong>
						<span><?php echo esc_html( get_the_date() ); ?></span>
					</div>
					<div>
						<strong><?php esc_html_e( 'Desk', 'economypost' ); ?></strong>
						<span><?php echo esc_html( get_post_type_object( get_post_type() )->labels->singular_name ?? get_post_type() ); ?></span>
					</div>
					<div>
						<strong><?php esc_html_e( 'Read Time', 'economypost' ); ?></strong>
						<span><?php esc_html_e( 'Long Form', 'economypost' ); ?></span>
					</div>
				</aside>
			</div>
		</section>

		<section class="content-frame">
			<div class="page-shell">
				<header class="section-heading">
					<div>
						<p class="eyebrow" style="color: var(--color-primary);">
							<span class="material-symbols-outlined" aria-hidden="true">newspaper</span>
							<?php esc_html_e( 'Latest Coverage', 'economypost' ); ?>
						</p>
						<h2 class="section-heading__title"><?php esc_html_e( 'Structured reporting for a volatile economy.', 'economypost' ); ?></h2>
					</div>
					<p class="section-heading__copy">
						<?php esc_html_e( 'A sharp, high-contrast reading environment for investigations, policy analysis, and live market signals.', 'economypost' ); ?>
					</p>
				</header>

				<div class="stories-grid">
					<div class="stories-list">
						<?php
						while ( have_posts() ) :
							the_post();
							?>
							<article
								id="post-<?php the_ID(); ?>"
								<?php post_class( 'story-card' ); ?>
								data-aos="fade-up"
							>
								<div class="story-card__meta">
									<span><?php echo esc_html( get_the_date( 'M d, Y' ) ); ?></span>
									<span><?php echo esc_html( get_post_type() ); ?></span>
								</div>
								<h3 class="story-card__title">
									<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
								</h3>
								<div class="story-card__excerpt prose">
									<?php the_excerpt(); ?>
								</div>
							</article>
							<?php
						endwhile;
						?>
					</div>

					<aside class="data-rail" data-aos="fade-left">
						<h2 class="data-rail__title"><?php esc_html_e( 'Signals', 'economypost' ); ?></h2>
						<div class="data-point">
							<span class="data-point__label"><?php esc_html_e( 'Inflation', 'economypost' ); ?></span>
							<span class="data-point__value">CPI</span>
							<span class="data-point__delta"><?php esc_html_e( 'Use Carbon Fields or a widget here', 'economypost' ); ?></span>
						</div>
						<div class="data-point">
							<span class="data-point__label"><?php esc_html_e( 'Markets', 'economypost' ); ?></span>
							<span class="data-point__value">NGX</span>
							<span class="data-point__delta"><?php esc_html_e( 'Designed for a live ticker or API-fed stats', 'economypost' ); ?></span>
						</div>
						<div class="data-point">
							<span class="data-point__label"><?php esc_html_e( 'Policy', 'economypost' ); ?></span>
							<span class="data-point__value">CBN</span>
							<span class="data-point__delta"><?php esc_html_e( 'Use this rail for fast context and indicators', 'economypost' ); ?></span>
						</div>
					</aside>
				</div>
			</div>
		</section>
	<?php else : ?>
		<section class="content-frame">
			<div class="page-shell empty-state">
				<p class="eyebrow" style="color: var(--color-primary);">
					<span class="material-symbols-outlined" aria-hidden="true">menu_book</span>
					<?php esc_html_e( 'Editorial System Ready', 'economypost' ); ?>
				</p>
				<h1 class="empty-state__title"><?php esc_html_e( 'The framework is in place for your newsroom build.', 'economypost' ); ?></h1>
				<p class="empty-state__copy">
					<?php esc_html_e( 'Create the first stories, connect Carbon Fields, and start shaping the custom homepage, investigations, and data sections.', 'economypost' ); ?>
				</p>
			</div>
		</section>
	<?php endif; ?>
</main>

<?php
get_footer();
