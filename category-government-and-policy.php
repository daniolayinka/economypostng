<?php
/**
 * Government and Policy category archive.
 *
 * @package EconomyPost
 */

$economypost_archive_template = economypost_get_current_category_archive_template_slug();

get_template_part( economypost_get_category_template_part_path( $economypost_archive_template, 'archive' ) );
