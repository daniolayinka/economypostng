<?php
/**
 * Government and Policy single scaffold.
 *
 * @package EconomyPost
 */

get_header();
?>
<main class="content-frame">
	<div class="page-shell single-shell">
		<?php while ( have_posts() ) : the_post(); ?>
			<article class="single-article" data-aos="fade-up">
				<p class="eyebrow" style="color: var(--color-primary);"><span class="material-symbols-outlined" aria-hidden="true">balance</span><?php esc_html_e( 'Government and Policy Article', 'economypost' ); ?></p>
				<h1 class="single-article__title"><?php the_title(); ?></h1>
				<div class="single-article__meta"><span><?php echo esc_html( get_the_date( 'M d, Y' ) ); ?></span><span><?php esc_html_e( 'Government and Policy', 'economypost' ); ?></span><span><?php the_author(); ?></span></div>
				<div class="single-article__content prose"><?php the_content(); ?></div>
			</article>
		<?php endwhile; ?>
		<aside class="single-aside">
			<div class="scaffold-panel" data-aos="fade-left">
				<div><strong><?php esc_html_e( 'Folder', 'economypost' ); ?>:</strong> template-parts/category/government-and-policy</div>
				<div><strong><?php esc_html_e( 'Single File', 'economypost' ); ?>:</strong> single.php</div>
				<div><strong><?php esc_html_e( 'Design Scope', 'economypost' ); ?>:</strong> <?php esc_html_e( 'Government and Policy-only article layout.', 'economypost' ); ?></div>
			</div>
			<div class="archive-note" data-aos="fade-left" data-aos-delay="80"><?php esc_html_e( 'Use this later for bill trackers, policy context, key documents, and reform timelines.', 'economypost' ); ?></div>
		</aside>
	</div>
</main>
<?php
get_footer();

