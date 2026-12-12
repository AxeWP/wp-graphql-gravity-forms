<?php
/**
 * Manipulates input data for Address field values.
 *
 * @package WPGraphQL\GF\Data\FieldValueInput
 * @since 0.10.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Data\FieldValueInput;

use GF_Field_Address;

/**
 * Class - AddressValuesInput
 */
class AddressValuesInput extends AbstractFieldValueInput {
	/**
	 * {@inheritDoc}
	 *
	 * @var array{street?:string,lineTwo?:string,city?:string,state?:string,zip?:string,country?:string}
	 */
	protected $args;

	/**
	 * {@inheritDoc}
	 *
	 * @var array<string,?string>
	 */
	public $value;

	/**
	 * {@inheritDoc}
	 */
	protected function get_field_name(): string {
		return 'addressValues';
	}

	/**
	 * {@inheritDoc}
	 *
	 * @return array<int|string,?string>
	 */
	protected function prepare_value() {
		$value = $this->args;

		return [
			$this->field->inputs[0]['id'] => $value['street'] ?? null,
			$this->field->inputs[1]['id'] => $value['lineTwo'] ?? null,
			$this->field->inputs[2]['id'] => $value['city'] ?? null,
			$this->field->inputs[3]['id'] => $value['state'] ?? null,
			$this->field->inputs[4]['id'] => $value['zip'] ?? null,
			$this->field->inputs[5]['id'] => $this->prepare_country( $value['country'] ?? null ),
		];
	}

	/**
	 * Converts the country name to the value Gravity Forms stores.
	 *
	 * Gravity Forms 3.0.3+ stores the country code, and compares it against submitted values in state validation and conditional logic.
	 *
	 * @param ?string $country The country name.
	 */
	private function prepare_country( ?string $country ): ?string {
		/**
		 * GF_Field_Address::get_country_name() was added in Gravity Forms 3.0.3, along with storing the country code.
		 *
		 * @todo Remove when Gravity Forms < 3.0.3 is no longer supported.
		 */
		// @phpstan-ignore function.alreadyNarrowedType
		if ( null === $country || ! $this->field instanceof GF_Field_Address || ! method_exists( $this->field, 'get_country_name' ) ) {
			return $country;
		}

		return $this->field->get_country_code( $country ) ?: $country;
	}

	/**
	 * {@inheritDoc}
	 */
	public function add_value_to_submission( array &$field_values ): void {
		$field_values += $this->value;
	}
}
