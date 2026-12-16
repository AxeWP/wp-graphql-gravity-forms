<?php
/**
 * GraphQL Input Type - FormFieldValuesInput
 *
 * Used to submit multiple field values.
 *
 * @package WPGraphQL\GF\Type\Input
 * @since   0.4.o
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\Input;

use WPGraphQL\GF\Utils\Utils;
use WPGraphQL\GF\Vendor\AxeWP\Common\GraphQL\Abstracts\InputType;

/**
 * Class - FormFieldValuesInput
 */
final class FormFieldValuesInput extends InputType {
	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'FormFieldValuesInput';
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_description(): string {
		return __( 'Field values input. Includes a field id, and a valid value Input.', 'wp-graphql-gravity-forms' );
	}

	/**
	 * {@inheritDoc}
	 */
	public function get_fields(): array {
		$fields = [
			'id'               => [
				'type'        => [ 'non_null' => 'Int' ],
				'description' => static fn () => __( 'The field id.', 'wp-graphql-gravity-forms' ),
			],
			'addressValues'    => [
				'type'        => AddressFieldInput::get_type_name(),
				'description' => static fn () => __( 'The form field values for Address fields.', 'wp-graphql-gravity-forms' ),
			],
			'checkboxValues'   => [
				'type'        => [ 'list_of' => CheckboxFieldInput::get_type_name() ],
				'description' => static fn () => __( 'The form field values for Checkbox fields.', 'wp-graphql-gravity-forms' ),
			],
			'creditCardValues' => [
				'type'        => CreditCardFieldInput::get_type_name(),
				'description' => static fn () => __( 'The form field values for Credit Card fields.', 'wp-graphql-gravity-forms' ),
			],
			'emailValues'      => [
				'type'        => EmailFieldInput::get_type_name(),
				'description' => static fn () => __( 'The form field values for Email fields.', 'wp-graphql-gravity-forms' ),
			],
			'listValues'       => [
				'type'        => [ 'list_of' => ListFieldInput::get_type_name() ],
				'description' => static fn () => __( 'The form field values for List fields.', 'wp-graphql-gravity-forms' ),
			],
			'nameValues'       => [
				'type'        => NameFieldInput::get_type_name(),
				'description' => static fn () => __( 'The form field values for Name fields.', 'wp-graphql-gravity-forms' ),
			],
			'passwordValues'   => [
				'type'        => PasswordFieldInput::get_type_name(),
				'description' => static fn () => __( 'The form field values for Password fields.', 'wp-graphql-gravity-forms' ),
			],
			'productValues'    => [
				'type'        => ProductFieldInput::get_type_name(),
				'description' => static fn () => __( 'The form field values for Product fields.', 'wp-graphql-gravity-forms' ),
			],
			'values'           => [
				'type'        => [ 'list_of' => 'String' ],
				'description' => static fn () => __( 'The form field values for fields that accept multiple string values. Used by MultiSelect, Post Category, Post Custom, and Post Tags fields.', 'wp-graphql-gravity-forms' ),
			],
			'value'            => [
				'type'        => 'String',
				'description' => static fn () => __( 'The form field values for basic fields.', 'wp-graphql-gravity-forms' ),
			],
		];

		if ( Utils::is_graphql_upload_enabled() ) {
			$fields['fileUploadValues'] = [
				'type'        => [ 'list_of' => 'Upload' ],
				'description' => static fn () => __( 'The form field values for file upload fields.', 'wp-graphql-gravity-forms' ),
			];
			$fields['imageValues']      = [
				'type'        => PostImageFieldInput::get_type_name(),
				'description' => static fn () => __( 'The form field values for post image fields.', 'wp-graphql-gravity-forms' ),
			];
		}

		/**
		 * Filters the possible input fields for the FormFieldValuesInput GraphQL type.
		 *
		 * Useful for adding support for custom form fields.
		 *
		 * @param array $fields The registered input fields.
		 */
		$fields = apply_filters( 'graphql_gf_form_field_values_input_fields', $fields );

		ksort( $fields );

		return $fields;
	}
}
