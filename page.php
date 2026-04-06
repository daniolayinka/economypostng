<?php
/**
 * Default page template.
 *
 * @package EconomyPost
 */

get_header();
?>

<main class="content-frame">
	<div class="page-shell">
		<?php
		while ( have_posts() ) :
			the_post();
			?>
			<article id="post-<?php the_ID(); ?>" <?php post_class( 'editorial-page' ); ?>>
				<header class="editorial-page__header" data-aos="fade-up">
					<p class="eyebrow" style="color: var(--color-primary);">
						<span class="material-symbols-outlined" aria-hidden="true">description</span>
						<?php esc_html_e( 'Page', 'economypost' ); ?>
					</p>
					<h1 class="editorial-page__title"><?php the_title(); ?></h1>
				</header>

				<div class="editorial-page__content prose" data-aos="fade-up">
					<?php the_content(); ?>
				</div>
			</article>
			<?php
		endwhile;
		?>
	</div>
</main>

<?php
get_footer();

