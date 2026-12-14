<?php
/**
 * Interface - Gravity Forms field input.
 *
 * @package WPGraphQL\GF\Type\Interface
 * @since   0.12.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\WPInterface;

use WPGraphQL\GF\Registry\FieldInputRegistry;
use WPGraphQL\GF\Vendor\AxeWP\Common\GraphQL\Abstracts\InterfaceType;
use WPGraphQL\GF\Vendor\AxeWP\Common\GraphQL\Traits\TypeResolverTrait;

/**
 * Class - FieldInput
 */
final class FieldInput extends InterfaceType {
	use TypeResolverTrait;

	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'GfFieldInput';
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_description(): string {
		return __( 'Gravity Forms field input.', 'wp-graphql-gravity-forms' );
	}

	/**
	 * {@inheritDoc}
	 */
	public function get_fields(): array {
		return [
			'label' => [
				'type'        => 'String',
				'description' => static fn () => __( 'The label to be used for the input.', 'wp-graphql-gravity-forms' ),
			],
			'id'    => [
				'type'        => 'Float',
				'description' => static fn () => __( 'The input ID. Input IDs follow the following naming convention: FIELDID.INPUTID (i.e. 5.1), where FIELDID is the id of the containing field and INPUTID specifies the input field.', 'wp-graphql-gravity-forms' ),
			],
		];
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_resolved_type_name( $value ): ?string {
		if ( is_array( $value ) && isset( $value['graphql_type'] ) ) {
			return $value['graphql_type'];
		}

		return $value instanceof \GF_Field ? FieldInputRegistry::get_type_name( $value ) : null;
	}
}
