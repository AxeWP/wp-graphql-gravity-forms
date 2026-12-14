<?php
/**
 * Enum Type - FormCreditCardTypeEnum
 *
 * @package WPGraphQL\GF\Type\Enum,
 * @since 0.10.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\Enum;

use GFCommon;
use WPGraphQL\GF\Vendor\AxeWP\Common\GraphQL\Abstracts\EnumType;
use WPGraphQL\Type\WPEnumType;

/**
 * Class - FormCreditCardTypeEnum
 */
final class FormCreditCardTypeEnum extends EnumType {
	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'FormFormCreditCardTypeEnum';
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_description(): string {
		return __( 'Type of Credit Card supported by Gravity Forms.', 'wp-graphql-gravity-forms' );
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_values(): array {
		$cards = GFCommon::get_card_types();

		$values = [];

		foreach ( $cards as $type ) {
			$values[ WPEnumType::get_safe_name( $type['slug'] ) ] = [
				'value'       => $type['slug'],
				// translators: Credit card name.
				'description' => static fn () => sprintf( __( ' A %s type credit card.', 'wp-graphql-gravity-forms' ), $type['name'] ),
			];
		}

		return $values;
	}
}
