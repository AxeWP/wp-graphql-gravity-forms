<?php
/**
 * Enum Type - FormFieldVisibilityEnum
 *
 * @package WPGraphQL\GF\Type\Enum,
 * @since   0.4.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\Enum;

use WPGraphQL\GF\Vendor\AxeWP\Common\GraphQL\Abstracts\EnumType;

/**
 * Class - FormFieldVisibilityEnum
 */
final class FormFieldVisibilityEnum extends EnumType {
	// Individual elements.
	public const VISIBLE        = 'visible';
	public const HIDDEN         = 'hidden';
	public const ADMINISTRATIVE = 'administrative';

	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'FormFieldVisibilityEnum';
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_description(): string {
		return __( 'Field visibility.', 'wp-graphql-gravity-forms' );
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_values(): array {
		return [
			'VISIBLE'        => [
				'description' => static fn () => __( 'The field is "visible".', 'wp-graphql-gravity-forms' ),
				'value'       => self::VISIBLE,
			],
			'HIDDEN'         => [
				'description' => static fn () => __( 'The field is "hidden".', 'wp-graphql-gravity-forms' ),
				'value'       => self::HIDDEN,
			],
			'ADMINISTRATIVE' => [
				'description' => static fn () => __( 'The field is for "administrative" use.', 'wp-graphql-gravity-forms' ),
				'value'       => self::ADMINISTRATIVE,
			],
		];
	}
}
