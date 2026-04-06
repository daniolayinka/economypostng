<?php
/**
 * Default category archive scaffold.
 *
 * @package EconomyPost
 */

get_header();
?>
<main class="content-frame">
	<div class="page-shell archive-shell">
		<section class="archive-header">
			<div data-aos="fade-up">
				<p class="eyebrow" style="color: var(--color-primary);"><span class="material-symbols-outlined" aria-hidden="true">folder</span><?php esc_html_e( 'Category Archive', 'economypost' ); ?></p>
				<h1 class="archive-title"><?php single_cat_title(); ?></h1>
				<p class="archive-description"><?php esc_html_e( 'Fallback archive scaffold for categories without a dedicated archive file.', 'economypost' ); ?></p>
			</div>
			<aside class="scaffold-panel" data-aos="fade-left">
				<div><strong><?php esc_html_e( 'Folder', 'economypost' ); ?>:</strong> template-parts/category/default</div>
				<div><strong><?php esc_html_e( 'Archive File', 'economypost' ); ?>:</strong> archive.php</div>
				<div><strong><?php esc_html_e( 'Later Wiring', 'economypost' ); ?>:</strong> <?php esc_html_e( 'Replace once this category gets its own custom design.', 'economypost' ); ?></div>
			</aside>
		</section>
		<section class="archive-posts">
			<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
				<article class="story-card" data-aos="fade-up">
					<div class="story-card__meta"><span><?php echo esc_html( get_the_date( 'M d, Y' ) ); ?></span><span><?php single_cat_title(); ?></span></div>
					<h2 class="story-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
					<div class="story-card__excerpt prose"><?php the_excerpt(); ?></div>
				</article>
			<?php endwhile; else : ?><div class="archive-note"><?php esc_html_e( 'No posts yet. This default archive scaffold is ready for later customization.', 'economypost' ); ?></div><?php endif; ?>
		</section>
	</div>
</main>
<?php
get_footer();

