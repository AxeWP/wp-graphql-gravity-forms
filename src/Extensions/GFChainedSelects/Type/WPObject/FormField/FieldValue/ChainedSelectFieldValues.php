<?php
/**
 * Array configs for the ChainedSelect field values.
 *
 * @package WPGraphQL\GF\Extensions\GFChainedSelects\Type\WPObject\FormField\FieldValue
 * @since   0.10.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Extensions\GFChainedSelects\Type\WPObject\FormField\FieldValue;

use WPGraphQL\GF\Model\FormField;
use WPGraphQL\GF\Type\WPObject\FormField\FieldValue\FieldValues;

/**
 * Class - ChainedSelectFieldValues
 *
 * @internal
 */
final class ChainedSelectFieldValues extends FieldValues {
	/**
	 * Get `values` property for Chained Select field.
	 *
	 * @return array{values:array<string,mixed>}
	 */
	public static function chained_select_values(): array {
		return [
			'values' => [
				'type'        => [ 'list_of' => 'String' ],
				'description' => static fn () => __( 'ChainedSelect field value.', 'wp-graphql-gravity-forms' ),
				'resolve'     => static function ( $source ): ?array {
					if ( ! $source instanceof FormField ) {
						return null;
					}

					$gf_entry = self::get_entry( $source );
					if ( ! $gf_entry ) {
						return null;
					}

					return array_map(
						static function ( $input ) use ( $gf_entry ) {
							return self::null_if_blank( $gf_entry->entry[ $input['id'] ] );
						},
						$source->inputs
					);
				},
			],
		];
	}
}
