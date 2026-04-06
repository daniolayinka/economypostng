<?php
/**
 * Theme footer.
 *
 * @package EconomyPost
 */
?>

<footer class="footer-shell">
	<div class="footer-inner">
		<p>
			<?php
			printf(
				/* translators: %s: current year. */
				esc_html__( 'EconomyPost %s. All rights reserved.', 'economypost' ),
				esc_html( gmdate( 'Y' ) )
			);
			?>
		</p>
		<p><?php esc_html_e( 'Editorial authority for markets, policy, and investigations.', 'economypost' ); ?></p>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
