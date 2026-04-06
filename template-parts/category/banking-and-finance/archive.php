<?php
/**
 * Banking and Finance archive scaffold.
 *
 * @package EconomyPost
 */

get_header();
?>
<main class="content-frame">
	<div class="page-shell archive-shell">
		<section class="archive-header">
			<div data-aos="fade-up">
				<p class="eyebrow" style="color: var(--color-primary);"><span class="material-symbols-outlined" aria-hidden="true">monitoring</span><?php esc_html_e( 'Banking and Finance Archive', 'economypost' ); ?></p>
				<h1 class="archive-title"><?php esc_html_e( 'Banking and Finance', 'economypost' ); ?></h1>
				<p class="archive-description"><?php esc_html_e( 'Unique archive scaffold for banking, capital markets, rates, and finance coverage.', 'economypost' ); ?></p>
			</div>
			<aside class="scaffold-panel" data-aos="fade-left">
				<div><strong><?php esc_html_e( 'Folder', 'economypost' ); ?>:</strong> template-parts/category/banking-and-finance</div>
				<div><strong><?php esc_html_e( 'Archive File', 'economypost' ); ?>:</strong> archive.php</div>
				<div><strong><?php esc_html_e( 'Later Wiring', 'economypost' ); ?>:</strong> <?php esc_html_e( 'Rates strip, featured analysis, and finance-specific taxonomy filters.', 'economypost' ); ?></div>
			</aside>
		</section>
		<section class="archive-posts">
			<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
				<article class="story-card" data-aos="fade-up">
					<div class="story-card__meta"><span><?php echo esc_html( get_the_date( 'M d, Y' ) ); ?></span><span><?php esc_html_e( 'Banking and Finance', 'economypost' ); ?></span></div>
					<h2 class="story-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
					<div class="story-card__excerpt prose"><?php the_excerpt(); ?></div>
				</article>
			<?php endwhile; else : ?><div class="archive-note"><?php esc_html_e( 'No Banking and Finance posts yet. This archive file is ready for a custom design.', 'economypost' ); ?></div><?php endif; ?>
		</section>
	</div>
</main>
<?php
get_footer();

