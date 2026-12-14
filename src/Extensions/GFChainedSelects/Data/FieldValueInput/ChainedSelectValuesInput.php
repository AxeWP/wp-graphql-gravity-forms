<?php
/**
 * Manipulates input data for ChainedSelect field values.
 *
 * @package WPGraphQL\GF\Extensions\GFChainedSelects\Data\FieldValueInput
 * @since 0.10.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Extensions\GFChainedSelects\Data\FieldValueInput;

use WPGraphQL\GF\Data\FieldValueInput\CheckboxValuesInput;

/**
 * Class - ChainedSelectValuesInput
 *
 * @internal
 */
final class ChainedSelectValuesInput extends CheckboxValuesInput {
	/**
	 * {@inheritDoc}
	 */
	protected function get_field_name(): string {
		return 'chainedSelectValues';
	}
}
