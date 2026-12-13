<?php
/**
 * Manipulates input data for Checkbox field values.
 *
 * @package WPGraphQL\GF\Data\FieldValueInput
 * @since 0.10.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Data\FieldValueInput;

use GFCommon;
use GraphQL\Error\UserError;

/**
 * Class - CheckboxValuesInput
 */
class CheckboxValuesInput extends AbstractFieldValueInput {
	/**
	 * {@inheritDoc}
	 *
	 * @var array{inputId:float,value:string}[]
	 */
	protected $args;

	/**
	 * {@inheritDoc}
	 *
	 * @var array<string,string>
	 */
	public $value;

	/**
	 * {@inheritDoc}
	 */
	protected function get_field_name(): string {
		return 'checkboxValues';
	}

	/**
	 * {@inheritDoc}
	 *
	 * @return array<string,string>
	 *
	 * @throws \GraphQL\Error\UserError .
	 */
	protected function prepare_value() {
		$values_to_save = array_reduce(
			$this->field->inputs,
			static function ( array $values_to_save, array $input ): array {
				// Initialize all inputs to an empty string.
				$values_to_save[ $input['id'] ] = '';

				return $values_to_save;
			},
			[]
		);

		foreach ( $this->args as $single_value ) {
			// Make sure the input ID passed in exists.
			if ( ! isset( $values_to_save[ (string) $single_value['inputId'] ] ) ) {
				throw new UserError(
					sprintf(
						// translators: field ID, input ID.
						esc_html__( 'Field %1$s has no input with an id of %2$s.', 'wp-graphql-gravity-forms' ),
						esc_html( $this->field->id ),
						esc_html( (string) $single_value['inputId'] ),
					)
				);
			}

			// If the field has prices, append the price to the value.
			if ( ! empty( $this->field->enablePrice ) && ! empty( $single_value['value'] ) && false === strpos( $single_value['value'], '|' ) ) {
				// The inputs and choices are in the same order.
				$choice_key = array_search( (string) $single_value['inputId'], array_keys( $values_to_save ), true );

				$single_value['value'] .= '|' . GFCommon::to_number( $this->field->choices[ $choice_key ]['price'] ?? '0' );
			}

			// Overwrite initial empty string with the value passed in.
			$values_to_save[ (string) $single_value['inputId'] ] = $single_value['value'];
		}

		return $values_to_save;
	}

	/**
	 * {@inheritDoc}
	 */
	public function add_value_to_submission( array &$field_values ): void {
		$field_values += $this->value;
	}
}
