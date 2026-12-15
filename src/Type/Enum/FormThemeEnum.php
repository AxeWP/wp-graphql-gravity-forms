<?php
/**
 * Enum Type - FormThemeEnum
 *
 * @package WPGraphQL\GF\Type\Enum
 * @since   @todo
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\Enum;

use WPGraphQL\GF\Vendor\AxeWP\Common\GraphQL\Abstracts\EnumType;

/**
 * Class - FormThemeEnum
 */
final class FormThemeEnum extends EnumType {
	// Individual elements.
	public const GRAVITY_THEME = 'gravity-theme';
	public const ORBITAL       = 'orbital';

	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'FormThemeEnum';
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_description(): string {
		return __( 'The Gravity Forms form themes.', 'wp-graphql-gravity-forms' );
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_values(): array {
		return [
			'GRAVITY_THEME' => [
				'description' => static fn () => __( 'The Gravity Forms 2.5 theme.', 'wp-graphql-gravity-forms' ),
				'value'       => self::GRAVITY_THEME,
			],
			'ORBITAL'       => [
				'description' => static fn () => __( 'The Orbital theme.', 'wp-graphql-gravity-forms' ),
				'value'       => self::ORBITAL,
			],
		];
	}
}
