<?php
/**
 * Enum Type - DateFieldTypeEnum
 *
 * @package WPGraphQL\GF\Type\Enum,
 * @since   0.4.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\Enum;

use WPGraphQL\GF\Vendor\AxeWP\Common\GraphQL\Abstracts\EnumType;

/**
 * Class - DateFieldTypeEnum
 */
final class DateFieldTypeEnum extends EnumType {
	// Individual elements.
	public const FIELD    = 'datefield';
	public const DROPDOWN = 'datedropdown';
	public const PICKER   = 'datepicker';

	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'DateFieldTypeEnum';
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_description(): string {
		return __( 'Type of date field to display.', 'wp-graphql-gravity-forms' );
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_values(): array {
		return [
			'FIELD'    => [
				'description' => static fn () => __( 'A simple date field.', 'wp-graphql-gravity-forms' ),
				'value'       => self::FIELD,
			],
			'DROPDOWN' => [
				'description' => static fn () => __( 'A date dropdown.', 'wp-graphql-gravity-forms' ),
				'value'       => self::DROPDOWN,
			],
			'PICKER'   => [
				'description' => static fn () => __( 'A datepicker.', 'wp-graphql-gravity-forms' ),
				'value'       => self::PICKER,
			],
		];
	}
}
