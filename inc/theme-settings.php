<?php
/**
 * Native theme settings page.
 *
 * @package EconomyPost
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const ECONOMYPOST_SETTINGS_OPTION = 'economypost_theme_settings';

add_action( 'admin_menu', 'economypost_register_theme_settings_page' );
add_action( 'admin_init', 'economypost_register_theme_settings' );
add_action( 'admin_enqueue_scripts', 'economypost_enqueue_theme_settings_assets' );

/**
 * Register the theme settings page under Appearance.
 */
function economypost_register_theme_settings_page(): void {
	add_theme_page(
		__( 'EconomyPost Settings', 'economypost' ),
		__( 'EconomyPost Settings', 'economypost' ),
		'manage_options',
		'economypost-settings',
		'economypost_render_theme_settings_page'
	);
}

/**
 * Register settings and fields.
 */
function economypost_register_theme_settings(): void {
	register_setting(
		'economypost_settings_group',
		ECONOMYPOST_SETTINGS_OPTION,
		array(
			'type'              => 'array',
			'sanitize_callback' => 'economypost_sanitize_theme_settings',
			'default'           => array(),
		)
	);

	add_settings_section(
		'economypost_media_section',
		__( 'Media Settings', 'economypost' ),
		'__return_empty_string',
		'economypost-settings'
	);

	add_settings_field(
		'economypost_header_logo_id',
		__( 'Header Logo', 'economypost' ),
		'economypost_render_header_logo_field',
		'economypost-settings',
		'economypost_media_section'
	);

	add_settings_field(
		'economypost_default_fallback_image_id',
		__( 'Default Fallback Image', 'economypost' ),
		'economypost_render_fallback_image_field',
		'economypost-settings',
		'economypost_media_section'
	);
}

/**
 * Sanitize theme settings input.
 *
 * @param mixed $economypost_input Raw option input.
 * @return array<string, int>
 */
function economypost_sanitize_theme_settings( $economypost_input ): array {
	$economypost_output = array();

	if ( ! is_array( $economypost_input ) ) {
		return $economypost_output;
	}

	foreach ( array( 'header_logo_id', 'default_fallback_image_id' ) as $economypost_image_key ) {
		if ( isset( $economypost_input[ $economypost_image_key ] ) ) {
			$economypost_output[ $economypost_image_key ] = max( 0, absint( $economypost_input[ $economypost_image_key ] ) );
		}
	}

	return $economypost_output;
}

/**
 * Return a theme setting value.
 *
 * @param string $economypost_key Setting key.
 * @param mixed  $economypost_default Default value.
 * @return mixed
 */
function economypost_get_theme_setting( string $economypost_key, $economypost_default = null ) {
	$economypost_settings = get_option( ECONOMYPOST_SETTINGS_OPTION, array() );

	if ( is_array( $economypost_settings ) && array_key_exists( $economypost_key, $economypost_settings ) ) {
		return $economypost_settings[ $economypost_key ];
	}

	return $economypost_default;
}

/**
 * Get a media URL from theme settings.
 *
 * @param string $economypost_key Setting key.
 * @param string $economypost_size Media size.
 * @return string
 */
function economypost_get_theme_image_url( string $economypost_key, string $economypost_size = 'full' ): string {
	$economypost_image_id = (int) economypost_get_theme_setting( $economypost_key, 0 );

	if ( $economypost_image_id <= 0 ) {
		return '';
	}

	return (string) wp_get_attachment_image_url( $economypost_image_id, $economypost_size );
}

/**
 * Render a reusable media field.
 *
 * @param array<string, string> $economypost_args Field arguments.
 */
function economypost_render_media_field( array $economypost_args ): void {
	$economypost_field_key    = $economypost_args['key'];
	$economypost_field_id     = $economypost_args['field_id'];
	$economypost_frame_title  = $economypost_args['frame_title'];
	$economypost_frame_button = $economypost_args['frame_button'];
	$economypost_description  = $economypost_args['description'];
	$economypost_empty_label  = $economypost_args['empty_label'];
	$economypost_preview_size = $economypost_args['preview_size'];
	$economypost_image_id     = (int) economypost_get_theme_setting( $economypost_field_key, 0 );
	$economypost_image_url    = $economypost_image_id ? wp_get_attachment_image_url( $economypost_image_id, $economypost_preview_size ) : '';
	?>
	<div
		class="economypost-media-field"
		data-field-id="<?php echo esc_attr( $economypost_field_id ); ?>"
		data-frame-title="<?php echo esc_attr( $economypost_frame_title ); ?>"
		data-frame-button="<?php echo esc_attr( $economypost_frame_button ); ?>"
		data-empty-label="<?php echo esc_attr( $economypost_empty_label ); ?>"
	>
		<input type="hidden" id="<?php echo esc_attr( $economypost_field_id ); ?>" name="<?php echo esc_attr( ECONOMYPOST_SETTINGS_OPTION ); ?>[<?php echo esc_attr( $economypost_field_key ); ?>]" value="<?php echo esc_attr( (string) $economypost_image_id ); ?>" />
		<div class="economypost-media-preview" style="margin-bottom:12px;">
			<?php if ( $economypost_image_url ) : ?>
				<img src="<?php echo esc_url( $economypost_image_url ); ?>" alt="" style="max-width:220px;height:auto;display:block;" />
			<?php else : ?>
				<div style="width:220px;height:124px;background:#f5f3f7;display:flex;align-items:center;justify-content:center;color:#603e39;"><?php echo esc_html( $economypost_empty_label ); ?></div>
			<?php endif; ?>
		</div>
		<button type="button" class="button economypost-media-upload"><?php esc_html_e( 'Select Image', 'economypost' ); ?></button>
		<button type="button" class="button economypost-media-remove" <?php disabled( 0 === $economypost_image_id ); ?>><?php esc_html_e( 'Remove Image', 'economypost' ); ?></button>
		<p class="description"><?php echo esc_html( $economypost_description ); ?></p>
	</div>
	<?php
}

/**
 * Render the header logo field.
 */
function economypost_render_header_logo_field(): void {
	economypost_render_media_field(
		array(
			'key'          => 'header_logo_id',
			'field_id'     => 'economypost_header_logo_id',
			'frame_title'  => __( 'Select header logo', 'economypost' ),
			'frame_button' => __( 'Use this logo', 'economypost' ),
			'description'  => __( 'Displayed in the large brand area and the sticky header menu.', 'economypost' ),
			'empty_label'  => __( 'No logo selected', 'economypost' ),
			'preview_size' => 'medium',
		)
	);
}

/**
 * Render the fallback image field.
 */
function economypost_render_fallback_image_field(): void {
	economypost_render_media_field(
		array(
			'key'          => 'default_fallback_image_id',
			'field_id'     => 'economypost_default_fallback_image_id',
			'frame_title'  => __( 'Select fallback image', 'economypost' ),
			'frame_button' => __( 'Use this image', 'economypost' ),
			'description'  => __( 'Used when a post has no featured image or when an image fails to load.', 'economypost' ),
			'empty_label'  => __( 'No image selected', 'economypost' ),
			'preview_size' => 'medium',
		)
	);
}

/**
 * Render the settings page.
 */
function economypost_render_theme_settings_page(): void {
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'EconomyPost Settings', 'economypost' ); ?></h1>
		<form action="options.php" method="post">
			<?php
			settings_fields( 'economypost_settings_group' );
			do_settings_sections( 'economypost-settings' );
			submit_button();
			?>
		</form>
	</div>
	<?php
}

/**
 * Enqueue media library assets on the settings page.
 */
function economypost_enqueue_theme_settings_assets( string $economypost_hook_suffix ): void {
	if ( 'appearance_page_economypost-settings' !== $economypost_hook_suffix ) {
		return;
	}

	wp_enqueue_media();

	$economypost_script = <<<'JS'
document.addEventListener('DOMContentLoaded', function () {
  const fields = document.querySelectorAll('.economypost-media-field');
  if (!fields.length) return;

  fields.forEach(function (field) {
    const fieldId = field.dataset.fieldId;
    const input = field.querySelector('#' + fieldId);
    const preview = field.querySelector('.economypost-media-preview');
    const uploadButton = field.querySelector('.economypost-media-upload');
    const removeButton = field.querySelector('.economypost-media-remove');
    const frameTitle = field.dataset.frameTitle || 'Select image';
    const frameButton = field.dataset.frameButton || 'Use this image';
    const emptyLabel = field.dataset.emptyLabel || 'No image selected';
    let frame;

    if (!input || !preview || !uploadButton || !removeButton) {
      return;
    }

    uploadButton.addEventListener('click', function (event) {
      event.preventDefault();

      if (frame) {
        frame.open();
        return;
      }

      frame = wp.media({
        title: frameTitle,
        button: { text: frameButton },
        multiple: false
      });

      frame.on('select', function () {
        const attachment = frame.state().get('selection').first().toJSON();
        input.value = attachment.id || '';
        preview.innerHTML = '<img src="' + attachment.url + '" alt="" style="max-width:220px;height:auto;display:block;" />';
        removeButton.disabled = false;
      });

      frame.open();
    });

    removeButton.addEventListener('click', function (event) {
      event.preventDefault();
      input.value = '';
      preview.innerHTML = '<div style="width:220px;height:124px;background:#f5f3f7;display:flex;align-items:center;justify-content:center;color:#603e39;">' + emptyLabel + '</div>';
      removeButton.disabled = true;
    });
  });
});
JS;

	wp_add_inline_script( 'jquery-core', $economypost_script );
}
