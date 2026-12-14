<?php
/**
 * Enum Type - AddressFieldProvinceEnum
 *
 * @package WPGraphQL\GF\Type\Enum,
 * @since 0.12.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\Enum;

use GF_Fields;
use WPGraphQL\GF\Vendor\AxeWP\Common\GraphQL\Abstracts\EnumType;
use WPGraphQL\Type\WPEnumType;

/**
 * Class - AddressFieldProvinceEnum
 */
final class AddressFieldProvinceEnum extends EnumType {
	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'AddressFieldProvinceEnum';
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_description(): string {
		return __( 'Canadian Provinces supported by Gravity Forms Address Field.', 'wp-graphql-gravity-forms' );
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_values(): array {
		/**
		 * A gravity forms address field.
		 *
		 * @var \GF_Field_Address $field
		 */
		$field     = GF_Fields::get( 'address' );
		$provinces = $field->get_canadian_provinces();

		$values = [];

		foreach ( $provinces as $province ) {
			$values[ WPEnumType::get_safe_name( $province ) ] = [
				'value'       => $province,
				// translators: Province.
				'description' => static fn () => sprintf( __( '%s .', 'wp-graphql-gravity-forms' ), $province ),
			];
		}

		return $values;
	}
}
