<?php
/**
 * GraphQL Input Type - EmailFieldInput
 * Input fields for a single checkbox.
 *
 * @package WPGraphQL\GF\Type\Input
 * @since   0.5.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\Input;

use WPGraphQL\GF\Vendor\AxeWP\Common\GraphQL\Abstracts\InputType;

/**
 * Class - EmailFieldInput
 */
final class EmailFieldInput extends InputType {
	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'EmailFieldInput';
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_description(): string {
		return __( 'Input fields for email field.', 'wp-graphql-gravity-forms' );
	}

	/**
	 * {@inheritDoc}
	 */
	public function get_fields(): array {
		return [
			'value'             => [
				'type'        => 'String',
				'description' => static fn () => __( 'Email input value.', 'wp-graphql-gravity-forms' ),
			],
			'confirmationValue' => [
				'type'        => 'String',
				'description' => static fn () => __( 'Email confirmation input value. Only used when email confirmation is enabled.', 'wp-graphql-gravity-forms' ),
			],
		];
	}
}
