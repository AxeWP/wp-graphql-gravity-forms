<?php
/**
 * GraphQL Interface for a FormField with the `address_setting` setting.
 *
 * @package WPGraphQL\GF\Type\Interface\FieldSetting
 * @since 0.12.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\WPInterface\FieldSetting;

use GF_Fields;
use WPGraphQL\GF\Type\Enum\AddressFieldCountryEnum;
use WPGraphQL\GF\Type\Enum\AddressFieldProvinceEnum;
use WPGraphQL\GF\Type\Enum\AddressFieldStateEnum;
use WPGraphQL\GF\Type\Enum\AddressFieldTypeEnum;
use WPGraphQL\GF\Type\WPInterface\FieldWithInputs;
use WPGraphQL\GF\Vendor\AxeWP\Common\GraphQL\Interfaces\TypeWithInterfaces;

/**
 * Class - FieldWithAddress
 */
final class FieldWithAddress extends AbstractFieldSetting implements TypeWithInterfaces {
	/**
	 * The name of GF Field Setting
	 *
	 * @var string
	 */
	public static string $field_setting = 'address_setting';

	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'GfFieldWithAddressSetting';
	}

	/**
	 * {@inheritDoc}
	 */
	public function get_fields(): array {
		return [
			'addressType'     => [
				'type'        => AddressFieldTypeEnum::get_type_name(),
				'description' => static fn () => __( 'Determines the type of address to be displayed.', 'wp-graphql-gravity-forms' ),
			],
			'defaultCountry'  => [
				'type'        => AddressFieldCountryEnum::get_type_name(),
				'description' => static fn () => __( 'Contains the country that will be selected by default. Only applicable when "addressType" is set to "INTERATIONAL".', 'wp-graphql-gravity-forms' ),
				'resolve'     => static function ( $source ): ?string {
					$country = $source->defaultCountry ?? null;

					if ( empty( $country ) || ! is_string( $country ) ) {
						return null;
					}

					/** @var \GF_Field_Address $address_field */
					$address_field = GF_Fields::get( 'address' );
					$countries     = $address_field->get_default_countries();

					// Forms saved before Gravity Forms 3.0.3 store the country name instead of the country code.
					return $countries[ $country ] ?? $country;
				},
			],
			'defaultProvince' => [
				'type'        => AddressFieldProvinceEnum::get_type_name(),
				'description' => static fn () => __( 'Contains the province that will be selected by default. Only applicable when "addressType" is set to "CANADA".', 'wp-graphql-gravity-forms' ),
				'resolve'     => static function ( $source ): ?string {
					if ( 'canadian' !== ( $source->addressType ?? '' ) ) {
						return null;
					}

					// Older versions of GF use defaultProvince.
					return ! empty( $source->defaultProvince ) ? $source->defaultProvince : ( $source->defaultState ?? null );
				},
			],
			'defaultState'    => [
				'type'        => AddressFieldStateEnum::get_type_name(),
				'description' => static fn () => __( 'Contains the state that will be selected by default. Only applicable when "addressType" is set to "US".', 'wp-graphql-gravity-forms' ),
				'resolve'     => static fn ( $source ): ?string => 'us' === ( $source->addressType ?? '' ) ? ( $source->defaultState ?? null ) : null,
			],
		];
	}

	/**
	 * {@inheritDoc}
	 */
	public function get_interfaces(): array {
		return [
			FieldWithInputs::get_type_name(),
		];
	}
}
