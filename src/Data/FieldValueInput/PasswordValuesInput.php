<?php
/**
 * Manipulates input data for Password field values.
 *
 * @package WPGraphQL\GF\Data\FieldValueInput
 * @since @todo
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Data\FieldValueInput;

use GFFormsModel;

/**
 * Class - PasswordValuesInput
 *
 * @internal
 */
final class PasswordValuesInput extends AbstractFieldValueInput {
	/**
	 * {@inheritDoc}
	 *
	 * @var array{value?:string,confirmationValue?:string}
	 */
	protected $args;

	/**
	 * {@inheritDoc}
	 *
	 * @var array<int,?string>
	 */
	public $value;

	/**
	 * {@inheritDoc}
	 */
	protected function get_field_name(): string {
		return 'passwordValues';
	}

	/**
	 * {@inheritDoc}
	 *
	 * The confirmation is only used when the Confirm Password input isn't hidden, like in Gravity Forms.
	 *
	 * @return array<int,?string>
	 */
	protected function prepare_value() {
		$values_to_save = [ $this->args['value'] ?? null ];

		$confirm_input = GFFormsModel::get_input( $this->field, $this->field->id . '.2' );

		if ( empty( $confirm_input['isHidden'] ) ) {
			$values_to_save[] = $this->args['confirmationValue'] ?? null;
		}

		return $values_to_save;
	}

	/**
	 * {@inheritDoc}
	 */
	public function add_value_to_submission( array &$field_values ): void {
		$field_values[ $this->field->id ] = $this->value[0];

		// Gravity Forms reads the confirmation from input `{id}.2`.
		if ( isset( $this->value[1] ) ) {
			$field_values[ $this->field->id . '.2' ] = $this->value[1];
		}
	}
}
