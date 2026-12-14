<?php
/**
 * Manipulates input data for String field values.
 *
 * @package WPGraphQL\GF\Data\FieldValueInput
 * @since 0.10.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Data\FieldValueInput;

use GFCommon;
use GF_Field_Number;
/**
 * Class - ValueInput
 *
 * @internal
 */
class ValueInput extends AbstractFieldValueInput {
	/**
	 * {@inheritDoc}
	 *
	 * @var string
	 */
	protected $args;

	/**
	 * {@inheritDoc}
	 */
	protected function get_field_name(): string {
		return 'value';
	}

	/**
	 * {@inheritDoc}
	 *
	 * @return string
	 */
	protected function prepare_value() {
		// Handle choices with price.
		if ( ! empty( $this->field->enablePrice ) && false === strpos( $this->args, '|' ) ) {
			$value_key  = ! empty( $this->field->enablePrice ) || ! empty( $this->field->enableChoiceValue ) ? 'value' : 'text';
			$choice_key = array_search( $this->args, array_column( $this->field->choices, $value_key ), true );

			// Values that match no choice, like a blank one, have no price.
			if ( false === $choice_key ) {
				return $this->args;
			}

			$choice = $this->field->choices[ $choice_key ];
			$price  = rgempty( 'price', $choice ) ? 0 : GFCommon::to_number( rgar( $choice, 'price' ) );
			return $this->args . '|' . $price;
		}

		if ( 'total' === $this->field->type ) {
			// Convert to number so draft updates dont return the currency.
			return (string) GFCommon::to_number( $this->args );
		}

		return $this->args;
	}

	/**
	 * {@inheritDoc}
	 */
	public function validate_value( array &$errors ): void {
		if ( ! $this->field instanceof GF_Field_Number ) {
			parent::validate_value( $errors );

			return;
		}

		// Gravity Forms validates the formatted value from $_POST, and the number it was parsed to.
		/** @var string $raw_value */
		$raw_value   = $this->value;
		$input_name  = 'input_' . $this->field->id;
		$this->value = (string) $this->field->clean_value( trim( $raw_value ) );

		$_POST[ $input_name ] = $raw_value;

		parent::validate_value( $errors );

		unset( $_POST[ $input_name ] );
		$this->value = $raw_value;
	}
}
