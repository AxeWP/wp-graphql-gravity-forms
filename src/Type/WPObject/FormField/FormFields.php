<?php
/**
 * Registers all Gravity Forms fields to the GraphQL schema.
 *
 * @see https://docs.gravityforms.com/field-object/
 * @see https://docs.gravityforms.com/gf_field/
 *
 * @package WPGraphQL\GF\Type\WPObject\FormField
 * @since   0.10.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\WPObject\FormField;

use GF_Fields;
use WPGraphQL\GF\Registry\FormFieldRegistry;
use WPGraphQL\GF\Utils\Utils;
use WPGraphQL\GF\Vendor\AxeWP\Common\GraphQL\Interfaces\GraphQLType;

/**
 * Class - FormFields
 */
final class FormFields implements GraphQLType {
	/**
	 * {@inheritDoc}
	 */
	public function init(): void {
		// Hooks are applied later in the lifecycle (by FormFieldRegistry), to ensure the TypeRegistry is always up to date.
		$this->register();
	}

	/**
	 * {@inheritDoc}
	 */
	public function register(): void {
		$fields = GF_Fields::get_all();

		foreach ( $fields as $field ) {
			if ( ! in_array(
				$field->type,
				array_merge(
					Utils::get_ignored_gf_field_types(),
					[
						// These fields are registered as child types of a field interface, and should always be skipped.
						'calculation',
						'hiddenproduct',
						'singleproduct',
						'singleshipping',
						'price',
					]
				),
				true
			) ) {
				FormFieldRegistry::register( $field );
			}
		}
	}
}
