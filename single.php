<?php
/**
 * Single post template router.
 *
 * @package EconomyPost
 */

$economypost_single_template = economypost_get_post_single_template_slug();

get_template_part( economypost_get_category_template_part_path( $economypost_single_template, 'single' ) );
