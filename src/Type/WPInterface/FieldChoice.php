<?php
/**
 * Interface - Gravity Forms field choice.
 *
 * @package WPGraphQL\GF\Type\Interface
 * @since   0.12.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\WPInterface;

use WPGraphQL\GF\Registry\FieldChoiceRegistry;
use WPGraphQL\GF\Vendor\AxeWP\Common\GraphQL\Abstracts\InterfaceType;
use WPGraphQL\GF\Vendor\AxeWP\Common\GraphQL\Traits\TypeResolverTrait;

/**
 * Class - FieldChoice
 */
final class FieldChoice extends InterfaceType {
	use TypeResolverTrait;

	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'GfFieldChoice';
	}

	/**
	 * {@inheritDoc}
	 */
	protected function should_load_eagerly(): bool {
		return true;
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_description(): string {
		return __( 'Gravity Forms field choice.', 'wp-graphql-gravity-forms' );
	}

	/**
	 * {@inheritDoc}
	 */
	public function get_fields(): array {
		return [
			'text'  => [
				'type'        => 'String',
				'description' => static fn () => __( 'The text to be displayed to the user when displaying this choice.', 'wp-graphql-gravity-forms' ),
			],
			'value' => [
				'type'        => 'String',
				'description' => static fn () => __( 'The value to be stored in the database when this choice is selected. Note: This property is only supported by the Drop Down and Post Category fields. Checkboxes and Radio fields will store the text property in the database regardless of the value property.', 'wp-graphql-gravity-forms' ),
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

		return $value instanceof \GF_Field ? FieldChoiceRegistry::get_type_name( $value ) : null;
	}
}
