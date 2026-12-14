<?php
/**
 * Enum Type - FormSubmitButtonLocationEnum
 *
 * @package WPGraphQL\GF\Type\Enum
 * @since   0.11.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\Enum;

use WPGraphQL\GF\Vendor\AxeWP\Common\GraphQL\Abstracts\EnumType;

/**
 * Class - FormSubmitButtonLocationEnum
 */
final class FormSubmitButtonLocationEnum extends EnumType {
	// Individual elements.
	public const BOTTOM = 'bottom';
	public const INLINE = 'inline';

	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'FormSubmitButtonLocationEnum';
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_description(): string {
		return __( 'Where the submit button should be located.', 'wp-graphql-gravity-forms' );
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_values(): array {
		return [
			'BOTTOM' => [
				'description' => static fn () => __( 'The submit button will be placed in a new row after all fields of the form.', 'wp-graphql-gravity-forms' ),
				'value'       => self::BOTTOM,
			],
			'INLINE' => [
				'description' => static fn () => __( 'The submit button will be placed on the last row of the form where it will fill the remaining space left by field columns.', 'wp-graphql-gravity-forms' ),
				'value'       => self::INLINE,
			],
		];
	}
}
