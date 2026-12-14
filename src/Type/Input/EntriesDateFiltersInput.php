<?php
/**
 * GraphQL Input Type - EntriesDateFiltersInput
 * Date Filters input type for Entries queries.
 *
 * @package WPGraphQL\GF\Type\Input
 * @since   0.0.1
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\Input;

use WPGraphQL\GF\Vendor\AxeWP\Common\GraphQL\Abstracts\InputType;

/**
 * Class - EntriesDateFiltersInput
 */
final class EntriesDateFiltersInput extends InputType {
	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'EntriesDateFiltersInput';
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_description(): string {
		return __( 'Date Filters input fields for Entries queries.', 'wp-graphql-gravity-forms' );
	}

	/**
	 * {@inheritDoc}
	 */
	public function get_fields(): array {
		return [
			'startDate' => [
				'type'        => 'String',
				'description' => static fn () => __( 'Start date in Y-m-d H:i:s format.', 'wp-graphql-gravity-forms' ),
			],
			'endDate'   => [
				'type'        => 'String',
				'description' => static fn () => __( 'End date in Y-m-d H:i:s format.', 'wp-graphql-gravity-forms' ),
			],
		];
	}
}
