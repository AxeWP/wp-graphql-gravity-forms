<?php
/**
 * Interface - Form Field with `choices`.
 *
 * @package WPGraphQL\GF\Type\Interface
 * @since 0.12.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\WPInterface;

use WPGraphQL\GF\Vendor\AxeWP\Common\GraphQL\Abstracts\InterfaceType;

/**
 * Class - FieldWithChoices
 */
final class FieldWithChoices extends InterfaceType {
	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'GfFieldWithChoices';
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_description(): string {
		return __( 'A Gravity Forms field with possible field choices.', 'wp-graphql-gravity-forms' );
	}

	/**
	 * {@inheritDoc}
	 */
	public function get_fields(): array {
		return [
			'choices' => [
				'type'        => [ 'list_of' => FieldChoice::get_type_name() ],
				'description' => static fn () => __( 'The choices for the field.', 'wp-graphql-gravity-forms' ),
			],
		];
	}
}
