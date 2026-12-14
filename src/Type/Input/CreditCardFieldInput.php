<?php
/**
 * GraphQL Input Type - CreditCardFieldInput
 * Input fields for credit card field.
 *
 * @package WPGraphQL\GF\Type\Input
 * @since   0.10.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\Input;

use WPGraphQL\GF\Type\Enum\FormCreditCardTypeEnum;
use WPGraphQL\GF\Vendor\AxeWP\Common\GraphQL\Abstracts\InputType;

/**
 * Class - CreditCardFieldInput
 */
final class CreditCardFieldInput extends InputType {
	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'CreditCardFieldInput';
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_description(): string {
		return __( 'Input fields for Credit Card FormField.', 'wp-graphql-gravity-forms' );
	}

	/**
	 * {@inheritDoc}
	 */
	public function get_fields(): array {
		return [
			'cardNumber'      => [
				'type'        => 'Int',
				'description' => static fn () => __( 'Credit card number.', 'wp-graphql-gravity-forms' ),
			],
			'expirationMonth' => [
				'type'        => 'Int',
				'description' => static fn () => __( 'Credit card expiration month.', 'wp-graphql-gravity-forms' ),
			],
			'expirationYear'  => [
				'type'        => 'Int',
				'description' => static fn () => __( 'Credit Card expiration year.', 'wp-graphql-gravity-forms' ),
			],
			'securityCode'    => [
				'type'        => 'ID',
				'description' => static fn () => __( 'Credit card security code.', 'wp-graphql-gravity-forms' ),
			],
			'cardholderName'  => [
				'type'        => 'String',
				'description' => static fn () => __( 'Credit Card cardholder name.', 'wp-graphql-gravity-forms' ),
			],
			'cardType'        => [
				'type'        => FormCreditCardTypeEnum::get_type_name(),
				'description' => static fn () => __( 'The credit card type.', 'wp-graphql-gravity-forms' ),
			],
		];
	}
}
