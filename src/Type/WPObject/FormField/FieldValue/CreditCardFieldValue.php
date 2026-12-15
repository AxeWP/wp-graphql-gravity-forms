<?php
/**
 * GraphQL Object Type - CreditCardFieldValue
 * Value for a Credit Card field.
 *
 * @package WPGraphQL\GF\Type\WPObject\FormField\FieldValue
 * @since   @todo
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\WPObject\FormField\FieldValue;

use WPGraphQL\GF\Vendor\AxeWP\Common\GraphQL\Abstracts\ObjectType;

/**
 * Class - CreditCardFieldValue
 */
final class CreditCardFieldValue extends ObjectType {
	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'CreditCardFieldValue';
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_description(): string {
		return __( 'The Credit Card field values Gravity Forms stores.', 'wp-graphql-gravity-forms' );
	}

	/**
	 * {@inheritDoc}
	 */
	public function get_fields(): array {
		return [
			'cardType'     => [
				'type'        => 'String',
				'description' => static fn () => __( 'The name of the card type (e.g. `Visa`).', 'wp-graphql-gravity-forms' ),
			],
			'maskedNumber' => [
				'type'        => 'String',
				'description' => static fn () => __( 'The card number, with all but the last four digits masked.', 'wp-graphql-gravity-forms' ),
			],
		];
	}
}
