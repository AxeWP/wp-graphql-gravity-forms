<?php
/**
 * GraphQL Input Type - EntriesConnectionOrderbyInput
 * Sorting input type for Entries queries.
 *
 * @package WPGraphQL\GF\Type\Input
 * @since 0.10.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\Input;

use WPGraphQL\GF\Vendor\AxeWP\Common\GraphQL\Abstracts\InputType;

/**
 * Class - EntriesConnectionOrderbyInput
 */
final class EntriesConnectionOrderbyInput extends InputType {
	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'EntriesConnectionOrderbyInput';
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_description(): string {
		return __( 'Options for ordering the connection.', 'wp-graphql-gravity-forms' );
	}

	/**
	 * {@inheritDoc}
	 */
	public function get_fields(): array {
		return [
			'field'     => [
				'type'        => 'String',
				'description' => static fn () => __( 'The field name used to sort the results.', 'wp-graphql-gravity-forms' ),
			],
			'order'     => [
				'type'        => 'OrderEnum',
				'description' => static fn () => __( 'The cardinality of the order of the connection.', 'wp-graphql-gravity-forms' ),
			],
			'isNumeric' => [
				'type'        => 'Boolean',
				'description' => static fn () => __( 'Whether the sorting field\'s values are numeric.', 'wp-graphql-gravity-forms' ),
			],
		];
	}
}
