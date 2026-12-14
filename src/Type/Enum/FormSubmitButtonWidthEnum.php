<?php
/**
 * Enum Type - FormSubmitButtonWidthEnum
 *
 * @package WPGraphQL\GF\Type\Enum
 * @since   0.11.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\Enum;

use WPGraphQL\GF\Vendor\AxeWP\Common\GraphQL\Abstracts\EnumType;

/**
 * Class - FormSubmitButtonWidthEnum
 */
final class FormSubmitButtonWidthEnum extends EnumType {
	// Individual elements.
	public const AUTO = 'auto';
	public const FULL = 'full';

	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'FormSubmitButtonWidthEnum';
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_description(): string {
		return __( 'Submit button width.', 'wp-graphql-gravity-forms' );
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_values(): array {
		return [
			'AUTO' => [
				'description' => static fn () => __( 'The width is set to match that of the button text.', 'wp-graphql-gravity-forms' ),
				'value'       => self::AUTO,
			],
			'FULL' => [
				'description' => static fn () => __( 'The width is set to fill 100% of the container.', 'wp-graphql-gravity-forms' ),
				'value'       => self::FULL,
			],
		];
	}
}
