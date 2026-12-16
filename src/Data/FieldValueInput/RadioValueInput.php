<?php
/**
 * Manipulates input data for Radio field values.
 *
 * @package WPGraphQL\GF\Data\FieldValueInput
 * @since 0.13.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Data\FieldValueInput;

/**
 * Class - RadioValueInput
 *
 * @internal
 */
final class RadioValueInput extends AbstractFieldValueInput {
	/**
	 * {@inheritDoc}
	 *
	 * @var string
	 */
	protected $args;

	/**
	 * {@inheritDoc}
	 *
	 * @var array<int|string,?string>
	 */
	public $value;

	/**
	 * {@inheritDoc}
	 */
	protected function get_field_name(): string {
		return 'value';
	}

	/**
	 * {@inheritDoc}
	 *
	 * @return array<int|string,?string>
	 */
	protected function prepare_value() {
		$value = $this->append_choice_price( $this->args );

		if ( empty( $this->field->enableOtherChoice ) ) {
			return [
				$this->field->id => $value,
			];
		}

		$allowed_values = wp_list_pluck( $this->field->choices, 'value' );

		if ( ! in_array( $value, $allowed_values, true ) ) {
			return [
				$this->field->id            => 'gf_other_choice',
				$this->field->id . '_other' => $value,
			];
		}

		return [
			$this->field->id => $value,
		];
	}

	/**
	 * {@inheritDoc}
	 *
	 * Gravity Forms reads from the $_POST whether the "other" choice is selected, and validates its text.
	 */
	public function validate_value( array &$errors ): void {
		$other_key = $this->field->id . '_other';

		if ( isset( $this->value[ $other_key ] ) ) {
			$_POST[ 'input_' . $this->field->id ] = 'gf_other_choice';
			$_POST[ 'input_' . $other_key ]       = $this->value[ $other_key ];
		}

		$this->field->validate( (string) ( $this->value[ $other_key ] ?? $this->value[ $this->field->id ] ), $this->form );

		if ( ! empty( $this->field->failed_validation ) ) {
			$errors[] = [
				'id'      => $this->field->id,
				'message' => $this->field->validation_message,
			];
		}
	}

	/**
	 * {@inheritDoc}
	 */
	public function add_value_to_submission( array &$field_values ): void {
		$field_values += $this->value;
	}
}
