<?php
/**
 * GraphQL Input Type - ProductFieldInput
 * Input fields for a product.
 *
 * @package WPGraphQL\GF\Type\Input
 * @since   0.12.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\Input;

use WPGraphQL\GF\Vendor\AxeWP\Common\GraphQL\Abstracts\InputType;

/**
 * Class - ProductFieldInput
 */
final class ProductFieldInput extends InputType {
	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'ProductFieldInput';
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_description(): string {
		return __( 'Input fields for Product field.', 'wp-graphql-gravity-forms' );
	}

	/**
	 * {@inheritDoc}
	 */
	public function get_fields(): array {
		return [
			'quantity' => [
				'type'        => 'Float',
				'description' => static fn () => __( 'Product quantity.', 'wp-graphql-gravity-forms' ),
			],
			'price'    => [
				'type'        => 'Float',
				'description' => static fn () => __( 'Product price.', 'wp-graphql-gravity-forms' ),
			],
		];
	}
}
