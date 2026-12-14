<?php
/**
 * GraphQL Input Type - FormsConnectionOrderbyInput
 * Sorting input type for Forms queries.
 *
 * @package WPGraphQL\GF\Type\Input
 * @since 0.10.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\Input;

use WPGraphQL\GF\Type\Enum\FormsConnectionOrderByEnum;
use WPGraphQL\GF\Vendor\AxeWP\Common\GraphQL\Abstracts\InputType;

/**
 * Class - FormsConnectionOrderbyInput
 */
final class FormsConnectionOrderbyInput extends InputType {
	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'FormsConnectionOrderbyInput';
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
			'column' => [
				'type'        => FormsConnectionOrderByEnum::get_type_name(),
				'description' => static fn () => __( 'The form column name used to sort the results.', 'wp-graphql-gravity-forms' ),
			],
			'order'  => [
				'type'        => 'OrderEnum',
				'description' => static fn () => __( 'The cardinality of the order of the connection.', 'wp-graphql-gravity-forms' ),
			],
		];
	}
}
