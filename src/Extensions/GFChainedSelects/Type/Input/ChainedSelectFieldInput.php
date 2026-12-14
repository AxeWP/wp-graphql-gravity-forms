<?php
/**
 * GraphQL Input Type - ChainedSelectFieldInput
 * Input fields for a single ChainedSelect.
 *
 * @package WPGraphQL\GF\Extensions\GFChainedSelects\Type\Input
 * @since 0.10.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Extensions\GFChainedSelects\Type\Input;

use WPGraphQL\GF\Vendor\AxeWP\Common\GraphQL\Abstracts\InputType;

/**
 * Class - ChainedSelectFieldInput
 */
final class ChainedSelectFieldInput extends InputType {
	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'ChainedSelectFieldInput';
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_description(): string {
		return __( 'Input fields for a single ChainedSelect.', 'wp-graphql-gravity-forms' );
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
		];
	}
}
