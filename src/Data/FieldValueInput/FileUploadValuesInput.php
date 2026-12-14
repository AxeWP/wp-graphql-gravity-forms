<?php
/**
 * Manipulates input data for FileUpload field values.
 *
 * @package WPGraphQL\GF\Data\FieldValueInput
 * @since 0.10.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Data\FieldValueInput;

use GFFormsModel;
use GF_Field_FileUpload;
use GraphQL\Error\UserError;
use WPGraphQL\GF\Utils\GFUtils;
use WPGraphQL\GF\Utils\Utils;

/**
 * Class - FileUploadValuesInput
 *
 * @internal
 */
class FileUploadValuesInput extends AbstractFieldValueInput {
	/**
	 * {@inheritDoc}
	 *
	 * @var array{error:int,name:string,size:int,tmp_name:string,type:string}[]
	 */
	protected $args;

	/**
	 * {@inheritDoc}
	 */
	protected function get_field_name(): string {
		return 'fileUploadValues';
	}

	/**
	 * {@inheritDoc}
	 *
	 * @return string|mixed
	 *
	 * @throws \GraphQL\Error\UserError
	 */
	protected function prepare_value() {
		if ( $this->is_draft && 'post_image' !== $this->field->type ) {
			return '';
		}

		if ( ! Utils::is_graphql_upload_enabled() ) {
			throw new UserError( esc_html__( 'To upload files you must enable the WPGraphQL Upload plugin!.', 'wp-graphql-gravity-forms' ) );
		}

		// Let people know this is a workaround until there's native WPGraphQL support.
		graphql_debug( __( 'File upload support is experimental and current relies on WPGraphQL Upload.', 'wp-graphql-gravity-forms' ) );

		$input_name = 'input_' . $this->field->id;
		// Manually move single files.
		if ( ! $this->field->multipleFiles && ! empty( $this->args[0] ) ) {
			$this->args[0]['error'] = $this->args[0]['error'] ?? UPLOAD_ERR_OK;
			$_FILES[ $input_name ]  = $this->args[0];
		}

		// MultiUploads are handled by $_POST['gform_uploaded_files'].
		return '';
	}

	/**
	 * {@inheritDoc}
	 *
	 * Multi-file upload fields set an array of per-file messages, so we join them.
	 *
	 * @param array{id:int,message:string}[] $errors the array of validation errors.
	 *
	 * @param-out array{id:mixed,message:mixed}[] $errors
	 */
	public function validate_value( array &$errors ): void {
		$this->field->validate( $this->value, $this->form );

		if ( empty( $this->field->failed_validation ) ) {
			return;
		}

		$message = $this->field->validation_message;

		$errors[] = [
			'id'      => $this->field->id,
			'message' => is_array( $message ) ? implode( ' ', $message ) : $message,
		];
	}

	/**
	 * {@inheritDoc}
	 */
	public function add_value_to_submission( array &$field_values ): void {
		if ( empty( $this->entry ) || $this->is_draft ) {
			return;
		}

		$input_name = 'input_' . $this->field->id;
		/** @var string $value */
		$value = $this->value;

		$field_values[ $this->field->id ] = GFUtils::get_value_save_input( $this->form, $this->field, $value, $input_name, (int) $this->entry['id'], $this->entry );
	}

	/**
	 * {@inheritDoc}
	 *
	 * Deletes the files that the update removed from the entry.
	 */
	public function after_update(): void {
		if ( $this->is_draft || empty( $this->entry['id'] ) ) {
			return;
		}

		$entry_id = (int) $this->entry['id'];
		$entry    = GFUtils::get_entry( $entry_id );

		$saved_files = self::get_file_urls( $entry[ $this->field->id ] ?? '' );

		// Keep the previous files if any upload failed. The text values of post images aren't uploads.
		if ( count( $saved_files ) < count( array_filter( $this->args, 'is_array' ) ) ) {
			return;
		}

		$removed_files = array_diff( self::get_file_urls( $this->entry[ $this->field->id ] ?? '' ), $saved_files );

		foreach ( $removed_files as $url ) {
			if ( self::is_file_in_use( $url ) ) {
				continue;
			}

			// Same filter as Gravity Forms.
			$path = apply_filters( 'gform_file_path_pre_delete_file', GFFormsModel::get_physical_file_path( $url, $entry_id ), $url ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- Gravity Forms hook.

			// Only deletes the file if it's in the Gravity Forms uploads folder.
			if ( wp_delete_file_from_directory( $path, GFFormsModel::get_upload_root() ) ) {
				gform_delete_meta( $entry_id, GF_Field_FileUpload::get_file_upload_path_meta_key_hash( $url ) );
			}
		}
	}

	/**
	 * Gets the file URLs from an entry value.
	 *
	 * Gravity Forms saves an empty string or an error message for uploads that failed.
	 *
	 * @param string $value A file URL, a JSON array of them, or the URL and details of a post image separated by `|:|`.
	 *
	 * @return string[]
	 */
	private static function get_file_urls( string $value ): array {
		$urls = json_decode( $value, true );

		return preg_grep( '#^https?://#i', is_array( $urls ) ? $urls : [ explode( '|:|', $value )[0] ] ) ?: [];
	}

	/**
	 * Checks whether an entry still uses the file, regardless of its form and status.
	 *
	 * @param string $url The file URL.
	 */
	private static function is_file_in_use( string $url ): bool {
		global $wpdb;

		$table = GFFormsModel::get_entry_meta_table_name();

		// Multi-file fields store the URLs as JSON.
		$pattern      = '%' . $wpdb->esc_like( $url ) . '%';
		$json_pattern = '%' . $wpdb->esc_like( trim( (string) wp_json_encode( $url ), '"' ) ) . '%';

		$is_used = $wpdb->get_var( $wpdb->prepare( "SELECT EXISTS( SELECT 1 FROM {$table} WHERE meta_value LIKE %s OR meta_value LIKE %s )", $pattern, $json_pattern ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared -- The table name comes from Gravity Forms.

		// A failed query returns null, which counts as in use.
		return '0' !== $is_used;
	}
}
