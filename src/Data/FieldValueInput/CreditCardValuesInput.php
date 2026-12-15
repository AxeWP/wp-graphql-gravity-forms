<?php
/**
 * Manipulates input data for Credit Card field values.
 *
 * @package WPGraphQL\GF\Data\FieldValueInput
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Data\FieldValueInput;

use GraphQL\Error\UserError;

/**
 * Class - CreditCardValuesInput
 *
 * @internal
 */
final class CreditCardValuesInput extends AbstractFieldValueInput {
	/**
	 * {@inheritDoc}
	 *
	 * @var array{
	 *   cardNumber?:string,
	 *   expirationMonth?:int,
	 *   expirationYear?:int,
	 *   securityCode?:string,
	 *   cardholderName?:string
	 * }
	 */
	protected $args;

	/**
	 * {@inheritDoc}
	 *
	 * @var array<string,mixed>
	 */
	public $value;

	/**
	 * {@inheritDoc}
	 */
	protected function get_field_name(): string {
		return 'creditCardValues';
	}

	/**
	 * {@inheritDoc}
	 *
	 * Uses the inputs GF_Field_CreditCard reads from the form post. Gravity Forms detects the card type from the number.
	 *
	 * @return array<string,mixed>
	 *
	 * @throws \GraphQL\Error\UserError If the values would be saved to a draft entry or an existing entry.
	 */
	protected function prepare_value() {
		// Drafts store the submitted values as-is, and Gravity Forms doesn't allow editing the card of an existing entry.
		if ( $this->is_draft || null !== $this->entry ) {
			throw new UserError(
				sprintf(
					// translators: field ID.
					esc_html__( 'Mutation not processed. The values of Credit Card field %s can only be submitted, and not saved to a draft or an existing entry.', 'wp-graphql-gravity-forms' ),
					esc_html( (string) $this->field->id ),
				)
			);
		}

		$value = $this->args;
		$id    = $this->field->id;

		return [
			$id . '.1' => $value['cardNumber'] ?? null,
			$id . '.2' => [ $value['expirationMonth'] ?? null, $value['expirationYear'] ?? null ],
			$id . '.3' => $value['securityCode'] ?? null,
			$id . '.5' => $value['cardholderName'] ?? null,
		];
	}

	/**
	 * {@inheritDoc}
	 */
	public function add_value_to_submission( array &$field_values ): void {
		$field_values += $this->value;
	}
}
