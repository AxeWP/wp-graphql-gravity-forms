<?php
/**
 * GraphQL Object Type - CheckboxFieldValue
 * An individual property for the 'value' Checkbox field property.
 *
 * @package WPGraphQL\GF\Type\WPObject\FormField\FieldValue
 * @since   0.5.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\WPObject\FormField\FieldValue;

use WPGraphQL\GF\Type\WPInterface\FieldValue\FieldValueWithChoice;
use WPGraphQL\GF\Type\WPInterface\FieldValue\FieldValueWithInput;
use WPGraphQL\GF\Vendor\AxeWP\Common\GraphQL\Abstracts\ObjectType;
use WPGraphQL\GF\Vendor\AxeWP\Common\GraphQL\Interfaces\TypeWithInterfaces;

/**
 * Class - CheckboxFieldValue
 */
final class CheckboxFieldValue extends ObjectType implements TypeWithInterfaces {
	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'CheckboxFieldValue';
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_description(): string {
		return __( 'The individual properties for each element of the Checkbox value field.', 'wp-graphql-gravity-forms' );
	}

	/**
	 * {@inheritDoc}
	 */
	public function get_interfaces(): array {
		return [
			FieldValueWithChoice::get_type_name(),
			FieldValueWithInput::get_type_name(),
		];
	}

	/**
	 * {@inheritDoc}
	 */
	public function get_fields(): array {
		return [
			'inputId' => [
				'type'        => 'Float',
				'description' => static fn () => __( 'Input ID.', 'wp-graphql-gravity-forms' ),
			],
			'value'   => [
				'type'        => 'String',
				'description' => static fn () => __( 'Input value.', 'wp-graphql-gravity-forms' ),
			],
			'text'    => [
				'type'        => 'String',
				'description' => static fn () => __( 'Input text.', 'wp-graphql-gravity-forms' ),
			],
		];
	}
}
