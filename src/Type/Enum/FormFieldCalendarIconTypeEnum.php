<?php
/**
 * Enum Type - FormFieldCalendarIconTypeEnum
 *
 * @package WPGraphQL\GF\Type\Enum,
 * @since   0.4.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\Enum;

use WPGraphQL\GF\Vendor\AxeWP\Common\GraphQL\Abstracts\EnumType;

/**
 * Class - FormFieldCalendarIconTypeEnum
 */
final class FormFieldCalendarIconTypeEnum extends EnumType {
	// Individual elements.
	public const CALENDAR = 'calendar';
	public const CUSTOM   = 'custom';
	public const NONE     = 'none';

	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'FormFieldCalendarIconTypeEnum';
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_description(): string {
		return __( 'How the date field displays its calendar icon.', 'wp-graphql-gravity-forms' );
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_values(): array {
		return [
			'CALENDAR' => [
				'description' => static fn () => __( 'Default calendar icon.', 'wp-graphql-gravity-forms' ),
				'value'       => self::CALENDAR,
			],
			'CUSTOM'   => [
				'description' => static fn () => __( 'Custom calendar icon.', 'wp-graphql-gravity-forms' ),
				'value'       => self::CUSTOM,
			],
			'NONE'     => [
				'description' => static fn () => __( 'No calendar icon.', 'wp-graphql-gravity-forms' ),
				'value'       => self::NONE,
			],
		];
	}
}
