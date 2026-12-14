<?php
/**
 * Interface - Gravity Forms field value with a connected input.
 *
 * @package WPGraphQL\GF\Type\Interface\FieldValue
 * @since 0.12.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\WPInterface\FieldValue;

use WPGraphQL\GF\Type\WPInterface\FieldInput;
use WPGraphQL\GF\Vendor\AxeWP\Common\GraphQL\Abstracts\InterfaceType;

/**
 * Class - FieldValueWithInput
 */
final class FieldValueWithInput extends InterfaceType {
	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'GfFieldValueWithInput';
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_description(): string {
		return __( 'Gravity Forms field value with connected input.', 'wp-graphql-gravity-forms' );
	}

	/**
	 * {@inheritDoc}
	 */
	public function get_fields(): array {
		return [
			'connectedInput' => [
				'type'        => FieldInput::get_type_name(),
				'description' => static fn () => __( 'The selected Gravity Forms field input object.', 'wp-graphql-gravity-forms' ),
			],
		];
	}
}
