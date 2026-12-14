<?php
/**
 * GraphQL Input Type - ListFieldInput
 * Input fields for a single List field item.
 *
 * @package WPGraphQL\GF\Type\Input
 * @since 0.10.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\Input;

use WPGraphQL\GF\Vendor\AxeWP\Common\GraphQL\Abstracts\InputType;

/**
 * Class - ListFieldInput
 */
final class ListFieldInput extends InputType {
	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'ListFieldInput';
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_description(): string {
		return __( 'Input fields for a single List field item.', 'wp-graphql-gravity-forms' );
	}

	/**
	 * {@inheritDoc}
	 */
	public function get_fields(): array {
		return [
			'rowValues' => [
				'type'        => [ 'list_of' => 'String' ],
				'description' => static fn () => __( 'Input values for the specific listField row.', 'wp-graphql-gravity-forms' ),
			],
		];
	}
}
