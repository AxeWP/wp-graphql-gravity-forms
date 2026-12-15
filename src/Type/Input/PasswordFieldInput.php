<?php
/**
 * GraphQL Input Type - PasswordFieldInput
 * Input fields for a Password field.
 *
 * @package WPGraphQL\GF\Type\Input
 * @since   @todo
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\Input;

use WPGraphQL\GF\Vendor\AxeWP\Common\GraphQL\Abstracts\InputType;

/**
 * Class - PasswordFieldInput
 */
final class PasswordFieldInput extends InputType {
	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'PasswordFieldInput';
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_description(): string {
		return __( 'Input fields for a Password field.', 'wp-graphql-gravity-forms' );
	}

	/**
	 * {@inheritDoc}
	 */
	public function get_fields(): array {
		return [
			'value'             => [
				'type'        => 'String',
				'description' => static fn () => __( 'Password input value.', 'wp-graphql-gravity-forms' ),
			],
			'confirmationValue' => [
				'type'        => 'String',
				'description' => static fn () => __( 'Password confirmation input value. Only used when the Confirm Password input is shown.', 'wp-graphql-gravity-forms' ),
			],
		];
	}
}
