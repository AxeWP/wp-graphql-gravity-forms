<?php
/**
 * Manipulates input data for Signature field values.
 *
 * @package WPGraphQL\GF\Extensions\GFSignature\Data\FieldValueInput
 * @since 0.10.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Extensions\GFSignature\Data\FieldValueInput;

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
	 * {@inheritDoc}
	 *
	 * Saves the signature image with GF Signature, which checks and re-encodes the PNG.
	 *
	 * @throws \GraphQL\Error\UserError If the image isn't a valid PNG.
	 */
	protected function prepare_value(): string {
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

		return $filename;
	}

	/**
	 * {@inheritDoc}
	 *
	 * Deletes the previous signature.
	 */
	public function after_update(): void {
		$this->delete_previous_signature_image( $this->entry[ $this->field->id ] ?? null );
	}

	/**
	 * Deletes the previous signature image
	 *
	 * @param string $prev_filename The file name of the image to delete.
	 */
	protected function delete_previous_signature_image( ?string $prev_filename = null ): void {
		if ( ! $prev_filename ) {
			return;
		}

		$folder = \GFSignature::get_signatures_folder();
		$path   = $folder . $prev_filename;

		if ( file_exists( $path ) ) {
			unlink( $path ); // phpcs:ignore WordPressVIPMinimum.Functions.RestrictedFunctions.file_ops_unlink
		}
	}
}
