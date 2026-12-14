<?php
/**
 * Enum Type - CurrencyEnum
 *
 * @package WPGraphQL\GF\Type\Enum,
 * @since 0.10.2
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\Enum;

use RGCurrency;
use WPGraphQL\GF\Vendor\AxeWP\Common\GraphQL\Abstracts\EnumType;
use WPGraphQL\Type\WPEnumType;

/**
 * Class - CurrencyEnum
 */
final class CurrencyEnum extends EnumType {
	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'GfCurrencyEnum';
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_description(): string {
		return __( 'Currencies supported by Gravity Forms.', 'wp-graphql-gravity-forms' );
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_values(): array {
		$currencies = RGCurrency::get_currencies();

		$values = [];

		foreach ( $currencies as $code => $currency ) {
			$values[ WPEnumType::get_safe_name( $code ) ] = [
				'value'       => $currency['code'],
				// translators: Currency Name.
				'description' => static fn () => sprintf( __( '%s .', 'wp-graphql-gravity-forms' ), $currency['name'] ),
			];
		}

		return $values;
	}
}
