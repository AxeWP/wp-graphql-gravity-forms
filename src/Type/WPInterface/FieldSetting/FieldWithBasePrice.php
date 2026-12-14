<?php
/**
 * GraphQL Interface for a FormField with the `base_price_setting` setting.
 *
 * @package WPGraphQL\GF\Type\Interface\FieldSetting
 * @since 0.12.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\WPInterface\FieldSetting;

use GFCommon;

/**
 * Class - FieldWithBasePrice
 */
final class FieldWithBasePrice extends AbstractFieldSetting {
	/**
	 * The name of GF Field Setting
	 *
	 * @var string
	 */
	public static string $field_setting = 'base_price_setting';

	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'GfFieldWithBasePriceSetting';
	}

	/**
	 * {@inheritDoc}
	 */
	public function get_fields(): array {
		return [
			'price'          => [
				'type'        => 'Float',
				'description' => static fn () => __( 'The price of the product.', 'wp-graphql-gravity-forms' ),
				'resolve'     => static fn ( $source ) => ! empty( $source->basePrice ) ? (float) GFCommon::to_number( $source->basePrice ) : null,
			],
			'formattedPrice' => [
				'type'        => 'String',
				'description' => static fn () => __( 'The price of the product, prefixed by the currency.', 'wp-graphql-gravity-forms' ),
				'resolve'     => static fn ( $source ) => ! empty( $source->basePrice ) ? $source->basePrice : null,
			],
		];
	}
}
