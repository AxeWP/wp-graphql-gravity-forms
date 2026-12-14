<?php
/**
 * Enum Type - FormFieldRequiredIndicatorEnum
 *
 * @package WPGraphQL\GF\Type\Enum,
 * @since   0.6.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\Enum;

use WPGraphQL\GF\Vendor\AxeWP\Common\GraphQL\Abstracts\EnumType;

/**
 * Class - FormFieldRequiredIndicatorEnum
 */
final class FormFieldRequiredIndicatorEnum extends EnumType {
	// Individual elements.
	public const ASTERISK = 'asterisk';
	public const CUSTOM   = 'custom';
	public const TEXT     = 'text';

	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'FormFieldRequiredIndicatorEnum';
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_description(): string {
		return __( 'Type of indicator to use when field is required.', 'wp-graphql-gravity-forms' );
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_values(): array {
		return [
			'ASTERISK' => [
				'description' => static fn () => __( 'Asterisk (*) indicator.', 'wp-graphql-gravity-forms' ),
				'value'       => self::ASTERISK,
			],
			'CUSTOM'   => [
				'description' => static fn () => __( 'Custom indicator.', 'wp-graphql-gravity-forms' ),
				'value'       => self::CUSTOM,
			],
			'TEXT'     => [
				'description' => static fn () => __( 'Text (Required) indicator (default).', 'wp-graphql-gravity-forms' ),
				'value'       => self::TEXT,
			],
		];
	}
}
