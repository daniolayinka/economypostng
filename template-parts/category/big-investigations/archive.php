<?php
/**
 * Big Investigations archive scaffold.
 *
 * @package EconomyPost
 */

get_header();
?>
<main class="content-frame">
	<div class="page-shell archive-shell">
		<section class="archive-header">
			<div data-aos="fade-up">
				<p class="eyebrow" style="color: var(--color-primary);"><span class="material-symbols-outlined" aria-hidden="true">gavel</span><?php esc_html_e( 'Big Investigations Archive', 'economypost' ); ?></p>
				<h1 class="archive-title"><?php esc_html_e( 'Big Investigations', 'economypost' ); ?></h1>
				<p class="archive-description"><?php esc_html_e( 'Unique archive scaffold for investigative series and long-form projects.', 'economypost' ); ?></p>
			</div>
			<aside class="scaffold-panel" data-aos="fade-left">
				<div><strong><?php esc_html_e( 'Folder', 'economypost' ); ?>:</strong> template-parts/category/big-investigations</div>
				<div><strong><?php esc_html_e( 'Archive File', 'economypost' ); ?>:</strong> archive.php</div>
				<div><strong><?php esc_html_e( 'Later Wiring', 'economypost' ); ?>:</strong> <?php esc_html_e( 'Series headers, evidence blocks, and investigation-specific navigation.', 'economypost' ); ?></div>
			</aside>
		</section>
		<section class="archive-posts">
			<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
				<article class="story-card story-card--investigation" data-aos="fade-up">
					<div class="story-card__meta"><span><?php echo esc_html( get_the_date( 'M d, Y' ) ); ?></span><span><?php esc_html_e( 'Big Investigations', 'economypost' ); ?></span></div>
					<h2 class="story-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
					<div class="story-card__excerpt prose"><?php the_excerpt(); ?></div>
				</article>
			<?php endwhile; else : ?><div class="archive-note"><?php esc_html_e( 'No investigation posts yet. This archive file is ready for a dedicated investigations design.', 'economypost' ); ?></div><?php endif; ?>
		</section>
	</div>
</main>
<?php
get_footer();

