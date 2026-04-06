<?php
/**
 * Category template settings and routing helpers.
 *
 * @package EconomyPost
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const ECONOMYPOST_CATEGORY_ARCHIVE_TEMPLATE_META = 'economypost_archive_template';
const ECONOMYPOST_CATEGORY_SINGLE_TEMPLATE_META  = 'economypost_single_template';

add_action( 'category_add_form_fields', 'economypost_render_category_template_add_fields' );
add_action( 'category_edit_form_fields', 'economypost_render_category_template_edit_fields' );
add_action( 'created_category', 'economypost_save_category_template_meta' );
add_action( 'edited_category', 'economypost_save_category_template_meta' );

/**
 * Return available category template folders.
 *
 * @return array<string, array{label: string, files: string[]}>
 */
function economypost_get_category_template_registry(): array {
	static $economypost_registry = null;

	if ( null !== $economypost_registry ) {
		return $economypost_registry;
	}

	$economypost_registry = array();
	$economypost_base_dir = trailingslashit( get_template_directory() ) . 'template-parts/category';
	$economypost_dirs     = glob( $economypost_base_dir . '/*', GLOB_ONLYDIR );

	if ( false === $economypost_dirs ) {
		return $economypost_registry;
	}

	foreach ( $economypost_dirs as $economypost_dir ) {
		$economypost_slug  = basename( $economypost_dir );
		$economypost_files = array();

		foreach ( array( 'page', 'archive', 'single' ) as $economypost_file_type ) {
			if ( file_exists( $economypost_dir . '/' . $economypost_file_type . '.php' ) ) {
				$economypost_files[] = $economypost_file_type;
			}
		}

		$economypost_registry[ $economypost_slug ] = array(
			'label' => economypost_format_template_label( $economypost_slug ),
			'files' => $economypost_files,
		);
	}

	ksort( $economypost_registry );

	return $economypost_registry;
}

/**
 * Format a template label from its folder slug.
 */
function economypost_format_template_label( string $economypost_slug ): string {
	$economypost_map = array(
		'business'              => __( 'Business', 'economypost' ),
		'banking-and-finance'   => __( 'Banking and Finance', 'economypost' ),
		'big-investigations'    => __( 'Big Investigations', 'economypost' ),
		'government-and-policy' => __( 'Government and Policy', 'economypost' ),
		'default'               => __( 'Default', 'economypost' ),
	);

	if ( isset( $economypost_map[ $economypost_slug ] ) ) {
		return $economypost_map[ $economypost_slug ];
	}

	return ucwords( str_replace( '-', ' ', $economypost_slug ) );
}

/**
 * Return template choices filtered by file type.
 *
 * @return array<string, string>
 */
function economypost_get_category_template_choices( string $economypost_file_type ): array {
	$economypost_choices  = array();
	$economypost_registry = economypost_get_category_template_registry();

	foreach ( $economypost_registry as $economypost_slug => $economypost_template ) {
		if ( in_array( $economypost_file_type, $economypost_template['files'], true ) ) {
			$economypost_choices[ $economypost_slug ] = $economypost_template['label'];
		}
	}

	return $economypost_choices;
}

/**
 * Render add-form fields for category template settings.
 */
function economypost_render_category_template_add_fields(): void {
	wp_nonce_field( 'economypost_category_templates', 'economypost_category_templates_nonce' );
	?>
	<div class="form-field term-group">
		<label for="economypost_archive_template"><?php esc_html_e( 'Archive Template', 'economypost' ); ?></label>
		<?php economypost_render_category_template_select( ECONOMYPOST_CATEGORY_ARCHIVE_TEMPLATE_META, '', 'archive' ); ?>
		<p><?php esc_html_e( 'Choose Inherit to use the parent category template. Choose Default to force the default archive template. If a top-level category is set to Inherit, it falls back to Default.', 'economypost' ); ?></p>
	</div>

	<div class="form-field term-group">
		<label for="economypost_single_template"><?php esc_html_e( 'Single Template', 'economypost' ); ?></label>
		<?php economypost_render_category_template_select( ECONOMYPOST_CATEGORY_SINGLE_TEMPLATE_META, '', 'single' ); ?>
		<p><?php esc_html_e( 'Choose Inherit to use the parent category template. Choose Default to force the default single-post template. If a top-level category is set to Inherit, it falls back to Default.', 'economypost' ); ?></p>
	</div>
	<?php
}

/**
 * Render edit-form fields for category template settings.
 */
function economypost_render_category_template_edit_fields( WP_Term $economypost_term ): void {
	$economypost_archive_value = (string) get_term_meta( $economypost_term->term_id, ECONOMYPOST_CATEGORY_ARCHIVE_TEMPLATE_META, true );
	$economypost_single_value  = (string) get_term_meta( $economypost_term->term_id, ECONOMYPOST_CATEGORY_SINGLE_TEMPLATE_META, true );

	wp_nonce_field( 'economypost_category_templates', 'economypost_category_templates_nonce' );
	?>
	<tr class="form-field term-group-wrap">
		<th scope="row"><label for="economypost_archive_template"><?php esc_html_e( 'Archive Template', 'economypost' ); ?></label></th>
		<td>
			<?php economypost_render_category_template_select( ECONOMYPOST_CATEGORY_ARCHIVE_TEMPLATE_META, $economypost_archive_value, 'archive' ); ?>
			<p class="description"><?php esc_html_e( 'Choose Inherit to use the parent category template. Choose Default to force the default archive template. If a top-level category is set to Inherit, it falls back to Default.', 'economypost' ); ?></p>
		</td>
	</tr>
	<tr class="form-field term-group-wrap">
		<th scope="row"><label for="economypost_single_template"><?php esc_html_e( 'Single Template', 'economypost' ); ?></label></th>
		<td>
			<?php economypost_render_category_template_select( ECONOMYPOST_CATEGORY_SINGLE_TEMPLATE_META, $economypost_single_value, 'single' ); ?>
			<p class="description"><?php esc_html_e( 'Choose Inherit to use the parent category template. Choose Default to force the default single-post template. If a top-level category is set to Inherit, it falls back to Default.', 'economypost' ); ?></p>
		</td>
	</tr>
	<?php
}

/**
 * Render a template select field.
 */
function economypost_render_category_template_select( string $economypost_field_name, string $economypost_selected, string $economypost_file_type ): void {
	$economypost_choices = economypost_get_category_template_choices( $economypost_file_type );
	?>
	<select name="<?php echo esc_attr( $economypost_field_name ); ?>" id="<?php echo esc_attr( $economypost_field_name ); ?>" class="postform">
		<option value=""><?php esc_html_e( 'Inherit from parent', 'economypost' ); ?></option>
		<?php foreach ( $economypost_choices as $economypost_slug => $economypost_label ) : ?>
			<option value="<?php echo esc_attr( $economypost_slug ); ?>" <?php selected( $economypost_selected, $economypost_slug ); ?>>
				<?php echo esc_html( $economypost_label ); ?>
			</option>
		<?php endforeach; ?>
	</select>
	<?php
}

/**
 * Save category template settings.
 */
function economypost_save_category_template_meta( int $economypost_term_id ): void {
	if ( ! isset( $_POST['economypost_category_templates_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['economypost_category_templates_nonce'] ) ), 'economypost_category_templates' ) ) {
		return;
	}

	if ( ! current_user_can( 'manage_categories' ) ) {
		return;
	}

	economypost_save_category_template_meta_field( $economypost_term_id, ECONOMYPOST_CATEGORY_ARCHIVE_TEMPLATE_META, 'archive' );
	economypost_save_category_template_meta_field( $economypost_term_id, ECONOMYPOST_CATEGORY_SINGLE_TEMPLATE_META, 'single' );
}

/**
 * Save a single category template field.
 */
function economypost_save_category_template_meta_field( int $economypost_term_id, string $economypost_meta_key, string $economypost_file_type ): void {
	$economypost_raw_value = isset( $_POST[ $economypost_meta_key ] ) ? sanitize_key( wp_unslash( $_POST[ $economypost_meta_key ] ) ) : '';
	$economypost_choices   = economypost_get_category_template_choices( $economypost_file_type );

	if ( '' === $economypost_raw_value ) {
		delete_term_meta( $economypost_term_id, $economypost_meta_key );
		return;
	}

	if ( isset( $economypost_choices[ $economypost_raw_value ] ) ) {
		update_term_meta( $economypost_term_id, $economypost_meta_key, $economypost_raw_value );
	}
}

/**
 * Resolve a category template by walking up the parent tree.
 */
function economypost_get_effective_category_template_slug( $economypost_term, string $economypost_meta_key, string $economypost_file_type, array $economypost_visited = array() ): string {
	$economypost_choices = economypost_get_category_template_choices( $economypost_file_type );
	$economypost_term    = get_term( $economypost_term, 'category' );

	if ( ! $economypost_term instanceof WP_Term || is_wp_error( $economypost_term ) ) {
		return 'default';
	}

	if ( in_array( $economypost_term->term_id, $economypost_visited, true ) ) {
		return 'default';
	}

	$economypost_visited[] = $economypost_term->term_id;
	$economypost_value     = (string) get_term_meta( $economypost_term->term_id, $economypost_meta_key, true );

	if ( '' !== $economypost_value && isset( $economypost_choices[ $economypost_value ] ) ) {
		return $economypost_value;
	}

	if ( ! empty( $economypost_term->parent ) ) {
		return economypost_get_effective_category_template_slug( (int) $economypost_term->parent, $economypost_meta_key, $economypost_file_type, $economypost_visited );
	}

	return 'default';
}

/**
 * Resolve the current queried category archive template.
 */
function economypost_get_current_category_archive_template_slug(): string {
	$economypost_term = get_queried_object();

	if ( ! $economypost_term instanceof WP_Term ) {
		return 'default';
	}

	return economypost_get_effective_category_template_slug( $economypost_term, ECONOMYPOST_CATEGORY_ARCHIVE_TEMPLATE_META, 'archive' );
}

/**
 * Resolve the single template slug for a post using its deepest category first.
 */
function economypost_get_post_single_template_slug( ?int $economypost_post_id = null ): string {
	$economypost_post_id = $economypost_post_id ?: get_the_ID();
	$economypost_terms   = get_the_category( $economypost_post_id );

	if ( empty( $economypost_terms ) || is_wp_error( $economypost_terms ) ) {
		return 'default';
	}

	usort(
		$economypost_terms,
		static function ( WP_Term $economypost_left, WP_Term $economypost_right ): int {
			$economypost_left_depth  = count( get_ancestors( $economypost_left->term_id, 'category' ) );
			$economypost_right_depth = count( get_ancestors( $economypost_right->term_id, 'category' ) );

			if ( $economypost_left_depth === $economypost_right_depth ) {
				return $economypost_left->term_id <=> $economypost_right->term_id;
			}

			return $economypost_right_depth <=> $economypost_left_depth;
		}
	);

	foreach ( $economypost_terms as $economypost_term ) {
		$economypost_slug = economypost_get_effective_category_template_slug( $economypost_term, ECONOMYPOST_CATEGORY_SINGLE_TEMPLATE_META, 'single' );

		if ( '' !== $economypost_slug ) {
			return $economypost_slug;
		}
	}

	return 'default';
}

/**
 * Return the template path for a category part if it exists.
 */
function economypost_get_category_template_part_path( string $economypost_slug, string $economypost_file_type ): string {
	$economypost_registry = economypost_get_category_template_registry();

	if (
		isset( $economypost_registry[ $economypost_slug ] ) &&
		in_array( $economypost_file_type, $economypost_registry[ $economypost_slug ]['files'], true )
	) {
		return 'template-parts/category/' . $economypost_slug . '/' . $economypost_file_type;
	}

	return 'template-parts/category/default/' . $economypost_file_type;
}
