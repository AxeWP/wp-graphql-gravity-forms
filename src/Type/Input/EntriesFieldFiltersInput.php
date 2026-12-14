<?php
/**
 * GraphQL Input Type - EntriesFieldFiltersInput
 * Field Filters input type for Entries queries.
 *
 * @package WPGraphQL\GF\Type\Input
 * @since   0.0.1
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\Input;

use WPGraphQL\GF\Type\Enum\FieldFiltersOperatorInputEnum;
use WPGraphQL\GF\Vendor\AxeWP\Common\GraphQL\Abstracts\InputType;

/**
 * Class - EntriesFieldFiltersInput
 */
final class EntriesFieldFiltersInput extends InputType {
	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'EntriesFieldFiltersInput';
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_description(): string {
		return __( 'Field Filters input fields for Entries queries.', 'wp-graphql-gravity-forms' );
	}

	/**
	 * {@inheritDoc}
	 */
	public function get_fields(): array {
		return [
			'key'          => [
				'type'        => 'String',
				'description' => static fn () => __( 'Optional. The entry meta key to filter by. You can use the ID of the form field, or the names of any of the columns in Gravity Form\'s database table for entries, such as "date_created", "is_read, "created_by", etc. If omitted, the value will be checked against all meta keys. .', 'wp-graphql-gravity-forms' ),
			],
			'operator'     => [
				'type'        => FieldFiltersOperatorInputEnum::get_type_name(),
				'description' => static fn () => __( 'The operator to use for filtering. The greater than and less than operators compare Number fields numerically if the form is known, and other form fields as text.', 'wp-graphql-gravity-forms' ),
			],
			// @todo - Is there a cleaner way to do this? Values can be any of these types.
			'stringValues' => [
				'type'        => [ 'list_of' => 'String' ],
				'description' => static fn () => __( 'The field value(s) to filter by. Must be string values. If using this field, do not also use intValues, floatValues or boolValues.', 'wp-graphql-gravity-forms' ),
			],
			'intValues'    => [
				'type'        => [ 'list_of' => 'Int' ],
				'description' => static fn () => __( 'The field value(s) to filter by. Must be integer values. If using this field, do not also use stringValues, floatValues or boolValues.', 'wp-graphql-gravity-forms' ),
			],
			'floatValues'  => [
				'type'        => [ 'list_of' => 'Float' ],
				'description' => static fn () => __( 'The field value(s) to filter by. Must be float values. If using this field, do not also use stringValues, intValues or boolValues.', 'wp-graphql-gravity-forms' ),
			],
			'boolValues'   => [
				'type'        => [ 'list_of' => 'Boolean' ],
				'description' => static fn () => __( 'The field value(s) to filter by. Must be boolean values. If using this field, do not also use stringValues, intValues or floatValues.', 'wp-graphql-gravity-forms' ),
			],
		];
	}
}
