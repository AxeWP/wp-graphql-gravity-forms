<?php
/**
 * Interface - Form Field with `inputs`.
 *
 * @package WPGraphQL\GF\Type\Interface
 * @since 0.12.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\WPInterface;

use WPGraphQL\GF\Vendor\AxeWP\Common\GraphQL\Abstracts\InterfaceType;

/**
 * Class - FieldWithInputs
 */
final class FieldWithInputs extends InterfaceType {
	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'GfFieldWithInputs';
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_description(): string {
		return __( 'A Gravity Forms field with possible field inputs.', 'wp-graphql-gravity-forms' );
	}

	/**
	 * {@inheritDoc}
	 */
	public function get_fields(): array {
		return [
			'inputs' => [
				'type'        => [ 'list_of' => FieldInput::get_type_name() ],
				'description' => static fn () => __( 'The inputs for the field.', 'wp-graphql-gravity-forms' ),
			],
		];
	}
}
