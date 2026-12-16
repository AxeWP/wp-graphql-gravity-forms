<?php
/**
 * Manipulates input data for Signature field values.
 *
 * @package WPGraphQL\GF\Extensions\GFSignature\Data\FieldValueInput
 * @since 0.10.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Extensions\GFSignature\Data\FieldValueInput;

use GFAPI;
use GFFormsModel;
use GraphQL\Error\UserError;
use WPGraphQL\GF\Data\FieldValueInput\ValueInput;

/**
 * Class - SignatureValuesInput
 *
 * @internal
 */
final class SignatureValuesInput extends ValueInput {
	/**
	 * {@inheritDoc}
	 *
	 * @var string
	 */
	protected $args;

	/**
	 * The signature images that the current GraphQL request saved or replaced.
	 *
	 * @var array{
	 *   form_id:int,
	 *   field_id:int,
	 *   filename:string,
	 *   is_draft:bool
	 * }[]
	 */
	private static array $images = [];

	/**
	 * {@inheritDoc}
	 *
	 * Saves the signature image with GF Signature, which checks and re-encodes the PNG.
	 *
	 * @throws \GraphQL\Error\UserError If the image isn't a valid PNG.
	 */
	protected function prepare_value(): string {
		// The image this value replaces is deleted once the entry or draft no longer uses it.
		$this->add_image( $this->entry[ $this->field->id ] ?? '' );

		if ( '' === $this->args ) {
			return '';
		}

		$signature = $this->args;

		// The signature pad appends the field's background color, which GF Signature adds behind the signature.
		if ( ! str_contains( $signature, ';background-color:' ) ) {
			/** @var \GF_Field_Signature $field */
			$field      = $this->field;
			$signature .= ';background-color:' . $field->get_signaturepad_init_options( $this->form )['backgroundColor'];
		}

		$key           = 'input_' . $this->field->formId . '_' . $this->field->id . '_data';
		$_POST[ $key ] = $signature;
		$filename      = gf_signature()->save_signature( $key );

		// Otherwise GF Signature saves the image again on submission.
		unset( $_POST[ $key ] );

		if ( '' === $filename ) {
			throw new UserError( esc_html__( 'An invalid signature image was provided. Image must be a base-64 encoded png.', 'wp-graphql-gravity-forms' ) );
		}

		$this->add_image( $filename );

		return $filename;
	}

	/**
	 * Deletes the signature images that the request saved or replaced, unless an entry or draft uses them.
	 *
	 * @internal called by `graphql_after_execute`.
	 */
	public static function delete_unused_images(): void {
		$images       = self::$images;
		self::$images = [];

		foreach ( $images as $image ) {
			if ( ! self::is_image_in_use( $image ) ) {
				gf_signature()->delete_signature_file( $image['filename'] );
			}
		}
	}

	/**
	 * Adds a signature image to the ones that are deleted once the request no longer uses them.
	 *
	 * @param mixed $filename The image's file name. Signatures in nested repeaters are arrays, which GF Signature doesn't delete.
	 */
	private function add_image( $filename ): void {
		if ( ! is_string( $filename ) || '' === $filename ) {
			return;
		}

		self::$images[] = [
			'form_id'  => (int) $this->field->formId,
			'field_id' => (int) $this->field->id,
			'filename' => $filename,
			'is_draft' => $this->is_draft,
		];
	}

	/**
	 * Checks whether a draft of the form, or an entry of any status, uses the signature image.
	 *
	 * A draft mutation only saves drafts, and the others only entries.
	 *
	 * @param array{form_id:int,field_id:int,filename:string,is_draft:bool} $image The image.
	 */
	private static function is_image_in_use( array $image ): bool {
		if ( ! $image['is_draft'] ) {
			$entry_count = GFAPI::count_entries(
				$image['form_id'],
				[
					'field_filters' => [
						[
							'key'   => (string) $image['field_id'],
							'value' => $image['filename'],
						],
					],
				]
			);

			return $entry_count > 0;
		}

		global $wpdb;

		$table = GFFormsModel::get_draft_submissions_table_name();

		// The file names are unique, so any draft that contains it uses it.
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
		$in_use = $wpdb->get_var(
			$wpdb->prepare(
				"SELECT EXISTS( SELECT 1 FROM {$table} WHERE form_id = %d AND submission LIKE %s )", // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
				$image['form_id'],
				'%' . $wpdb->esc_like( $image['filename'] ) . '%'
			)
		);

		// A failed query returns null, which counts as in use.
		return '0' !== $in_use;
	}
}
